<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email'=>'admin@example.com'], ['name'=>'ARMA Yönetici','password'=>bcrypt('Password123!'),'role'=>'admin','email_verified_at'=>now()]);

        $categoryNames = ['Giyim','Ayakkabı','Çanta','Takı','Saat','Aksesuar','Kozmetik','Parfüm','Elektronik','Ev Dekorasyonu','Mutfak','Kitap','Spor','Oyuncak','Diğer'];
        $categories = collect();
        foreach ($categoryNames as $index=>$name) {
            $categories->push(Category::firstOrCreate(['slug'=>Str::slug($name)], ['name'=>$name,'commission_rate'=>10,'sort'=>$index+1]));
        }

        $sellers = collect();
        for ($i=1;$i<=5;$i++) {
            $user = User::firstOrCreate(['email'=>"satici{$i}@example.com"], ['name'=>"Satıcı {$i}",'password'=>bcrypt('Password123!'),'role'=>'seller','email_verified_at'=>now()]);
            $user->forceFill(['role'=>'seller'])->save();
            $sellers->push(Seller::firstOrCreate(['user_id'=>$user->id], ['store_name'=>"Mağaza {$i}",'slug'=>"magaza-{$i}",'description'=>'ARMA örnek satıcı mağazası','status'=>'approved']));
        }

        for ($i=1;$i<=20;$i++) {
            User::firstOrCreate(['email'=>"musteri{$i}@example.com"], ['name'=>"Müşteri {$i}",'password'=>bcrypt('Password123!'),'role'=>'customer','email_verified_at'=>now()]);
        }

        for ($i=1;$i<=100;$i++) {
            $name = "ARMA Örnek Ürün {$i}";
            $product = Product::firstOrCreate(['slug'=>Str::slug($name)."-{$i}"], [
                'seller_id'=>$sellers[($i-1)%$sellers->count()]->id,
                'category_id'=>$categories[($i-1)%$categories->count()]->id,
                'name'=>$name,'description'=>"{$name} ürün açıklaması.",'status'=>'approved',
            ]);
            $product->variants()->firstOrCreate(['sku'=>'SKU-'.str_pad((string)$i,4,'0',STR_PAD_LEFT)], ['price'=>100+$i,'stock'=>20]);
        }
    }
}
