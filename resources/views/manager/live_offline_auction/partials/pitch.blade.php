@foreach($teamPlayers as $playerKey => $playerValue)

    @if($playerValue->count())
        <div class="player-position-grid gutters-tiny has-player">
            <div class="position-wrapper">
                <div class="position-action-area">
                    <div>
                        @if($canEnterBids)
                        <span class="player-position-indicator">
                            <a href="javascript:void(0)" class="js-player-positions" data-position="{{$playerKey}}">
                                <img src="{{ asset('assets/frontend/img/auction/has-player.png')}}">
                            </a>
                        </span>
                        @endif
                        <span class="standing-view-player-position is-{{strtolower($playerKey)}} position-relative">{{$playerKey}}</span>
                    </div>
                </div>
            </div>
            @foreach($playerValue as $key => $value)
                @include('manager.live_offline_auction.partials.player')
            @endforeach
        </div>
    @else
        <div class="player-position-grid gutters-tiny has-no-player justify-content-between">
            <div class="position-wrapper">
                <div class="position-action-area">
                    <div>
                        @if($canEnterBids)
                        <span class="player-position-indicator">
                            <a href="javascript:void(0)" class="js-player-positions" data-position="{{$playerKey}}">
                                <img src="{{ asset('assets/frontend/img/auction/no-player.png')}}">
                            </a>
                        </span>
                        @endif
                        <span class="standing-view-player-position is-{{strtolower($playerKey)}} position-relative">{{$playerKey}}</span>
                    </div>
                    <div>
                        <span class="standing-view-player-position info-text">This team does not have any {{ player_position_except_code($division->getPositionFullName($playerKey)) }}s</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
