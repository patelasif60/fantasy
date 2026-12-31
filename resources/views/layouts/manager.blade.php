@php($page = \App\Support\ManagerPage::current())
@php($teamStyle = $page->style())
@php($club = $page->club())
<!doctype html>
<html lang="en" class="no-focus">
    <head>
        <link rel="stylesheet" href="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.min.css') }}">
        @include('partials.auth.head')
    </head>
    <body class="cu cu-app kind-{{ $page->kind }} in-{{ $page->section ?: 'none' }}">
        @auth
            @include('partials.manager.frame')
        @else
            <header class="topbar"><div class="wrap">@include('partials.theme.logo')<div class="end"><a href="{{ route('login') }}" class="btn btn-outline-white">Log in</a></div></div></header>
        @endauth

        <main>
        @if (in_array($page->kind, ['setup', 'maker', 'door']))
            <div class="mk">
                <div class="fm">
                    <div class="fm-head">
                        <div class="header">@stack('header-content')</div>
                        <h1>{{ $page->title }}</h1>
                    </div>
                    <div class="body">
                        @include('partials.manager.messages')
                        @yield('content')
                    </div>
                </div>
                <div class="vis" data-room="{{ $page->kind === 'setup' ? 'league' : 'solo' }}" aria-hidden="true"></div>
            </div>
        @else
            <section class="cap {{ $page->art ? '' : 'noart' }}">
                <div class="wrap">
                    <div class="txt">
                        <div class="header">@stack('header-content')</div>
                        <h1>{{ $page->title }}</h1>
                        @if ($page->lead)
                            <p class="lead">{{ $page->lead }}</p>
                        @endif
                    </div>
                    @if ($page->art)
                        <div class="pict" data-art="{{ $page->art }}" aria-hidden="true"></div>
                    @endif
                </div>
            </section>
            <div class="page body">
                <div class="container">
                    @include('partials.manager.messages')
                    @yield('content')
                </div>
            </div>
        @endif
        </main>

        @stack('footer-content')
        @auth
            @include('partials.manager.footer')
        @endauth

        @stack('modals')
        <script type="text/javascript">
            window.FantasyLeague = @json(array_merge(
                FantasyLeague::getJavascriptVariables(), []
            ));
        </script>
        <script src="{{ asset('assets/frontend/js/app.js')}}"></script>
        <script src="{{ asset('themes/codebase/core.js') }}"></script>
        <script src="{{ asset('themes/codebase/js/plugins/es6-promise/es6-promise.auto.js')}}"></script>
        <script src="{{ asset('themes/codebase/js/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
        <script src="{{ mix('assets/frontend/js/owl-carousel.js')}}"></script>
        @stack('plugin-scripts')
        @routes
        <script src="{{ asset('js/manager/realtime.js') }}"></script>
        <script src="{{ asset('js/manager/global.js') }}?v={{ filemtime(public_path('js/manager/global.js')) }}"></script>
        @include('partials.theme.scripts')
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

            }, 1500);
        </script>

    </body>
</html>
