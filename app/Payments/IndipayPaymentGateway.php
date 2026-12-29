<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;
use Illuminate\Http\Request;
use Softon\Indipay\Facades\Indipay;

class IndipayPaymentGateway implements PaymentGateway
{
    public function process(array $parameters)
    {
        $paymentOrder = Indipay::prepare($parameters);

        return Indipay::process($paymentOrder);
    }

    public function response(Request $request)
    {
        return Indipay::response($request);
    }
}
