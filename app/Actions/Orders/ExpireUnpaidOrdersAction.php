<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Payments\HostedPaymentGateway;
use App\Payments\PaymentGateway;
use App\Payments\PaymentUnavailableException;

/** Ödeme sayfasında yarım bırakılan siparişleri kapatır; ayrılan stok serbest kalır. */
class ExpireUnpaidOrdersAction
{
    public function __construct(
        private readonly PaymentGateway $gateway,
        private readonly FinishHostedPaymentAction $finish,
        private readonly FailPaymentAction $fail,
    ) {}

    public function execute(int $limit = 50): int
    {
        $orders = Order::query()
            ->where('payment_status', PaymentStatus::Pending)
            ->where('created_at', '<', now()->subMinutes((int) config('marketplace.payment_timeout_minutes')))
            ->oldest('id')->limit($limit)->get();

        foreach ($orders as $order) {
            $payment = $order->payments()->where('status', 'pending')->latest('id')->first();

            if (! $payment || ! $this->gateway instanceof HostedPaymentGateway) {
                $this->fail->execute($order);

                continue;
            }

            try {
                // Müşteri ödemiş ama dönüş sayfası açılmamış olabilir; kapatmadan önce sorulur.
                $this->finish->execute($payment, $this->gateway);
            } catch (PaymentUnavailableException) {
                continue;
            }
        }

        return $orders->count();
    }
}
