<?php

namespace App\Support;

use Carbon\Carbon;
use App\Models\Fixture;
use App\Enums\YesNoEnum;
use App\Services\DivisionService;
use Illuminate\Support\Facades\Auth;
use App\Enums\EuropeanPhasesNameEnum;
use App\Services\ProcupFixtureService;
use App\Services\CustomCupFixtureService;

/**
 * The links of the manager pages: the main menu (top bar and phone bar) and the pages of one section.
 */
class ManagerMenu
{
    public function items($division = null, $section = null)
    {
        $user = Auth::user();
        $team = null;
        $teamLink = 'javascript:void(0)';

        if ($division) {
            $teamLink = route('manage.teams.index', ['division' => $division]);
            $ownTeams = $user->consumer->ownTeam($division);

            if ($ownTeams && $division->auction_closing_date && Carbon::parse($division->auction_closing_date)->lessThan(Carbon::now())) {
                $team = $ownTeams > 1
                    ? $user->consumer->ownFirstApprovedTeamDetails($division)
                    : $user->consumer->ownTeamDetails($division);

                if ($team) {
                    $teamLink = route('manage.team.lineup', ['division' => $division, 'team' => $team]);
                }
            }
        }

        // a manager whose team is not approved yet can see the menu, but not use it
        $disabled = $division && ! $user->can('ownLeagues', $division) && $team && ! $team->is_approved;

        $items = [
            $this->item('team', 'My team', 'shirt', $teamLink, $section, $disabled),
            $this->item(
                'league',
                'League',
                'table',
                $division ? route('manage.division.info', ['division' => $division]) : route('manage.division.index'),
                $section,
                $disabled
            ),
        ];

        if ($division && ! $division->isPostAuctionState()) {
            $items[] = $this->item('auction', 'Auction', 'gavel', route('manage.auction.index', ['division' => $division]), $section, $disabled);
        } elseif ($division && config('fantasy.transfer_feature_live') == 'true') {
            $items[] = $this->item('transfers', 'Transfers', 'swap', route('manage.transfer.index', ['division' => $division]), $section, $disabled);
        } elseif ($division) {
            $items[] = ['modal' => '#transferModal'] + $this->item('transfers', 'Transfers', 'swap', 'javascript:void(0)', $section, false);
        }

        $items[] = $this->item(
            'matches',
            'Matches',
            'ball',
            $division ? route('manage.matches.index', ['division' => $division]) : '#',
            $section,
            $disabled
        );
        $items[] = ['counter' => true] + $this->item('chat', 'Chat', 'chat', route('manage.feed.index', ['division' => $division]), $section, $disabled);

        return $items;
    }

