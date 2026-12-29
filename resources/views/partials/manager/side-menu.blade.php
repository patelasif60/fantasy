{{-- on the pages under "Manage" only that entry is highlighted --}}
@php($inManage = active(['manage.division.settings', 'manage.division.settings.edit', 'manage.division.auction.settings', 'manage.division.auction.pdfdownloads', 'manage.division.create', 'manage.division.createnew']))
<div class="sidebar" id="side-menu" data-color="green">
    <div class="sidebar-wrapper">
        <div class="logo">
            @include('partials.theme.logo')
        </div>
        <ul class="nav">
            @foreach ($menuItems as $item)
                <li class="{{ $item['active'] && ! $inManage ? 'active' : '' }}">
                    <a href="{{ $item['url'] }}" class="{{ $item['disabled'] ? 'disabled' : '' }}" @if ($item['modal']) data-toggle="modal" data-target="{{ $item['modal'] }}" @endif>
                        <i class="{{ $item['icon'] }}"></i>
                        <p>{{ $item['label'] }}</p>
                        @if ($item['counter'])
                            <span class="notification-counter feed-chat-count"><span class="count"></span></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="ft-side-title">Manage</div>
        <ul class="nav">
            @isset ($division)
                @can('update', $ownTeam ?? null)
                    <li>
                        <a href="{{ route('manage.teams.settings', ['division' => $division, 'team' => $ownTeam]) }}"><i class="fas fa-sliders-h"></i><p>Team Settings</p></a>
                    </li>
                @endcan
                @can('update', $division)
                    <li class="d-none d-md-block {{ active('manage.division.settings.edit') }}">
                        <a href="{{ route('manage.division.settings.edit', ['name' => 'league', 'division' => $division]) }}"><i class="fas fa-cog"></i><p>League Settings</p></a>
                    </li>
                    <li class="d-md-none {{ active('manage.division.settings') }}">
                        <a href="{{ route('manage.division.settings', ['division' => $division]) }}"><i class="fas fa-cog"></i><p>League Settings</p></a>
                    </li>
                @endcan
                @can('accessAuctionSettings', $division)
                    <li class="{{ active('manage.division.auction.settings') }}">
                        <a href="{{ route('manage.division.auction.settings', ['division' => $division]) }}"><i class="fas fa-gavel"></i><p>Auction Settings</p></a>
                    </li>
                @endcan
            @endisset
            <li class="{{ active(['manage.division.create', 'manage.division.createnew']) }}">
                <a href="{{ isset($division) ? route('manage.division.createnew', ['division' => $division, 'from' => 'more']) : route('manage.division.create', ['from' => 'more']) }}"><i class="fas fa-plus-circle"></i><p>Create a New League</p></a>
            </li>
            <li class="{{ active('manage.account.settings') }}">
                <a href="{{ route('manage.account.settings') }}"><i class="fas fa-user-circle"></i><p>My Account</p></a>
            </li>
            <li>
                <a href="{{ route('frontend.gameguide') }}" target="_blank"><i class="fas fa-book-open"></i><p>Game Guide</p></a>
            </li>
            @isset ($division)
                <li class="{{ active('manage.division.auction.pdfdownloads') }}">
                    <a href="{{ route('manage.division.auction.pdfdownloads', ['division' => $division]) }}"><i class="fas fa-file-download"></i><p>Auction Pack</p></a>
                </li>
            @endisset
            <li class="{{ active('manage.contactus') }}">
                <a href="{{ route('manage.contactus') }}"><i class="fas fa-envelope"></i><p>Contact Us</p></a>
            </li>
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('side-menu-logout').submit();"><i class="fas fa-sign-out-alt"></i><p>{{ __('Logout') }}</p></a>
                <form id="side-menu-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>
</div>
<button type="button" class="ft-shade js-menu-close" aria-label="Close menu"></button>
