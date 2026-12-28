<?php

use App\Actions\Orders\CreateOrderAction;
use App\Exceptions\MarketplaceException;
use App\Models\Address;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\SubOrder;
use App\Models\User;
use App\Notifications\NewSubOrderNotification;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

beforeEach(fn () => Notification::fake());

test('iki satıcılı sepet 1 sipariş ve 2 alt sipariş oluşturur', function () {
    $user = User::factory()->create();
    [$first, $second] = [sellableVariant(['stock' => 5]), sellableVariant(['stock' => 5])];
    fillCart($user, [[$first, 2], [$second, 1]]);

    $this->actingAs($user)->post(route('checkout.place'), checkoutData())->assertRedirect(route('orders.show', Order::firstOrFail()));

    expect(Order::count())->toBe(1)->and(SubOrder::count())->toBe(2)
        ->and($first->refresh()->stock)->toBe(3)->and($second->refresh()->stock)->toBe(4)
        ->and($user->cart->items()->count())->toBe(0);
    Notification::assertSentTo($user, OrderPlacedNotification::class);
    Notification::assertSentTimes(NewSubOrderNotification::class, 2);
});

test('son 1 stoklu ürünü iki kullanıcı alamaz', function () {
    $variant = sellableVariant(['stock' => 1]);
    [$first, $second] = User::factory()->count(2)->create();
    fillCart($first, [[$variant, 1]]);
    fillCart($second, [[$variant, 1]]);

    $this->actingAs($first)->post(route('checkout.place'), checkoutData());
    $this->actingAs($second)->post(route('checkout.place'), checkoutData())->assertRedirect(route('cart.index'))->assertSessionHas('error');

    expect(Order::count())->toBe(1)->and($variant->refresh()->stock)->toBe(0);
});

test('ödeme başarısızsa hiçbir kayıt değişmez', function () {
    $user = User::factory()->create();
    $variant = sellableVariant(['stock' => 3]);
    $coupon = Coupon::create(['code' => 'KUPON', 'type' => 'fixed', 'value' => 10]);
    fillCart($user, [[$variant, 1]]);

    $this->actingAs($user)->withSession(['coupon_code' => 'KUPON'])
        ->post(route('checkout.place'), checkoutData(['demo_card' => 'fail']))->assertRedirect(route('checkout.failed'));

    expect(Order::count())->toBe(0)->and($variant->refresh()->stock)->toBe(3)
        ->and($coupon->refresh()->used_count)->toBe(0)->and($user->cart->items()->count())->toBe(1);
    Notification::assertNothingSent();
});

test('aynı form iki kez gönderilirse tek sipariş oluşur', function () {
    $user = User::factory()->create();
    fillCart($user, [[sellableVariant(), 1]]);
    $data = checkoutData();

    $this->actingAs($user)->post(route('checkout.place'), $data);
    $this->post(route('checkout.place'), $data)->assertRedirect(route('orders.show', Order::firstOrFail()));

    expect(Order::count())->toBe(1);
    Notification::assertSentToTimes($user, OrderPlacedNotification::class, 1);
});

test('komisyon ödenen güncel fiyattan ve kategori oranından hesaplanır', function () {
    $category = Category::factory()->create(['commission_rate' => 15]);
    $user = User::factory()->create();
    $variant = sellableVariant(['price' => '100.00'], ['category_id' => $category->id]);
    fillCart($user, [[$variant, 2]]);
    $variant->update(['price' => '200.00']); // sepete eklendikten sonra değişti

    app(CreateOrderAction::class)->execute($user, [], (string) Str::uuid());

    expect(SubOrder::firstOrFail()->commission_amount)->toBe('60.00');
});

test('sipariş eski fiyatı ve adı korur, ürün silinse bile görünür', function () {
    $user = User::factory()->create();
    $variant = sellableVariant(['price' => '100.00'], ['name' => 'Eski Ad']);
    $order = placeOrder($user, [[$variant, 1]]);
    $variant->update(['price' => '999.00']);
    $variant->product->update(['name' => 'Yeni Ad']);
    $variant->product->delete();

    $this->actingAs($user)->get(route('orders.show', $order))->assertOk()->assertSee('Eski Ad')->assertSee('₺100,00')->assertDontSee('Yeni Ad');
});

test('kupon siparişe işlenir ve kullanım sayısı artar', function () {
    $coupon = Coupon::create(['code' => 'ELLI', 'type' => 'fixed', 'value' => 50]);
    $order = placeOrder(User::factory()->create(), [[sellableVariant(['price' => '400.00']), 1]], 'ELLI');

    expect($order->total)->toBe('350.00')->and($coupon->refresh()->used_count)->toBe(1);
});

test('sınırı dolan kupon ikinci siparişte kullanılamaz', function () {
    Coupon::create(['code' => 'TEK', 'type' => 'fixed', 'value' => 5, 'usage_limit' => 1]);
    placeOrder(User::factory()->create(), [[sellableVariant(), 1]], 'TEK');

    placeOrder(User::factory()->create(), [[sellableVariant(), 1]], 'TEK');
})->throws(MarketplaceException::class, 'kullanım sınırı');

test('sözleşme onaylanmadan sipariş verilemez', function () {
    $user = User::factory()->create();
    fillCart($user, [[sellableVariant(), 1]]);

    $this->actingAs($user)->post(route('checkout.place'), checkoutData(['contract' => null]))->assertSessionHasErrors('contract');
    expect(Order::count())->toBe(0);
});

test('başkasının kayıtlı adresiyle sipariş verilemez', function () {
    $user = User::factory()->create();
    fillCart($user, [[sellableVariant(), 1]]);
    $address = Address::create(['user_id' => User::factory()->create()->id, 'title' => 'Ev', 'city' => 'Ankara', 'district' => 'Çankaya', 'full_address' => 'Gizli adres']);

    $this->actingAs($user)->post(route('checkout.place'), checkoutData(['address_id' => $address->id]))->assertSessionHasErrors('address_id');
});

test('müşteri başkasının siparişini göremez', function () {
    $order = placeOrder(User::factory()->create(), [[sellableVariant(), 1]]);

    $this->actingAs(User::factory()->create())->get(route('orders.show', $order))->assertForbidden();
});
