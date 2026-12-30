<?php

namespace App\Notifications;

use InvalidArgumentException;

class NotificationMessageBuilder
{
    const ORDER_CONFIRMATION = 'order_confirmation';
    const PAYMENT_SUCCESS = 'payment_success';
    const PAYMENT_FAILURE = 'payment_failure';
    const CUSTOMER_ORDER_CANCELLED = 'customer_order_cancelled';
    const ORDER_SHIPPED = 'order_shipped';
    const ORDER_DELIVERED = 'order_delivered';
    const ADMIN_ORDER_CANCELLED = 'admin_order_cancelled';
    const CONTACT_MESSAGE = 'contact_message';

    public function build($type, $order, $recipientName, array $context = [])
    {
        switch ($type) {
            case self::ORDER_CONFIRMATION:
                return $this->buildOrderConfirmation($order, $recipientName);
            case self::PAYMENT_SUCCESS:
                return $this->buildPaymentSuccess($order, $recipientName, $context);
            case self::PAYMENT_FAILURE:
                return $this->buildPaymentFailure($order, $recipientName, $context);
            case self::CUSTOMER_ORDER_CANCELLED:
                return $this->buildCustomerOrderCancelled($order, $recipientName);
            case self::ORDER_SHIPPED:
                return $this->buildOrderShipped($order, $recipientName);
            case self::ORDER_DELIVERED:
                return $this->buildOrderDelivered($order, $recipientName);
            case self::ADMIN_ORDER_CANCELLED:
                return $this->buildAdminOrderCancelled($order, $recipientName, $context);
            case self::CONTACT_MESSAGE:
                return $this->buildContactMessage($recipientName, $context);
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

    private function buildCustomerOrderCancelled($order, $recipientName)
    {
        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'sender_name' => 'CodeTalentum',
            'subject' => 'Hey' . $recipientName . ' Your  Order No: ' . $order->id . ' Was Cancelled Succesfully',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => 'The Following Order is Cancelled Succesfully <br>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>
                <p><strong>Payment Status:</strong>' . $order->p_status . '</p>',
        ];
    }

    private function buildOrderShipped($order, $recipientName)
    {
        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => ' Your Gainaloe.com order ' . $order->id . ' is Shipped',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => '<p>Your Order has been Shipped. Your estimated delivery date is 3-5 working days. If you would like to view the status of your order or make any changes to it, please visit Your Orders on <a href="https://www.gainaloe.com">Gainaloe.com</a></p><br>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>
                <p><strong>Payment Status:</strong>' . $order->p_status . '</p>',
        ];
    }

    private function buildOrderDelivered($order, $recipientName)
    {
        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => 'Your Gainaloe.com order ' . $order->id . ' is Delivered',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => '<p>Your Order has been delivered!<br>  </p>
                <h4>Your Feed Back Matters a Lot! </h4>
                <p> Kindly Share your feed back by using the following link <br>
                <a href="#">Google Form Link</a></p>',
        ];
    }

    private function buildAdminOrderCancelled($order, $recipientName, array $context)
    {
        $cancelledOn = isset($context['cancelled_on']) ? $context['cancelled_on'] : '';

        return [
            'recipient' => $order->Customer_Emailid,
            'recipient_name' => $recipientName,
            'subject' => 'Your Gainaloe.com order ' . $order->id . ' is Cancelled',
            'WelcomeMessage' => 'Hello ' . $recipientName,
            'emailBody' => '<p>Your Order Was Cancelled Successfully on ' . $cancelledOn . '<br>
                As per Your Request, we have cancelled your Order. If you paid any payment with us, it will be refunded within 2-3 Working Days...</p>
                <h4>Order Details: </h4><p> Order No:' . $order->id . $order->Order_Details . '</p>
                <p><strong>Delivery Address:</strong>' . $order->Delivery_Address . '</p>
                <p><strong>Total Amount:</strong>' . $order->Amount . '</p>
                <p><strong>Payment Method:</strong>' . $order->paymentmode . '</p>
                <p><strong>Payment Status:</strong>' . $order->p_status . '</p>',
        ];
    }

    private function buildContactMessage($recipientName, array $context)
    {
        $name = isset($context['name']) ? $context['name'] : '';
        $email = isset($context['email']) ? $context['email'] : '';
        $subject = isset($context['subject']) ? $context['subject'] : '';
        $message = isset($context['message']) ? $context['message'] : '';

        return [
            'recipient' => 'rahulvijayanagaram@gmail.com',
            'recipient_name' => $recipientName,
            'sender_name' => 'CodeTalentum',
            'subject' => 'Hello Admin New Mail From your Client/Customer:' . $subject,
            'WelcomeMessage' => 'Hello Admin',
            'emailBody' => 'I am ' . $name . '<br>
                <p><strong>My Query/Message: </strong> :' . $message . '</p> <br>
                <strong>My Emailid: </strong>' . $email . '<br>',
        ];
    }
}
