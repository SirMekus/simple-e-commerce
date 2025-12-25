<?php
namespace App\Service;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Jobs\LowStockNotificationJob;

class CheckoutService
{
    public function checkout(User $user)
    {
        $cart = $user->cart()->with('items.product')->first();

        DB::transaction(function () use ($cart, $user) {
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cart->items->sum(
                    fn ($item) => $item->quantity * $item->product->price
                ),
            ]);

            foreach ($cart->items as $item) {
                $item->product->decrement('quantity', $item->quantity);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                if (
                    $item->product->quantity <=
                    $item->product->low_stock_threshold
                ) {
                    LowStockNotificationJob::dispatch($item->product);
                }
            }

            $cart->items()->delete();

            // $order = app(CheckoutService::class)->checkout(auth()->user());

            return redirect()->route('orders.show', $order);
        });
    }
}

