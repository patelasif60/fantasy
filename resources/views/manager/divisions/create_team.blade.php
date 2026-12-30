@extends('layouts.manager')

{{-- @push('header-content')
    @include('partials.auth.header')
@endpush --}}

@push('plugin-scripts')
    <script src="{{ asset('themes/codebase/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('themes/codebase/js/plugins/jquery-validation/additional-methods.js') }}"></script>
    <script src="{{ asset('js/plugins/fileuploader/dist/jquery.fileuploader.min.js') }}" type="text/javascript"></script>
@endpush

@push('header-content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="top-navigation-bar">
                    <li>
                        <a href="{{ url()->previous() }}"><span>
                            <i class="fas fa-chevron-left mr-2"></i></span>Back
                        </a>
                    </li>
                    <li class="text-center">Create Your Team</li>
                    <li class="text-right">
                        @if($skipUrl != null)
                        <a href="{{ $skipUrl }}">
                            Skip<span>
                            <i class="fas fa-chevron-right ml-2"></i></span>
                        </a>
                        @else
                            @include('partials.manager.more_menu')
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endpush

@push('page-scripts')
    <script type="text/javascript" src="{{ asset('js/manager/divisions/create_team.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/manager/divisions/choose_crest.js') }}"></script>
@endpush

@section('content')
<form class="js-create-team-form" action="{{ route('manage.division.team.store', ['division' => $division]) }}" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="progressbar-area">
        <ul class="stepper">
            <li class="completed">Profile</li>
            <li class="completed">League</li>
            <li class="completed">Friends</li>
            <li class="active">Team</li>
        </ul>
    </div>
    @if ($via && in_array($via, ['join', 'invite', 'social']))
        <input type="hidden" name="via" value="{{ $via }}">
        <div class="custom-alert alert-tertiary" role="alert">
            <div class="alert-text">
                Welcome to {{ $division->name }}. Create your team to join this league.
            </div>
        </div>
    @endif
    <div class="form-group {{ $errors->has('name') ? 'is-invalid' : '' }}">
        <label for="name">Team name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="{{ $user->first_name }}'s Team" value="{{ old('name', $user->first_name."'s Team") }}" maxlength="100">
    </div>
    @include('partials.manager.team-designer', ['team' => null])
    <button type="submit" class="btn btn-primary js-create-team">Next</button>
</form>
@endsection
