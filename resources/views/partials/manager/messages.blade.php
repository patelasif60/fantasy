<div class="alert alert-danger alert-important p-2 js-isIE mb-2 text-center w-auto" style="display: none;">
    <strong><i class="fa fa-exclamation-triangle fa-fw"></i> Please note that this website is not compatible with Internet Explorer. Please use another web browser.</strong>
</div>
@if ($errors->any())
    <div class="alert alert-danger alert-important">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@include('flash::custom-message')
