<?php

use App\Livewire\ProductPurchase;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Livewire\Livewire;

test('misafir sepete ürün ekleyebilir', function () {
    $variant = sellableVariant();

    Livewire::test(ProductPurchase::class, ['product' => $variant->product])->call('addToCart')->assertSet('failed', false);

    expect(Cart::firstOrFail()->user_id)->toBeNull();
});

test('giriş yapınca misafir sepeti kullanıcı sepetine birleşir', function () {
    $user = User::factory()->create();
    [$shared, $guestOnly] = [sellableVariant(['stock' => 5]), sellableVariant()];
    fillCart($user, [[$shared, 3]]);

    Livewire::test(ProductPurchase::class, ['product' => $shared->product])->set('quantity', 4)->call('addToCart');
    Livewire::test(ProductPurchase::class, ['product' => $guestOnly->product])->call('addToCart');
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

    $items = $user->cart->items()->pluck('quantity', 'product_variant_id');
    expect($items[$shared->id])->toBe(5) // 3 + 4, stokla sınırlı
        ->and($items[$guestOnly->id])->toBe(1)
        ->and(Cart::count())->toBe(1);
});

test('stoktan fazla ürün sepete eklenemez', function () {
    $variant = sellableVariant(['stock' => 2]);

    Livewire::test(ProductPurchase::class, ['product' => $variant->product])
        ->set('quantity', 3)->call('addToCart')->assertSet('failed', true)->assertSee('Yeterli stok yok');

    expect(Cart::first()?->items()->count() ?? 0)->toBe(0);
});

test('varyant değişince fiyat ve stok sayfa yenilenmeden güncellenir', function () {
    $product = Product::factory()->create();
    ProductVariant::factory()->for($product)->create(['color' => 'Siyah', 'price' => '100.00', 'stock' => 10]);
    ProductVariant::factory()->for($product)->create(['color' => 'Bordo', 'price' => '150.00', 'stock' => 2]);

    Livewire::test(ProductPurchase::class, ['product' => $product])
        ->assertSee('₺100,00')->call('chooseColor', 'Bordo')->assertSee('₺150,00')->assertSee('Son 2 adet');
});

test('fiyat değişirse sepet güncel fiyatı gösterir', function () {
    $user = User::factory()->create();
    $variant = sellableVariant(['price' => '100.00']);
    fillCart($user, [[$variant, 1]]);
    $variant->update(['price' => '120.00']);

    $this->actingAs($user)->get(route('cart.index'))->assertSee('₺120,00');
});

test('başkasının sepetindeki ürün değiştirilemez', function () {
    $owner = User::factory()->create();
    fillCart($owner, [[sellableVariant(), 1]]);
    $item = $owner->cart->items()->first();

    $this->actingAs(User::factory()->create())->patch(route('cart.update', $item), ['quantity' => 2])->assertForbidden();
    auth()->logout();
    $this->delete(route('cart.remove', $item))->assertForbidden();
});

test('geçerli kupon sepete uygulanır', function () {
    $user = User::factory()->create();
    fillCart($user, [[sellableVariant(['price' => '400.00']), 1]]);
    Coupon::create(['code' => 'YUZDE10', 'type' => 'percentage', 'value' => 10]);

    $this->actingAs($user)->post(route('cart.coupon.apply'), ['code' => 'yuzde10'])->assertSessionHas('success');
    $this->get(route('cart.index'))->assertSee('₺360,00');
});

test('kullanılamayan kupon nedenini söyler', function (array $coupon, string $message) {
    $user = User::factory()->create();
    fillCart($user, [[sellableVariant(['price' => '100.00']), 1]]);
    Coupon::create(['code' => 'KUPON', 'type' => 'fixed', 'value' => 10, ...$coupon]);

    $this->actingAs($user)->post(route('cart.coupon.apply'), ['code' => 'KUPON'])
        ->assertSessionHas('error', fn (string $error) => str_contains($error, $message));
})->with([
    'süresi dolmuş' => [['ends_at' => '2020-01-01'], 'süresi dolmuş'],
    'başlamamış' => [['starts_at' => '2037-01-01'], 'henüz başlamadı'],
    'sınırı dolmuş' => [['usage_limit' => 1, 'used_count' => 1], 'kullanım sınırı'],
    'sepet tutarı az' => [['min_total' => 500], 'en az ₺500,00'],
    'pasif' => [['is_active' => false], 'geçerli değil'],
]);
