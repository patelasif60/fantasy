@extends('public-website.layouts.default')

@section('page-title', 'Game guide')
@section('page-lead', 'Short answers to the questions new managers ask.')
@section('page-art', 'board')

@section('content')
<div class="wrap split2">
    <nav class="snav nav" id="tabs" role="tablist" aria-orientation="vertical" aria-label="Guide">
        @foreach ($gameGuide->values() as $key => $guide)
            <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab{{ $key }}" data-toggle="pill" href="#target{{ $key }}" role="tab" aria-controls="target{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $guide->section }}</a>
        @endforeach
    </nav>
    <div class="tab-content" id="tabContent">
        @foreach ($gameGuide->values() as $key => $guide)
            <section class="tab-pane fade guide {{ $loop->first ? 'show active' : '' }}" id="target{{ $key }}" role="tabpanel" aria-labelledby="tab{{ $key }}">
                <h2>{{ $guide->section }}</h2>
                {!! $guide->content !!}
            </section>
        @endforeach
    </div>
</div>
@endsection
