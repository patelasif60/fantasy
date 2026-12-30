@php($menu = [
    ['admin.dashboard.index', [], 'Home', 'admin.dashboard.*'],
    ['admin.users.admin.index', [], 'Admins', 'admin.users.admin.*'],
    ['admin.users.consumers.index', [], 'Managers', 'admin.users.consumers.*'],
    ['admin.divisions.index', [], 'Leagues', 'admin.divisions.*'],
    ['admin.teams.index', [], 'Teams', 'admin.teams.*'],
    ['admin.players.index', [], 'Players', 'admin.players.*'],
    ['admin.clubs.index', [], 'Clubs', 'admin.clubs.*'],
    ['admin.fixtures.index', [], 'Fixtures', 'admin.fixtures.*'],
    ['admin.seasons.index', [], 'Seasons', ['admin.seasons.*', 'admin.gameweeks.*']],
    ['admin.packages.index', [], 'Packages', 'admin.packages.*'],
    ['admin.prizepacks.index', [], 'Prize packs', 'admin.prizepacks.*'],
    ['admin.options.crests.index', [], 'Badges', 'admin.options.*'],
    ['admin.pitches.index', [], 'Pitches', 'admin.pitches.*'],
    ['admin.gameguide.index', [], 'Game guide', 'admin.gameguide.*'],
    ['admin.message.edit', ['key' => 'league_info_message'], 'Message', 'admin.message.*'],
])
<header class="ab">
    <div class="wrap">
        @include('partials.theme.logo', ['url' => route('admin.dashboard.index'), 'label' => 'Admin'])
        <nav aria-label="Admin">
            @foreach ($menu as [$name, $with, $title, $on])
                <a href="{{ route($name, $with) }}" @if (request()->routeIs($on)) aria-current="page" @endif>{{ $title }}</a>
            @endforeach
        </nav>
        <div class="drop">
            <button type="button" class="me" aria-haspopup="true" aria-expanded="false">
                {{ auth()->user()->first_name }}
                @include('partials.theme.icon', ['name' => 'down'])
            </button>
            <div class="pop" hidden>
                <a href="{{ route('admin.users.profile') }}">My profile</a>
                <a href="{{ route('admin.users.password') }}">Change password</a>
                <a href="{{ route('frontend') }}">See the website</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" hidden>
                @csrf
            </form>
        </div>
    </div>
</header>
