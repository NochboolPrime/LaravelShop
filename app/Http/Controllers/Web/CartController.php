<?php 
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index() {
        $cart = $this->cartService->current();
        return view('cart.index', compact('cart'));
    }

    public function add(Product $product, Request $request) {
        $qty = (int)($request->input('qty', 1));
        $cart = $this->cartService->add($product, max(1, $qty));
        return redirect()->route('cart.index');
    }

    public function update(CartItem $item, Request $request) {
        $qty = (int)($request->input('qty', 1));
        $this->cartService->updateItem($item, $qty);
        return back();
    }

    public function remove(CartItem $item) {
        $this->cartService->removeItem($item);
        return back();
    }

    public function clear() {
        $this->cartService->clear();
        return back();
    }
}
