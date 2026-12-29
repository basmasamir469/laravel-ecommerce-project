<?php

namespace App\Http\Controllers\ProductOrdering;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Services\cartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(cartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        return view('Product-Order-Screens.Cart');
    }

    public function addtocart(CartItemRequest $request)
    {
        return response()->json([
            'status' => $this->cartService->addToCart(
                $request->input('product_id'),
                $request->input('quantity')
            ),
        ]);
    }

    public function alter_quantity(CartItemRequest $request)
    {
        $status = $this->cartService->alterQuantity(
            $request->input('product_id'),
            $request->input('quantity')
        );

        return response()->json(['status' => $status]);
    }

    public function remove(Request $request)
    {
        if ($request->input('id')) {
            $this->cartService->remove($request->input('id'));
            session()->flash('success', 'Product removed successfully');
        }

        return back()->with('status', 'Quantity is Increased');
    }

    public function clear()
    {
        $this->cartService->clear();
        session()->flash('success', 'Cart is Cleared');

        return back()->with('cartclear', 'Cart is Cleared');
    }
}
