<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 *
 * @property-read string|float|null $rating
 * @property-read int|null $review_count
 */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category?->only(['id', 'name', 'slug']),
            'brand' => $this->brand?->only(['id', 'name', 'slug']),
            'seller' => $this->seller->only(['id', 'store_name', 'slug']),
            'rating' => $this->rating !== null ? round((float) $this->rating, 1) : null,
            'review_count' => (int) $this->review_count,
            'images' => $this->galleryUrls(),
            'variants' => $this->variants->map(fn ($variant) => [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'color' => $variant->color,
                'size' => $variant->size,
                'price' => $variant->price,
                'discount_price' => $variant->discount_price,
                'stock' => $variant->stock,
            ])->values(),
        ];
    }
}
