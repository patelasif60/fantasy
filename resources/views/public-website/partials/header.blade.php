<nav class="ft-webnav" aria-label="Main">
    <div class="container">
        @include('partials.theme.logo')
        <button type="button" class="ft-menu-button js-links-toggle" aria-label="Menu" aria-controls="ft-links" aria-expanded="false"><i class="tim-icons icon-bullet-list-67"></i></button>
        <div class="ft-links" id="ft-links">
            <a href="{{ route('frontend/rules') }}" class="{{ active('frontend/rules') }}">Game Rules</a>
            <a href="{{ route('frontend.gameguide') }}" class="{{ active('frontend.gameguide') }}">Game Guide</a>
            <a href="{{ route('frontend/about') }}" class="{{ active('frontend/about') }}">About</a>
            <a href="{{ route('frontend/contact') }}" class="{{ active('frontend/contact') }}">Contact</a>
            <a href="{{ route('frontend/terms') }}" class="{{ active('frontend/terms') }}">T&amp;Cs</a>
            <a href="{{ route('frontend/privacy') }}" class="{{ active('frontend/privacy') }}">Privacy Policy</a>
        </div>
        <div class="ft-cta">
            @auth
                <a href="{{ route('logout') }}" class="btn btn-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                @hasanyrole('superadmin|staff')
                    <a href="{{ route('admin.dashboard.index') }}" class="btn btn-success">Dashboard</a>
                @endhasanyrole
                @hasrole('user')
                    <a href="{{ route('manage.division.teams.index') }}" class="btn btn-success">My League</a>
                @endhasrole
            @else
                <a href="{{ route('login') }}" class="btn btn-link">Log in</a>
                <a href="{{ route('landing') }}" class="btn btn-success">Sign up</a>
            @endauth
        </div>
    </div>
</nav>
