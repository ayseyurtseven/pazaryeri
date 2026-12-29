<?php

namespace App\Services;

use App\Enums\SubOrderStatus;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Kategori ağacı ve ana sayfa blokları önbellekte tutulur; ürün, kategori ya da banner değişince temizlenir.
 * Önbelleğe model değil, sade dizi ve id yazılır (Laravel 13 nesne önbelleğini varsayılan olarak kapatır).
 */
class StorefrontCache
{
    private const string CATEGORIES = 'storefront.categories';

    private const string WORDS = 'storefront.words';

    private const string HOME = 'storefront.home';

    /** @return list<array{id: int, name: string, slug: string, children: list<array{id: int, name: string, slug: string}>}> */
    public function categoryTree(): array
    {
        return Cache::remember(self::CATEGORIES, now()->addDay(), function () {
            $toArray = fn (Category $category) => ['id' => $category->id, 'name' => $category->name, 'slug' => $category->slug];

            return array_values(Category::query()->whereNull('parent_id')->orderBy('sort')->orderBy('name')
                ->with(['children' => fn ($query) => $query->orderBy('sort')->orderBy('name')])
                ->get()
                ->map(fn (Category $category) => [...$toArray($category), 'children' => array_values($category->children->map($toArray)->all())])
                ->all());
        });
    }

    /** @return array{banners: list<array<string, mixed>>, newest: Collection<int, Product>, bestSellers: Collection<int, Product>} */
    public function home(): array
    {
        $home = Cache::remember(self::HOME, now()->addMinutes(30), fn () => [
            'banners' => array_values(Banner::query()->where('is_active', true)->orderBy('sort')->get(['title', 'image', 'url'])->toArray()),
            'newest' => Product::query()->visible()->latest()->latest('id')->limit(8)->pluck('id')->all(),
            'bestSellers' => DB::table('order_items')
                ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
                ->join('sub_orders', 'sub_orders.id', '=', 'order_items.sub_order_id')
                ->whereNotIn('sub_orders.status', [SubOrderStatus::Cancelled->value, SubOrderStatus::Returned->value])
                ->groupBy('product_variants.product_id')
                ->orderByRaw('SUM(order_items.quantity) DESC')
                ->limit(8)
                ->pluck('product_variants.product_id')->all(),
        ]);

        $products = Product::query()->visible()->forCards()
            ->whereKey([...$home['newest'], ...$home['bestSellers']])
            ->get()->keyBy('id');
        $pick = fn (array $ids) => new Collection(array_values(array_filter(array_map(fn ($id) => $products->get($id), $ids))));

        return ['banners' => $home['banners'], 'newest' => $pick($home['newest']), 'bestSellers' => $pick($home['bestSellers'])];
    }

    /** @return list<string> Vitrindeki ürün, marka ve kategori adlarında geçen sözcükler */
    public function searchWords(): array
    {
        return Cache::remember(self::WORDS, now()->addHours(6), function () {
            $names = [
                ...Product::query()->visible()->toBase()->pluck('name')->all(),
                ...Brand::query()->toBase()->pluck('name')->all(),
            ];
            $words = preg_split('/[^\p{L}\p{N}]+/u', implode(' ', $names), -1, PREG_SPLIT_NO_EMPTY) ?: [];

            return array_values(array_unique(array_filter($words, fn (string $word) => mb_strlen($word) >= 3)));
        });
    }

    public function flush(): void
    {
        Cache::forget(self::WORDS);
        Cache::forget(self::CATEGORIES);
        Cache::forget(self::HOME);
    }
}
