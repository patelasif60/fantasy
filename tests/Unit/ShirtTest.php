<?php

namespace Tests\Unit;

use App\Http\Requests\Team\CreateRequest;
use App\Http\Requests\Team\UpdateOwnRequest;
use App\Models\Team;
use App\Support\Shirt;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ShirtTest extends TestCase
{
    public function testEveryShirtHasAPicture()
    {
        foreach (Shirt::all() as $shirt) {
            $this->assertFileExists(public_path('theme/shirts/'.$shirt.'.svg'));
        }

        foreach (array_keys(Shirt::data()['clubs']) as $club) {
            $this->assertFileExists(public_path('theme/shirts/clubs/'.$club.'.svg'));
        }

        $this->assertStringEndsWith('/theme/shirts/clubs/other.svg', Shirt::clubUrl('NO SUCH CLUB'));
    }

    public function testATeamWithoutAShirtGetsItsOwnOne()
    {
        $shirts = array_map([Shirt::class, 'defaultFor'], range(1, count(Shirt::all())));

        $this->assertCount(count($shirts), array_unique($shirts));
        $this->assertEmpty(array_diff($shirts, Shirt::all()));
        $this->assertTrue(Shirt::isValid(Shirt::defaultFor(null)));
    }

    public function testATeamWearsTheShirtItChose()
    {
        $chosen = Shirt::all()[5];

        $this->assertSame($chosen, (new Team(['shirt' => $chosen]))->shirtName());
        $this->assertTrue(Shirt::isValid((new Team(['shirt' => 'gone-pattern']))->shirtName()));
    }

    public function testOnlyRealShirtsCanBeSaved()
    {
        foreach ([CreateRequest::class, UpdateOwnRequest::class] as $request) {
            $rules = ['shirt' => (new $request())->rules()['shirt']];

            $this->assertTrue(Validator::make(['shirt' => Shirt::all()[0]], $rules)->passes());
            $this->assertTrue(Validator::make(['shirt' => null], $rules)->passes());
            $this->assertFalse(Validator::make(['shirt' => '../../secret'], $rules)->passes());
        }
    }
}
