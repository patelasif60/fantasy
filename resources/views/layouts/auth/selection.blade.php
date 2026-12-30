@php($page = \App\Support\ManagerPage::current())
@php($teamStyle = $page->style())
@php($club = $page->club())
<!doctype html>
<html lang="en" class="no-focus">
    <head>
        <link rel="stylesheet" href="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.min.css') }}">
        @include('partials.auth.head')
    </head>
    <body class="cu cu-door">
        <div class="room lr">
            <main class="door" data-room="around">
                @include('partials.theme.logo')
                <div id="jsIsIE" class="alert alert-danger js-isIE" style="display: none;">
                    <strong>Please note that this website is not compatible with Internet Explorer. Please use another web browser.</strong>
                </div>
                <h1>{{ $page->title }}</h1>
                @yield('content')
            </main>
        </div>

        @stack('modals')

        <script src="{{ asset('assets/frontend/js/app.js')}}"></script>
        <script src="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.all.js')}}"></script>

        @include('partials.theme.scripts')
        @stack('plugin-scripts')
        @routes
        <script src="{{ asset('js/manager/global.js')}}"></script>
        @stack('page-scripts')
        @include('partials.google_analytics')
        @include('partials.facebook_pixel')
        @include('partials.twitter_pixel')
        @stack('page-analytics')

        <script type="text/javascript">
            $('div.js-isIE').hide();
            
            setTimeout(function(){

                var ua = window.navigator.userAgent;
                // var isIE = /MSIE|Trident|Edge/.test(ua);
                var isIE = /MSIE|Trident/.test(ua);

                if ( isIE ) {
                    //IE specific code goes here
                    $('div.js-isIE').show();
                }

            }, 500);
        </script>
    </body>
</html>
