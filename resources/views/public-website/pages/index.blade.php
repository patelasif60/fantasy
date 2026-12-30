@extends('public-website.layouts.default')

@php($shirts = \App\Support\Shirt::data())
@php($start = auth()->check() && ! auth()->user()->hasAnyRole(['superadmin', 'staff']) ? route('manage.division.create') : route('landing'))

@section('content')
<div class="hero">
    @include('public-website.partials.header')
    <main class="stage">
        <div class="say">
            <h1>Run your own club all season</h1>
            <p class="lead">Get your friends together, hold an auction, and build a squad nobody else can own. Start with the shirt.</p>
            <form class="make" action="{{ $start }}" method="GET" data-designer data-keep>
                <input type="hidden" name="shirt" value="{{ $club['shirt'] ?? 'claret-sleeves' }}">
                <label class="f"><span>Club name</span><input class="in form-control" name="name" maxlength="24" autocomplete="off" value="{{ $club['name'] ?? 'Sunday Strikers' }}"></label>
                <div class="f">
                    <span id="shirt-colour">Colours</span>
                    <div class="dots" role="group" aria-labelledby="shirt-colour">
                        @foreach ($shirts['colours'] as $key => $colour)
                            <button type="button" data-colour="{{ $key }}" style="--a:{{ $colour['p'] }};--b:{{ $colour['s'] }}" aria-label="{{ $colour['label'] }}" title="{{ $colour['label'] }}" aria-pressed="false"></button>
                        @endforeach
                    </div>
                </div>
                <div class="f">
                    <span id="shirt-pattern">Shirt</span>
                    <div class="pats" role="group" aria-labelledby="shirt-pattern">
                        @foreach ($shirts['patterns'] as $key => $pattern)
                            <button type="button" data-pattern="{{ $key }}" aria-label="{{ $pattern }}" title="{{ $pattern }}" aria-pressed="false"></button>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Start a league with this club</button>
            </form>
        </div>
        <div class="room" data-room="home" aria-hidden="true"></div>
    </main>
</div>

<section class="band" id="auction">
    <div class="wrap two">
        <div class="txt">
            <h2>Buy your squad at a live auction</h2>
            <p class="lead">Everyone starts with £200m and needs 15 players. Each player goes to the highest bidder, so once you win a striker, no one else in your league can have him.</p>
            <p class="lead">Do it around a table or online. Leagues take 5 to 16 managers; 8 to 12 works best.</p>
            <a class="btn btn-primary" href="{{ route('frontend/rules') }}">How the game works</a>
        </div>
        <div class="lot" aria-hidden="true">
            <div class="pic" data-club-kit="AV" data-name="Castell" data-num="9"></div>
            <div class="inf">
                <div>
                    <h3>Marcus Castell</h3>
                    <span class="soft">Striker, Aston Villa</span>
                </div>
                <div class="big num" id="lotbid"></div>
                <ul class="bids" id="lotbids"></ul>
            </div>
        </div>
    </div>
</section>

<section class="band race">
    <div class="wrap">
        <div class="txt">
            <h2>Then race your friends to the title</h2>
            <p class="lead">Every squad is different, so one good weekend can move you three places.</p>
        </div>
        <div id="race"></div>
        <p class="small">Sample league after 20 weeks. Point at a shirt to follow that team.</p>
    </div>
</section>

<section class="band">
    <div class="wrap">
        <h2>What happens when</h2>
        <ol class="season">
            <li><span>Before the first match</span><h3>Auction night</h3><p>Fix a date, bring everyone together and bid.</p></li>
            <li><span>Every week</span><h3>Pick your eleven</h3><p>Choose a formation and who sits on the bench.</p></li>
            <li><span>Every month</span><h3>Sealed bids</h3><p>Bid in secret for free agents, from a £50m season budget.</p></li>
            <li><span>Any time</span><h3>Swap deals</h3><p>Agree a trade with another manager.</p></li>
            <li><span>Alongside the league</span><h3>Cups</h3><p>Play head-to-head, European nights and your own custom cups.</p></li>
        </ol>
    </div>
</section>

<section class="band since">
    <div class="wrap two">
        <img src="{{ asset('/frontend/img/other/FL_About_Early-Days_Radio.png') }}" alt="A 1990s radio, from the early days of Fantasy League">
        <div class="txt">
            <h2>The original, since 1991</h2>
            <p class="lead">Fantasy League created the UK's first fantasy football game a year before the Premier League began. The auction game is still the one we run.</p>
            <a class="btn btn-outline-white" href="{{ route('frontend/about') }}">Read our story</a>
        </div>
    </div>
</section>

<section class="rail">
    <div class="wrap hd">
        <h2>There is a peg for everyone</h2>
        <a class="btn btn-primary" href="{{ $start }}">Create a league</a>
    </div>
    <div class="rack" id="line" aria-hidden="true"></div>
</section>
@endsection

@push('page-scripts')
    <script src="{{ asset('theme/js/home.js') }}"></script>
@endpush
