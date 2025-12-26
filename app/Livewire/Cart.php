<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use App\Service\CheckoutService;

class Cart extends Component
{
    public function increment(CartItem $item)
    {
        if ($item->quantity >= $item->product->quantity) {
            session()->flash('error', 'Maximum stock reached.');
            return;
        }

        $item->increment('quantity');
    }

    public function decrement(CartItem $item)
    {
        if ($item->quantity <= 1) {
            return;
        }

        $item->decrement('quantity');
    }
    
    public function updateQuantity(CartItem $item, $quantity)
    {
        $quantity = max(1, (int) $quantity);

        if ($quantity > $item->product->quantity) {
            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem(CartItem $item)
    {
        $item->delete();
        $this->dispatch('cartUpdated')->to(CartIndicator::class);
        session()->flash('success', 'Item removed from cart.');
    }

    public function checkout()
    {
        if (
            ! request()->user()->cart ||
            request()->user()->cart->items->isEmpty()
        ) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        $order = app(CheckoutService::class)->checkout(request()->user());

        $this->dispatch('cartUpdated')->to(CartIndicator::class);

        return redirect()->route('orders.show', $order);
    }
    
    public function render()
    {
        return view('livewire.cart', [
            'cart' => request()->user()
                ->cart()
                ->with('items.product')
                ->first()
        ]);
    }
}
