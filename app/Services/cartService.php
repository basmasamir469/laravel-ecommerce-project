<?php

namespace App\Services;

use App\Models\Products;

class cartService
{
    public function addToCart($productId, $quantity)
    {
        $product = Products::findOrFail($productId);
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            return 'Product is Already Added to Cart';
        }

        $price = $product->price;
        $discount = $product->discount;
        $offerPrice = $price * $discount / 100;

        $cart[$productId] = [
            'item_id' => $product->id,
            'item_name' => $product->name,
            'item_quantity' => $quantity,
            'item_image' => $product->image1,
            'item_price' => $price,
            'offer_price' => $offerPrice,
            'delivery_charges' => $product->delivery_charges,
            'Final_Price' => $price - $offerPrice,
            'contentforofferprice' => $discount . ' % Discount is Applied ',
        ];

        session()->put('cart', $cart);

        return 'Added to Cart';
    }

    public function alterQuantity($productId, $quantity)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            return 'Product is not in Cart';
        }

        if ($quantity < $cart[$productId]['item_quantity']) {
            $cart[$productId]['item_quantity']--;
            $status = 'Quantity is Drecreased';
        } else {
            $cart[$productId]['item_quantity']++;
            $status = 'Quantity is Increased';
        }

        session()->put('cart', $cart);

        return $status;
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);
    }

    public function clear()
    {
        session()->forget('cart');
    }

    public function getCartDetails()
    {
        $total = 0;
        $count = 0;
        $order_details = '';
        $delivery_charges = 0;

        foreach (session('cart', []) as $id => $details) {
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
