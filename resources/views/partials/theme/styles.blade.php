{{-- The site's design. Load after every other stylesheet. Colours come from the manager's own team ($teamStyle). --}}
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..125,400..900&display=swap">
<link rel="stylesheet" href="{{ asset('theme/css/plugins.css') }}">
<link rel="stylesheet" href="{{ asset('theme/css/shirts.css') }}">
<link rel="stylesheet" href="{{ asset('theme/css/club.css') }}">
@isset ($teamStyle)
    <style>:root{!! '{'.$teamStyle.'}' !!}</style>
@endisset
