@extends('layouts.admin')

@section('page-title', 'Good to see you')

@section('content')
<div class="dash">
    <section>
        <h2>What is in the game</h2>
        <div class="cnts">
            @foreach ($counts as [$number, $label, $link])
                <a href="{{ $link }}"><b class="num">{{ number_format($number) }}</b><span>{{ $label }}</span></a>
            @endforeach
        </div>
    </section>
    <section>
        <h2>Common jobs</h2>
        <div class="jobs">
            @foreach ($jobs as [$label, $link])
                <a href="{{ $link }}">{{ $label }} @include('partials.theme.icon', ['name' => 'right'])</a>
            @endforeach
        </div>
    </section>
</div>
@endsection
