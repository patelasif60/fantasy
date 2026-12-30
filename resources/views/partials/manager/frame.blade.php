{{-- Top bar, the pages of the section, and the menu at the bottom of the screen on phones --}}
@php($menu = app(\App\Support\ManagerMenu::class))
@php($menuItems = $menu->items($page->division, $page->section))
@php($sectionPages = in_array($page->section, ['setup', 'settings', 'account', 'chat']) ? [] : $menu->pages($page->division, $page->section, $page->team))
@php($nextMatch = $page->nextMatch())
<header class="topbar">
    <div class="wrap">
        @include('partials.theme.logo')
        <nav aria-label="Main">
            @foreach ($menuItems as $item)
                <a href="{{ $item['url'] }}" class="{{ $item['disabled'] ? 'disabled' : '' }}" @if ($item['active']) aria-current="page" @endif @if ($item['modal']) data-toggle="modal" data-target="{{ $item['modal'] }}" @endif>{{ $item['label'] }}@if ($item['counter'])<span class="notification-counter feed-chat-count"><span class="count"></span></span>@endif</a>
            @endforeach
        </nav>
        <div class="end">
            @if ($nextMatch)
                <span class="lock">@include('partials.theme.icon', ['name' => 'clock'])Next match {{ $nextMatch->format('D j M, H:i') }}</span>
            @endif
            <div class="drop">
                <button type="button" class="who" id="who" aria-expanded="false" aria-controls="who-pop">
                    <img src="{{ \App\Support\Shirt::url($page->shirt()) }}" alt="">
                    <b>{{ $page->team ? $page->team->name : auth()->user()->first_name }}</b>
                    @include('partials.theme.icon', ['name' => 'down'])
                </button>
                <div class="pop" id="who-pop" hidden>
                    @if (($leagues = $page->leagues())->count())
                        <h4>Your leagues</h4>
                        <div class="pop-leagues">
                            @foreach ($leagues as $league)
                                <a href="{{ $league['url'] }}" @if ($league['active']) aria-current="true" @endif><img src="{{ $league['shirt'] }}" alt="">{{ $league['name'] }}</a>
                            @endforeach
                        </div>
                    @endif
                    <h4>Manage</h4>
                    @if ($page->division)
                        @if ($page->team && auth()->user()->can('update', $page->team))
                            <a href="{{ route('manage.teams.settings', ['division' => $page->division, 'team' => $page->team]) }}">@include('partials.theme.icon', ['name' => 'shirt'])Team settings</a>
                        @endif
                        @can('update', $page->division)
                            <a href="{{ route('manage.division.settings', ['division' => $page->division]) }}">@include('partials.theme.icon', ['name' => 'cog'])League settings</a>
                        @endcan
                        @can('accessAuctionSettings', $page->division)
                            <a href="{{ route('manage.division.auction.settings', ['division' => $page->division]) }}">@include('partials.theme.icon', ['name' => 'gavel'])Auction settings</a>
                        @endcan
                    @endif
                    <a href="{{ $page->division ? route('manage.division.createnew', ['division' => $page->division, 'from' => 'more']) : route('manage.division.create', ['from' => 'more']) }}">@include('partials.theme.icon', ['name' => 'plus'])Create a league</a>
                    <a href="{{ route('manage.account.settings') }}">@include('partials.theme.icon', ['name' => 'user'])My account</a>
                    <a href="{{ $page->division ? route('manage.more.division.index', ['division' => $page->division]) : route('manage.more.index') }}">@include('partials.theme.icon', ['name' => 'menu'])More</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('top-logout').submit();">@include('partials.theme.icon', ['name' => 'out'])Log out</a>
                    <form id="top-logout" action="{{ route('logout') }}" method="POST" hidden>
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
@if (count($sectionPages) > 1)
    <nav class="subnav" aria-label="Pages in this section">
        <div class="wrap">
            @foreach ($sectionPages as $item)
                <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </div>
    </nav>
@endif
<nav class="phonebar" aria-label="Main on phones">
    @foreach ($menuItems as $item)
        <a href="{{ $item['url'] }}" class="{{ $item['disabled'] ? 'disabled' : '' }} {{ $item['counter'] ? 'chatLink' : '' }}" @if ($item['active']) aria-current="page" @endif @if ($item['modal']) data-toggle="modal" data-target="{{ $item['modal'] }}" @endif>
            <span class="tab-icon">@include('partials.theme.icon', ['name' => $item['icon']])@if ($item['counter'])<span class="notification-counter feed-chat-count"><span class="count"></span></span>@endif</span>
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>
