<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /** Satıcı yalnızca kendi ürününü düzenleyebilir ve silebilir. */
    public function manage(User $user, Product $product): bool
    {
        return $user->isApprovedSeller() && $user->seller?->id === $product->seller_id;
    }
}
