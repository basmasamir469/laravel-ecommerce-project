<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserProfileUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|max:60',
            'image' => '',
            'address1' => '',
            'address2' => '',
            'LandMark' => 'nullable|max:60',
            'city' => 'nullable|max:60|regex:/^[a-zA-Z\s]*$/',
            'state' => 'nullable|max:60|regex:/^[a-zA-Z\s]*$/',
            'pincode' => 'nullable|digits_between:4,10',
            'mno' => 'nullable|digits:10',
            'alternativemno' => 'nullable|digits:10',
            'country' => 'nullable|max:30|regex:/^[a-zA-Z\s]*$/',
        ];
    }
}
