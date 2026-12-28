<?php

namespace App\Services;

use App\Models\Product;
use App\Support\Money;

class CommissionCalculator
{
    /** Satıcıya özel oran varsa o, yoksa kategorinin oranı geçerlidir. */
    public function rateFor(Product $product): float
    {
        return (float) ($product->seller->commission_rate ?? $product->category->commission_rate ?? 0);
    }

    public function commission(int $lineTotal, float $rate): int
    {
        return Money::percent($lineTotal, $rate);
    }
}
