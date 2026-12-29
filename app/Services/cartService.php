<?php

namespace App\Services;

class cartService
{
    public function getCartDetails()
    {
        $total = 0;
        $count = 0;
        $order_details = '';
        $delivery_charges = 0;

        foreach (session('cart') as $id => $details) {
            $count = $count + 1;
            $total += $details['Final_Price'] * $details['item_quantity'];
            $order_details = $order_details.'<br>'.('Product Name:'.$details["item_name"].', Quantity: '.$details["item_quantity"].'<br> Price:'.$details["Final_Price"]);
            $delivery_charges = $delivery_charges + $details['delivery_charges'];
        }

        return array(
            'total' => $total,
            'count' => $count,
            'order_details' => $order_details,
            'delivery_charges' => $delivery_charges,
        );
    }
}
