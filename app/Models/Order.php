<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\OrderStatus;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'status'
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
        ];
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->setAttribute('code', Str::random(8));
        });
    }

    public function total(): Attribute
	{
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
	}

    protected function totalFormatted(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $defaultCurrency = $this->items[0]->product?->currency?->symbol() ?? Currency::NGN->symbol();
                return $defaultCurrency.number_format($this->total, 2);
            },
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // protected function priceFormatted(): Attribute
    // {
    //     return Attribute::make(
    //         get: function (): string {
    //             return $this->currency->symbol().number_format($this->total, 2);
    //         },
    //     );
    // }
}
