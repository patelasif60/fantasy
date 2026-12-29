@extends('public-website.layouts.default')

@push('plugin-styles')
@endpush

@push('plugin-scripts')
@endpush

@push('page-scripts')
@endpush

@section('content')
<header class="ft-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>Set up your<br>league <em>now</em></h1>
                <p>Hold a live auction with your friends, build a squad nobody else can own, and play the whole season.</p>
                <div class="ft-hero-btn">
                    @auth
                        @hasanyrole('superadmin|staff')
                            <a href="{{ route('admin.dashboard.index') }}" class="btn btn-success btn-lg">Go to dashboard</a>
                        @endhasanyrole
                        @hasrole('user')
                            <a href="{{ route('manage.division.teams.index') }}" class="btn btn-success btn-lg">Go to My League</a>
                        @endhasrole
                    @else
                        <a href="{{ route('landing') }}" class="btn btn-success btn-lg">Sign up</a>
                        <a href="{{ route('login') }}" class="btn btn-simple btn-success btn-lg">Log in</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card ft-table-card">
                    <div class="card-header">
                        <h5 class="card-category">Example league, week 7</h5>
                        <h3 class="card-title"><i class="tim-icons icon-trophy text-success"></i> The Friday Night League</h3>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr><th>#</th><th>Team</th><th class="text-right">Week</th><th class="text-right">Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach ([['Clean Sheet Club', 31, 221], ['Sunday Strikers', 28, 197], ['Hat-Trick Heroes', 22, 191], ['Nutmeg Rovers', 25, 167], ['Route One United', 19, 155]] as [$name, $week, $total])
                                    <tr><td>{{ $loop->iteration }}</td><td>{{ $name }}</td><td class="text-right">{{ $week }}</td><td class="text-right"><b>{{ $total }}</b></td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<section>
    <div class="container-fluid">
        <div class="row justify-content-center justify-content-lg-around align-items-center">
            <div class="col-11 col-md-5 col-xl-3" data-aos="fade-right" data-aos-delay="20">
                <div class="keypoint-section">
                    <h2 class="keypoint-number">1</h2>
                    <h4 class="keypoint-title">CREATE YOUR OWN LEAGUE</h4>
                    <h6 class="keypoint-desc">Get your friends together.<br/>A WhatsApp group is perfect for this.</h6>
                    <div class="star-group"><span class="fl fl-stars"></span></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-6" data-aos="fade-left" data-aos-delay="15">
                <div class="ft-photo">
                    <img class="lazyload section-img right-col-img right-col-img-1" src="{{ asset('/frontend/img/other/Create-Your-Own-League_Cut-Out_01.png')}}" data-src="{{ asset('/frontend/img/other/Create-Your-Own-League_Cut-Out_01.png')}}" data-retina="{{ asset('/frontend/img/other/Create-Your-Own-League_Cut-Out_01.png')}}" alt="">
                </div>
            </div>
        </div>

    </div>
</section>
<section>
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-6 col-xl-7 order-last order-md-first" data-aos="fade-right" data-aos-delay="20">
                <div class="ft-photo">
                    <img class="lazyload section-img-wide left-col-img left-col-img-1" src="{{ asset('/frontend/img/other/Auction-BW_Cut-Out_01.png')}}" data-src="{{ asset('/frontend/img/other/Auction-BW_Cut-Out_01.png')}}" data-retina="{{ asset('/frontend/img/other/Auction-BW_Cut-Out_01.png')}}" alt="">
                </div>
            </div>
            <div class="col-11 col-md-5 col-xl-3" data-aos="fade-left" data-aos-delay="15">
                <div class="keypoint-section">
                    <h2 class="keypoint-number">2</h2>
                    <h4 class="keypoint-title">Auction</h4>
                    <h6 class="keypoint-desc">Online or face-to-face.</br>Football meets poker, with beer.</h6>
                    <div class="star-group"><span class="fl fl-stars"></span></div>
                </div>
            </div>
        </div>

    </div>
</section>
<section>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-11 col-md-5 col-xl-3" data-aos="fade-right" data-aos-delay="20">
                <div class="keypoint-section">
                    <h2 class="keypoint-number">3</h2>
                    <h4 class="keypoint-title">Play</h4>
                    <h6 class="keypoint-desc">Unique squads, real transfer market, more competitive.</h6>
                    <div class="star-group"><span class="fl fl-stars"></span></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-7" data-aos="fade-left" data-aos-delay="15">
                <div class="ft-photo">
                    <img class="lazyload section-img right-col-img right-col-img-2" src="{{ asset('/frontend/img/other/Play_Cut-Out_01.png')}}" data-src="{{ asset('/frontend/img/other/Play_Cut-Out_01.png')}}" data-retina="{{ asset('/frontend/img/other/Play_Cut-Out_01.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 col-xl-8 order-last order-md-first" data-aos="fade-right" data-aos-delay="20">
                <div class="ft-photo">
                    <img class="lazyload section-img-wide left-col-img left-col-img-2" src="{{ asset('/frontend/img/other/Win_BW_Cut-Out.png')}}" data-src="{{ asset('/frontend/img/other/Win_BW_Cut-Out.png')}}" data-retina="{{ asset('/frontend/img/other/Win_BW_Cut-Out.png')}}" alt="">
                </div>
            </div>
            <div class="col-11 col-md-5 col-xl-3" data-aos="fade-left" data-aos-delay="15">
                <div class="keypoint-section">
                    <h2 class="keypoint-number">4</h2>
                    <h4 class="keypoint-title">win</h4>
                    <h6 class="keypoint-desc">Outsmart your mates,</br>with Fantasy League victory is sweeter.</h6>
                    <div class="star-group"><span class="fl fl-stars"></span></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('modals')
@endpush
