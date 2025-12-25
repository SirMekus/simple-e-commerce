<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class Products extends Component
{
    public function addToCart(Product $product)
    {
        $cart = request()->user()->cart()->firstOrCreate([]);

        $item = $cart->items()->firstOrCreate(
            ['product_id' => $product->id],
            ['quantity' => 0]
        );

        if ($product->quantity <= $item->quantity) {
            return;
        }

        $item->increment('quantity');

        session()->flash('success', "{$product->name} added to cart.");
    }
    
    public function render()
    {
        // dd(Product::where('quantity', '>', 0)->get());
        // $products = Product::where('quantity', '>', 0)->get();
        // dd($products[0]->image);
        return view('livewire.products', [
            'products' => Product::where('quantity', '>', 0)->get()
        ]);
    }
}
