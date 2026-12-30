<?php

namespace App\Console\Commands;

use App\Enums\CompetitionEnum;
use App\Models\Club;
use App\Models\Fixture;
use App\Models\Player;
use App\Models\PlayerContract;
use App\Models\Season;
use App\Services\SportmonksClient;
use App\Support\PlayerCodes;
use App\Support\SportmonksMatch;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Clubs, players and fixtures of the Premier League. Safe to run again: it updates what is there.
 */
class ImportSportmonks extends Command
{
    const PREMIER_LEAGUE = 8;

    protected $signature = 'import:sportmonks {--dry-run : Only show what would be imported}';

    protected $description = 'Import Premier League clubs, players and fixtures from Sportmonks';

    // Codes that differ from the ones the club shirts use
    protected $codes = ['CVC' => 'COV'];

    public function handle(SportmonksClient $api)
    {
        $season = Season::findOrFail(Season::getLatestSeason());

        // Fetch and check everything first, so a problem half way leaves the database as it was
        $theirs = $api->one('leagues/'.self::PREMIER_LEAGUE, ['include' => 'currentSeason'])['currentseason'] ?? null;
        if (! $theirs || abs($season->start_at->diffInDays(Carbon::parse($theirs['starting_at']))) > 31) {
            throw new RuntimeException('The newest season here is not the current season at Sportmonks.');
        }

        $teams = $api->all('teams/seasons/'.$theirs['id']);
        if (count($teams) !== 20) {
            throw new RuntimeException('Expected 20 clubs, got '.count($teams).'.');
        }

        $this->info('Clubs received, now the squads.');
        $paths = [];
        foreach ($teams as $team) {
            $paths[$team['id']] = 'squads/teams/'.$team['id'];
        }
        $squads = $api->many($paths, ['include' => 'player;detailedPosition']);
        foreach ($teams as $team) {
            $squads[$team['id']] = array_filter($squads[$team['id']], function ($row) {
                return ! empty($row['player']) && SportmonksMatch::position($row);
            });
            if (count($squads[$team['id']]) < 11) {
                throw new RuntimeException('Too few players for '.$team['name'].'.');
            }
        }

        $this->info('Squads received, now the fixtures.');
        $matches = $api->all('fixtures', ['filters' => 'fixtureSeasons:'.$theirs['id'], 'include' => 'state;scores;participants']);
        if (! $matches) {
            throw new RuntimeException('No fixtures received.');
        }

        $this->info(count($teams).' clubs, '.array_sum(array_map('count', $squads)).' players, '.count($matches).' fixtures received.');

        if ($this->option('dry-run')) {
            return 0;
        }

        DB::transaction(function () use ($season, $teams, $squads, $matches) {
            $clubs = $this->saveClubs($teams);
            $this->savePlayers($season, $clubs, $squads);
            PlayerCodes::giveMissing();
            $this->saveFixtures($season, $clubs, $matches);
        });

        $this->info('Saved.');

        return 0;
    }

    protected function saveClubs(array $teams)
    {
        $ids = [];
        foreach ($teams as $team) {
            $club = Club::firstOrNew(['api_id' => (string) $team['id']]);
            if (! $club->exists) {
                $code = $team['short_code'] ?: strtoupper(substr($team['name'], 0, 3));
                $club->fill(['name' => $team['name'], 'short_name' => $team['name'], 'short_code' => $this->codes[$code] ?? $code]);
            }
            $club->is_premier = true;
            $club->save();
            $ids[$team['id']] = $club->id;
        }
        Club::whereNotIn('id', $ids)->update(['is_premier' => false]);

        return $ids;
    }

    protected function savePlayers(Season $season, array $clubs, array $squads)
    {
        $seen = [];

        foreach ($squads as $teamId => $squad) {
            foreach ($squad as $row) {
                if (isset($seen[$row['player_id']])) {
                    continue;
                }

                $player = Player::firstOrNew(['api_id' => (string) $row['player_id']]);
                if (! $player->exists) {
                    $name = removeAccents(trim($row['player']['display_name'] ?: $row['player']['name']));
                    $parts = explode(' ', $name, 2);
                    $player->fill([
                        'first_name' => isset($parts[1]) ? $parts[0] : null,
                        'last_name' => $parts[1] ?? $parts[0],
                        'match_name' => $name,
                    ])->save();
                }
                $seen[$row['player_id']] = $player->id;

                $now = PlayerContract::active()->where('player_id', $player->id)->latest('id')->first();
                if ($now && $now->club_id === $clubs[$teamId]) {
                    continue; // still there: keep a position that an admin may have changed
                }
                $joined = $row['start'] ? Carbon::parse($row['start']) : $season->start_at;
                $joined = $joined->max($season->start_at)->min(today());
                if ($now) {
                    // The old contract ends the day the new one starts: Ins and Outs finds the old club by that
                    $joined = $joined->max(Carbon::parse($now->start_date));
                    PlayerContract::active()->where('player_id', $player->id)->update(['end_date' => $joined->toDateString()]);
                }

                PlayerContract::create([
                    'player_id' => $player->id,
                    'club_id' => $clubs[$teamId],
                    'position' => $now->position ?? SportmonksMatch::position($row),
                    'is_active' => true,
                    'start_date' => $joined->toDateString(),
                ]);
            }
        }

        // Players who are not in any of the squads any more
        PlayerContract::active()->whereIn('club_id', $clubs)->whereNotIn('player_id', $seen)->update(['end_date' => today()]);
    }

    protected function saveFixtures(Season $season, array $clubs, array $matches)
    {
        foreach ($matches as $match) {
            $sides = [];
            foreach ($match['participants'] as $team) {
                $sides[$team['meta']['location']] = $clubs[$team['id']] ?? null;
            }
            if (empty($sides['home']) || empty($sides['away']) || ! $match['starting_at']) {
                continue;
            }

            Fixture::updateOrCreate(['api_id' => (string) $match['id']], [
                'season_id' => $season->id,
                'competition' => CompetitionEnum::PREMIER_LEAGUE,
                'home_club_id' => $sides['home'],
                'away_club_id' => $sides['away'],
                'date_time' => $match['starting_at'], // UTC, like the rest of the site
                'stage' => 'Regular Season',
            ] + SportmonksMatch::result($match, $sides['home'], $sides['away']));
        }
    }
}
