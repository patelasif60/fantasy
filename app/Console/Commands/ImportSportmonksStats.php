<?php

namespace App\Console\Commands;

use App\Models\Club;
use App\Models\Fixture;
use App\Models\FixtureEvent;
use App\Models\FixtureEventType;
use App\Models\FixtureLineup;
use App\Models\FixtureLineupPlayer;
use App\Models\FixtureStats;
use App\Models\Player;
use App\Models\Season;
use App\Services\SportmonksClient;
use App\Support\SportmonksMatch;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Line-ups, goals, cards and points of matches. Without options: only the matches being played now.
 */
class ImportSportmonksStats extends Command
{
    const FORMATIONS = ['4-4-2' => 1, '4-5-1' => 2, '4-3-3' => 3, '5-3-2' => 4, '5-4-1' => 5];

    const EVENTS = [
        'GOAL' => 'goal', 'PENALTY' => 'goal', 'OWNGOAL' => 'own_goal', 'SUBSTITUTION' => 'substitution',
        'YELLOWCARD' => 'yellow_card', 'REDCARD' => 'red_card', 'YELLOWREDCARD' => 'red_card',
    ];

    protected $signature = 'import:sportmonks-stats {--days= : Matches of the last days} {--all : Every match of the season so far}';

    protected $description = 'Import match statistics from Sportmonks and update the points';

    protected $clubs;

    protected $players;

    protected $eventTypes;

    public function handle(SportmonksClient $api)
    {
        $fixtures = Fixture::where('season_id', Season::getLatestSeason())->where('api_id', '!=', '');
        if ($this->option('all')) {
            $fixtures->where('date_time', '<=', now());
        } elseif ($this->option('days')) {
            $fixtures->whereBetween('date_time', [now()->subDays((int) $this->option('days')), now()]);
        } else {
            $fixtures->whereBetween('date_time', [now()->subHours(4), now()->addMinutes(75)]);
        }
        $fixtures = $fixtures->orderBy('date_time')->get()->keyBy('api_id');

        if ($fixtures->isEmpty()) {
            $this->info('No matches to update.');

            return 0;
        }

        $this->clubs = Club::pluck('id', 'api_id')->all();
        $this->players = Player::where('api_id', '!=', '')->pluck('id', 'api_id')->all();
        $this->eventTypes = FixtureEventType::pluck('id', 'key')->all();

        $types = implode(',', array_merge(...array_values(SportmonksMatch::STATS)));
        $done = 0;
        foreach ($fixtures->keys()->chunk(20) as $ids) {
            $matches = $api->one('fixtures/multi/'.$ids->implode(','), [
                'include' => 'state;scores;participants;formations;events.type;lineups.detailedPosition;lineups.details',
                'filters' => 'lineupDetailTypes:'.$types,
            ]);
            foreach ($matches as $match) {
                $changed = DB::transaction(function () use ($fixtures, $match) {
                    return $this->saveMatch($fixtures[$match['id']], $match);
                });
                // The same as the old import: points only for the players whose numbers changed
                foreach ($changed as $stats) {
                    $this->callSilently('recalculate:points', ['fixture_stats' => $stats]);
                }
                $done++;
            }
            $this->info("$done of {$fixtures->count()} matches saved.");
        }

        return 0;
    }

    protected function saveMatch(Fixture $fixture, array $match)
    {
        $fixture->fill(SportmonksMatch::result($match, $fixture->home_club_id, $fixture->away_club_id))->save();

        if (! in_array($fixture->status, ['Playing', 'Played'])) {
            return [];
        }

        $changed = $this->saveStats($fixture, $match);
        $this->saveLineups($fixture, $match);
        $this->saveEvents($fixture, $match);

        return $changed;
    }

    protected function saveStats(Fixture $fixture, array $match)
    {
        $changed = [];
        $saved = FixtureStats::where('fixture_id', $fixture->id)->get()->keyBy('player_id');

        foreach ($match['lineups'] as $row) {
            $playerId = $this->players[$row['player_id']] ?? null;
            if (! $playerId) {
                continue; // left the league since
            }

            $given = array_column(array_map(function ($detail) {
                return ['type' => $detail['type_id'], 'value' => (int) ($detail['data']['value'] ?? 0)];
            }, $row['details'] ?? []), 'value', 'type');
            $new = [];
            foreach (SportmonksMatch::STATS as $column => $types) {
                $new[$column] = array_sum(array_intersect_key($given, array_flip($types)));
            }

            // Minutes, clean sheets and wins count when the match is over
            $minutes = $new['appearance'];
            $new['clean_sheet'] = $minutes >= 75 && ! $new['goal_conceded'] ? 1 : 0;
            $new['club_win'] = $minutes > 45 && $fixture->winner && $fixture->winner === ($this->clubs[$row['team_id']] ?? null) ? 1 : 0;
            if ($fixture->status !== 'Played') {
                unset($new['appearance'], $new['clean_sheet'], $new['club_win']);
            }

            $stats = $saved[$playerId] ?? new FixtureStats([
                'fixture_id' => $fixture->id,
                'fixture_api_id' => $fixture->api_id,
                'player_id' => $playerId,
                'player_api_id' => (string) $row['player_id'],
            ]);
            // What an admin corrected by hand stays
            $stats->fill(array_diff_key($new, array_flip($stats->is_updated ?: [])));
            if (! $stats->exists || $stats->isDirty()) {
                $stats->save();
                $changed[] = $stats;
            }
        }

        return $changed;
    }

