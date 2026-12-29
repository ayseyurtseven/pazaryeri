<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Refunded = 'refunded';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Ödeme bekliyor',
            self::Paid => 'Ödendi',
            self::Refunded => 'İade edildi',
            self::Failed => 'Ödenmedi',
        };
    }
}
