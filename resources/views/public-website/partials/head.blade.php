<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<!-- Bootstrap CSS -->
{{-- <title>{{ config('app.name', 'Fantasy League') }}</title> --}}
<title>{{ config('app.meta_title', 'Fantasy League') }}</title>
@include('public-website.partials.favicons')
@include('public-website.partials.meta')

<!-- END Icons -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Stylesheets -->
@stack('plugin-styles')
<link rel="stylesheet" href="{{ asset('theme/css/site-public.css') }}">
@include('partials.theme.styles')
<!-- You can include a specific file from css/themes/ folder to alter the default color theme of the template. eg: -->
<!-- <link rel="stylesheet" id="css-theme" href="assets/css/themes/flat.min.css"> -->
<!-- END Stylesheets -->
