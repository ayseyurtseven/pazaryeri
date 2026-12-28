<?php

use App\Enums\ApprovalStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use App\Notifications\SellerReviewedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

function productForm(array $overrides = []): array
{
    return ['name' => 'Yeni Ürün', 'category_id' => Category::factory()->create()->id, 'variants' => [['price' => '99.90', 'stock' => 4]], ...$overrides];
}

test('satıcı başvurusu beklemede başlar ve onaylanınca panel açılır', function () {
    Notification::fake();
    $user = User::factory()->create();
    $data = ['store_name' => 'Deneme Mağaza', 'tax_number' => '1234567890', 'iban' => 'tr00 0000 0000 0000 0000 0000 00'];

    $this->actingAs($user)->post(route('seller.apply.store'), $data)->assertSessionHas('success');
    $seller = Seller::firstOrFail();
    expect($seller->status)->toBe(ApprovalStatus::Pending);
    $this->get(route('seller.dashboard'))->assertForbidden();

    $this->actingAs(User::factory()->admin()->create())->patch(route('admin.sellers.decide', $seller), ['approve' => '1']);
    $this->actingAs($user->refresh())->get(route('seller.dashboard'))->assertOk();
    expect($user->role)->toBe(UserRole::Seller);
    Notification::assertSentTo($user, SellerReviewedNotification::class);
});

test('geçersiz IBAN Türkçe hata verir', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('seller.apply.store'), ['store_name' => 'X Mağaza', 'tax_number' => '1234567890', 'iban' => 'yanlış'])
        ->assertSessionHasErrors(['iban' => 'IBAN, TR ile başlamalı ve ardından 24 rakam gelmeli.']);
});

test('satıcı A satıcı B\'nin ürününü düzenleyemez', function () {
    [$mine, $others] = Product::factory()->count(2)->create();

    $this->actingAs($mine->seller->user)->get(route('seller.products.edit', $others))->assertForbidden();
    $this->put(route('seller.products.update', $others), productForm())->assertForbidden();
    $this->delete(route('seller.products.destroy', $others))->assertForbidden();
});

test('satıcı çok varyantlı ve görselli ürün ekler, ürün onay bekler', function () {
    Storage::fake('public');
    $seller = Seller::factory()->create();

    $this->actingAs($seller->user)->post(route('seller.products.store'), productForm([
        'variants' => [['color' => 'Siyah', 'size' => 'M', 'price' => '100', 'stock' => 3], ['color' => 'Bordo', 'size' => 'M', 'price' => '120', 'discount_price' => '90', 'stock' => 0]],
        'images' => [UploadedFile::fake()->image('a.jpg', 600, 600), UploadedFile::fake()->image('b.png', 600, 600)],
    ]))->assertRedirect(route('seller.products.index'));

    $product = $seller->products()->firstOrFail();
    expect($product->status)->toBe(ApprovalStatus::Pending)->and($product->variants)->toHaveCount(2)
        ->and($product->getMedia('images'))->toHaveCount(2)
        ->and($product->getFirstMedia('images')->hasGeneratedConversion('thumb'))->toBeTrue();
    $this->get(route('products.show', $product->slug))->assertNotFound();
});

test('görsel olmayan dosya yüklenemez', function () {
    $this->actingAs(Seller::factory()->create()->user)
        ->post(route('seller.products.store'), productForm(['images' => [UploadedFile::fake()->create('zararli.php', 10)]]))
        ->assertSessionHasErrors('images.0');
});

test('indirimli fiyat normal fiyattan yüksek olamaz', function () {
    $this->actingAs(Seller::factory()->create()->user)
        ->post(route('seller.products.store'), productForm(['variants' => [['price' => '50', 'discount_price' => '60', 'stock' => 1]]]))
        ->assertSessionHasErrors('variants.0.discount_price');
});

test('yalnızca stok değişirse ürün yayında kalır, ad değişirse onaya gider', function () {
    $variant = sellableVariant();
    $product = $variant->product;
    $data = productForm(['name' => $product->name, 'description' => $product->description, 'category_id' => $product->category_id, 'variants' => [['id' => $variant->id, 'price' => '100', 'stock' => 99]]]);

    $this->actingAs($product->seller->user)->put(route('seller.products.update', $product), $data);
    expect($variant->refresh()->stock)->toBe(99)->and($product->refresh()->status)->toBe(ApprovalStatus::Approved);

    $this->put(route('seller.products.update', $product), [...$data, 'name' => 'Bambaşka Ad']);
    expect($product->refresh()->status)->toBe(ApprovalStatus::Pending);
});

test('pasif ürün vitrinde görünmez', function () {
    $product = sellableVariant()->product;
    $this->actingAs($product->seller->user)->post(route('seller.products.toggle', $product));

    $this->get(route('products.show', $product->slug))->assertNotFound();
});
