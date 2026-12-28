<?php

namespace App\Enums;

enum SubOrderStatus: string
{
    case Pending = 'pending';
    case Preparing = 'preparing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Returned = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Onay bekliyor',
            self::Preparing => 'Hazırlanıyor',
            self::Shipped => 'Kargoya verildi',
            self::Delivered => 'Teslim edildi',
            self::Cancelled => 'İptal edildi',
            self::Returned => 'İade edildi',
        };
    }

    /**
     * Bu durumdan geçilebilecek durumlar.
     *
     * @return list<self>
     */
    public function transitions(): array
    {
        return match ($this) {
            self::Pending => [self::Preparing, self::Cancelled],
            self::Preparing => [self::Shipped, self::Cancelled],
            self::Shipped => [self::Delivered],
            self::Delivered => [self::Returned],
            self::Cancelled, self::Returned => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->transitions(), true);
    }

    /**
     * Satıcının panelden seçebileceği durumlar (iade, iade talebi üzerinden yürür).
     *
     * @return list<self>
     */
    public function sellerTransitions(): array
    {
        return array_values(array_filter($this->transitions(), fn (self $status) => $status !== self::Returned));
    }
}
