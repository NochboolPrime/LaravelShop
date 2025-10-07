<?php 
namespace App\Services;

use App\Models\{Cart, CartItem, Product};
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function current(): Cart
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id(), 'status' => 'active']);
        return $cart->load('items.product');
    }

    public function add(Product $product, int $qty = 1): Cart
    {
        $cart = $this->current();
        $item = $cart->items()->firstOrCreate(
            ['product_id' => $product->id],
            ['qty' => 0, 'price' => $product->price]
        );
        $item->qty += $qty;
        $item->price = $product->price;
        $item->save();

        return $cart->refresh();
    }

    public function updateItem(CartItem $item, int $qty): Cart
    {
        $item->qty = max(1, $qty);
        $item->save();
        return $this->current();
    }

    public function removeItem(CartItem $item): Cart
    {
        $item->delete();
        return $this->current();
    }

    public function clear(): Cart
    {
        $cart = $this->current();
        $cart->items()->delete();
        return $cart->refresh();
    }
}
