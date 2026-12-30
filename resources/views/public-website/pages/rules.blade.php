@extends('public-website.layouts.default')

@section('page-title', 'Game rules')
@section('page-lead', 'Set up a league, hold an auction, pick your team each week. That is the whole game.')
@section('page-art', 'board')

@section('content')
<div class="wrap rules">
    <div class="flow first1">
        <p class="lead">Fantasy League is the original game and how fantasy football was designed to be played.</p>
        <p class="lead">Here's how the game works.</p>
    </div>
    <section>
        <h2>Set up your league</h2>
        <div class="flow">
            <p class="lead">Start by setting up your league.</p>
            <p>A WhatsApp group is perfect for this. Leagues can be from 5-16 managers and we recommend 8-12 as the sweet spot.</p>
        </div>
    </section>
    <section>
        <h2>Hold your auction</h2>
        <div class="flow">
            <p class="lead">Fix a date for your auction and get everyone together, either online or face-to-face.</p>
            <p>You each have a £200m budget to build your squad of 15, with a 2 players per club maximum. Each player goes to the highest bidder, so only one team gets Raheem Sterling - just like in the real world.</p>
        </div>
    </section>
    <section>
        <h2>Scoring</h2>
        <div>
            <p class="lead">Our simple scoring rules are tried-and-tested, as follows:</p>
            <dl class="pts">
                <div>
                    <dt>Goal<span>all players</span></dt>
                    <dd class="num">3</dd>
                </div>
                <div>
                    <dt>Assist<span>all players</span></dt>
                    <dd class="num">2</dd>
                </div>
                <div>
                    <dt>Appearance<span>goalkeeper and defenders, 45+ mins</span></dt>
                    <dd class="num">1</dd>
                </div>
                <div>
                    <dt>Clean sheet<span>goalkeeper and defenders, 75+ mins</span></dt>
                    <dd class="num">2</dd>
                </div>
                <div class="neg">
                    <dt>Goal conceded<span>goalkeeper and defenders</span></dt>
                    <dd class="num">-1</dd>
                </div>
            </dl>
        </div>
    </section>
    <section>
        <h2>Formation &amp; subs</h2>
        <div class="flow">
            <p class="lead">Each week you have choices that really matter</p>
            <p>One choice whether to play 442, 433, 532, 541 or 451, and another choice of who to leave on your bench. There are no backups, no second chances, no safety net. Pressure.</p>
        </div>
    </section>
    <section>
        <h2>Transfers</h2>
        <div class="flow">
            <p class="lead">The game creates a real transfer market where everyone competes for players.</p>
            <p>You have a £50m budget for the season and monthly transfer windows where you place sealed bids for free agents against your rivals. You can also negotiate swap deals with other managers.</p>
        </div>
    </section>
    <section>
        <h2>The best way to play</h2>
        <div class="flow">
            <p class="lead">As each squad is unique, your league is always ultra-competitive.</p>
            <p>So, if you own Harry Kane, only you get the points when he scores. This means bigger points swings and leagues that stay close right through to the end of the season. Winning really means something.</p>
        </div>
    </section>
</div>
@endsection
