<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'newpass' => 'required',
            'confirm_new_Pass' => 'required',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $newpass = $this->input('newpass');
            $confirmNewPass = $this->input('confirm_new_Pass');

            if ($newpass !== null && $confirmNewPass !== null && $confirmNewPass !== $newpass) {
                $validator->errors()->add('confirm_new_Pass', 'Password Wont Match! Please Try Again!!');
            }
        });
    }

    protected function failedValidation(Validator $validator)
    {
        $newpass = $this->input('newpass');
        $confirmNewPass = $this->input('confirm_new_Pass');

        if ($newpass !== null && $confirmNewPass !== null && $confirmNewPass !== $newpass) {
            throw new HttpResponseException(
                redirect()->back()
                    ->withInput($this->except($this->dontFlash))
                    ->with('passwordwontmatch', 'Password Wont Match! Please Try Again!!')
            );
        }

        parent::failedValidation($validator);
    }
}