    protected function saveLineups(Fixture $fixture, array $match)
    {
        $formations = array_column($match['formations'] ?? [], 'formation', 'participant_id');

        foreach (collect($match['lineups'])->groupBy('team_id') as $teamId => $rows) {
            if (! isset($this->clubs[$teamId])) {
                continue;
            }
            $lineup = FixtureLineup::updateOrCreate(
                ['lineup_type' => 'Actual', 'club_id' => $this->clubs[$teamId], 'fixture_id' => $fixture->id],
                ['formation_id' => $this->formation($formations[$teamId] ?? '')]
            );
            $saved = FixtureLineupPlayer::where('lineup_id', $lineup->id)->get()->keyBy('player_id');

            foreach ($rows as $row) {
                $playerId = $this->players[$row['player_id']] ?? null;
                $position = $row['type_id'] === 11 ? SportmonksMatch::position($row) : 'Substitute (SU)';
                if ($playerId && $position) {
                    $player = $saved[$playerId] ?? new FixtureLineupPlayer(['lineup_id' => $lineup->id, 'player_id' => $playerId]);
                    $player->lineup_position = $position;
                    $player->save();
                }
            }
        }
    }

    /**
     * The site knows five shapes: 4-2-3-1 becomes 4-5-1.
     */
    protected function formation($shape)
    {
        $lines = array_map('intval', explode('-', $shape));
        $short = count($lines) < 3 ? '' : $lines[0].'-'.array_sum(array_slice($lines, 1, -1)).'-'.end($lines);

        return self::FORMATIONS[$short] ?? 1;
    }

    protected function saveEvents(Fixture $fixture, array $match)
    {
        $teams = array_column($match['lineups'], 'team_id', 'player_id');
        $saved = FixtureEvent::with('details')->where('fixture_id', $fixture->id)->whereNotNull('api_event_id')->get()->keyBy('api_event_id');
        $kept = [];

        foreach ($match['events'] ?? [] as $row) {
            $type = self::EVENTS[$row['type']['developer_name'] ?? ''] ?? null;
            $player = $this->players[$row['player_id']] ?? null;
            $other = $this->players[$row['related_player_id']] ?? null;
            // Sportmonks gives an own goal to the club it counts for; here it belongs to the player's club
            $club = $this->clubs[$teams[$row['player_id']] ?? $row['participant_id']] ?? null;
            if (! $type || ! $player || ! $club || $row['rescinded'] || ($type === 'substitution' && ! $other)) {
                continue;
            }

            switch ($type) {
                case 'substitution': // Sportmonks names the player coming on first
                    $details = ['player_off_sub' => $other, 'player_on_sub' => $player];
                    [$player, $other] = [$other, $player];
                    break;
                case 'goal':
                    $details = array_filter(['scorer' => $player, 'assist' => $other]);
                    break;
                case 'own_goal':
                    $details = ['own_scorer' => $player];
                    break;
                default:
                    $details = [$type === 'yellow_card' ? 'player_off_yellow' : 'player_off_red' => $player];
            }

            $half = $row['minute'] > 45 ? 2 : 1;
            $event = $saved[$row['id']] ?? new FixtureEvent(['api_event_id' => (string) $row['id'], 'fixture_id' => $fixture->id]);
            $event->fill([
                'club_id' => $club,
                'player_id' => $player,
                'sub_player_id' => $type === 'substitution' ? $other : null,
                'event_type' => $this->eventTypes[$type],
                'half' => $half,
                'minute' => sprintf('%02d:00', $row['minute'] + (int) $row['extra_minute']),
                'event_time' => Carbon::parse($fixture->date_time)->addMinutes($row['minute'] + (int) $row['extra_minute'] + ($half === 2 ? 15 : 0)),
            ])->save();
            $kept[] = $event->id;

            $before = $event->details->pluck('field_value', 'field')->map(function ($value) {
                return (int) $value;
            })->all();
            if ($before != $details) {
                $event->details()->delete();
                foreach ($details as $field => $value) {
                    $event->details()->create(['field' => $field, 'field_value' => $value]);
                }
            }
        }

        // Taken back by the referee or corrected by Sportmonks. Events an admin added have no api id and stay
        FixtureEvent::whereIn('id', $saved->pluck('id'))->whereNotIn('id', $kept)->delete();
    }
}
