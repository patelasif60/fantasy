@extends('public-website.layouts.default')

@section('page-title', 'About')
@section('page-lead', 'The first fantasy football game in the UK, and still the one with an auction.')
@section('page-art', 'own')

@section('content')
<section class="ab1">
    <div class="wrap two">
        <div class="flow">
            <h2>Early days</h2>
            <p class="lead">Fantasy League created the UK’s first fantasy football game in 1991, a year before the launch of the Premier League.</p>
            <p>Based around an auction format, a group of friends forms a league and bids against each other to create their own unique squads.</p>
            <p>It quickly picked up a cult following, inspiring the Fantasy League show on Radio5, before attracting the attention of The Daily Telegraph. We replaced the auction with a player price-list so the game could work for a mass audience. It was a huge success with over 350,000 entrants, spurring all the other newspaper games and establishing the price-list format as the standard way to play fantasy football.</p>
        </div>
        <div class="ph">
            <img src="{{ asset('/frontend/img/other/FL_About_Early-Days_Radio.png') }}" alt="">
        </div>
    </div>
</section>
<section class="ab1 alt">
    <div class="wrap two">
        <div class="flow">
            <h2>A growing expertise</h2>
            <p class="lead">Soon after we licensed the auction format to BBC2 for Baddiel &amp; Skinner’s Fantasy Football League show and started to run newspaper games around the world.</p>
            <p>By 1996 we had launched our first website and over the next 20 years provided games across a range of sports for The Times, BBC Sport, Scrum, Cricinfo, Sky Sports and The Sun. Alongside this we continued to run our own games via fantasyleague.com and also created a Schools Fantasy Football League that ran successfully for over a decade.</p>
        </div>
        <div class="ph">
            <img src="{{ asset('/frontend/img/other/Baddiel-&-Skinner_01-Mac.png') }}" alt="">
        </div>
    </div>
</section>
<section class="ab1">
    <div class="wrap two">
        <div class="flow">
            <h2>Finding out what really matters</h2>
            <p class="lead">Throughout our journey, one thing always remained the best; the best game, the most engagement, the most loyal audience.</p>
            <p>Our original, auction game - where 95% of the audience comes back year after year, and over 70% of leagues have been with us for more than 15 years. Way ahead of any other game we’ve produced.</p>
            <p>So, in 2017 we resolved to make this game our single focus, and to pursue it with a passion. With a completely rebuilt platform we’re ready show everyone why it’s the best way to play fantasy football, and why once you’ve experienced it, you never turn back.</p>
        </div>
        <div class="ph">
            <img src="{{ asset('/frontend/img/other/Android-Mobile_01.png') }}" alt="">
        </div>
    </div>
</section>
@endsection
