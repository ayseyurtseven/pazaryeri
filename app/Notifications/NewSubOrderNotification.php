<?php

namespace App\Notifications;

use App\Models\SubOrder;
use App\Support\Money;

class NewSubOrderNotification extends MarketplaceNotification
{
    public function __construct(public SubOrder $subOrder) {}

    public function title(): string
    {
        return 'Yeni siparişin var';
    }

    public function body(): string
    {
        return $this->subOrder->order->order_number.' numaralı siparişte '.Money::format($this->subOrder->subtotal).' tutarında satış yaptın.';
    }

    public function url(): string
    {
        return route('seller.orders.index');
    }
}
