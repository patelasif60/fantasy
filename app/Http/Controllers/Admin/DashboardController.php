<?php

namespace App\Http\Controllers\Admin;

use App\Models\Club;
use App\Models\Consumer;
use App\Models\Division;
use App\Models\Fixture;
use App\Models\Package;
use App\Models\Player;
use App\Models\PredefinedCrest;
use App\Models\PrizePack;
use App\Models\Season;
use App\Models\Team;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $counts = [
            [Consumer::count(), 'managers', route('admin.users.consumers.index')],
            [Division::count(), 'leagues', route('admin.divisions.index')],
            [Team::count(), 'teams', route('admin.teams.index')],
            [Player::count(), 'players', route('admin.players.index')],
            [Club::count(), 'clubs', route('admin.clubs.index')],
            [Fixture::count(), 'fixtures', route('admin.fixtures.index')],
            [Season::count(), 'seasons', route('admin.seasons.index')],
            [Package::count(), 'packages', route('admin.packages.index')],
            [PrizePack::count(), 'prize packs', route('admin.prizepacks.index')],
            [PredefinedCrest::count(), 'badges', route('admin.options.crests.index')],
        ];

        $jobs = [
            ['Add a fixture', route('admin.fixtures.create')],
            ['Add a player', route('admin.players.create')],
            ['Set up a season', route('admin.seasons.index')],
            ['Correct a team’s points', route('admin.teams.index')],
            ['Write a message to every league', route('admin.message.edit', ['key' => 'league_info_message'])],
        ];

        return view('admin.dashboard.index', compact('counts', 'jobs'));
    }
}
