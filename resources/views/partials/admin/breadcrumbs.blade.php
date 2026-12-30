{{-- The pages above this one. $trail: every step, this page last --}}
@if ($trail->count() > 1)
    <nav class="crumbs" aria-label="You are here">
        @foreach ($trail->slice(0, -1) as $step)
            @if ($step->url)
                <a href="{{ $step->url }}">{{ $step->title }}</a>
            @else
                <span>{{ $step->title }}</span>
            @endif
        @endforeach
    </nav>
@endif
