<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Services\CommissionCalculator;

function productWithRates(?string $sellerRate, string $categoryRate): Product
{
    return (new Product)
        ->setRelation('seller', new Seller(['commission_rate' => $sellerRate]))
        ->setRelation('category', new Category(['commission_rate' => $categoryRate]));
}

test('komisyon kategori oranından hesaplanır', function () {
    $calculator = new CommissionCalculator;
    $rate = $calculator->rateFor(productWithRates(null, '15'));

    expect($rate)->toBe(15.0)->and($calculator->commission(19990, $rate))->toBe(2999);
});

test('satıcıya özel oran kategori oranının önüne geçer', function () {
    expect((new CommissionCalculator)->rateFor(productWithRates('5', '15')))->toBe(5.0);
});
