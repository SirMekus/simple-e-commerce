<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class OrderItem extends Model
{
    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
        ];
    }

    public function price(): Attribute
	{
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
	}

    protected function priceFormatted(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                return $this->currency->symbol().number_format($this->price, 2);
            },
        );
    }
}
