<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus:int
{
    case PENDING_PAYMENT = 1;
    case CONFIRMED_PAYMENT = 2;
    case COMPLETED = 3;
    case CANCELLED = 4;

    public function getDescription(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => 'pending',
            self::CONFIRMED_PAYMENT => 'confirmed',
            self::COMPLETED => 'completed',
            self::CANCELLED => 'cancelled',
            default => 'Unknown'
        };
    }
}
