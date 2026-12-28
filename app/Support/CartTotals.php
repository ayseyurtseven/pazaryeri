<?php

namespace App\Support;

/** Sepet hesabının sonucu. Tüm tutarlar kuruştur; diziler satıcı id'sine göredir. */
final readonly class CartTotals
{
    /**
     * @param  array<int, int>  $subtotals
     * @param  array<int, int>  $shippings
     * @param  array<int, int>  $discounts
     */
    public function __construct(
        public int $subtotal,
        public int $shipping,
        public int $discount,
        public int $total,
        public array $subtotals,
        public array $shippings,
        public array $discounts,
    ) {}
}
