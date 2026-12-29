<?php

namespace App\Payments;

/** Tüm ödeme sağlayıcılarının ortak sözleşmesi. */
interface PaymentGateway
{
    public function name(): string;

    /**
     * Ödemenin tamamını ya da bir kısmını iade eder. Başarısızsa PaymentFailedException fırlatır.
     *
     * @param  int  $amount  Kuruş
     */
    public function refund(string $paymentId, int $amount): void;
}
