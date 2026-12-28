<?php

namespace App\Actions\Sellers;

use App\Enums\ApprovalStatus;
use App\Enums\UserRole;
use App\Models\Seller;
use App\Notifications\SellerReviewedNotification;
use Illuminate\Support\Facades\DB;

class ReviewSellerAction
{
    public function execute(Seller $seller, bool $approve, ?string $reason = null): void
    {
        DB::transaction(function () use ($seller, $approve, $reason) {
            $seller->update([
                'status' => $approve ? ApprovalStatus::Approved : ApprovalStatus::Rejected,
                'rejection_reason' => $approve ? null : $reason,
            ]);

            if (! $seller->user->isAdmin()) {
                $seller->user->forceFill(['role' => $approve ? UserRole::Seller : UserRole::Customer])->save();
            }
        });

        $seller->user->notify(new SellerReviewedNotification($seller));
    }
}
