<?php

namespace App\Actions\Orders;

use App\Enums\ApprovalStatus;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use App\Notifications\ReturnRequestedNotification;
use App\Support\Money;

class RequestReturnAction
{
    public function execute(OrderItem $item, string $reason): ReturnRequest
    {
        $subOrder = $item->subOrder;

        if ($subOrder->status !== SubOrderStatus::Delivered || $subOrder->delivered_at === null) {
            throw new MarketplaceException('Yalnızca teslim edilmiş ürünler iade edilebilir.');
        }

        $days = (int) config('marketplace.return_window_days');
        if ($subOrder->delivered_at->addDays($days)->isPast()) {
            throw new MarketplaceException("İade süresi doldu. Teslimattan sonra {$days} gün içinde talep açılabilir.");
        }

        if ($item->returnRequest()->exists()) {
            throw new MarketplaceException('Bu ürün için zaten bir iade talebin var.');
        }

        $return = $item->returnRequest()->create([
            'reason' => $reason,
            'status' => ApprovalStatus::Pending,
            'refund_amount' => Money::toDecimal($this->refundAmount($item)),
        ]);

        $subOrder->seller->user->notify(new ReturnRequestedNotification($return));

        return $return;
    }

    /** Kupon indiriminin bu ürüne düşen payı iadeden çıkarılır; müşteri ödediğinden fazlasını almaz. */
    private function refundAmount(OrderItem $item): int
    {
        $weights = $item->subOrder->items()->orderBy('id')->get()
            ->mapWithKeys(fn (OrderItem $row) => [$row->id => Money::toKurus($row->price) * $row->quantity])
            ->all();
        $discounts = Money::allocate(Money::toKurus($item->subOrder->discount), $weights);

        return $weights[$item->id] - $discounts[$item->id];
    }
}
