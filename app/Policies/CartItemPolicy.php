<?php

namespace App\Policies;

use App\Models\CartItem;
use App\Models\User;
use App\Services\CartService;

class CartItemPolicy
{
    public function __construct(private readonly CartService $carts) {}

    /** Misafir de kendi (oturumundaki) sepetini değiştirebilir; bu yüzden kullanıcı boş olabilir. */
    public function manage(?User $user, CartItem $item): bool
    {
        return $this->carts->find($user)?->id === $item->cart_id;
    }
}
