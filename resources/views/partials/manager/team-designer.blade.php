{{--
    Choose the team's shirt, and a badge if you like. Used where a team is made or changed.
    $crests: the ready-made badges; $team: the team being changed, if any; $ownCrest: its uploaded picture
--}}
@php($shirts = \App\Support\Shirt::data())
@php($shirt = old('shirt', isset($team) && $team ? $team->shirtName() : \App\Support\Shirt::defaultFor(auth()->id())))
@php($chosenCrest = (int) old('crest_id', isset($team) && $team ? $team->crest_id : 0))
<div class="designer" data-designer @if (empty($team) && ! old('shirt')) data-new @endif>
    <input type="hidden" name="shirt" value="{{ $shirt }}">
    <div class="form-group">
        <label id="shirt-colour">Shirt colours</label>
        <div class="dots" role="group" aria-labelledby="shirt-colour">
            @foreach ($shirts['colours'] as $key => $colour)
                <button type="button" data-colour="{{ $key }}" style="--a:{{ $colour['p'] }};--b:{{ $colour['s'] }}" aria-label="{{ $colour['label'] }}" title="{{ $colour['label'] }}" aria-pressed="false"></button>
            @endforeach
        </div>
    </div>
    <div class="form-group">
        <label id="shirt-pattern">Shirt style</label>
        <div class="pats" role="group" aria-labelledby="shirt-pattern">
            @foreach ($shirts['patterns'] as $key => $label)
                <button type="button" data-pattern="{{ $key }}" aria-label="{{ $label }}" title="{{ $label }}" aria-pressed="false"></button>
            @endforeach
        </div>
    </div>
    <div class="form-group">
        <label id="team-badge">Badge <span class="soft">(you can leave this out)</span></label>
        <div class="crs" role="radiogroup" aria-labelledby="team-badge" tabindex="0">
            @foreach ($crests as $crest)
                @if ($picture = $crest->getMedia('crest')->last())
                    <label title="{{ ucfirst($crest->name) }}">
                        <input type="radio" class="js-crest-default-images-radio" name="crest_id" value="{{ $crest->id }}" @if ($chosenCrest === $crest->id) checked @endif>
                        <img src="{{ $picture->getUrl('thumb') }}" alt="{{ ucfirst($crest->name) }}" loading="lazy">
                    </label>
                @endif
            @endforeach
        </div>
    </div>
    <div class="form-group {{ $errors->has('crest') ? 'is-invalid' : '' }}">
        <div class="upload-crest">
            <input type="file" name="crest" id="crest" @if (! empty($ownCrest)) data-fileuploader-files="{{ $ownCrest }}" @endif>
        </div>
        @if ($errors->has('crest'))
            <div class="invalid-feedback">
                <strong>{{ $errors->first('crest') }}</strong>
            </div>
        @endif
    </div>
</div>
