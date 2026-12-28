<?php

namespace App\Services;

use App\Exceptions\MarketplaceException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\CartLine;
use App\Support\Money;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Üye ve misafir sepeti. Misafir sepeti oturumda tutulan bir anahtarla bulunur. */
class CartService
{
    private const string GUEST_KEY = 'guest_cart';

    private const string COUPON_KEY = 'coupon_code';

    public function find(?User $user): ?Cart
    {
        if ($user) {
            return Cart::query()->where('user_id', $user->id)->first();
        }

        $token = session(self::GUEST_KEY);

        return $token ? Cart::query()->whereNull('user_id')->where('session_id', $token)->first() : null;
    }

    public function findOrCreate(?User $user): Cart
    {
        if ($cart = $this->find($user)) {
            return $cart;
        }

        if ($user) {
            return Cart::create(['user_id' => $user->id]);
        }

        $token = (string) Str::uuid();
        session([self::GUEST_KEY => $token]);

        return Cart::create(['session_id' => $token]);
    }

    /** @return Collection<int, CartItem> */
    public function items(?Cart $cart): Collection
    {
        if (! $cart) {
            return new Collection;
        }

        return $cart->items()
            ->with(['variant', 'product.seller', 'product.category', 'product.media'])
            ->orderBy('id')
            ->get()
            // Ürünü ya da varyantı silinmiş satırlar sepette gösterilmez.
            ->filter(fn (CartItem $item) => $item->product !== null && $item->variant !== null)
            ->values();
    }

    public function add(Cart $cart, ProductVariant $variant, int $quantity): void
    {
        if (! $variant->product?->isVisible()) {
            throw new MarketplaceException('Bu ürün şu anda satışta değil.');
        }

        $item = $cart->items()->firstOrNew(['product_variant_id' => $variant->id]);
        $this->store($item, $variant, ($item->quantity ?? 0) + $quantity);
    }

    public function changeQuantity(CartItem $item, int $quantity): void
    {
        $variant = $item->variant ?? throw new MarketplaceException('Bu ürün artık satışta değil.');
        $this->store($item, $variant, $quantity);
    }

    private function store(CartItem $item, ProductVariant $variant, int $quantity): void
    {
        $max = (int) config('marketplace.max_quantity_per_item');

        if ($quantity > $variant->stock) {
            throw new MarketplaceException("Yeterli stok yok. Bu üründen en fazla {$variant->stock} adet alabilirsin.");
        }
        if ($quantity > $max) {
            throw new MarketplaceException("Bir üründen en fazla {$max} adet alabilirsin.");
        }

        $item->fill([
            'product_id' => $variant->product_id,
            'quantity' => $quantity,
            'price' => $variant->finalPrice(),
        ])->save();
    }

    /** Giriş yapınca misafir sepetini kullanıcının sepetine taşır. Stoğu aşan adet stokla sınırlanır. */
    public function mergeGuestCart(User $user): void
    {
        $guest = $this->find(null);

        if (! $guest) {
            return;
        }

        DB::transaction(function () use ($guest, $user) {
            $cart = $this->findOrCreate($user);
            $max = (int) config('marketplace.max_quantity_per_item');

            foreach ($this->items($guest) as $guestItem) {
                $item = $cart->items()->firstOrNew(['product_variant_id' => $guestItem->product_variant_id]);
                $quantity = min(($item->quantity ?? 0) + $guestItem->quantity, $guestItem->variant->stock, $max);

                if ($quantity > 0) {
                    $this->store($item, $guestItem->variant, $quantity);
                }
            }

            $guest->delete();
        });

        session()->forget(self::GUEST_KEY);
    }

    /**
     * Fiyat her zaman varyantın güncel fiyatından okunur.
     *
     * @param  iterable<CartItem>  $items
     * @return list<CartLine>
     */
    public function lines(iterable $items): array
    {
        $lines = [];
        foreach ($items as $item) {
            $lines[] = new CartLine($item->product->seller_id, Money::toKurus($item->variant->finalPrice()), $item->quantity);
        }

        return $lines;
    }

    public function count(?User $user): int
    {
        return (int) $this->find($user)?->items()->sum('quantity');
    }

    public function couponCode(): ?string
    {
        return session(self::COUPON_KEY);
    }

    public function applyCoupon(string $code, int $subtotal): Coupon
    {
        $coupon = Coupon::findByCode($code) ?? throw new MarketplaceException('Böyle bir kupon bulunamadı.');

        if ($problem = $coupon->problemFor($subtotal)) {
            throw new MarketplaceException($problem);
        }

        session([self::COUPON_KEY => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    /** Oturumdaki kupon hâlâ kullanılabiliyorsa döndürür. */
    public function activeCoupon(int $subtotal): ?Coupon
    {
        $code = $this->couponCode();
        $coupon = $code ? Coupon::findByCode($code) : null;

        return $coupon && $coupon->problemFor($subtotal) === null ? $coupon : null;
    }
}
