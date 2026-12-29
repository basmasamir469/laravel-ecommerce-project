<?php

namespace App\Notifications;

use InvalidArgumentException;

class NotificationMessageBuilder
{
    const ORDER_CONFIRMATION = 'order_confirmation';
    const PAYMENT_SUCCESS = 'payment_success';
    const PAYMENT_FAILURE = 'payment_failure';

    public function build($type, $order, $recipientName, array $context = [])
    {
        switch ($type) {
            case self::ORDER_CONFIRMATION:
                return $this->buildOrderConfirmation($order, $recipientName);
            case self::PAYMENT_SUCCESS:
                return $this->buildPaymentSuccess($order, $recipientName, $context);
            case self::PAYMENT_FAILURE:
                return $this->buildPaymentFailure($order, $recipientName, $context);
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

    private function buildPaymentSuccess($order, $recipientName, array $context)
    {
        $amount = isset($context['amount']) ? $context['amount'] : $order->Amount;
        $status = isset($context['status']) ? $context['status'] : 'success';

        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => 'Your Gainaloe.com Order Payment ' . $order->id . ' is Successfully Paid',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => '<p>Your Payment ' . $amount . ' towards Order ' . $order->id . 'is Successfully Paid . Your Order is Confirmed. Estimated Delivery 3-5 Working days</p>
                <br>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>
                <p><strong>Payment Status:</strong>' . $status . '</p>',
        ];
    }

    private function buildPaymentFailure($order, $recipientName, array $context)
    {
        $amount = isset($context['amount']) ? $context['amount'] : $order->Amount;
        $status = isset($context['status']) ? $context['status'] : 'failed';
        $paymentUrl = 'https://www.gainaloe.com/proceed_to_Payment/' . $order->id;

        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => 'Your Gainaloe Order ' . $order->id . ' Payment is Failed',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => '<p>Your Payment ' . $amount . ' towards Order ' . $order->id . 'is failed. <br>
                You Can Try Again by using the following link: <br>
                <a href="' . $paymentUrl . '">' . $paymentUrl . '</a></p>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>
                <p><strong>Payment Status:</strong>' . $status . '</p>',
        ];
    }
}
