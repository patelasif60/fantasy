@extends('layouts.manager')

@push('plugin-scripts')
<script type="text/javascript" src="{{ asset('themes/codebase/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('themes/codebase/js/plugins/jquery-validation/additional-methods.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/plugins/fileuploader/dist/jquery.fileuploader.min.js') }}"></script>
@endpush

@push('page-scripts')
<script type="text/javascript" src="{{ asset('js/manager/divisions/teams/edit.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/manager/divisions/teams/delete.js') }}"></script>

@endpush
@push('header-content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <ul class="top-navigation-bar">
                    <li>
                        <a href="{{ route('manage.teams.settings',['division' => $division, 'team' => $team]) }}"><span><i class="fas fa-chevron-left"></i></span> &nbsp;&nbsp;Back</a>
                    </li>
                    <li>{{  $team->name }}</li>
                    <li></li>
                </ul>
            </div>
        </div>
    </div>
@endpush

@section('content')
<form action="{{ route('manage.teams.settings.update', ['division' => $division, 'team' => $team]) }}" method="POST" class="js-teams-update-form" enctype="multipart/form-data">
    @csrf
    <div class="form-group {{ $errors->has('name') ? 'is-invalid' : '' }}">
        <label for="name">Team name</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $team->name) }}" maxlength="100">
        @if ($errors->has('name'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('name') }}</strong>
            </span>
        @endif
    </div>
    @include('partials.manager.team-designer')
    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
