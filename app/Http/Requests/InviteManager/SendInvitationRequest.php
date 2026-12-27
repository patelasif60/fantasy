<?php

namespace App\Http\Requests\InviteManager;

use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SendInvitationRequest extends FormRequest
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
            'phone.*' => ['required', new PhoneNumber()],
            'email.*' => 'required|email',
        ];
    }

    public function messages()
    {
        return [
            'email.*.email' => 'Please enter valid email address',
        ];
    }

    protected function getValidatorInstance()
    {
        $data = $this->all();

        unset($data['_token']);
        $i = 0;
        foreach ($data as $key => $value) {
            if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $data['email'][] = $value;
            } else {
                $data['phone'][] = $value;
            }
            unset($data['invite_email_'.$i]);
            $i++;
        }

        $this->getInputSource()->replace($data);

        return parent::getValidatorInstance();
    }
}
