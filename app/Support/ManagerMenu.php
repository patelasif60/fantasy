<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * The main links of the manager pages. The side menu and the phone menu both use this list.
 */
class ManagerMenu
{
    public function items($division = null)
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
            $this->item('Team', 'fas fa-tshirt', $teamLink, ['manage.teams.*', 'manage.team.lineup'], $disabled),
            $this->item(
                'League',
                'fas fa-trophy',
                $division ? route('manage.division.info', ['division' => $division]) : route('manage.division.index'),
                ['manage.division.*'],
                $disabled
            ),
        ];

        if ($division && ! $division->isPostAuctionState()) {
            $items[] = $this->item('Auction', 'fas fa-gavel', route('manage.auction.index', ['division' => $division]), ['manage.auction.*'], $disabled);
        } elseif ($division && config('fantasy.transfer_feature_live') == 'true') {
            $items[] = $this->item('Transfers', 'fas fa-exchange-alt', route('manage.transfer.index', ['division' => $division]), ['manage.transfer.*'], $disabled);
        } elseif ($division) {
            $items[] = ['modal' => '#transferModal'] + $this->item('Transfers', 'fas fa-exchange-alt', 'javascript:void(0)', [], false);
        }

        $items[] = $this->item(
            'Stats',
            'fas fa-chart-bar',
            $division ? route('manage.matches.index', ['division' => $division]) : '#',
            ['manage.matches.*', 'manage.stat.*', 'manage.more.players.*'],
            $disabled
        );
        $items[] = ['counter' => true] + $this->item('Feed', 'fas fa-comments', route('manage.feed.index', ['division' => $division]), ['manage.feed.*'], $disabled);

        return $items;
    }

    protected function item($label, $icon, $url, array $routes, $disabled)
    {
        return [
            'label' => $label,
            'icon' => $icon,
            'url' => $url,
            'active' => (bool) active($routes),
            'disabled' => (bool) $disabled,
            'modal' => null,
            'counter' => false,
        ];
    }
}
