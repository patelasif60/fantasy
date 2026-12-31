<?php

namespace Tests\Unit;

use App\Enums\AuctionTypesEnum;
use App\Enums\YesNoEnum;
use App\Models\Consumer;
use App\Models\Division;
use App\Models\Package;
use App\Models\Team;
use App\Models\Transfer;
use App\Models\User;
use App\Policies\DivisionPolicy;
use App\Services\AuctionRules;
use App\Services\AuctionService;
use App\Services\ValidateFormationService;
use Mockery;
use Tests\TestCase;

class AuctionRulesTest extends TestCase
{
    const GOALKEEPER = 'Goalkeeper (GK)';

    /**
     * The rules for a league with a bid step of 1m, squads of 3 players and 2 players from one club.
     */
    protected function rules(array $facts = [])
    {
        $facts += ['taken' => 0, 'position' => self::GOALKEEPER, 'fromClub' => 0, 'open' => [self::GOALKEEPER], 'oldBid' => null];

        $auction = Mockery::mock(AuctionService::class);
        $auction->shouldReceive('checkAuctionPlayerInAnotherTeam')->andReturn($facts['taken']);
        $auction->shouldReceive('getplayerPosition')->andReturn($facts['position']);
        $auction->shouldReceive('getTeamClubPlayers')->andReturn($facts['fromClub']);
        $auction->shouldReceive('getTeamPlayerPostions')->andReturn([]);
        $auction->shouldReceive('getAuctionBid')->andReturn($facts['oldBid']);

        $formations = Mockery::mock(ValidateFormationService::class);
        $formations->shouldReceive('getEnabledPositions')->andReturn($facts['open']);

        return new AuctionRules($auction, $formations);
    }

    protected function league($started = '-1 hour', $closed = null, $type = AuctionTypesEnum::OFFLINE_AUCTION)
    {
        $league = Mockery::mock(Division::class)->makePartial();
        $league->shouldReceive('getOptionValue')->andReturnUsing(function ($name) use ($type) {
            return [
                'auction_types' => $type,
                'pre_season_auction_bid_increment' => '1.00',
                'default_squad_size' => 3,
                'default_max_player_each_club' => 2,
            ][$name];
        });
        $league->auction_date = now()->modify($started);
        $league->auction_closing_date = $closed ? now()->modify($closed) : null;

        return $league;
    }

    protected function team($players = 0, $budget = 50)
    {
        $team = new Team;
        $team->id = 1;
        $team->team_budget = $budget;
        $team->setRelation('teamPlayers', collect(array_fill(0, $players, 'player')));

        return $team;
    }

    protected function bid($amount)
    {
        return ['player_id' => 1, 'club_id' => 1, 'amount' => $amount];
    }

    public function test_a_good_bid_is_allowed()
    {
        foreach ([0, 5, '50'] as $amount) {
            $this->assertNull($this->rules()->purchaseError($this->league(), $this->team(), $this->bid($amount)));
        }
    }

    public function test_the_amount_must_fit_the_step_and_the_budget()
    {
        $error = function ($amount) {
            return $this->rules()->purchaseError($this->league(), $this->team(), $this->bid($amount));
        };

        $this->assertSame('A bid cannot be less than £0m.', $error(-5));
        $this->assertSame('Bids must be a multiple of £1m.', $error(0.5));
        $this->assertSame('This bid is over the budget. The most this team can bid is £50m.', $error(51));
    }

    public function test_the_team_must_have_room_for_the_player()
    {
        $error = function (array $facts, $players = 0) {
            return $this->rules($facts)->purchaseError($this->league(), $this->team($players), $this->bid(1));
        };

        $this->assertSame('The squad is full: a team has 3 players.', $error([], 3));
        $this->assertSame('This player is already in a team of this league.', $error(['taken' => 1]));
        $this->assertSame('This player was not found at that club.', $error(['position' => '']));
        $this->assertSame('The team already has 2 players from this club, which is the most allowed.', $error(['fromClub' => 2]));
        $this->assertSame('The team cannot add another goalkeeper. The places left are needed for other positions.', $error(['open' => ['Striker (ST)']]));
    }

    public function test_nothing_changes_unless_the_auction_is_running()
    {
        $leagues = [
            'The auction has not started yet.' => $this->league('+1 hour'),
            'The auction is closed. Players and bids can no longer be changed.' => $this->league('-2 hours', '-1 hour'),
            'This league does not use the live offline auction.' => $this->league('-1 hour', null, AuctionTypesEnum::ONLINE_SEALED_BIDS_AUCTION),
        ];

        foreach ($leagues as $message => $league) {
            $this->assertSame($message, $this->rules()->closedError($league));
            $this->assertSame($message, $this->rules()->purchaseError($league, $this->team(), $this->bid(1)));
            $this->assertSame($message, $this->rules()->changeError($league, $this->team(), $this->bid(1)));
        }
    }

    public function test_a_changed_bid_uses_the_old_bid_that_was_saved()
    {
        $rules = $this->rules(['oldBid' => new Transfer(['transfer_value' => 10])]);
        $error = function ($amount) use ($rules) {
            // the request claims an old bid of 1000m
            return $rules->changeError($this->league(), $this->team(3), ['old_amount' => 1000] + $this->bid($amount));
        };

        $this->assertNull($error(60));
        $this->assertSame('This bid is over the budget. The most this team can bid is £60m.', $error(61));
        $this->assertSame('A bid cannot be less than £0m.', $error(-1));
        $this->assertSame('This player is not in the team.', $this->rules()->changeError($this->league(), $this->team(), $this->bid(1)));
    }

    public function test_managers_enter_bids_only_if_the_league_allows_it()
    {
        $chairman = (new User)->setRelation('consumer', (new Consumer)->forceFill(['id' => 1]));
        $manager = (new User)->setRelation('consumer', (new Consumer)->forceFill(['id' => 2]));

        foreach ([YesNoEnum::YES => true, YesNoEnum::NO => false, '' => false] as $switch => $allowed) {
            $league = (new Division)->forceFill(['chairman_id' => 1, 'allow_managers_to_enter_own_bids' => $switch ?: null])
                ->setRelation('coChairmen', collect())
                ->setRelation('package', new Package);

            $this->assertTrue(app(DivisionPolicy::class)->enterOfflineBids($chairman, $league));
            $this->assertSame($allowed, app(DivisionPolicy::class)->enterOfflineBids($manager, $league));
        }
    }
}
