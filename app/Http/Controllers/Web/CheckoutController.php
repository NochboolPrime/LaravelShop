<?php 
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Checkout\OrderStoreRequest;
use App\Services\{CartService, CheckoutService};
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cartService, private CheckoutService $checkoutService) {}

    public function index() {
        $cart = $this->cartService->current();
        return view('checkout.index', compact('cart'));
    }

    public function store(OrderStoreRequest $request) {
        $cart = $this->cartService->current();
        $order = $this->checkoutService->createOrder(array_merge($request->validated(), [
            'user_id' => Auth::id(),
        ]), $cart);

        return redirect()->route('home')->with('status', 'Заказ оформлен #' . $order->id);
    }
}
