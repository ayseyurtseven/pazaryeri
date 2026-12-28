<?php

use App\Models\Coupon;
use App\Services\CartCalculator;
use App\Support\CartLine;

function totals(array $lines, ?Coupon $coupon = null)
{
    return (new CartCalculator)->calculate($lines, $coupon);
}

test('ara toplam ürün fiyatı ile adedin çarpımıdır', function () {
    expect(totals([new CartLine(1, 1990, 3), new CartLine(1, 5000, 1)])->subtotal)->toBe(10970);
});

test('300 TL altındaki her satıcı için ayrı kargo ücreti alınır', function () {
    $totals = totals([new CartLine(1, 10000, 1), new CartLine(2, 10000, 1)]);

    expect($totals->shippings)->toBe([1 => 4990, 2 => 4990])->and($totals->total)->toBe(29980);
});

test('kargo sınırı satıcı bazındadır ve tam 300 TL ücretsizdir', function () {
    $totals = totals([new CartLine(1, 30000, 1), new CartLine(2, 29999, 1)]);

    expect($totals->shippings)->toBe([1 => 0, 2 => 4990]);
});

test('yüzde kuponu ürün tutarına uygulanır, kargoya uygulanmaz', function () {
    $totals = totals([new CartLine(1, 10000, 1)], new Coupon(['type' => 'percentage', 'value' => '10']));

    expect($totals->discount)->toBe(1000)->and($totals->total)->toBe(13990);
});

test('tutar kuponu ürün tutarını aşamaz', function () {
    $totals = totals([new CartLine(1, 3000, 1)], new Coupon(['type' => 'fixed', 'value' => '50']));

    expect($totals->discount)->toBe(3000)->and($totals->total)->toBe(4990);
});

test('indirim satıcılara kuruş kaybetmeden paylaştırılır', function () {
    $totals = totals(
        [new CartLine(1, 3333, 1), new CartLine(2, 3333, 1), new CartLine(3, 3333, 1)],
        new Coupon(['type' => 'fixed', 'value' => '10']),
    );

    expect(array_sum($totals->discounts))->toBe(1000)->and(max($totals->discounts) - min($totals->discounts))->toBeLessThanOrEqual(1);
});

test('boş sepetin toplamı sıfırdır', function () {
    expect(totals([])->total)->toBe(0);
});
