<?php

use App\Actions\Orders\ExpireUnpaidOrdersAction;
use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

/** iyzico sunucusunu taklit eder. @param array<string, mixed> $result Ödeme sonucunda değişecek alanlar */
function fakeIyzico(array $result = []): void
{
    Http::preventStrayRequests();
    Http::fake([
        '*/initialize/*' => Http::response(['status' => 'success', 'token' => 'tok-1', 'paymentPageUrl' => 'https://sandbox-cpp.iyzipay.com/?token=tok-1']),
        '*/detail/' => fn () => Http::response([
            'status' => 'success', 'paymentStatus' => 'SUCCESS', 'fraudStatus' => 1, 'paymentId' => '9001', 'currency' => 'TRY',
            'basketId' => Order::latest('id')->value('order_number'), 'paidPrice' => (float) Order::latest('id')->value('total'), ...$result,
        ]),
        '*/v2/payment/refund' => Http::response(['status' => 'success']),
    ]);
}

beforeEach(function () {
    config(['marketplace.payment_gateway' => 'iyzico', 'services.iyzico.key' => 'anahtar', 'services.iyzico.secret' => 'gizli']);
    Notification::fake();
    $this->user = User::factory()->create(['name' => 'Ayşe Nur Deneme']);
    $this->variant = sellableVariant(['price' => '100.00', 'stock' => 5]);
    fillCart($this->user, [[$this->variant, 2]]);
});

function placeWithIyzico(): Order
{
    test()->actingAs(test()->user)->post(route('checkout.place'), checkoutData(['demo_card' => null]))
        ->assertRedirect('https://sandbox-cpp.iyzipay.com/?token=tok-1');

    return Order::firstOrFail();
}

test('iyzico: müşteri ödeme sayfasına gider, sipariş ödeme bekler ve satıcıya görünmez', function () {
    fakeIyzico();
    $order = placeWithIyzico();

    expect($order->payment_status)->toBe(PaymentStatus::Pending)->and($this->variant->refresh()->stock)->toBe(3);
    Notification::assertNothingSent();
    $this->actingAs($this->variant->product->seller->user)->get(route('seller.orders.index'))->assertDontSee($order->order_number);
});

test('iyzico: istek doğru imzalanır, 3D Secure ister ve kalemler toplamı tutar', function () {
    fakeIyzico();
    placeWithIyzico();

    Http::assertSent(function (Request $request) {
        $auth = base64_decode(substr($request->header('Authorization')[0], strlen('IYZWSv2 ')));
        preg_match('/^apiKey:anahtar&randomKey:(\w+)&signature:(\w+)$/', $auth, $parts);
        $expected = hash_hmac('sha256', $parts[1].'/payment/iyzipos/checkoutform/initialize/auth/ecom'.$request->body(), 'gizli');
        $data = json_decode($request->body(), true);

        return hash_equals($expected, $parts[2]) && $data['forceThreeDS'] === 1
            && $data['buyer']['name'] === 'Deneme' && $data['buyer']['gsmNumber'] === '+905000000000'
            && abs(array_sum(array_column($data['basketItems'], 'price')) - (float) $data['price']) < 0.001
            && $data['paidPrice'] === '249.90';
    });
});

test('iyzico: başarılı dönüş siparişi öder ve bildirim gider; ikinci dönüş bir şey değiştirmez', function () {
    fakeIyzico();
    $order = placeWithIyzico();
    auth()->logout(); // dönüş isteği oturum çerezi taşımaz

    $this->post(route('payments.callback'), ['token' => 'tok-1'])->assertStatus(303)->assertRedirect(route('orders.show', $order));
    $this->post(route('payments.callback'), ['token' => 'tok-1'])->assertRedirect(route('orders.show', $order));

    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Paid);
    Notification::assertSentToTimes($this->user, OrderPlacedNotification::class, 1);
});

test('iyzico: reddedilen ödemede stok, kupon ve sepet geri gelir', function () {
    $coupon = Coupon::create(['code' => 'KUPON', 'type' => 'fixed', 'value' => 10]);
    fakeIyzico(['paymentStatus' => 'FAILURE', 'paidPrice' => 0]);
    $this->withSession(['coupon_code' => 'KUPON']);
    $order = placeWithIyzico();

    $this->post(route('payments.callback'), ['token' => 'tok-1'])->assertRedirect(route('checkout.failed'));

    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Failed)
        ->and($order->subOrders()->first()->status)->toBe(SubOrderStatus::Cancelled)
        ->and($this->variant->refresh()->stock)->toBe(5)
        ->and($coupon->refresh()->used_count)->toBe(0)
        ->and($this->user->cart->items()->sum('quantity'))->toEqual(2);
});

test('iyzico: eksik tutar ya da başka siparişin ödemesi kabul edilmez, para iade edilir', function (array $result) {
    fakeIyzico($result);
    $order = placeWithIyzico();
    $this->post(route('payments.callback'), ['token' => 'tok-1'])->assertRedirect(route('checkout.failed'));

    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Failed);
    Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/v2/payment/refund'));
})->with(['tutar' => [['paidPrice' => 1]], 'sipariş' => [['basketId' => 'BASKA-SIPARIS']]]);

test('iyzico: uydurma token 404 alır', function () {
    fakeIyzico();
    placeWithIyzico();

    $this->post(route('payments.callback'), ['token' => 'sahte'])->assertNotFound();
});

test('iyzico: ödeme sayfası açılamazsa sepet geri gelir', function () {
    Http::fake(['*' => Http::response(['status' => 'failure', 'errorMessage' => 'api bilgileri bulunamadı'])]);

    $this->actingAs($this->user)->post(route('checkout.place'), checkoutData())->assertRedirect(route('checkout.failed'))->assertSessionHas('error');
    expect($this->variant->refresh()->stock)->toBe(5)->and($this->user->cart->items()->count())->toBe(1);
});

test('iyzico: yarım bırakılan ödemenin stoğu süre dolunca geri gelir', function () {
    fakeIyzico(['paymentStatus' => 'INIT_THREEDS']);
    $order = placeWithIyzico();
    app(ExpireUnpaidOrdersAction::class)->execute();
    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Pending);

    $this->travel(36)->minutes();
    app(ExpireUnpaidOrdersAction::class)->execute();
    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Failed)->and($this->variant->refresh()->stock)->toBe(5);
});

test('iyzico: süre dolunca ödeme yapılmışsa sipariş kapanmaz, ödenir', function () {
    fakeIyzico();
    $order = placeWithIyzico();
    $this->travel(36)->minutes();
    app(ExpireUnpaidOrdersAction::class)->execute();

    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Paid);
});

test('iyzico: iptal edilen siparişin parası iyzico üzerinden iade edilir', function () {
    fakeIyzico();
    $order = placeWithIyzico();
    $this->post(route('payments.callback'), ['token' => 'tok-1']);
    $this->actingAs($this->user)->post(route('orders.cancel', $order->subOrders()->first()))->assertSessionHas('success');

    expect($order->refresh()->payment_status)->toBe(PaymentStatus::Refunded);
    Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/v2/payment/refund') && json_decode($request->body(), true)['paymentId'] === '9001' && json_decode($request->body(), true)['price'] === '249.90');
});
