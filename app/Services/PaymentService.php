<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use App\Notifications\Notification;
use App\Notifications\NotificationMessageBuilder;
use App\Repositories\OrderRepository;
use App\Repositories\TransactionRepository;
use App\User;
use Illuminate\Http\Request;
use Session;

class PaymentService
{
    protected $paymentGateway;
    protected $notification;
    protected $orderRepository;
    protected $transactionRepository;

    public function __construct(
        PaymentGateway $paymentGateway,
        Notification $notification,
        OrderRepository $orderRepository,
        TransactionRepository $transactionRepository
    ) {
        $this->paymentGateway = $paymentGateway;
        $this->notification = $notification;
        $this->orderRepository = $orderRepository;
        $this->transactionRepository = $transactionRepository;
    }

    public function proceedToPayment($id)
    {
        $order = Order::where('id', '=', $id)->first();
        $parameters = [
            'txnid' => substr(hash('sha256', mt_rand() . microtime()), 0, 20),
            'amount' => $order->Amount,
            'email' => $order->Customer_Emailid,
            'udf1' => $order->id,
            'phone' => '22',
            'firstname' => 'd',
            'productinfo' => 'sd',
            'key' => '6pDG59IB',
            'service_provider' => 'payu_paisa',
            'curl' => url('payu/response'),
        ];

        return $this->paymentGateway->process($parameters);
    }

    public function handleResponse(Request $request)
    {
        $response = $this->paymentGateway->response($request);

        $orderId = $response['udf1'];
        $order = Order::find($orderId);

        $isSuccess = $this->isPaymentSuccessful($response);

        if ($isSuccess) {
            $this->orderRepository->updatePaymentStatus($order, $response['status']);
        }

        $this->storeTransaction($response, $order);

        $this->sendPaymentNotification($response, $order, $isSuccess);

        $this->clearPaymentSession($isSuccess);

        return [
            'success' => $isSuccess,
            'order_id' => $orderId,
        ];
    }

    private function isPaymentSuccessful(array $response): bool
    {
        return $response['status'] === 'success'
            && $response['unmappedstatus'] === 'captured';
    }

    private function storeTransaction(array $response, Order $order): void
    {
        $this->transactionRepository->create([
            'TXNID' => $response['txnid'],
            'Oder_No' => $order->id,
            'email' => $order->Customer_Emailid,
            'amount' => $response['amount'],
            'status' => $response['status'],
        ]);
    }

    private function sendPaymentNotification(
        array $response,
        Order $order,
        bool $isSuccess
    ): void {
        $user = User::where('email', $order->Customer_Emailid)->first();

        $messageType = $isSuccess
            ? NotificationMessageBuilder::PAYMENT_SUCCESS
            : NotificationMessageBuilder::PAYMENT_FAILURE;

        $this->notification->send(
            $messageType,
            $order,
            $user?->name,
            [
                'amount' => $response['amount'],
                'status' => $response['status'],
            ]
        );
    }

    private function clearPaymentSession(bool $isSuccess): void
    {
        $data = ['cart', 'discount', 'promocode'];

        if ($isSuccess) {
            $data[] = 'O_id';
            $data[] = 'response';
            $message = ["payment_success" => "payment is succeeded"];
        }

        $message =  ['payment_failure' => 'Your Payment Failed'];

        Session::forget($data);

        session()->flash('success', 'Session data is Cleared');

        session([
            $message,
            'O_id' => session('O_id'),
        ]);

        session()->reflash();
    }
}
