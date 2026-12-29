<?php
namespace App\Http\Controllers\ProductOrdering;

    use App\Enums\PaymentMethod;
    use Illuminate\Http\Request;
    use App\Http\Requests\OrderProceedRequest;
    use App\Http\Controllers\Controller;
    use App\Services\bookingService;
    use App\Services\PromoCodeService;


    class bookingController extends Controller
    {
        protected $bookingService;
        protected $promoCodeService;

        public function __construct(bookingService $bookingService, PromoCodeService $promoCodeService)
        {
            $this->bookingService = $bookingService;
            $this->promoCodeService = $promoCodeService;
        }

        public function opencheckoutpage()
        {
            return view('Product-Order-Screens.checkout');
        }

        public function Shipping_Payment_Screen()
        {
            return view('Product-Order-Screens.Shipping_Payment_Screen');
        }

        public function apply_promo_code(Request $request)
        {
            if ($this->promoCodeService->apply_promo_code($request)) {
                return redirect()->back();
            }

            return redirect()->back()->with('invalid', 'You Entered Invalid Promo Code');
        }

        public function order_proceed(OrderProceedRequest $request)
        {
            $result = $this->bookingService->order_proceed($request);
           
            if ($result['paymentmode'] == PaymentMethod::ONLINE) {
                return redirect('proceed_to_Payment/'.$result['order_id']);
            }

            return redirect('/Orders')->with('status', 'Order Placed Succesfully!');
        }
    }
