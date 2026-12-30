@extends('layouts.manager')

@push('page-scripts')
<script type="text/javascript" src="{{ asset('js/manager/divisions/payment/team_selection.js')}}"></script>
@endpush
@push('header-content')
	<div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="top-navigation-bar">
                    <li>
                        <a href="{{ route('manage.division.payment.index',['division' => $division,'type'=>'league']) }}"><span><i class="fas fa-chevron-left"></i></span> &nbsp;&nbsp;Back</a>
                    </li>
                    <li class="text-center">
                        {{  $division->name }}</li>
                    <li></li>
                </ul>
            </div>
        </div>
    </div>
@endpush
@section('content')
<form class="js-league-team-selection-form pay" action="{{ route('manage.division.payment.checkout', ['division' => $division]) }}" method="get">
    <div class="pay-main">
        <h2>Which teams are you paying for?</h2>
        <p class="soft">Tick your own team, and any others you want to pay for now.</p>
        @foreach ($places as $place)
            @php($due = $division->amountDue($place))
            <label class="team-management-stepper team-payment-block">
                <div class="team-management-block">
                    <img class="pay-shirt" src="{{ \App\Support\Shirt::url($place->team->shirtName()) }}" alt="">
                    <div class="team-detail-wrapper">
                        <p class="team-title">{{ $place->team->name }}</p>
                        <p class="team-owner">{{ $place->team->consumer->user->first_name }} {{ $place->team->consumer->user->last_name }}</p>
                    </div>
                    <p class="team-amount">
                        @if ($place->is_free)
                            {{-- A free place only pays for the prize pack --}}
                            <s>£{{ number_format((float) $division->getPrice(), 2) }}</s>
                        @endif
                        £{{ number_format($due, 2) }}
                        <small>to pay</small>
                    </p>
                    <div class="team-selection-payment">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input teams" name="teams[]" value="{{ $place->team_id }}" data-price="{{ $due }}" id="team-{{ $place->team_id }}" aria-label="Pay for {{ $place->team->name }}" @checked($chosen && $chosen->is($place))>
                            <label class="custom-control-label" for="team-{{ $place->team_id }}"></label>
                        </div>
                    </div>
                </div>
            </label>
        @endforeach
    </div>
    <aside class="pay-sum">
        <h2>Your order</h2>
        <dl>
            <div><dt>{{ $division->package->display_name ?: $division->package->name }} package</dt><dd>{{ $division->package->price > 0 ? '£'.number_format($division->package->price, 2) : 'Free' }}</dd></div>
            @if ($division->prizePack)
                <div><dt>{{ $division->prizePack->name }} prize pack</dt><dd>{{ $division->prizePack->price > 0 ? '£'.number_format($division->prizePack->price, 2) : 'Free' }}</dd></div>
            @endif
        </dl>
        <p class="soft">Prices are for one team.</p>
        <p class="pay-total"><span>Total</span><strong>£<span id="lblAmount">{{ number_format($chosen ? $division->amountDue($chosen) : 0, 2) }}</span></strong></p>
        <button type="submit" class="btn btn-primary btn-block" id="makePayment">Continue to payment</button>
    </aside>
</form>
@endsection
