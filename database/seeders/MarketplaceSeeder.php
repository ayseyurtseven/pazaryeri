<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Seller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('Password123!'),
            'role' => 'admin',
        ]);

        $categories = collect();

        $categoryNames = [
            'Giyim', 'Ayakkabı', 'Çanta', 'Takı', 'Saat', 'Aksesuar',
            'Kozmetik', 'Parfüm', 'Elektronik', 'Ev Dekorasyonu',
            'Mutfak', 'Kitap', 'Spor', 'Oyuncak', 'Diğer',
        ];

        foreach ($categoryNames as $index => $categoryName) {
            $categories->push(Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'commission_rate' => 10,
                'sort' => $index + 1,
            ]));
        }

        $sellers = collect();

        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => "Satıcı $i",
                'email' => "satici$i@example.com",
                'password' => bcrypt('Password123!'),
                'role' => 'seller',
            ]);

            $sellers->push(Seller::create([
                'user_id' => $user->id,
                'store_name' => "Mağaza $i",
                'slug' => "magaza-$i",
                'description' => "Örnek satıcı mağazası",
                'status' => 'approved',
            ]));
        }

        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => "Müşteri $i",
                'email' => "musteri$i@example.com",
                'password' => bcrypt('Password123!'),
                'role' => 'customer',
            ]);
        }

        for ($i = 1; $i <= 100; $i++) {
            $name = "Örnek Ürün $i";

            $product = Product::create([
                'seller_id' => $sellers->random()->id,
                'category_id' => $categories->random()->id,
                'name' => $name,
                'slug' => Str::slug($name) . "-$i",
                'description' => "$name açıklaması",
                'status' => 'approved',
            ]);

            $product->variants()->create([
                'sku' => "SKU-" . str_pad($i, 4, '0', STR_PAD_LEFT),
                'price' => 100 + $i,
                'stock' => 20,
            ]);
        }
    }
}
