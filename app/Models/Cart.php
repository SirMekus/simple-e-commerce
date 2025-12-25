<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    protected function total(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $defaultCurrency = $this->items[0]->product?->currency?->symbol() ?? Currency::NGN->symbol();

                return $defaultCurrency. number_format($this->items->sum(fn($item) => $item->quantity * $item->product->price), 2);
            },
        );
    }
}
