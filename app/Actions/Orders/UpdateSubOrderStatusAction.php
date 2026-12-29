<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Models\OrderItem;
use App\Models\SubOrder;
use App\Notifications\SubOrderStatusNotification;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class UpdateSubOrderStatusAction
{
    public function __construct(private readonly RefundAction $refund) {}

    public function execute(SubOrder $subOrder, SubOrderStatus $next, ?string $cargoCompany = null, ?string $trackingNumber = null): SubOrder
    {
        $updated = DB::transaction(function () use ($subOrder, $next, $cargoCompany, $trackingNumber) {
            $locked = SubOrder::query()->lockForUpdate()->findOrFail($subOrder->id);

            if ($locked->order->payment_status === PaymentStatus::Pending) {
                throw new MarketplaceException('Bu siparişin ödemesi henüz tamamlanmadı.');
            }

            if (! $locked->status->canTransitionTo($next)) {
                throw new MarketplaceException("Geçersiz durum geçişi: {$locked->status->label()} → {$next->label()}.");
            }

            $locked->status = $next;

            if ($next === SubOrderStatus::Shipped) {
                if (! $cargoCompany || ! $trackingNumber) {
                    throw new MarketplaceException('Kargoya vermek için kargo firması ve takip numarası gerekli.');
                }
                $locked->cargo_company = $cargoCompany;
                $locked->tracking_number = $trackingNumber;
            }

            if ($next === SubOrderStatus::Delivered) {
                $locked->delivered_at = now();
            }

            if ($next === SubOrderStatus::Cancelled) {
                $locked->items()->get()->each(
                    fn (OrderItem $item) => $item->variant?->increment('stock', $item->quantity),
                );
                $this->refund->execute(
                    $locked->order,
                    Money::toKurus($locked->subtotal) - Money::toKurus($locked->discount) + Money::toKurus($locked->shipping),
                );
                $locked->commission_amount = '0.00';
            }

            $locked->save();

            return $locked;
        });

        $updated->order->user->notify(new SubOrderStatusNotification($updated));

        return $updated;
    }
}
