{{-- Menu at the bottom of the screen on phones; larger screens use partials/manager/side-menu --}}
@php($menuItems = $menuItems ?? app(\App\Support\ManagerMenu::class)->items($division ?? null))
<div class="footer ft-tabbar">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="footer-navigation">
                    @foreach ($menuItems as $item)
                        <div class="navigation-tab">
                            <a class="navigation-link {{ $item['active'] ? 'active' : '' }} {{ $item['disabled'] ? 'disabled' : '' }} {{ $item['counter'] ? 'chatLink' : '' }}" href="{{ $item['url'] }}" @if ($item['modal']) data-toggle="modal" data-target="{{ $item['modal'] }}" @endif>
                                <span class="icon">
                                    <i class="{{ $item['icon'] }}"></i>
                                    @if ($item['counter'])
                                        <span class="notification-counter feed-chat-count"><span class="count"></span></span>
                                    @endif
                                </span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- <footer id="page-footer" class="bg-white opacity-0">
    <div class="content py-20 font-size-xs clearfix">
        <div class="float-right">
            Site developed by <a class="font-w600" href="https://www.aecordigital.com" target="_blank">aecor</a>
        </div>
        <div class="float-left">
            <a class="font-w600" href="{{ route('landing') }}">{{ config('app.name') }} {{ config('app.version') }}</a> &copy; {{ date('Y') }}</span>
        </div>
    </div>
</footer> --}}

<div id="transferModal" class="modal fade transferModal" role="dialog">>
    <div class="modal-dialog" role="document">
        <div class="modal-content theme-modal">
            <div class="modal-close-area">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="fas fa-times mr-1"></i></span>
                </button>
                <div class="f-12">Close</div>
             </div>
             <div class="modal-header">
                <h5 class="modal-title">Transfers</h5>
             </div>
             <div class="modal-body">
                The transfers menu will be available by Thursday. Apologies for any inconvenience this may cause.
             </div>
        </div>
    </div>
</div>
