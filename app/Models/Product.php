<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use App\Support\StockPhotos;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'seller_id',
        'category_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'status',
        'is_active',
        'image_path',
    ];

    protected $casts = [
        'status' => ApprovalStatus::class,
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * Vitrinde görünebilecek ürünler: onaylı, aktif ve satıcısı onaylı.
     *
     * @param  Builder<Product>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('products.status', ApprovalStatus::Approved)
            ->where('products.is_active', true)
            ->whereHas('seller', fn (Builder $seller) => $seller->where('status', ApprovalStatus::Approved));
    }

    /**
     * Ürün kartı için gereken her şeyi tek seferde yükler (N+1 olmaz).
     *
     * @param  Builder<Product>  $query
     */
    public function scopeForCards(Builder $query): void
    {
        $query->with(['category', 'brand', 'seller', 'variants', 'media'])
            ->withAvg(['reviews as rating' => fn (Builder $review) => $review->where('is_approved', true)], 'rating')
            ->withCount(['reviews as review_count' => fn (Builder $review) => $review->where('is_approved', true)]);
    }

    public function isVisible(): bool
    {
        return $this->status === ApprovalStatus::Approved && $this->is_active && $this->seller->isApproved();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Kuyrukta üretilir; hazır olana kadar özgün görsel gösterilir.
        $this->addMediaConversion('thumb')->fit(Fit::Crop, 500, 500)->format('webp');
    }

    /** @return list<string> */
    public function galleryUrls(): array
    {
        $urls = $this->getMedia('images')->map(fn (Media $media) => $media->getUrl())->values()->all();

        if ($this->image_path) {
            $urls[] = asset('storage/'.$this->image_path);
        }

        return $urls !== [] ? array_values($urls) : [StockPhotos::for($this, 900)];
    }

    public function thumbUrl(): string
    {
        $media = $this->getFirstMedia('images');

        if ($media) {
            return $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl();
        }

        return $this->image_path ? asset('storage/'.$this->image_path) : StockPhotos::for($this, 600);
    }

    /** Kartta gösterilecek varyant: stokta olanların en ucuzu. */
    public function cardVariant(): ?ProductVariant
    {
        return $this->variants
            ->sortBy(fn (ProductVariant $variant) => [$variant->stock > 0 ? 0 : 1, (float) $variant->finalPrice()])
            ->first();
    }

    /** @return BelongsTo<Seller, $this> */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<Brand, $this> */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /** @return HasMany<ProductVariant, $this> */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id');
    }

    /** @return HasMany<Review, $this> */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** @return HasMany<Favorite, $this> */
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
