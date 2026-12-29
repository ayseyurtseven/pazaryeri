<?php

use App\Livewire\SearchBox;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\StockPhotos;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

test('kategori sayfası alt kategorilerdeki ürünleri de gösterir', function () {
    $parent = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $parent->id]);
    sellableVariant(product: ['category_id' => $child->id, 'name' => 'Alt Ürün']);
    sellableVariant(product: ['name' => 'Alakasız']);

    $this->get("/kategori/{$parent->slug}")->assertOk()->assertSee('Alt Ürün')->assertDontSee('Alakasız');
});

test('filtreler URL ile paylaşılabilir', function () {
    $brand = Brand::create(['name' => 'Marka X', 'slug' => 'x']);
    sellableVariant(['price' => '150.00', 'color' => 'Siyah'], ['brand_id' => $brand->id, 'name' => 'Uygun']);
    sellableVariant(['price' => '50.00', 'color' => 'Siyah'], ['brand_id' => $brand->id, 'name' => 'Fazla Ucuz']);
    sellableVariant(['price' => '150.00', 'color' => 'Siyah'], ['name' => 'Markasız Olan']);

    $this->get('/urunler?marka=x&min=100&renk=Siyah')->assertSee('Uygun')->assertDontSee('Fazla Ucuz')->assertDontSee('Markasız Olan');
});

test('fiyat filtresi indirimli fiyatı kullanır', function () {
    sellableVariant(['price' => '200.00', 'discount_price' => '80.00'], ['name' => 'İndirimli Ürün']);

    $this->get('/urunler?max=100')->assertSee('İndirimli Ürün');
    $this->get('/urunler?min=150')->assertDontSee('İndirimli Ürün');
});

test('fiyata göre sıralama çalışır', function () {
    sellableVariant(['price' => '300.00'], ['name' => 'Pahalı']);
    sellableVariant(['price' => '100.00'], ['name' => 'Ucuz']);

    $this->get('/urunler?sirala=fiyat-artan')->assertSeeInOrder(['Ucuz', 'Pahalı']);
    $this->get('/urunler?sirala=fiyat-azalan')->assertSeeInOrder(['Pahalı', 'Ucuz']);
});

test('arama ürün adında ve markada çalışır, özel karakter hata vermez', function () {
    $brand = Brand::create(['name' => 'Zeytin', 'slug' => 'zeytin']);
    sellableVariant(product: ['name' => 'Keten Gömlek']);
    sellableVariant(product: ['name' => 'Vazo', 'brand_id' => $brand->id]);

    $this->get('/urunler?q=Keten')->assertSee('Keten Gömlek')->assertDontSee('Vazo');
    $this->get('/urunler?q=Zeytin')->assertSee('Vazo');
    $this->get('/urunler?q='.urlencode('+-*"%_!('))->assertOk();
    $this->get('/urunler?q[]=x&min=abc')->assertOk();
});

test('arama kutusu yazarken öneri verir', function () {
    sellableVariant(product: ['name' => 'Keten Gömlek']);

    Livewire::test(SearchBox::class)->set('term', 'Ket')->assertSee('Keten Gömlek');
});

test('ürün ve mağaza sayfaları açılır', function () {
    $product = sellableVariant()->product;

    $this->get(route('products.show', $product->slug))->assertOk()->assertSee($product->name);
    $this->get(route('stores.show', $product->seller->slug))->assertOk()->assertSee($product->name);
});

test('ana sayfa örnek veriyle 15\'ten az sorguyla açılır', function () {
    $this->seed(DatabaseSeeder::class);
    $category = Category::firstOrFail();
    $sellerId = Product::firstOrFail()->seller_id;
    $now = now();
    Product::insert(array_map(fn ($i) => ['seller_id' => $sellerId, 'category_id' => $category->id, 'name' => "Toplu {$i}", 'slug' => "toplu-{$i}", 'status' => 'approved', 'created_at' => $now, 'updated_at' => $now], range(1, 900)));
    ProductVariant::insert(Product::where('slug', 'like', 'toplu-%')->pluck('id')->map(fn ($id) => ['product_id' => $id, 'sku' => "T{$id}", 'price' => 10, 'stock' => 1])->all());
    cache()->flush();
    DB::enableQueryLog();

    $this->get('/')->assertOk()->assertSee('Çok satanlar')->assertSee('Yeni gelenler');

    expect(Product::count())->toBe(1000)->and(count(DB::getQueryLog()) - 1)->toBeLessThan(15);
});

test('ürün değişince ana sayfa önbelleği temizlenir', function () {
    $this->get('/')->assertDontSee('Taze Ürün');
    sellableVariant(product: ['name' => 'Taze Ürün']);

    $this->get('/')->assertSee('Taze Ürün');
});

test('favori eklenir ve çıkarılır', function () {
    $user = User::factory()->create();
    $product = sellableVariant()->product;

    $this->actingAs($user)->post(route('favorites.toggle', $product));
    $this->get(route('favorites.index'))->assertSee($product->name);
    $this->post(route('favorites.toggle', $product));
    expect($user->favorites()->count())->toBe(0);
});

test('tek varsayılan adres olur ve başkasının adresi değiştirilemez', function () {
    $user = User::factory()->create();
    $data = ['title' => 'Ev', 'city' => 'İzmir', 'district' => 'Konak', 'full_address' => 'Deneme Sokak No 5', 'is_default' => '1'];
    $this->actingAs($user)->post(route('addresses.store'), $data);
    $this->post(route('addresses.store'), [...$data, 'title' => 'İş']);
    expect($user->addresses()->where('is_default', true)->pluck('title')->all())->toBe(['İş']);

    $this->actingAs(User::factory()->create())->delete(route('addresses.destroy', Address::firstOrFail()))->assertForbidden();
});

test('form hataları Türkçe görünür', function () {
    $this->actingAs(User::factory()->create())->post(route('addresses.store'), [])->assertSessionHasErrors(['title' => 'Başlık zorunlu.']);
});

test('100 örnek ürünün her birinin görseli farklıdır', function () {
    $this->seed(DatabaseSeeder::class);
    $urls = Product::with(['category', 'media'])->get()->map(fn (Product $product) => $product->thumbUrl());

    expect($urls)->toHaveCount(100)->and($urls->unique())->toHaveCount(100)
        ->and(Product::whereNotIn('name', array_keys(StockPhotos::PRODUCTS))->count())->toBe(0);
});

test('yazım hatalı arama doğru ürünü bulur', function (string $typo) {
    sellableVariant(product: ['name' => 'Kablosuz Kulaklık']);
    sellableVariant(product: ['name' => 'Seramik Vazo']);

    $this->get('/urunler?q='.urlencode($typo))->assertSee('Kablosuz Kulaklık')->assertSee('için sonuçlar gösteriliyor')->assertDontSee('Seramik Vazo');
})->with(['kulaklk', 'kablozuz', 'kulaklik']);

test('ilgisiz arama öneri uydurmaz', function () {
    sellableVariant(product: ['name' => 'Seramik Vazo']);

    $this->get('/urunler?q=bilgisayar')->assertSee('0 ürün')->assertDontSee('gösteriliyor');
});

test('ilçe seçilen ile ait olmalı', function () {
    $data = ['title' => 'Ev', 'city' => 'İzmir', 'district' => 'Kadıköy', 'full_address' => 'Deneme Sokak No 5'];

    $this->actingAs(User::factory()->create())->post(route('addresses.store'), $data)->assertSessionHasErrors('district');
    $this->post(route('addresses.store'), [...$data, 'district' => 'Konak'])->assertSessionHasNoErrors();
});
