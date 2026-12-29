<!doctype html>
<!--[if lte IE 9]>
<html lang="en" class="no-focus lt-ie10 lt-ie10-msg">
<![endif]-->
<!--[if gt IE 9]><!-->
<html lang="en" class="no-focus">
    <!--<![endif]-->
    <head>
        <link rel="stylesheet" href="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.min.css') }}">
        @include('partials.auth.head')
    </head>
    <body class="ft ft-auth full-height">
        <div class="ft-split">
        <div class="ft-split-art">
            @include('partials.theme.logo')
            <div class="ft-art-copy">
                <h1>Your league.<br>Your auction.<br>Your season.</h1>
                <p>Bid for players against your friends, set your line-up every week and climb the table.</p>
            </div>
            <div class="ft-pitch" aria-hidden="true"></div>
        </div>
        <div class="ft-split-form">
        <div class="auth-area">

            <div id="jsIsIE" class="bg-tertiary incompatible-browser-alert js-isIE p-2 text-center w-auto" style="display: none;">
                <strong class="bg-transparent">Please note that this website is not compatible with Internet Explorer. Please use another web browser.</strong>
            </div>

            <div class="auth-area-content">
                <div class="container">
                    @yield('content')
                </div>
            </div>
        </div>
        </div>
        </div>
        {{-- <div class="auth-area">
            <div class="auth-area-bg">
                <div class="lazyload area-hero-bg" style="background-image: url('{{ asset('assets/frontend/img/auth/bg-thumb.jpg')}}')" data-src="{{ asset('assets/frontend/img/auth/bg.jpg')}}" /></div>
                <div class="area-bg">
                    <img class="lazyload" src="{{ asset('assets/frontend/img/auth/bg-thumb.jpg')}}" data-src="{{ asset('assets/frontend/img/auth/bg.jpg')}}" alt="">
                </div>
            </div>
            <div class="auth-area-content">
                <div class="container">
                    @yield('content')
                </div>
            </div>
        </div> --}}

        @stack('modals')

        <script src="{{ asset('assets/frontend/js/app.js')}}"></script>
        <script src="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.all.js')}}"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                $("body").addClass("full-height");
            });
        </script>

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
