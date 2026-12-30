<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendEmailRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|max:30|regex:/^[a-zA-Z\s]*$/',
            'email' => 'required|email',
            'subject' => 'required|max:80',
            'message' => 'required|max:300',
        ];
    }
}
