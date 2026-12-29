<?php

namespace App\Services;

use App\Models\Order;
use App\Notifications\Notification;
use App\Notifications\NotificationMessageBuilder;
use App\Repositories\OrderRepository;
use App\User;

class OrderStatusService
{
    protected $orderRepository;
    protected $notification;

    public function __construct(OrderRepository $orderRepository, Notification $notification)
    {
        $this->orderRepository = $orderRepository;
        $this->notification = $notification;
    }

    public function getOrder($id)
    {
        return $this->orderRepository->findById($id);
    }

    public function cancelCustomerOrder($id)
    {
        $order = $this->orderRepository->findById($id);
        $cancelledOn = $this->getCancellationTime();
        $this->orderRepository->update($order, [
            'Order_Cancel_Status' => 1,
            'Order_Cancelled_On' => $cancelledOn,
        ]);

        $this->notification->send(
            NotificationMessageBuilder::CUSTOMER_ORDER_CANCELLED,
            $order,
            $this->getUserName($order)
        );

        return $order;
    }

    private function getCancellationTime()
    {
        date_default_timezone_set('Asia/Calcutta');

        return date('d-m-Y h:i:s');
    }

    private function getUserName(Order $order)
    {
        $user = User::where('email', '=', $order->Customer_Emailid)->first();

        return $user->name;
    }

}
