<?php

namespace App\Actions\Orders;

use App\Exceptions\PaymentFailedException;
use App\Models\Order;
use App\Payments\HostedPaymentGateway;

class StartHostedPaymentAction
{
    public function __construct(private readonly FailPaymentAction $fail) {}

    /** Müşterinin yönlendirileceği ödeme sayfasının adresini döndürür. */
    public function execute(Order $order, HostedPaymentGateway $gateway, string $ip): string
    {
        // Form iki kez gönderildiyse yeni ödeme açılmaz, var olan sayfaya dönülür.
        if ($url = $order->paymentUrl()) {
            return $url;
        }

        try {
            $payment = $gateway->start($order, route('payments.callback'), $ip);
        } catch (PaymentFailedException $exception) {
            $this->fail->execute($order);

            throw $exception;
        }

        $order->payments()->create([
            'provider' => $gateway->name(),
            'transaction_id' => $payment->token,
            'amount' => $order->total,
            'status' => 'pending',
            'raw_response' => ['paymentPageUrl' => $payment->url],
        ]);

        return $payment->url;
    }
}
