<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\HostedPaymentGateway;
use App\Services\OrderNotifier;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

/**
 * Ödeme sayfasından dönüşte sonucu iyzico'dan sorar ve siparişi kesinleştirir.
 * Tarayıcıdan gelen bilgiye güvenilmez; aynı dönüş birden çok kez gelse de sonuç değişmez.
 */
class FinishHostedPaymentAction
{
    public function __construct(
        private readonly FailPaymentAction $fail,
        private readonly OrderNotifier $notifier,
    ) {}

    public function execute(Payment $payment, HostedPaymentGateway $gateway): Order
    {
        if (in_array($payment->status, ['successful', 'refunded'], true)) {
            return $payment->order;
        }

        $result = $gateway->verify((string) $payment->transaction_id);
        $matches = $result->reference === $payment->order->order_number
            && $result->amount === Money::toKurus($payment->order->total);

        if (! $result->successful) {
            $this->fail->execute($payment->order);

            return $payment->order->refresh();
        }

        $confirmed = DB::transaction(function () use ($payment, $result, $matches) {
            $order = Order::query()->lockForUpdate()->findOrFail($payment->order_id);
            $payment->refresh();

            // Eş zamanlı ikinci dönüş: iş zaten yapılmış.
            if (in_array($payment->status, ['successful', 'refunded'], true)) {
                return null;
            }

            if (! $matches || $order->payment_status !== PaymentStatus::Pending) {
                return false;
            }

            $payment->update(['status' => 'successful', 'raw_response' => $result->raw]);
            $order->update(['payment_status' => PaymentStatus::Paid]);

            return true;
        });

        if ($confirmed === true) {
            $this->notifier->paid($payment->order->refresh());
        }

        if ($confirmed === false) {
            // Süresi dolmuş sipariş ya da uyuşmayan tutar: para müşteride kalmalı.
            $gateway->refund($result->transactionId, (int) $result->amount);
            $payment->update(['status' => 'refunded', 'raw_response' => $result->raw]);
            $this->fail->execute($payment->order);
        }

        return $payment->order->refresh();
    }
}
