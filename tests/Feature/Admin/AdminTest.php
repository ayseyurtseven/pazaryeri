<?php

use App\Actions\Sellers\GeneratePayoutsAction;
use App\Enums\ApprovalStatus;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerPayout;
use App\Models\User;
use App\Services\SalesReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

test('müşteri ve satıcı yönetim paneline giremez', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs(Product::factory()->create()->seller->user)->get('/admin')->assertForbidden();
});

test('kullanıcı kayıt formundan yönetici olamaz', function () {
    $this->post(route('register.store'), ['name' => 'Kötü Niyetli', 'email' => 'x@example.com', 'password' => 'Password123!', 'password_confirmation' => 'Password123!', 'role' => 'admin']);

    expect(User::firstWhere('email', 'x@example.com')->isAdmin())->toBeFalse();
});

test('tüm yönetim sayfaları açılır', function (string $route) {
    Notification::fake();
    placeOrder(User::factory()->create(), [[sellableVariant(), 1]]);

    $this->actingAs(User::factory()->admin()->create())->get(route($route))->assertOk();
})->with(['admin.index', 'admin.orders', 'admin.users', 'admin.payouts', 'admin.sellers', 'admin.products', 'admin.reviews', 'admin.categories.index', 'admin.brands.index', 'admin.coupons.index', 'admin.banners.index']);

test('yönetici ürünü onaylayınca vitrinde görünür', function () {
    $product = sellableVariant(product: ['status' => ApprovalStatus::Pending])->product;
    $this->actingAs(User::factory()->admin()->create())->patch(route('admin.products.decide', $product), ['approve' => '1']);

    $this->get(route('products.show', $product->slug))->assertOk();
});

test('yönetici alt kategori ekler, dolu kategori silinemez', function () {
    $parent = Category::factory()->create();
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.categories.store'), ['name' => 'Çocuk Giyim', 'parent_id' => $parent->id, 'commission_rate' => '12.5', 'sort' => 1])->assertSessionHas('success');

    expect(Category::firstWhere('slug', 'cocuk-giyim')->parent_id)->toBe($parent->id);
    $this->delete(route('admin.categories.destroy', $parent))->assertSessionHas('error');
});

test('yönetici kupon ve banner ekler', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->admin()->create());
    $this->post(route('admin.coupons.store'), ['code' => 'yaz20', 'type' => 'percentage', 'value' => '20', 'is_active' => '1'])->assertSessionHas('success');
    $this->post(route('admin.coupons.store'), ['code' => 'COK', 'type' => 'percentage', 'value' => '150'])->assertSessionHasErrors('value');
    $this->post(route('admin.banners.store'), ['title' => 'Kampanya', 'image' => UploadedFile::fake()->image('b.jpg'), 'url' => 'javascript:alert(1)', 'sort' => 1])->assertSessionHasErrors('url');
    $this->post(route('admin.banners.store'), ['title' => 'Kampanya', 'image' => UploadedFile::fake()->image('b.jpg'), 'url' => '/urunler', 'sort' => 1, 'is_active' => '1'])->assertSessionHas('success');

    expect(Coupon::findByCode('YAZ20')->is_active)->toBeTrue()->and(Banner::count())->toBe(1);
    $this->get('/')->assertSee('Kampanya');
});

test('paneldeki ciro ödenmiş siparişlerin toplamına eşittir', function () {
    Notification::fake();
    foreach (['19.99', '250.10', '333.33'] as $price) {
        placeOrder(User::factory()->create(), [[sellableVariant(['price' => $price]), 1]]);
    }
    $report = app(SalesReport::class);
    $expected = (float) Order::where('payment_status', 'paid')->sum('total');

    expect((float) $report->platform()['revenue'])->toEqualWithDelta($expected, 0.001)
        ->and($report->daily()->sum('revenue'))->toEqualWithDelta($expected, 0.001);
});

test('CSV indirilir ve formül içeren ad etkisizleştirilir', function () {
    Notification::fake();
    placeOrder(User::factory()->create(['name' => '=1+1']), [[sellableVariant(), 1]]);

    $csv = $this->actingAs(User::factory()->admin()->create())->get(route('admin.orders.export'))->assertOk()->streamedContent();
    expect($csv)->toContain('Sipariş No')->toContain("'=1+1");
});

test('hakediş teslim edilen siparişten hesaplanır ve ödenmiş kayıt değişmez', function () {
    Notification::fake();
    $order = placeOrder(User::factory()->create(), [[sellableVariant(['price' => '400.00']), 1]]);
    deliver($order->subOrders()->firstOrFail());
    $action = app(GeneratePayoutsAction::class);
    $action->execute(CarbonImmutable::now());

    $payout = SellerPayout::firstOrFail();
    expect($payout)->gross->toBe('400.00')->commission->toBe('40.00')->net->toBe('360.00');
    $payout->update(['paid_at' => now()]);
    expect($action->execute(CarbonImmutable::now()))->toBe(0);
});
