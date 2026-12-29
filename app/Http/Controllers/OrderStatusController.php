<?php

namespace App\Http\Controllers;

use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    protected $orderStatusService;

    public function __construct(OrderStatusService $orderStatusService)
    {
        $this->orderStatusService = $orderStatusService;
    }

    public function Order_Status(Request $request, $id)
    {
        $orderStatus = $this->orderStatusService->getOrder($id);

        return redirect()->back()->with('Order_Status', $orderStatus)
            ->with('Order_id', $orderStatus->id)
            ->with('Shipping_Status', $orderStatus->Shipping_Status)
            ->with('Delivery_Status', $orderStatus->Delivery_Status)
            ->with('p_status', $orderStatus->p_status)
            ->with('paymentmode', $orderStatus->paymentmode)
            ->with('Order_Cancelled_On', $orderStatus->Order_Cancelled_On)
            ->with('Order_Cancel_Status', $orderStatus->Order_Cancel_Status);
    }

    public function Order_Cancel(Request $request, $id)
    {
        $this->orderStatusService->cancelCustomerOrder($id);

        return redirect()->back()->with('status', 'Order Cancelled Succesfully');
    }
}
