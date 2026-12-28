<?php

namespace App\Actions\Orders;

use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;

class SubmitReviewAction
{
    public function execute(User $user, OrderItem $item, int $rating, ?string $comment): Review
    {
        if ($item->subOrder->status !== SubOrderStatus::Delivered || ! $item->variant) {
            throw new MarketplaceException('Yalnızca teslim edilmiş ürünleri değerlendirebilirsin.');
        }

        // Yorum değişince tekrar yönetici onayına düşer.
        return Review::updateOrCreate(
            ['user_id' => $user->id, 'product_id' => $item->variant->product_id],
            ['order_item_id' => $item->id, 'rating' => $rating, 'comment' => $comment, 'is_approved' => false],
        );
    }
}
