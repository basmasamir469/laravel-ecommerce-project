<?php

namespace App\Notifications;

use InvalidArgumentException;

class NotificationMessageBuilder
{
    const ORDER_CONFIRMATION = 'order_confirmation';

    public function build($type, $order, $recipientName)
    {
        switch ($type) {
            case self::ORDER_CONFIRMATION:
                return $this->buildOrderConfirmation($order, $recipientName);
            default:
                throw new InvalidArgumentException('Unsupported notification type: ' . $type);
        }
    }

    private function buildOrderConfirmation($order, $recipientName)
    {
        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => 'Your Gainaloe.com order ' . $order->id . ' is Confirmed',
            'WelcomeMessage' => 'Hello ' . $recipientName . '<br>',
            'emailBody' => 'Your Order Was Placed Successfully<br>
                <p>Thank you for your order. WeÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢ll send a confirmation when your order ships. Your estimated delivery date is 3-5 working days. If you would like to view the status of your order or make any changes to it, please visit Your Orders on <a href="https://www.gainaloe.com">Gainaloe.com</a></p>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>',
        ];
    }
}
