@extends('layouts.manager')

@push('page-scripts')
<script type="text/javascript" src="https://js.stripe.com/endive/stripe.js"></script>
<script type="text/javascript" src="{{ asset('js/manager/divisions/payment/payment_league.js')}}"></script>

@endpush
@push('header-content')
	<div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="top-navigation-bar">
                    <li>
                        <a href="{{ route('manage.division.payment.index',['division' => $division, 'type'=>'league']) }}"><span><i class="fas fa-chevron-left"></i></span> &nbsp;&nbsp;Back</a>
                    </li>
                    <li class="text-center"> Checkout</li>
                    <li class="text-right">
                    	{{-- <a href="{{ route('manage.more.division.index', ['division' => $division ]) }}">
                        	<span><i class="fas fa-bars"></i></span>
                    	</a> --}}
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu-toggle" aria-controls="menu-toggle" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="fl fl-bar"></span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endpush
@section('content')
<form class="pay" action="{{ route('manage.division.payment', ['division' => $division]) }}" id="paymentForm" method="post" data-key="{{ config('services.stripe.key') }}" data-currency="{{ \App\Support\Payments::currency() }}" data-without="{{ implode(',', \App\Support\Payments::SLOW) }}">
    @csrf
    <input type="hidden" name="via" value="{{ $via }}">
    {{-- Only to notice a price that changed meanwhile: the server works out what is charged --}}
    <input type="hidden" name="total" value="{{ \App\Support\Payments::pence($amount) }}">
    @foreach ($places as $place)
        <input type="hidden" name="teams[]" value="{{ $place->team_id }}">
    @endforeach
    <div class="pay-main">
        <h2>How do you want to pay?</h2>
        @if (\App\Support\Payments::areTest())
            <p class="pay-test"><b>Test mode: no real money is taken.</b> To try a card, use number 4242 4242 4242 4242, any future date and any three digits.</p>
        @endif
        <div class="pay-card">
            <div id="paymentSection"></div>
            <p class="pay-wait">@include('partials.theme.icon', ['name' => 'card'])<span>Opening the ways to pay…</span></p>
            <p class="pay-wait pay-off" role="status">@include('partials.theme.icon', ['name' => 'card'])<span><b>Payments are not available right now.</b> Nothing has been charged. Please try again later or ask your chairman.</span></p>
        </div>
        <p class="pay-problem" id="paymentProblem" role="alert" hidden></p>
        <p class="pay-note">@include('partials.theme.icon', ['name' => 'lock'])Payments are handled by Stripe. We never see your card or bank details.</p>
    </div>
    <aside class="pay-sum">
        <h2>Your order</h2>
        <ul>
            @foreach ($places as $place)
                <li><img class="pay-shirt" src="{{ \App\Support\Shirt::url($place->team->shirtName()) }}" alt=""><span><b>{{ $place->team->name }}</b>{{ $place->team->consumer->user->first_name }} {{ $place->team->consumer->user->last_name }}</span></li>
            @endforeach
        </ul>
        <p class="soft">{{ $division->name }}</p>
        <p class="pay-total"><span>Total</span><strong>£{{ number_format($amount, 2) }}</strong></p>
        <button type="submit" class="btn btn-primary btn-block" id="makePayment" disabled>Pay £{{ number_format($amount, 2) }}</button>
        <a class="pay-back" href="{{ route('manage.division.payment.index', ['division' => $division, 'type' => 'league']) }}">Back to payments</a>
    </aside>
</form>
@endsection
