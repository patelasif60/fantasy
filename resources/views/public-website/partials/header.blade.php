<header class="bar">
    @include('partials.theme.logo')
    <nav aria-label="Main">
        @if (request()->routeIs('frontend'))
            <a href="#auction">How it works</a>
        @else
            <a href="{{ route('frontend') }}">Home</a>
        @endif
        @foreach (['frontend/rules' => 'Game rules', 'frontend.gameguide' => 'Game guide', 'frontend/about' => 'About', 'frontend/contact' => 'Contact'] as $name => $label)
            <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    @auth
        <a href="{{ route('logout') }}" class="btn btn-outline-white" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        @hasanyrole('superadmin|staff')
            <a href="{{ route('admin.dashboard.index') }}" class="btn btn-primary">Dashboard</a>
        @endhasanyrole
        @hasrole('user')
            <a href="{{ route('manage.division.teams.index') }}" class="btn btn-primary">My league</a>
        @endhasrole
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-white">Log in</a>
        <a href="{{ route('landing') }}" class="btn btn-primary">Sign up</a>
    @endauth
</header>
