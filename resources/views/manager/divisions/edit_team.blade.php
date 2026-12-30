@extends('layouts.manager')

@push('header-content')
    <ul class="top-navigation-bar">
        <li><a href="{{ url()->previous() }}"><span><i class="fas fa-chevron-left mr-2"></i></span>Back</a></li>
    </ul>
@endpush

@push('plugin-scripts')
    <script src="{{ asset('themes/codebase/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('themes/codebase/js/plugins/jquery-validation/additional-methods.js') }}"></script>
    <script src="{{ asset('js/plugins/fileuploader/dist/jquery.fileuploader.min.js') }}" type="text/javascript"></script>
@endpush

@push('page-scripts')
    <script type="text/javascript" src="{{ asset('js/manager/divisions/create_team.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/manager/divisions/choose_crest.js') }}"></script>
@endpush

@section('content')
<form class="js-create-team-form" action="{{ route('manage.division.team.update', ['division' => $division, 'team' => $team]) }}" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="form-group {{ $errors->has('name') ? 'is-invalid' : '' }}">
        <label for="name">Team name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="{{ $team->name }}" value="{{ old('name', $team->name) }}" maxlength="100">
    </div>
    @include('partials.manager.team-designer', ['ownCrest' => $teamCrest])
    <button type="submit" class="btn btn-primary">Next</button>
</form>
@endsection
