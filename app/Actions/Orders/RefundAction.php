<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Exceptions\MarketplaceException;
use App\Models\Order;
use App\Payments\PaymentGateway;
use App\Support\Money;

/** İade edilen tutarı siparişe işler. Tamamı iade edilirse ödeme durumu "iade" olur. */
class RefundAction
{
    public function __construct(private readonly PaymentGateway $gateway) {}

    public function execute(Order $order, int $amount): void
    {
        $order = Order::query()->lockForUpdate()->findOrFail($order->id);
        $total = Money::toKurus($order->total);
        $refunded = min($total, Money::toKurus($order->refunded_total) + $amount);

        $order->update([
            'refunded_total' => Money::toDecimal($refunded),
            'payment_status' => $refunded >= $total ? PaymentStatus::Refunded : $order->payment_status,
        ]);

        $payment = $order->payments()->where('status', 'successful')->oldest('id')->first();

        // Gerçek sağlayıcıda para da iade edilir; hata olursa çağıran transaction geri alınır.
        if ($payment && $amount > 0 && $payment->provider !== 'demo') {
            if ($payment->provider !== $this->gateway->name()) {
                throw new MarketplaceException("Bu ödeme {$payment->provider} ile alınmış; iade için aynı sağlayıcı açık olmalı.");
            }
            $this->gateway->refund((string) ($payment->raw_response['paymentId'] ?? ''), $amount);
        }

        $order->payments()->create([
            'provider' => $payment->provider ?? 'demo',
            'transaction_id' => 'IADE-'.$order->order_number.'-'.now()->format('His'),
            'amount' => Money::toDecimal(-$amount),
            'status' => 'refunded',
        ]);
    }
}
