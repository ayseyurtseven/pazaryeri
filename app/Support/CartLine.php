<?php

namespace App\Support;

final readonly class CartLine
{
    public function __construct(
        public int $sellerId,
        public int $unitPrice,
        public int $quantity,
    ) {}

    public function total(): int
    {
        return $this->unitPrice * $this->quantity;
    }
}
