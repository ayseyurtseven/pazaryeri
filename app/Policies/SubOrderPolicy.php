<?php

namespace App\Policies;

use App\Models\SubOrder;
use App\Models\User;

class SubOrderPolicy
{
    /** Satıcı yalnızca kendi alt siparişini yönetir. */
    public function manage(User $user, SubOrder $subOrder): bool
    {
        return $user->isApprovedSeller() && $user->seller?->id === $subOrder->seller_id;
    }

    /** Müşteri kendi siparişini iptal edebilir (durum kuralını enum denetler). */
    public function cancel(User $user, SubOrder $subOrder): bool
    {
        return $user->id === $subOrder->order->user_id;
    }
}
