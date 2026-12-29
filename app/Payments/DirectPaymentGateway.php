<?php

namespace App\Payments;

/** Sonucu hemen dönen sağlayıcı (demo). */
interface DirectPaymentGateway extends PaymentGateway
{
    /**
     * @param  int  $amount  Kuruş
     * @param  array<string, mixed>  $payload
     */
    public function charge(int $amount, string $reference, array $payload = []): PaymentResult;
}
