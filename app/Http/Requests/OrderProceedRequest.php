<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;

class OrderProceedRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'Payment_Method' => ['required', 'in:' . implode(',', PaymentMethod::values())],
            'Door_No' => 'required|max:60',
            'LandMark' => 'required|max:60',
            'city' => 'required|max:60|regex:/^[a-zA-Z\s]*$/',
            'state' => 'required|max:60|regex:/^[a-zA-Z\s]*$/',
            'pincode' => 'required|digits_between:4,10',
            'mno' => 'required|digits:10',
            'alternativemno' => 'nullable|digits:10',
            'country' => 'required|max:30|regex:/^[a-zA-Z\s]*$/',
        ];
    }
}
