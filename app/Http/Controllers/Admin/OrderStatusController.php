<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminOrderStatusService;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    protected $adminOrderStatusService;

    public function __construct(AdminOrderStatusService $adminOrderStatusService)
    {
        $this->adminOrderStatusService = $adminOrderStatusService;
    }

    public function Order_Status(Request $request, $id)
    {
        $orderStatus = $this->adminOrderStatusService->getOrder($id);

        return redirect()->back()->with('Order_Status', $orderStatus)
            ->with('Order_id', $orderStatus->id)
            ->with('Shipping_Status', $orderStatus->Shipping_Status)
            ->with('Delivery_Status', $orderStatus->Delivery_Status)
            ->with('p_status', $orderStatus->p_status)
            ->with('paymentmode', $orderStatus->paymentmode)
            ->with('Order_Cancel_Status', $orderStatus->Order_Cancel_Status);
    }

    public function Update_Shipping_Status(Request $request)
    {
        $this->adminOrderStatusService->updateShippingStatus(
            $request->input('Order_id'),
            $request->input('Shipping_Status')
        );

        return redirect()->back()->with('status', 'Shipping Status Updated Succesfully');
    }

    public function Update_Delivery_Status(Request $request)
    {
        $this->adminOrderStatusService->updateDeliveryStatus($request->input('Order_id'));

        return redirect()->back()->with('status', 'Delivery  Status Updated Succesfully');
    }

    public function Update_Payment_Status(Request $request)
    {
        $this->adminOrderStatusService->updatePaymentStatus(
            $request->input('Order_id'),
            $request->input('p_status')
        );

        return redirect()->back()->with('status', 'Payment  Status Updated Succesfully');
    }

    public function Update_paymentmode_Status(Request $request)
    {
        $this->adminOrderStatusService->updatePaymentMode(
            $request->input('Order_id'),
            $request->input('paymentmode')
        );

        return redirect()->back()->with('status', 'Payment  Mode  Updated Succesfully');
    }

    public function Order_Cancel(Request $request, $id)
    {
        $this->adminOrderStatusService->cancelOrder($id);

        return redirect()->back()->with('status', 'Order Cancelled Succesfully');
    }

    public function Order_Re_Cancel(Request $request, $id)
    {
        $this->adminOrderStatusService->recancelOrder($id);

        return redirect()->back()->with('status', 'Order Re Cancelled Succesfully');
    }
}
