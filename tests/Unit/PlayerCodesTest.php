<?php

namespace Tests\Unit;

use App\Enums\PlayerContractPositionEnum as Position;
use App\Support\PlayerCodes;
use PHPUnit\Framework\TestCase;

class PlayerCodesTest extends TestCase
{
    public function test_each_position_starts_at_its_own_number()
    {
        $this->assertSame('101', PlayerCodes::next(Position::GOALKEEPER, []));
        $this->assertSame('201', PlayerCodes::next(Position::FULLBACK, []));
        $this->assertSame('301', PlayerCodes::next(Position::CENTREBACK, []));
        $this->assertSame('401', PlayerCodes::next(Position::MIDFIELDER, []));
        $this->assertSame('601', PlayerCodes::next(Position::STRIKER, []));
    }

    public function test_a_code_in_use_is_skipped()
    {
        $this->assertSame('103', PlayerCodes::next(Position::GOALKEEPER, ['101' => '101', '102' => '102', '104' => '104']));
        // both kinds of midfielder share one range
        $this->assertSame('402', PlayerCodes::next(Position::DEFENSIVE_MIDFIELDER, ['401' => '401']));
    }

    public function test_a_full_position_goes_on_with_the_spare_codes()
    {
        $taken = array_fill_keys(range(301, 399), true);

        $this->assertSame('901', PlayerCodes::next(Position::CENTREBACK, $taken));
        $this->assertSame('902', PlayerCodes::next(Position::CENTREBACK, $taken + ['901' => true]));
        $this->assertSame('1000', PlayerCodes::next(Position::CENTREBACK, $taken + array_fill_keys(range(901, 999), true)));
    }
}
