<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class CartIndicator extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    #[On('cartUpdated')]
    public function updateCount()
    {
        $this->count = auth()->check() 
            ? request()->user()->cart?->items()->count() ?? 0
            : 0;
    }
    public function render()
    {
        return view('livewire.cart-indicator');
    }
}
