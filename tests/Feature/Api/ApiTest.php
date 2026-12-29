<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;

function apiToken(User $user): string
{
    return test()->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('token');
}

test('API: giriş yap, sepete ekle, siparişleri listele', function () {
    Notification::fake();
    $user = User::factory()->create();
    $variant = sellableVariant(['price' => '100.00']);
    $token = apiToken($user);

    $this->withToken($token)->postJson('/api/v1/cart', ['variant_id' => $variant->id, 'quantity' => 2])
        ->assertCreated()->assertJsonPath('data.subtotal', '200.00');
    placeOrder($user, [[$variant, 1]]);
    $this->withToken($token)->getJson('/api/v1/orders')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.subtotal', '300.00');
});

test('API: token olmadan sepete erişilemez', function () {
    $this->getJson('/api/v1/cart')->assertUnauthorized()->assertJsonStructure(['message']);
});

test('API: çıkıştan sonra token geçersizdir', function () {
    $token = apiToken(User::factory()->create());
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
    app('auth')->forgetGuards(); // gerçek hayatta her istek yeni bir uygulamadır

    $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
});

test('API: başkasının siparişi görülemez', function () {
    Notification::fake();
    $order = placeOrder(User::factory()->create(), [[sellableVariant(), 1]]);

    $this->withToken(apiToken(User::factory()->create()))->getJson("/api/v1/orders/{$order->order_number}")->assertForbidden();
});

test('API: stok hatası standart biçimde döner', function () {
    $variant = sellableVariant(['stock' => 1]);

    $this->withToken(apiToken(User::factory()->create()))->postJson('/api/v1/cart', ['variant_id' => $variant->id, 'quantity' => 2])
        ->assertUnprocessable()->assertJsonStructure(['message']);
});

test('API: ürünler sayfalanır ve filtrelenir', function () {
    sellableVariant(['price' => '50.00']);
    sellableVariant(['price' => '500.00']);

    $this->getJson('/api/v1/products?min=100&per_page=1')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 1);
});
