@extends('layouts.manager')

@push('header-content')
	<div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="top-navigation-bar text-center">
                    <li>
                        @if($state !== 'paid')
                            <a href="{{ route('manage.division.index') }}"><span><i class="fas fa-chevron-left"></i></span> &nbsp;&nbsp;Back</a>
                        @endif
                    </li>

                    <li class="text-center">
			Payment
                       {{ ['paid' => 'Complete', 'busy' => 'Checking', 'failed' => 'Error'][$state] }}
                    </li>
                    <li>
                        @can('update', $division)
                            <a href="{{ route('manage.division.settings',['division' => $division ]) }}"> Settings &nbsp;&nbsp;<span><i class="fas fa-chevron-right"></i></span></a>
                        @endcan
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endpush
@section('content')
@php($back = route('manage.division.payment.index', ['division' => $division, 'type' => 'league']))
@if ($state === 'failed')
    <section class="pay-done is-bad">
        <span class="pay-mark">@include('partials.theme.icon', ['name' => 'x'])</span>
        <h2>Your payment did not go through</h2>
        <p>Nothing has been charged. Please try again, or choose another way to pay.</p>
        <a href="{{ route('manage.division.payment.checkout', array_filter(['division' => $division, 'teams' => $teamIds, 'via' => $via])) }}" class="btn btn-primary btn-block">Try again</a>
        <a class="pay-back" href="{{ $back }}">Back to payments</a>
    </section>
@elseif ($state === 'busy')
    <section class="pay-done is-busy">
        <span class="pay-mark">@include('partials.theme.icon', ['name' => 'clock'])</span>
        <h2>We are checking your payment</h2>
        <p>This can take a few minutes. Please do not pay again: open this page once more to see the result.</p>
        <a href="{{ url()->full() }}" class="btn btn-primary btn-block">Check again</a>
        <a class="pay-back" href="{{ $back }}">Back to payments</a>
    </section>
@else
    <section class="pay-done">
        <span class="pay-mark">@include('partials.theme.icon', ['name' => 'check'])</span>
        <h2>Thank you, your payment is in</h2>
        <p>Here is your receipt for {{ $division->name }}.</p>
        <dl>
            <div><dt>Date</dt><dd>{{ carbon_format_to_time($payment->created_at) }}</dd></div>
            <div><dt>Reference</dt><dd>{{ $payment->token }}</dd></div>
            @foreach ($lines as [$item, $price, $count])
                <div><dt>{{ $item }}, £{{ number_format($price, 2) }} each</dt><dd>{{ $count }} {{ $count == 1 ? 'team' : 'teams' }}</dd></div>
            @endforeach
        </dl>
        <p class="pay-total"><span>Total paid</span><strong>£{{ number_format((float) $payment->amount, 2) }}</strong></p>
        @if ($via === 'social')
            <a href="{{ route('manage.division.app.info', ['division' => $division, 'via' => 'social']) }}" class="btn btn-primary btn-block">Continue</a>
        @else
            <a href="{{ $back }}" class="btn btn-primary btn-block">Back to payments</a>
        @endif
    </section>
@endif
@endsection
