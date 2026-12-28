<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Money;

class OrderPlacedNotification extends MarketplaceNotification
{
    public function __construct(public Order $order) {}

    public function title(): string
    {
        return "Siparişin alındı: {$this->order->order_number}";
    }

    public function body(): string
    {
        return Money::format($this->order->total).' tutarındaki siparişin alındı. Satıcılar hazırlamaya başlayınca haber vereceğiz.';
    }

    public function url(): string
    {
        return route('orders.show', $this->order);
    }
}
