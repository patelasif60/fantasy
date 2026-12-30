{{-- Line icons: @include('partials.theme.icon', ['name' => 'shirt']) --}}
@php($shapes = [
    'shirt' => '<path d="M8 3 3 6l2 5 2-1v11h10V10l2 1 2-5-5-3c-1 2-7 2-8 0Z"/>',
    'table' => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
    'gavel' => '<path d="m13 4 7 7M10 7l7 7M12 5.500 5.500 12M18.500 12 12 18.500M8.500 12.500 3 18l3 3 5.500-5.500"/>',
    'swap' => '<path d="M4 8h15l-4-4M20 16H5l4 4"/>',
    'ball' => '<circle cx="12" cy="12" r="9"/><path d="m12 8 4 3-1.500 4.500h-5L8 11Z M12 3v5M16 11l4.500-1.500M14.500 15.500 17 19.500M9.500 15.500 7 19.500M8 11 3.500 9.500"/>',
    'chat' => '<path d="M4 5h16v11H10l-5 4v-4H4Z"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'down' => '<path d="m6 9 6 6 6-6"/>',
    'right' => '<path d="M4 12h15M13 6l6 6-6 6"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m16.500 16.500 4.500 4.500"/>',
    'cog' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l2.800 2.800M16.200 16.200 19 19M19 5l-2.800 2.800M7.800 16.200 5 19"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>',
    'out' => '<path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/>',
    'check' => '<path d="m5 12.500 4.500 4.500L19 7"/>',
    'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'cup' => '<path d="M7 4h10v5a5 5 0 0 1-10 0ZM7 5H3c0 4 2 5 4 5M17 5h4c0 4-2 5-4 5M12 14v4M8 21h8M9 18h6"/>',
    'edit' => '<path d="M4 20l1-4L16 5l3 3L8 19Z"/>',
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
])
<svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! $shapes[$name] !!}</svg>
