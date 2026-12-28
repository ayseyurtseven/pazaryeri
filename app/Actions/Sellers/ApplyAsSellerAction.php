<?php

namespace App\Actions\Sellers;

use App\Enums\ApprovalStatus;
use App\Exceptions\MarketplaceException;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Str;

class ApplyAsSellerAction
{
    /** @param array<string, mixed> $data SellerApplicationRequest'ten gelen doğrulanmış veri */
    public function execute(User $user, array $data): Seller
    {
        $seller = $user->seller()->first();

        if ($seller && $seller->status !== ApprovalStatus::Rejected) {
            throw new MarketplaceException('Zaten bir satıcı başvurun var.');
        }

        $seller ??= new Seller(['user_id' => $user->id, 'slug' => Str::slug($data['store_name']).'-'.Str::lower(Str::random(4))]);
        $seller->fill([...$data, 'status' => ApprovalStatus::Pending, 'rejection_reason' => null])->save();

        return $seller;
    }
}
