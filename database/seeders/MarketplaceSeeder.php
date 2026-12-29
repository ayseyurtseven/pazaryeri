<?php

namespace Database\Seeders;

use App\Actions\Orders\CreateOrderAction;
use App\Enums\ApprovalStatus;
use App\Enums\SubOrderStatus;
use App\Enums\UserRole;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Seller;
use App\Models\User;
use App\Payments\DemoPaymentGateway;
use App\Services\CartService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** 1 admin, 5 satıcı, 20 müşteri, 15 kategori, 100 ürün ve örnek siparişler. */
class MarketplaceSeeder extends Seeder
{
    private const array CATEGORIES = [
        'Moda' => ['rate' => 15, 'children' => ['Giyim', 'Ayakkabı', 'Çanta', 'Takı', 'Saat']],
        'Kozmetik' => ['rate' => 12, 'children' => ['Parfüm']],
        'Elektronik' => ['rate' => 8, 'children' => ['Kulaklık']],
        'Ev ve Yaşam' => ['rate' => 12, 'children' => ['Dekorasyon', 'Mutfak']],
        'Hobi' => ['rate' => 10, 'children' => ['Kitap']],
    ];

    /** Kategori => [ürün adı => fotoğraftaki renk, en düşük fiyat, en yüksek fiyat, bedenler, ikinci renk eklensin mi] */
    private const array PRODUCTS = [
        'Giyim' => [[
            'Beyaz Keten Gömlek' => 'Beyaz',
            'Mavi Beyaz Gömlek' => 'Mavi',
            'Beyaz Polo Tişört' => 'Beyaz',
            'Kahverengi Bomber Ceket' => 'Kahverengi',
            'Siyah Deri Ceket' => 'Siyah',
            'Mavi Kot Ceket' => 'Mavi',
            'Mavi Fermuarlı Kapüşonlu' => 'Mavi',
            'Püsküllü Örgü Panço' => 'Bej',
            'Kırmızı Kolsuz Elbise' => 'Kırmızı',
            'Siyah Askılı Elbise' => 'Siyah',
        ], 249, 1499, ['S', 'M', 'L'], true],
        'Ayakkabı' => [[
            'Kırmızı Spor Ayakkabı' => 'Kırmızı',
            'Yeşil Koşu Ayakkabısı' => 'Yeşil',
            'Bordo Kanvas Ayakkabı' => 'Bordo',
            'Pastel Sneaker' => 'Pastel',
            'Kahverengi Sneaker' => 'Kahverengi',
            'Siyah Deri Sneaker' => 'Siyah',
            'Turuncu Beyaz Spor Ayakkabı' => 'Turuncu',
            'Beyaz Delikli Sneaker' => 'Beyaz',
            'Beyaz Kısa Bilekli Sneaker' => 'Beyaz',
            'Kahverengi Deri Bot' => 'Kahverengi',
        ], 399, 2299, ['37', '38', '39', '40'], true],
        'Çanta' => [[
            'Kahverengi Deri El Çantası' => 'Kahverengi',
            'Kırmızı Deri Çanta' => 'Kırmızı',
            'Siyah Deri El Çantası' => 'Siyah',
            'Kahverengi Çapraz Çanta' => 'Kahverengi',
            'Kapitone Bej Çanta' => 'Bej',
            'Taba Omuz Çantası' => 'Taba',
            'Beyaz El Çantası' => 'Beyaz',
            'Altın Tokalı Kahverengi Çanta' => 'Kahverengi',
            'Siyah Deri Omuz Çantası' => 'Siyah',
            'Gri Tokalı Deri Çanta' => 'Gri',
        ], 199, 1899, [], true],
        'Takı' => [[
            'Burgulu Halka Küpe' => 'Altın',
            'Kırmızı Taşlı Yüzük' => 'Kırmızı',
            'Gümüş Kolye' => 'Gümüş',
            'Ay Uçlu İkili Kolye' => 'Altın',
            'Mavi Taşlı Gümüş Küpe' => 'Gümüş',
            'Dörtlü İnce Kolye Seti' => 'Altın',
            'Zarif Altın Rengi Kolye' => 'Altın',
            'Altın Rengi Zincir Bileklik' => 'Altın',
            'Üçlü Taşlı Yüzük Seti' => 'Altın',
            'Çoklu Bileklik Seti' => 'Karışık',
        ], 149, 999, [], false],
        'Saat' => [[
            'Klasik Kol Saati' => null,
            'Beyaz Kadranlı Gümüş Saat' => 'Gümüş',
            'Şık Metal Kol Saati' => null,
            'Kahverengi Kayışlı Kronograf' => 'Kahverengi',
            'Deri Bantlı Kronograf Saat' => 'Kahverengi',
            'Siyah Gümüş Kronograf' => 'Siyah',
            'Altın Kadranlı Dalgıç Saati' => 'Altın',
            'Minimal Kol Saati' => null,
            'Gümüş Kronograf Saat' => 'Gümüş',
            'Spor Kronograf Saat' => null,
        ], 599, 4999, [], false],
        'Parfüm' => [[
            'Gece Altını Parfüm' => null,
            'Turkuaz Esinti Parfüm' => null,
            'Gümüş Kapaklı Parfüm' => null,
            'Saf Cam Parfüm' => null,
            'Güneşli Bahçe Parfüm' => null,
            'Siyah Kapaklı Parfüm' => null,
            'Berrak Su Parfüm' => null,
            'Amber Gecesi Parfüm' => null,
            'Günlük Parfüm Spreyi' => null,
            'Papatya Bahçesi Parfüm' => null,
        ], 349, 2499, ['50 ml', '100 ml'], false],
        'Kulaklık' => [[
            'Kablosuz Kulaklık' => null,
            'Krem Kulak Üstü Kulaklık' => 'Krem',
            'Siyah Kablosuz Kulaklık' => 'Siyah',
            'Altın Rengi Kablosuz Kulaklık' => 'Altın',
            'Günlük Kulak Üstü Kulaklık' => null,
            'Pembe Kablosuz Kulaklık' => 'Pembe',
            'Siyah Gümüş Stüdyo Kulaklığı' => 'Siyah',
            'Klasik Kulak Üstü Kulaklık' => null,
            'Kahverengi Kablolu Kulaklık' => 'Kahverengi',
            'Beyaz Kulak Üstü Kulaklık' => 'Beyaz',
        ], 299, 5999, [], false],
        'Dekorasyon' => [[
            'Beyaz Seramik Vazo' => 'Beyaz',
            'Cam Kavanozda Beyaz Mum' => 'Beyaz',
            'Kahverengi Cam Kokulu Mum' => 'Kahverengi',
            'Pirinç Şamdan' => null,
            'Kahverengi Beyaz Masa Lambası' => 'Kahverengi',
            'Ahşap Tabanlı Lamba' => null,
            'Beyaz Masa Lambası' => 'Beyaz',
            'Altın Rengi Masa Lambası' => 'Altın',
            'Yuvarlak Duvar Saati' => null,
            'Pirinç Duvar Saati' => null,
        ], 129, 1799, [], false],
        'Mutfak' => [[
            'Kırmızı Tencere Seti' => 'Kırmızı',
            'Üçlü Çelik Tencere Seti' => null,
            'Kızartma Tavası' => null,
            'Beyaz Seramik Kupa' => 'Beyaz',
            'Altın Kulplu Üçlü Kupa Seti' => null,
            'Altılı Renkli Fincan Seti' => null,
            'İkili Beyaz Kupa Seti' => 'Beyaz',
            'Doğal Seramik Kupa Çifti' => null,
            'Mavi Saklama Kutusu' => 'Mavi',
            'Ahşap Kase ve Tabak Seti' => null,
        ], 179, 2199, [], false],
        'Kitap' => [[
            'Beyaz Spiralli Defter' => null,
            'Beyaz Not Defteri' => null,
            'Çizgili Defter' => null,
            'Kareli Defter Seti' => null,
            'Boş Sayfalı Defter' => null,
            'Karton Kapaklı Kitap Seti' => null,
            'Roman Seti' => null,
            'Klasik Ciltli Kitaplar' => null,
            'Kahve Molası Kitabı' => null,
            'Deneme Kitabı' => null,
        ], 89, 499, [], false],
    ];

