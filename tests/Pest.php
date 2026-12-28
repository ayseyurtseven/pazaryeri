<?php

use App\Actions\Orders\CreateOrderAction;
use App\Actions\Orders\UpdateSubOrderStatusAction;
use App\Enums\SubOrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SubOrder;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)->in('Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/**
 * Onaylı bir satıcıda, tek varyantlı ve yayında bir ürün oluşturur.
 *
 * @param  array<string, mixed>  $variant
 * @param  array<string, mixed>  $product
 */
function sellableVariant(array $variant = [], array $product = []): ProductVariant
{
    return ProductVariant::factory()->for(Product::factory()->create($product))->create($variant);
}

/** @param array<int, array{0: ProductVariant, 1: int}> $lines */
function fillCart(User $user, array $lines): void
{
    $carts = app(CartService::class);
    foreach ($lines as [$variant, $quantity]) {
        $carts->add($carts->findOrCreate($user), $variant, $quantity);
    }
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function checkoutData(array $overrides = []): array
{
    return [
        'full_name' => 'Deneme Müşteri', 'phone' => '0500 000 00 00', 'address_id' => 'new', 'city' => 'İstanbul',
        'district' => 'Kadıköy', 'full_address' => 'Deneme Mahallesi, Sokak 1, No 2', 'demo_card' => 'success',
        'contract' => '1', 'checkout_token' => (string) Str::uuid(), ...$overrides,
    ];
}

/** @param array<int, array{0: ProductVariant, 1: int}> $lines */
function placeOrder(User $user, array $lines, ?string $coupon = null): Order
{
    fillCart($user, $lines);

    return app(CreateOrderAction::class)->execute($user, ['city' => 'İstanbul'], (string) Str::uuid(), $coupon);
}

function deliver(SubOrder $subOrder): SubOrder
{
    $action = app(UpdateSubOrderStatusAction::class);
    $action->execute($subOrder, SubOrderStatus::Preparing);
    $action->execute($subOrder, SubOrderStatus::Shipped, 'Kargo', 'TR123');

    return $action->execute($subOrder, SubOrderStatus::Delivered);
}
