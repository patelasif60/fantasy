<?php

namespace App\Http\Requests\Transfer;

use App\Enums\TransferTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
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
            'player_in' => 'required_unless:transfer_type,'.TransferTypeEnum::BUDGETCORRECTION,
            'transfer_type' => 'required',
            'transfer_value' => 'required',
            'transfer_date' => 'required',
        ];
    }
}
