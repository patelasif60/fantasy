@php($page = \App\Support\ManagerPage::current())
@php($teamStyle = $page->style())
@php($club = $page->club())
<!doctype html>
<!--[if lte IE 9]>
<html lang="en" class="no-focus lt-ie10 lt-ie10-msg">
<![endif]-->
<!--[if gt IE 9]><!-->
<html lang="en" class="no-focus">
    <!--<![endif]-->
    <head>
        @include('public-website.partials.head')
    </head>
    <body class="cu cu-web">

        <div id="jsIsIE" class="bg-secondary incompatible-browser-alert js-isIE p-2 text-center w-auto">
            <strong>Please note that this website is not compatible with Internet Explorer. Please use another web browser.</strong>
        </div>

        @hasSection('page-title')
            <div class="hero2">
                @include('public-website.partials.header')
                <div class="cap">
                    <div class="wrap">
                        <div class="txt">
                            <h1>@yield('page-title')</h1>
                            @hasSection('page-lead')
                                <p class="lead">@yield('page-lead')</p>
                            @endif
                        </div>
                        @hasSection('page-art')
                            <div class="pict" data-art="@yield('page-art')" aria-hidden="true"></div>
                        @endif
                    </div>
                </div>
            </div>
            <main class="web">
                @yield('content')
            </main>
        @else
            @yield('content')
        @endif

        @include('public-website.partials.footer')

        @stack('modals')

        <script async src="{{ mix('/frontend/js/app.js')}}"></script>
        @include('partials.theme.scripts')
        @stack('plugin-scripts')

        @stack('page-scripts')

        <script type="text/javascript">
            let element = document.getElementById('jsIsIE');
            element.setAttribute("class", "bg-secondary js-isIE p-2 text-center w-auto d-none");
            
            setTimeout(function(){

                var ua = window.navigator.userAgent;
                // var isIE = /MSIE|Trident|Edge/.test(ua);
                var isIE = /MSIE|Trident/.test(ua);

                if ( isIE ) {
                    //IE specific code goes here
                    let element = document.getElementById('jsIsIE');
                    element.setAttribute("class", "bg-secondary incompatible-browser-alert js-isIE p-2 text-center w-auto");
                }

            }, 500);
        </script>
    </body>
</html>