    public function run(): void
    {
        $password = Hash::make((string) config('marketplace.demo_password'));

        $this->user('admin@example.com', 'ARMA Yönetici', UserRole::Admin, $password);
        $sellers = collect(['Atölye Bordo', 'Moda Durağı', 'Tekno Köşe', 'Evim Güzel', 'Zarif Butik'])->map(function (string $store, int $index) use ($password) {
            $number = $index + 1;
            $user = $this->user("satici{$number}@example.com", "Satıcı {$number}", UserRole::Seller, $password);

            return Seller::firstOrCreate(['user_id' => $user->id], [
                'store_name' => $store,
                'slug' => Str::slug($store),
                'description' => "{$store} mağazasının örnek açıklaması.",
                'status' => ApprovalStatus::Approved,
                'tax_number' => '000000000'.$number,
                'iban' => 'TR'.str_repeat('0', 23).$number,
            ]);
        });
        $customers = collect(range(1, 20))
            ->map(fn (int $number) => $this->user("musteri{$number}@example.com", "Müşteri {$number}", UserRole::Customer, $password));

        $categories = $this->categories();
        $brands = collect(['Arma Studio', 'Nova', 'Lale', 'Kuzey', 'Mavi Atlas'])
            ->map(fn (string $name) => Brand::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]));

        $this->products($sellers, $categories, $brands);
        $this->campaigns();

        if (Order::query()->doesntExist()) {
            $this->orders($customers);
        }
    }

    private function user(string $email, string $name, UserRole $role, string $password): User
    {
        $user = User::query()->firstWhere('email', $email) ?? new User(['email' => $email, 'name' => $name]);
        if (! $user->exists) {
            $user->forceFill(['password' => $password, 'email_verified_at' => now()]);
        }
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    /** @return Collection<string, Category> */
    private function categories(): Collection
    {
        $result = collect();
        $sort = 0;

        foreach (self::CATEGORIES as $name => $info) {
            $parent = Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'parent_id' => null, 'commission_rate' => $info['rate'], 'sort' => ++$sort]);

            foreach ($info['children'] as $index => $child) {
                $result[$child] = Category::updateOrCreate(
                    ['slug' => Str::slug($child)],
                    ['name' => $child, 'parent_id' => $parent->id, 'commission_rate' => $info['rate'], 'sort' => $index + 1],
                );
            }
        }

        return $result;
    }

    /**
     * @param  Collection<int, Seller>  $sellers
     * @param  Collection<string, Category>  $categories
     * @param  Collection<int, Brand>  $brands
     */
    private function products(Collection $sellers, Collection $categories, Collection $brands): void
    {
        $number = 0;

        foreach (self::PRODUCTS as $categoryName => [$items, $min, $max, $sizes, $hasSecondColor]) {
            foreach (array_keys($items) as $index => $name) {
                $color = $items[$name];
                $colors = $hasSecondColor ? [$color, $color === 'Siyah' ? 'Beyaz' : 'Siyah'] : [$color];
                $number++;
                $product = Product::firstOrCreate(['slug' => Str::slug($name)], [
                    'seller_id' => $sellers[($number - 1) % 5]->id,
                    'category_id' => $categories[$categoryName]->id,
                    'brand_id' => $brands[($number * 2) % 5]->id,
                    'name' => $name,
                    'description' => "{$name}, günlük kullanım için özenle seçildi. Örnek ürün açıklamasıdır.",
                    'status' => ApprovalStatus::Approved,
                ]);

                if (! $product->wasRecentlyCreated) {
                    continue;
                }

                $product->forceFill(['created_at' => now()->subDays(100 - $number)])->save();
                $price = round($min + ($max - $min) * (($index * 37) % 100) / 100) + 0.9;
                $step = 0;

                foreach ($colors as $variantColor) {
                    foreach ($sizes ?: [null] as $size) {
                        $variantPrice = $size === '100 ml' ? $price * 1.6 : $price;
                        $product->variants()->create([
                            'sku' => sprintf('ARMA-%04d-%02d', $number, ++$step),
                            'color' => $variantColor,
                            'size' => $size,
                            'price' => number_format($variantPrice, 2, '.', ''),
                            'discount_price' => $number % 4 === 0 ? number_format($variantPrice * 0.8, 2, '.', '') : null,
                            'stock' => $step > 1 && ($number + $step) % 9 === 0 ? 0 : 5 + ($number * $step) % 20,
                        ]);
                    }
                }
            }
        }
    }

    private function campaigns(): void
    {
        Coupon::firstOrCreate(['code' => 'HOSGELDIN10'], ['type' => 'percentage', 'value' => 10, 'min_total' => 200]);
        Coupon::firstOrCreate(['code' => 'ARMA50'], ['type' => 'fixed', 'value' => 50, 'min_total' => 500, 'usage_limit' => 100]);
        Coupon::firstOrCreate(['code' => 'ESKI20'], ['type' => 'percentage', 'value' => 20, 'ends_at' => now()->subDay()]);

        Banner::firstOrCreate(['title' => 'Koleksiyonu Keşfet'], [
            'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1800&q=85',
            'url' => '/kategori/moda', 'sort' => 1,
        ]);
        Banner::firstOrCreate(['title' => 'Evine Sıcaklık Kat'], [
            'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1800&q=85',
            'url' => '/kategori/ev-ve-yasam', 'sort' => 2,
        ]);
    }

    /** @param Collection<int, User> $customers */
    private function orders(Collection $customers): void
    {
        $carts = app(CartService::class);
        // Örnek siparişler canlıda iyzico açık olsa bile demo ödemeyle oluşturulur.
        $createOrder = app()->makeWith(CreateOrderAction::class, ['gateway' => new DemoPaymentGateway]);
        $variants = ProductVariant::query()->where('stock', '>=', 3)->with('product.seller')->orderBy('id')->get()->unique('product_id')->values();

        foreach (range(0, 11) as $index) {
            $customer = $customers[$index % 6];
            $cart = $carts->findOrCreate($customer);

            foreach ([$index * 7, $index * 7 + 1] as $position) {
                $carts->add($cart, $variants[$position % $variants->count()], 1 + $index % 2);
            }

            $address = ['full_name' => $customer->name, 'phone' => '0500 000 00 00', 'city' => 'İstanbul', 'district' => 'Kadıköy', 'full_address' => 'Örnek Mahallesi, Deneme Sokak No: 1'];
            $order = $createOrder->execute($customer, $address, (string) Str::uuid(), notify: false);

            // Raporlar dolu görünsün diye siparişleri son günlere yay.
            $date = now()->subDays(24 - $index * 2);
            $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
            $status = [SubOrderStatus::Delivered, SubOrderStatus::Delivered, SubOrderStatus::Shipped, SubOrderStatus::Preparing, SubOrderStatus::Pending][intdiv($index, 3) + ($index > 9 ? 1 : 0)];

            foreach ($order->subOrders()->with('items.variant')->get() as $subOrder) {
                $sent = in_array($status, [SubOrderStatus::Shipped, SubOrderStatus::Delivered], true);
                $subOrder->forceFill([
                    'status' => $status,
                    'cargo_company' => $sent ? 'Örnek Kargo' : null,
                    'tracking_number' => $sent ? 'TR'.str_pad((string) $subOrder->id, 10, '0', STR_PAD_LEFT) : null,
                    'delivered_at' => $status === SubOrderStatus::Delivered ? $date->addDays(3) : null,
                    'created_at' => $date,
                ])->save();

                foreach ($status === SubOrderStatus::Delivered ? $subOrder->items : [] as $item) {
                    Review::firstOrCreate(
                        ['user_id' => $customer->id, 'product_id' => $item->variant->product_id],
                        ['order_item_id' => $item->id, 'rating' => 3 + $index % 3, 'comment' => 'Örnek yorum: ürün açıklamadaki gibi geldi.', 'is_approved' => $index % 5 !== 4],
                    );
                }
            }
        }
    }
}
