<?php 
namespace App\Services;

use App\Models\{Order, OrderItem, Profile};
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function createOrder(array $data, $cart)
    {
        return DB::transaction(function () use ($data, $cart) {
            $profile = isset($data['profile_id']) ? Profile::find($data['profile_id']) : null;

            $order = Order::create([
                'user_id' => $data['user_id'] ?? null,
                'profile_id' => $profile?->id,
                'status' => 'pending',
                'total' => $cart->total(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->price,
                    'qty' => $item->qty,
                ]);
            }

            $cart->items()->delete();
            $cart->status = 'converted';
            $cart->save();

            return $order->load('items');
        });
    }
}
