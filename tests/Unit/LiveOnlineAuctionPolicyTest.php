<?php

namespace Tests\Unit;

use App\Enums\AuctionTypesEnum;
use App\Models\Consumer;
use App\Models\Division;
use App\Models\User;
use App\Policies\DivisionPolicy;
use Mockery;
use Tests\TestCase;

class LiveOnlineAuctionPolicyTest extends TestCase
{
    const CHAIRMAN = 1;
    const MANAGER = 2;
    const OUTSIDER = 3;

    protected function policy()
    {
        $policy = Mockery::mock(DivisionPolicy::class)->makePartial();
        $policy->shouldReceive('ownLeagues')->andReturnUsing(function ($user) {
            return $user->consumer->id === self::CHAIRMAN;
        });
        $policy->shouldReceive('ownTeam')->andReturnUsing(function ($user) {
            return $user->consumer->id === self::OUTSIDER ? 0 : 1;
        });

        return $policy;
    }

    protected function user($id)
    {
        return (new User)->setRelation('consumer', (new Consumer)->forceFill(['id' => $id]));
    }

    protected function league(array $change = [])
    {
        return (new Division)->forceFill($change + [
            'auction_types' => AuctionTypesEnum::LIVE_ONLINE_AUCTION,
            'auction_date' => now()->subHour(),
            'auction_closing_date' => null,
            'auctioneer_id' => null,
        ]);
    }

    public function test_only_the_chairman_and_the_auctioneer_run_the_auction()
    {
        $this->assertTrue($this->policy()->runLiveOnlineAuction($this->user(self::CHAIRMAN), $this->league()));
        $this->assertFalse($this->policy()->runLiveOnlineAuction($this->user(self::MANAGER), $this->league()));
        $this->assertFalse($this->policy()->runLiveOnlineAuction($this->user(self::OUTSIDER), $this->league()));
        $this->assertTrue($this->policy()->runLiveOnlineAuction($this->user(self::MANAGER), $this->league(['auctioneer_id' => self::MANAGER])));
    }

    public function test_nobody_runs_an_auction_that_is_not_open()
    {
        foreach ([
            ['auction_closing_date' => now()->subMinute()],
            ['auction_date' => now()->addHour()],
            ['auction_types' => AuctionTypesEnum::OFFLINE_AUCTION],
        ] as $change) {
            $this->assertFalse($this->policy()->runLiveOnlineAuction($this->user(self::CHAIRMAN), $this->league($change)));
        }
    }

    public function test_only_people_of_the_league_follow_the_auction()
    {
        $this->assertTrue($this->policy()->followLiveOnlineAuction($this->user(self::CHAIRMAN), $this->league()));
        $this->assertTrue($this->policy()->followLiveOnlineAuction($this->user(self::MANAGER), $this->league()));
        $this->assertFalse($this->policy()->followLiveOnlineAuction($this->user(self::OUTSIDER), $this->league()));
    }
}
