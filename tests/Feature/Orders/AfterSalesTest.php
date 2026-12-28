<?php

use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Models\Coupon;
use App\Models\ReturnRequest;
use App\Models\Review;
use App\Models\User;
use App\Notifications\SubOrderStatusNotification;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->customer = User::factory()->create();
    $this->variant = sellableVariant(['price' => '100.00', 'stock' => 10]);
    $this->order = placeOrder($this->customer, [[$this->variant, 2]]);
    $this->subOrder = $this->order->subOrders()->firstOrFail();
    $this->sellerUser = $this->subOrder->seller->user;
});

test('satıcı siparişi kargolar, müşteriye bildirim gider', function () {
    $this->actingAs($this->sellerUser);
    $url = route('seller.orders.update', $this->subOrder);
    $this->patch($url, ['status' => 'preparing']);
    $this->patch($url, ['status' => 'shipped', 'cargo_company' => 'Örnek Kargo', 'tracking_number' => 'TR1'])->assertSessionHas('success');

    expect($this->subOrder->refresh()->status)->toBe(SubOrderStatus::Shipped);
    Notification::assertSentToTimes($this->customer, SubOrderStatusNotification::class, 2);
});

test('takip numarası olmadan kargoya verilemez', function () {
    $this->actingAs($this->sellerUser)->patch(route('seller.orders.update', $this->subOrder), ['status' => 'shipped'])->assertSessionHasErrors('tracking_number');
});

test('teslim edilince takip numarası silinmez', function () {
    expect(deliver($this->subOrder)->refresh())->tracking_number->toBe('TR123')->delivered_at->not->toBeNull();
});

test('geçersiz durum geçişi reddedilir', function () {
    deliver($this->subOrder);

    $this->actingAs($this->sellerUser)->patch(route('seller.orders.update', $this->subOrder), ['status' => 'preparing'])->assertSessionHas('error');
    expect($this->subOrder->refresh()->status)->toBe(SubOrderStatus::Delivered);
});

test('satıcı başka satıcının siparişini yönetemez', function () {
    $other = sellableVariant()->product->seller->user;

    $this->actingAs($other)->patch(route('seller.orders.update', $this->subOrder), ['status' => 'preparing'])->assertForbidden();
});

test('iptal edilince stok geri gelir ve ödeme iade edilir', function () {
    $this->actingAs($this->customer)->post(route('orders.cancel', $this->subOrder))->assertSessionHas('success');

    expect($this->variant->refresh()->stock)->toBe(10)
        ->and($this->order->refresh()->payment_status)->toBe(PaymentStatus::Refunded)
        ->and($this->order->refunded_total)->toBe($this->order->total);
});

test('hazırlanan siparişi müşteri iptal edemez', function () {
    $this->subOrder->update(['status' => SubOrderStatus::Preparing]);

    $this->actingAs($this->customer)->post(route('orders.cancel', $this->subOrder))->assertSessionHas('error');
});

test('teslimattan sonraki 14 gün içinde iade istenebilir', function () {
    deliver($this->subOrder);
    $this->travel(13)->days();

    $this->actingAs($this->customer)->post(route('returns.store', $this->subOrder->items()->first()), ['reason' => 'Bedeni bana uymadı.'])->assertSessionHas('success');
});

test('14 günden sonra iade istenemez', function () {
    deliver($this->subOrder);
    $this->travel(15)->days();

    $this->actingAs($this->customer)->post(route('returns.store', $this->subOrder->items()->first()), ['reason' => 'Bedeni bana uymadı.'])->assertSessionHas('error');
    expect(ReturnRequest::count())->toBe(0);
});

test('onaylanan iade stoğu, parayı ve komisyonu düzeltir', function () {
    deliver($this->subOrder);
    $this->actingAs($this->customer)->post(route('returns.store', $this->subOrder->items()->first()), ['reason' => 'Bedeni bana uymadı.']);
    $this->actingAs($this->sellerUser)->patch(route('seller.returns.update', ReturnRequest::firstOrFail()), ['approve' => '1'])->assertSessionHas('success');

    expect($this->variant->refresh()->stock)->toBe(10)
        ->and($this->order->refresh()->refunded_total)->toBe('200.00')
        ->and($this->subOrder->refresh())->status->toBe(SubOrderStatus::Returned)->commission_amount->toBe('0.00');
});

test('kuponlu siparişte iade ödenen tutarı aşmaz', function () {
    Coupon::create(['code' => 'YARI', 'type' => 'percentage', 'value' => 50]);
    $subOrder = placeOrder($this->customer, [[sellableVariant(['price' => '100.00']), 1]], 'YARI')->subOrders()->firstOrFail();
    deliver($subOrder);
    $this->actingAs($this->customer)->post(route('returns.store', $subOrder->items()->first()), ['reason' => 'Bedeni bana uymadı.']);

    expect(ReturnRequest::firstOrFail()->refund_amount)->toBe('50.00');
});

test('satın almayan kişi yorum yazamaz', function () {
    deliver($this->subOrder);

    $this->actingAs(User::factory()->create())->post(route('reviews.store', $this->subOrder->items()->first()), ['rating' => 5])->assertForbidden();
});

test('teslim edilmeden yorum yazılamaz ve form görünmez', function () {
    $this->actingAs($this->customer)->post(route('reviews.store', $this->subOrder->items()->first()), ['rating' => 5])->assertSessionHas('error');
    $this->get(route('orders.show', $this->order))->assertDontSee('Yorum yaz');
});

test('yorum yönetici onayından sonra görünür', function () {
    deliver($this->subOrder);
    $this->actingAs($this->customer)->post(route('reviews.store', $this->subOrder->items()->first()), ['rating' => 4, 'comment' => 'Çok beğendim']);
    $page = route('products.show', $this->variant->product->slug);
    $this->get($page)->assertDontSee('Çok beğendim');

    $this->actingAs(User::factory()->admin()->create())->patch(route('admin.reviews.decide', Review::firstOrFail()), ['approve' => '1']);
    $this->get($page)->assertSee('Çok beğendim')->assertSee('4,0');
});
