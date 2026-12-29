<?php

namespace App\Http\Controllers\ProductOrdering;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function proceed_to_Payment(Request $request, $id)
    {
        return $this->paymentService->proceedToPayment($id);
    }

    public function payumoneyResponse(Request $request)
    {
        $result = $this->paymentService->handleResponse($request);

        if ($result['success']) {
            return redirect('/Orders')->with('status', 'You Paid Succesfully');
        }

        return view('Product-Order-Screens.response')
            ->with('payment_failure', 'You Payment was Unsuccesfull');
    }
}
