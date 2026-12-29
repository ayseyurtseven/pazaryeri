<?php

namespace App\Payments;

use App\Models\Order;

/**
 * Müşteriyi kendi ödeme sayfasına yönlendiren sağlayıcı (iyzico).
 * Kart bilgisi bizim sunucumuza hiç gelmez; 3D Secure sağlayıcının sayfasında yapılır.
 */
interface HostedPaymentGateway extends PaymentGateway
{
    public function start(Order $order, string $callbackUrl, string $ip): HostedPayment;

    /** Ödeme sonucunu sağlayıcının sunucusundan sorar. */
    public function verify(string $token): PaymentResult;
}
