<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function catalogProduct(array $overrides = []): Product
{
    $user = User::factory()->create(['role' => 'seller']);
    $seller = Seller::create(['user_id' => $user->id, 'store_name' => 'Test Mağaza', 'slug' => 'test-magaza', 'status' => 'approved']);
    $category = Category::create(['name' => 'Takı', 'slug' => 'taki-test', 'commission_rate' => 10]);
    $product = Product::create(array_merge(['seller_id' => $seller->id, 'category_id' => $category->id, 'name' => 'Test Kolye', 'slug' => 'test-kolye', 'status' => 'approved'], $overrides));
    ProductVariant::create(['product_id' => $product->id, 'sku' => 'TEST-'.uniqid(), 'price' => 100, 'stock' => 5]);

    return $product;
}

test('catalog page is publicly accessible', function () {
    $this->get('/urunler')->assertOk();
});
test('catalog API returns approved products', function () {
    catalogProduct();
    $this->getJson('/api/v1/products')->assertOk()->assertJsonCount(1, 'data');
});
test('catalog API returns categories', function () {
    Category::create(['name' => 'Test', 'slug' => 'test-category']);
    $this->getJson('/api/v1/categories')->assertOk()->assertJsonFragment(['name' => 'Test']);
});
test('pending products are hidden from catalog API', function () {
    catalogProduct(['status' => 'pending']);
    $this->getJson('/api/v1/products')->assertOk()->assertJsonCount(0, 'data');
});
test('product detail is accessible for approved product', function () {
    $product = catalogProduct();
    $this->get('/urun/'.$product->slug)->assertOk();
});
