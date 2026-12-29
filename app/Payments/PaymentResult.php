<?php

namespace App\Payments;

final readonly class PaymentResult
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  int|null  $amount  Sağlayıcının tahsil ettiğini söylediği tutar (kuruş)
     * @param  string|null  $reference  Ödemenin ait olduğu sipariş numarası
     */
    public function __construct(
        public bool $successful,
        public string $transactionId,
        public string $message,
        public array $raw = [],
        public ?int $amount = null,
        public ?string $reference = null,
    ) {}
}
