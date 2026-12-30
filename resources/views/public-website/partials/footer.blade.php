<footer class="foot">
    <div class="wrap">
        <div>
            @include('partials.theme.logo')
            <p>The original auction-based fantasy football game.</p>
            <p class="follow">
                <a href="{{ config('fantasy.social.instagram_url') }}" target="_blank" rel="noopener"><span class="fl fl-instagram" aria-hidden="true"></span>Instagram</a>
                <a href="{{ config('fantasy.social.twitter_url') }}" target="_blank" rel="noopener"><span class="fl fl-twitter" aria-hidden="true"></span>Twitter</a>
                <a href="{{ config('fantasy.social.facebook_url') }}" target="_blank" rel="noopener"><span class="fl fl-facebook" aria-hidden="true"></span>Facebook</a>
            </p>
        </div>
        <div>
            <h3>Play</h3>
            <ul>
                <li><a href="{{ route('landing') }}">Create a league</a></li>
                @guest
                    <li><a href="{{ route('login') }}">Log in</a></li>
                @endguest
                <li><a href="{{ route('manage.division.join.new.league') }}">Join with a code</a></li>
            </ul>
        </div>
        <div>
            <h3>Learn</h3>
            <ul>
                <li><a href="{{ route('frontend/rules') }}">Game rules</a></li>
                <li><a href="{{ route('frontend.gameguide') }}">Game guide</a></li>
                <li><a href="{{ route('frontend/about') }}">About</a></li>
            </ul>
        </div>
        <div>
            <h3>Help</h3>
            <ul>
                <li><a href="{{ route('frontend/contact') }}">Contact</a></li>
                <li><a href="{{ route('frontend/terms') }}">Terms</a></li>
                <li><a href="{{ route('frontend/privacy') }}">Privacy</a></li>
            </ul>
        </div>
        <p class="rights">Copyright {{ date('Y') }} Fantasy League Limited. Fantasy League is a registered trademark of Fantasy League Limited.</p>
    </div>
</footer>
@include('partials.google_analytics')
@include('partials.facebook_pixel')
@include('partials.twitter_pixel')
