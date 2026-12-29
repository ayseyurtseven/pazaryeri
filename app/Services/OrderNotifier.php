<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SubOrder;
use App\Notifications\NewSubOrderNotification;
use App\Notifications\OrderPlacedNotification;

/** Ödemesi alınan siparişi müşteriye ve satıcılara bildirir. */
class OrderNotifier
{
    public function paid(Order $order): void
    {
        $order->user->notify(new OrderPlacedNotification($order));
        $order->subOrders()->with('seller.user')->get()
            ->each(fn (SubOrder $subOrder) => $subOrder->seller->user->notify(new NewSubOrderNotification($subOrder)));
    }
}
