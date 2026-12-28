<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Support\Money;

/** İade edilen tutarı siparişe işler. Tamamı iade edilirse ödeme durumu "iade" olur. */
class RefundAction
{
    public function execute(Order $order, int $amount): void
    {
        $order = Order::query()->lockForUpdate()->findOrFail($order->id);
        $total = Money::toKurus($order->total);
        $refunded = min($total, Money::toKurus($order->refunded_total) + $amount);

        $order->update([
            'refunded_total' => Money::toDecimal($refunded),
            'payment_status' => $refunded >= $total ? PaymentStatus::Refunded : $order->payment_status,
        ]);

        $order->payments()->create([
            'provider' => $order->payments()->oldest('id')->value('provider') ?? 'demo',
            'transaction_id' => 'IADE-'.$order->order_number.'-'.now()->format('His'),
            'amount' => Money::toDecimal(-$amount),
            'status' => 'refunded',
        ]);
    }
}
