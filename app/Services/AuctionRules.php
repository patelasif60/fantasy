<?php

namespace App\Services;

use App\Enums\AuctionTypesEnum;
use Illuminate\Support\Facades\Gate;

/**
 * The rules of the live auctions, for the website and the mobile app.
 * Each method gives the reason why something is not allowed, or null when it is.
 */
class AuctionRules
{
    protected $auction;

    protected $formations;

    public function __construct(AuctionService $auction, ValidateFormationService $formations)
    {
        $this->auction = $auction;
        $this->formations = $formations;
    }

    /**
     * Players and bids can only change while the auction of the league is running.
     */
    public function closedError($division)
    {
        if ($division->getOptionValue('auction_types') !== AuctionTypesEnum::OFFLINE_AUCTION) {
            return __('auction.other_type');
        }
        if ($division->isPostAuctionState()) {
            return __('auction.closed');
        }

        return $division->isInAuctionState() ? null : __('auction.not_started');
    }

    /**
     * A league can leave entering players and bids to its chairmen.
     */
    public function entryError($division)
    {
        return Gate::allows('enterOfflineBids', $division) ? null : __('auction.chairman_enters');
    }

    public function purchaseError($division, $team, array $data)
    {
        $error = $this->closedError($division) ?? $this->amountError($data['amount'], $team->team_budget, $this->step($division));
        if ($error) {
            return $error;
        }

        if ($this->auction->checkAuctionPlayerInAnotherTeam($division, $data['player_id']) > 0) {
            return __('auction.player_taken');
        }

        return $this->roomError(
            $division,
            $this->auction->getplayerPosition($division, $data['club_id'], $data['player_id']),
            $team->teamPlayers->count(),
            $this->auction->getTeamClubPlayers($team->id, $data['club_id']),
            $this->auction->getTeamPlayerPostions($team)
        );
    }

    public function changeError($division, $team, array $data)
    {
        if ($error = $this->closedError($division)) {
            return $error;
        }

        // The old bid is read here: the one in the request could be any amount
        $bid = $this->auction->getAuctionBid($team, $data['player_id']);

        return $bid
            ? $this->amountError($data['amount'], $team->team_budget + $bid->transfer_value, $this->step($division))
            : __('auction.not_in_team');
    }

    /**
     * Whether a player in this position fits in the team. The counts are of the players it has already.
     */
    public function roomError($division, $position, $players, $fromClub, $positions)
    {
        $squadSize = $division->getOptionValue('default_squad_size');
        if ($players >= $squadSize) {
            return __('auction.squad_full', ['size' => $squadSize]);
        }

        if (! $position) {
            return __('auction.player_unknown');
        }

        $clubLimit = $division->getOptionValue('default_max_player_each_club');
        if ($fromClub >= $clubLimit) {
            return __('auction.club_full', ['limit' => $clubLimit]);
        }

        if (! in_array($position, $this->formations->getEnabledPositions($division, $positions))) {
            return __('auction.position_full', ['position' => strtolower(trim(preg_replace('/\(.*\)/', '', $position)))]);
        }

        return null;
    }

    public function amountError($amount, $budget, $step = 0)
    {
        if ($amount < 0) {
            return __('auction.negative');
        }
        if (! check_number_is_divisible($step, $amount)) {
            return __('auction.step', ['step' => (float) $step]);
        }

        return $amount > $budget ? __('auction.budget', ['budget' => (float) $budget]) : null;
    }

    protected function step($division)
    {
        return $division->getOptionValue('pre_season_auction_bid_increment');
    }
}
