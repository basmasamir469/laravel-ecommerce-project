<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository
{
    public function create(array $data)
    {
        $order = new Order();
        $order->Customer_Emailid = $data['Customer_Emailid'];
        $order->Delivery_Address = $data['Delivery_Address'];
        $order->Order_Details = $data['Order_Details'];
        $order->Coupen_Code = $data['Coupen_Code'];
        $order->Amount = $data['Amount'];
        $order->paymentmode = $data['paymentmode'];
        $order->save();

        return $order;
    }

    public function updatePaymentStatus(Order $order, $status)
    {
        $order->p_status = $status;
        $order->p_status_Updated_By = 'Automatic';
        $order->update();

        return $order;
    }
}
