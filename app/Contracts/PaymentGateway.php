<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface PaymentGateway
{
    public function process(array $parameters);

    public function response(Request $request);
}
