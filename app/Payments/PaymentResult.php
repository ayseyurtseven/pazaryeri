<?php

namespace App\Payments;

final readonly class PaymentResult
{
    /** @param array<string, mixed> $raw */
    public function __construct(
        public bool $successful,
        public string $transactionId,
        public string $message,
        public array $raw = [],
    ) {}
}
