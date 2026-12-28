<?php

namespace App\Actions\Sellers;

use App\Enums\ApprovalStatus;
use App\Enums\SubOrderStatus;
use App\Models\SellerPayout;
use App\Models\SubOrder;
use App\Support\Money;
use Carbon\CarbonImmutable;

/** Bir ayda teslim edilen siparişlerden satıcı hakedişlerini hesaplar. Ödenmiş hakedişe dokunmaz. */
class GeneratePayoutsAction
{
    public function execute(CarbonImmutable $month): int
    {
        $period = $month->format('Y-m');
        $count = 0;

        $groups = SubOrder::query()
            ->with('items.returnRequest')
            ->where('status', SubOrderStatus::Delivered)
            ->whereBetween('delivered_at', [$month->startOfMonth(), $month->endOfMonth()])
            ->get()
            ->groupBy('seller_id');

        foreach ($groups as $sellerId => $subOrders) {
            $gross = $subOrders->sum(fn (SubOrder $subOrder) => self::grossOf($subOrder));
            $commission = $subOrders->sum(fn (SubOrder $subOrder) => Money::toKurus($subOrder->commission_amount));

            $payout = SellerPayout::firstOrNew(['seller_id' => $sellerId, 'period' => $period]);
            if ($payout->paid_at) {
                continue;
            }

            $payout->fill([
                'gross' => Money::toDecimal($gross),
                'commission' => Money::toDecimal($commission),
                'net' => Money::toDecimal($gross - $commission),
            ])->save();
            $count++;
        }

        return $count;
    }

    /**
     * Satıcının cirosu: iade edilmeyen ürünler + kargo (kargoyu satıcı öder).
     * Kupon indirimini platform karşılar, satıcıdan kesilmez.
     */
    public static function grossOf(SubOrder $subOrder): int
    {
        return Money::toKurus($subOrder->shipping) + $subOrder->items
            ->reject(fn ($item) => $item->returnRequest?->status === ApprovalStatus::Approved)
            ->sum(fn ($item) => Money::toKurus($item->price) * $item->quantity);
    }
}
