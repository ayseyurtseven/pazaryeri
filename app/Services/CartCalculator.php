<?php

namespace App\Services;

use App\Models\Coupon;
use App\Support\CartLine;
use App\Support\CartTotals;
use App\Support\Money;

/** Ara toplam, satıcı başına kargo, kupon indirimi ve genel toplam hesabı. */
class CartCalculator
{
    /** @param iterable<CartLine> $lines */
    public function calculate(iterable $lines, ?Coupon $coupon = null): CartTotals
    {
        $subtotals = [];
        foreach ($lines as $line) {
            $subtotals[$line->sellerId] = ($subtotals[$line->sellerId] ?? 0) + $line->total();
        }

        $fee = Money::toKurus(config('marketplace.shipping_fee'));
        $threshold = Money::toKurus(config('marketplace.free_shipping_threshold'));
        $shippings = array_map(fn (int $subtotal) => $subtotal >= $threshold ? 0 : $fee, $subtotals);

        $subtotal = array_sum($subtotals);
        $shipping = array_sum($shippings);
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0;

        return new CartTotals(
            subtotal: $subtotal,
            shipping: $shipping,
            discount: $discount,
            total: $subtotal + $shipping - $discount,
            subtotals: $subtotals,
            shippings: $shippings,
            discounts: Money::allocate($discount, $subtotals),
        );
    }
}
