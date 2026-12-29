<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Http\Requests\OrderProceedRequest;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\Auth;
use App\Notifications\Notification;
use App\Notifications\NotificationMessageBuilder;
use InvalidArgumentException;
use Session;

class bookingService
{
    protected $notification;
    protected $cartService;
    protected $orderRepository;

    public function __construct(Notification $notification, cartService $cartService, OrderRepository $orderRepository)
    {
        $this->notification = $notification;
        $this->cartService = $cartService;
        $this->orderRepository = $orderRepository;
    }

    public function proceedOrder(OrderProceedRequest $request)
    {
        if (!session('cart')) {
            throw new InvalidArgumentException("cart not found ");
        }
        $deliveryDetails = $this->getDeliveryDetails($request);
        $p_method = $deliveryDetails['Payment_Method'];
        $cartDetails = $this->cartService->getCartDetails();
        $Amount = $this->getTotal($cartDetails);
        
        /*Order Details Ends Here*/
        $Order = $this->orderRepository->create(array(
            'Customer_Emailid' => Auth::user()->email,
            'Delivery_Address' => $deliveryDetails['Delivery_Address'],
            'Order_Details' => $cartDetails['order_details'],
            'Coupen_Code' => session('promocode'),
            'Amount' => $Amount,
            'paymentmode' => $p_method,
        ));
        $order_id = $Order?->id;

        if ($p_method == PaymentMethod::ONLINE) {
            return array('paymentmode' => $p_method, 'order_id' =>  $order_id );
        }

        $this->notification->send(NotificationMessageBuilder::ORDER_CONFIRMATION, $Order, Auth::user()->name);

        Session::forget(['cart','discount','promocode']);
        session()->flash('success', 'Session data  is Cleared');

        return array('paymentmode' => $p_method, 'order_id' => $order_id);
    }

    private function getTotal(array $cartDetails)
    {
        $total = $cartDetails['total'];
        $delivery_charges = $cartDetails['delivery_charges'];
        $discount_amount = session('promocode') ? session('discount') * $total / 100 : 0;

        return $total + $delivery_charges - $discount_amount;
    }

    private function getDeliveryDetails(OrderProceedRequest $request)
    {
        /* Delivery Details*/
        $address1 = $request->input('Door_No');
        $address2 = $request->input('LandMark');
        $city = $request->input('city');
        $state = $request->input('state');
        $pincode = $request->input('pincode');
        $mno = $request->input('mno');
        $alternativemno = $request->input('alternativemno');
        $country = $request->input('country');

        $Delivery_Address = $address1 . ',' . $address2 . '<br>' . $city . ',' . $state . ',' . $country . '<br>' . $pincode . ',' . $mno . ',' . $alternativemno;
        $p_method = $request->input('Payment_Method');

        return array(
            'Delivery_Address' => $Delivery_Address,
            'Payment_Method' => $p_method,
        );
    }
}
