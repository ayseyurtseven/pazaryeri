<?php

namespace App\Policies;

use App\Models\OrderItem;
use App\Models\User;

class OrderItemPolicy
{
    /** İade ve yorum: yalnızca ürünü satın alan müşteri. */
    public function afterSales(User $user, OrderItem $item): bool
    {
        return $user->id === $item->subOrder->order->user_id;
    }

    public function resolveReturn(User $user, OrderItem $item): bool
    {
        return $user->isApprovedSeller() && $user->seller?->id === $item->subOrder->seller_id;
    }
}
