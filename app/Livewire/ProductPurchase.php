<?php

namespace App\Livewire;

use App\Exceptions\MarketplaceException;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Varyant seçimi: fiyat ve stok sayfa yenilenmeden güncellenir.
 *
 * @property-read Product $product
 */
class ProductPurchase extends Component
{
    #[Locked]
    public int $productId;

    public ?string $color = null;

    public ?string $size = null;

    public int $quantity = 1;

    public ?string $message = null;

    public bool $failed = false;

    public function mount(Product $product): void
    {
        $this->productId = $product->id;
        $variant = $product->cardVariant();
        $this->color = $variant?->color;
        $this->size = $variant?->size;
    }

    #[Computed]
    public function product(): Product
    {
        return Product::query()->visible()->with('variants')->findOrFail($this->productId);
    }

    public function selected(): ?ProductVariant
    {
        return $this->product->variants
            ->first(fn (ProductVariant $variant) => $variant->color === $this->color && $variant->size === $this->size);
    }

    public function chooseColor(string $color): void
    {
        $this->color = $color;
        $this->message = null;

        // Seçili beden bu renkte yoksa, bu rengin ilk uygun bedenine geç.
        if (! $this->selected()) {
            $variants = $this->product->variants->where('color', $color);
            $this->size = ($variants->firstWhere('stock', '>', 0) ?? $variants->first())?->size;
        }
    }

    public function chooseSize(string $size): void
    {
        $this->size = $size;
        $this->message = null;
    }

    public function addToCart(CartService $carts): void
    {
        $this->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.config('marketplace.max_quantity_per_item')]]);
        $variant = $this->selected();

        try {
            if (! $variant) {
                throw new MarketplaceException('Lütfen bir seçenek belirle.');
            }
            $carts->add($carts->findOrCreate(auth()->user()), $variant, $this->quantity);
            $this->failed = false;
            $this->message = 'Ürün sepetine eklendi.';
            $this->dispatch('cart-updated', count: $carts->count(auth()->user()));
        } catch (MarketplaceException $exception) {
            $this->failed = true;
            $this->message = $exception->getMessage();
        }
    }

    public function render(): View
    {
        $variants = $this->product->variants;

        return view('livewire.product-purchase', [
            'variant' => $this->selected(),
            'colors' => $variants->pluck('color')->filter()->unique()->values(),
            'sizes' => $variants->pluck('size')->filter()->unique()->values(),
            'availableSizes' => $variants->where('color', $this->color)->pluck('size')->filter()->all(),
        ]);
    }
}
