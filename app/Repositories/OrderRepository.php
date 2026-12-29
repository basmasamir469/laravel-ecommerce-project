<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository
{
    public function findById($id)
    {
        return Order::find($id);
    }

    public function create(array $data)
    {
        $order = new Order();
        foreach ($data as $attribute => $value) {
            $order->{$attribute} = $value;
        }

        $order->save();

        return $order;
    }

    public function update(Order $order, array $attributes)
    {
        foreach ($attributes as $attribute => $value) {
            $order->{$attribute} = $value;
        }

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
