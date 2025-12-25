<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;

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
        session()->flash('success', 'Item removed from cart.');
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