    /**
     * The pages of one section, shown under the main menu. Each link has the same rule as the page it opens.
     */
    public function pages($division, $section, $team = null)
    {
        $user = Auth::user();

        if (! $division || ! $user || ! $user->consumer) {
            return [];
        }

        $to = function ($route, $extra = []) use ($division) {
            return route($route, ['division' => $division] + $extra);
        };
        $pages = [];

        if ($section === 'team') {
            if ($team && $division->auction_closing_date && Carbon::parse($division->auction_closing_date)->lessThan(Carbon::now())) {
                $pages[] = ['Line-up', $to('manage.team.lineup', ['team' => $team]), 'manage.team.lineup'];
                $pages[] = ['Player points', $to('manage.team.lineup.more', ['team' => $team, 'competition' => 'pl']), 'manage.team.lineup.more'];
            }
            $pages[] = ['All teams', $to('manage.teams.index'), ['manage.teams.index', 'manage.teams.view.lineup']];
            if ($team && $user->can('update', $team)) {
                $pages[] = ['Team settings', $to('manage.teams.settings', ['team' => $team]), ['manage.teams.settings', 'manage.teams.settings.edit']];
            }
        }

        if ($section === 'league') {
            $open = $user->can('accessTab', $division);
            $pages[] = ['Table', $to('manage.division.info'), 'manage.division.info'];
            $pages[] = ['Rankings', $to('manage.division.standings'), 'manage.division.standings'];
            if ($open) {
                if ($user->can('allowHeadToHead', $division)) {
                    $pages[] = ['Head to head', $to('manage.division.info.head.to.head'), 'manage.division.info.head.to.head'];
                }
                if ($user->can('allowFaCup', $division)) {
                    $pages[] = ['FA Cup', $to('manage.division.info.fa.cup'), 'manage.division.info.fa.cup'];
                }
                if ($user->can('allowProCup', $division) && app(ProcupFixtureService::class)->getPhases($division, $user->consumer)->count()) {
                    $pages[] = ['Pro Cup', $to('manage.league.procupfixture'), 'manage.league.procupfixture'];
                }
                if ($user->can('allowChampionLeague', $division) && $this->plays($division, EuropeanPhasesNameEnum::CHAMPIONS_LEAGUE)) {
                    $pages[] = ['Champions League', $to('manage.league.champion.phases'), 'manage.league.champion.phases'];
                }
                if ($user->can('allowEuropaLeague', $division) && $this->plays($division, EuropeanPhasesNameEnum::EUROPA_LEAGUE)) {
                    $pages[] = ['Europa League', $to('manage.league.europa.phases'), 'manage.league.europa.phases'];
                }
                if ($user->can('allowCustomCup', $division)) {
                    foreach (app(CustomCupFixtureService::class)->getCustomCups($division, $user->consumer) ?: [] as $cup) {
                        $shown = request()->route('customCup');
                        $pages[] = [$cup->name, $to('manage.league.customcupfixture', ['customCup' => $cup]), is_object($shown) && $shown->id === $cup->id ? 'manage.league.customcupfixture' : null];
                    }
                }
            }
            $pages[] = ['Scoring', $to('manage.division.rules.scoring'), ['manage.division.rules.*', 'managers.division.rules.*']];
            $pages[] = ['Hall of fame', $to('manage.division.halloffame'), 'manage.division.halloffame'];
            $pages[] = ['Linked leagues', $to('manage.linked.league.list'), 'manage.linked.league.*'];
        }

        if ($section === 'auction') {
            $pages[] = ['Auction', $to('manage.auction.index'), ['manage.auction.*', 'manage.live.*']];
            if ($user->can('accessAuctionSettings', $division)) {
                $pages[] = ['Auction settings', $to('manage.division.auction.settings'), 'manage.division.auction.settings'];
            }
            $pages[] = ['Auction pack', $to('manage.division.auction.pdfdownloads'), 'manage.division.auction.pdfdownloads'];
            $pages[] = ['Player list', $to('manage.more.players.index'), 'manage.more.players.index'];
        }

        if ($section === 'transfers' && $division->isPostAuctionState()) {
            $own = $user->consumer->ownTeam($division);
            $mine = $own ? $user->consumer->ownTeamDetails($division) : null;
            $pages[] = ['Free agents', $to('manage.transfer.free_agents'), 'manage.transfer.free_agents'];
            $pages[] = ['All transfer tools', $to('manage.transfer.index'), 'manage.transfer.index'];
            if ($user->can('isTransferEnabled', $division)) {
                if ($user->can('ownLeagues', $division)) {
                    $pages[] = ['Transfer players', $to('manage.transfer.teams'), ['manage.transfer.teams', 'manage.transfer.transfer_players']];
                } elseif ($mine && $user->can('ownTeam', $division)) {
                    $pages[] = ['Transfer players', $to('manage.transfer.transfer_players', ['team' => $mine]), 'manage.transfer.transfer_players'];
                }
            }
            if (config('fantasy.swap_feature_live') == 'true' && $user->can('ownLeagues', $division) && $this->swapsAreOpen($division)) {
                $pages[] = ['Swap deals', $to('manage.transfer.swap'), 'manage.transfer.swap'];
            }
            $bids = $mine ?: $division->divisionTeams()->approve()->first();
            if ($own > 1) {
                $pages[] = ['Sealed bids', $to('manage.transfer.sealed.bid.index'), 'manage.transfer.sealed.*'];
            } elseif ($bids) {
                $pages[] = ['Sealed bids', $to('manage.transfer.sealed.bid.bids', ['team' => $bids]), 'manage.transfer.sealed.*'];
            }
            $pages[] = ['Who owns who', $to('manage.transfer.who_owns_who'), 'manage.transfer.who_owns_who'];
            $pages[] = ['Budgets', $to('manage.teams.budget'), 'manage.teams.budget'];
            $pages[] = ['History', $to('manage.division.transfer.history'), 'manage.division.transfer.history'];
        }

        if ($section === 'matches') {
            $pages[] = ['Matches', $to('manage.matches.index'), ['manage.matches.*', 'manage.gameWeek.*', 'manage.pltable.*']];
            $pages[] = ['Player list', $to('manage.more.players.index'), 'manage.more.players.index'];
            $pages[] = ['More stats', $to('manage.stat.index'), 'manage.stat.index'];
        }

        return array_map(function ($page) {
            return ['label' => $page[0], 'url' => $page[1], 'active' => $page[2] && active($page[2])];
        }, $pages);
    }

    protected function plays($division, $competition)
    {
        return app(DivisionService::class)->isCompetition($division, Auth::user()->consumer, $competition);
    }

    protected function swapsAreOpen($division)
    {
        return $division->getOptionValue('allow_weekend_changes') == YesNoEnum::YES || ! Fixture::checkFixtureForSwap();
    }

    protected function item($key, $label, $icon, $url, $section, $disabled)
    {
        return [
            'key' => $key,
            'label' => $label,
            'icon' => $icon,
            'url' => $url,
            'active' => $key === $section,
            'disabled' => (bool) $disabled,
            'modal' => null,
            'counter' => false,
        ];
    }
}
