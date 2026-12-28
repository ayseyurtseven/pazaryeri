<?php

namespace App\Payments;

/** Ödeme sağlayıcısı sözleşmesi. iyzico eklenince bu arayüzü uygulayan yeni bir sınıf yazılır. */
interface PaymentGateway
{
    public function name(): string;

    /**
     * @param  int  $amount  Kuruş
     * @param  array<string, mixed>  $payload  Sağlayıcıya özel alanlar
     */
    public function charge(int $amount, string $reference, array $payload = []): PaymentResult;
}
