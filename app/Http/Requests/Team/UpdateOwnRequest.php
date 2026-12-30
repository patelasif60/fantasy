<?php

namespace App\Http\Requests\Team;

use App\Support\Shirt;
use App\Traits\Fileuploader\HasImageCrop;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOwnRequest extends FormRequest
{
    use HasImageCrop;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            // the shirt is the team's picture, so a badge is optional
            'crest_id' => 'nullable|integer|exists:predefined_crests,id',
            'crest' => 'nullable|image',
            'shirt' => ['nullable', Rule::in(Shirt::all())],
        ];
    }
}
