<?php

namespace App\Services;

use App\Models\Order;
use App\Notifications\Notification;
use App\Notifications\NotificationMessageBuilder;
use App\Repositories\OrderRepository;
use App\User;
use Illuminate\Support\Facades\Auth;

class AdminOrderStatusService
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

    public function updateShippingStatus($id, $shippingStatus)
    {
        $order = $this->orderRepository->findById($id);
        $this->orderRepository->update($order, ['Shipping_Status' => $shippingStatus]);

        $this->notification->send(
            NotificationMessageBuilder::ORDER_SHIPPED,
            $order,
            $this->getUserName($order)
        );
    }

    public function updateDeliveryStatus($id)
    {
        $order = $this->orderRepository->findById($id);
        $this->orderRepository->update($order, ['Delivery_Status' => $this->getCurrentTime()]);

        $this->notification->send(
            NotificationMessageBuilder::ORDER_DELIVERED,
            $order,
            $this->getUserName($order)
        );
    }

    public function updatePaymentStatus($id, $paymentStatus)
    {
        $order = $this->orderRepository->findById($id);
        $this->orderRepository->update($order, [
            'p_status' => $paymentStatus,
            'p_status_Updated_By' => Auth::user()->email,
        ]);
    }

    public function updatePaymentMode($id, $paymentMode)
    {
        $order = $this->orderRepository->findById($id);
        $this->orderRepository->update($order, ['paymentmode' => $paymentMode]);
    }

    public function cancelOrder($id)
    {
        $order = $this->orderRepository->findById($id);
        $cancelledOn = $this->getCurrentTime();
        $this->orderRepository->update($order, [
            'Order_Cancel_Status' => 1,
            'Order_Cancelled_On' => $cancelledOn,
        ]);

        $this->notification->send(
            NotificationMessageBuilder::ADMIN_ORDER_CANCELLED,
            $order,
            $this->getUserName($order),
            ['cancelled_on' => $cancelledOn]
        );
    }

    public function recancelOrder($id)
    {
        $order = $this->orderRepository->findById($id);
        $this->orderRepository->update($order, [
            'Order_Cancel_Status' => 0,
            'Order_Cancelled_On' => null,
        ]);
    }

    private function getCurrentTime()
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
