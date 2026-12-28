<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/** Arama, filtre ve sıralama. Tüm filtreler URL'de durur: ?marka=x&min=100 */
class CatalogQuery
{
    public const array FILTERS = ['q', 'kategori', 'marka', 'min', 'max', 'renk', 'beden', 'puan', 'sirala'];

    public const array SORTS = [
        'yeni' => 'En yeni',
        'fiyat-artan' => 'Fiyat (artan)',
        'fiyat-azalan' => 'Fiyat (azalan)',
        'cok-degerlendirilen' => 'En çok değerlendirilen',
    ];

    private const string PRICE = 'COALESCE(discount_price, price)';

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Product>
     */
    public function build(array $filters): Builder
    {
        $filters = array_filter($filters, fn ($value) => is_scalar($value) && $value !== '');
        $query = Product::query()->visible()->forCards();

        if (isset($filters['q'])) {
            $this->search($query, (string) $filters['q']);
        }
        if (isset($filters['kategori'])) {
            $query->whereIn('category_id', $this->categoryIds((string) $filters['kategori']));
        }
        if (isset($filters['marka'])) {
            $query->whereHas('brand', fn (Builder $brand) => $brand->where('slug', $filters['marka']));
        }

        // Tüm varyant koşulları aynı varyantta sağlanmalı (kırmızı + M + 100-200 TL gibi).
        $query->whereHas('variants', function (Builder $variant) use ($filters) {
            $variant->where('stock', '>', 0)
                ->when($filters['renk'] ?? null, fn (Builder $q, $color) => $q->where('color', $color))
                ->when($filters['beden'] ?? null, fn (Builder $q, $size) => $q->where('size', $size))
                ->when(is_numeric($filters['min'] ?? null), fn (Builder $q) => $q->whereRaw(self::PRICE.' >= CAST(? AS DECIMAL(10,2))', [(float) $filters['min']]))
                ->when(is_numeric($filters['max'] ?? null), fn (Builder $q) => $q->whereRaw(self::PRICE.' <= CAST(? AS DECIMAL(10,2))', [(float) $filters['max']]));
        });

        if (is_numeric($filters['puan'] ?? null)) {
            $query->whereIn('products.id', DB::table('reviews')
                ->select('product_id')
                ->where('is_approved', true)
                ->groupBy('product_id')
                ->havingRaw('AVG(rating) >= ?', [(int) $filters['puan']]));
        }

        $this->sort($query, (string) ($filters['sirala'] ?? 'yeni'));

        return $query;
    }

    /** @param Builder<Product> $query */
    public function search(Builder $query, string $term): void
    {
        $words = array_slice(preg_split('/[^\p{L}\p{N}]+/u', trim($term), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 6);
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($term)).'%';
        // FULLTEXT 3 harften kısa sözcükleri indekslemez; onlar için LIKE kullanılır.
        $fullText = DB::getDriverName() === 'mysql'
            && $words !== []
            && min(array_map('mb_strlen', $words)) >= 3;

        $query->where(function (Builder $q) use ($words, $like, $fullText) {
            if ($fullText) {
                $q->whereFullText('name', implode(' ', array_map(fn ($word) => "+{$word}*", $words)), ['mode' => 'boolean']);
            } else {
                $q->whereRaw("name LIKE ? ESCAPE '!'", [$like]);
            }
            $q->orWhereHas('brand', fn (Builder $brand) => $brand->whereRaw("name LIKE ? ESCAPE '!'", [$like]));
        });
    }

    /** @param Builder<Product> $query */
    private function sort(Builder $query, string $sort): void
    {
        $price = DB::table('product_variants')
            ->selectRaw('MIN('.self::PRICE.')')
            ->whereColumn('product_id', 'products.id')
            ->whereNull('deleted_at')
            ->where('stock', '>', 0);

        match ($sort) {
            'fiyat-artan' => $query->orderBy($price),
            'fiyat-azalan' => $query->orderByDesc($price),
            'cok-degerlendirilen' => $query->orderByDesc('review_count'),
            default => $query->latest('products.created_at'),
        };

        $query->orderByDesc('products.id');
    }

    /** @return list<int> Kategori ve alt kategorileri */
    private function categoryIds(string $slug): array
    {
        $category = Category::query()->where('slug', $slug)->with('children:id,parent_id')->first();

        return $category ? [$category->id, ...$category->children->map(fn (Category $child) => $child->id)->values()->all()] : [];
    }
}
