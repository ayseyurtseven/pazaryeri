<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Exceptions\PaymentFailedException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Payments\DirectPaymentGateway;
use App\Payments\PaymentGateway;
use App\Services\CartCalculator;
use App\Services\CartService;
use App\Services\CommissionCalculator;
use App\Services\OrderNotifier;
use App\Support\CartTotals;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Sepeti siparişe çevirir: 1 ana sipariş + satıcı başına 1 alt sipariş.
 * Her şey tek transaction içindedir; ödeme ya da stok başarısız olursa hiçbir kayıt değişmez.
 */
class CreateOrderAction
{
    public function __construct(
        private readonly CartService $carts,
        private readonly CartCalculator $calculator,
        private readonly CommissionCalculator $commissions,
        private readonly PaymentGateway $gateway,
        private readonly OrderNotifier $notifier,
    ) {}

    /**
     * @param  array<string, string>  $address
     * @param  array<string, mixed>  $paymentPayload
     */
    public function execute(User $user, array $address, string $checkoutToken, ?string $couponCode = null, array $paymentPayload = [], bool $notify = true): Order
    {
        $order = DB::transaction(function () use ($user, $address, $checkoutToken, $couponCode, $paymentPayload) {
            // Aynı kullanıcının eş zamanlı istekleri burada sıraya girer.
            $cart = Cart::query()->where('user_id', $user->id)->lockForUpdate()->first();

            if ($existing = $user->orders()->where('checkout_token', $checkoutToken)->first()) {
                return $existing;
            }

            $items = $this->lockItems($cart);
            $subtotal = $this->calculator->calculate($this->carts->lines($items))->subtotal;
            $coupon = $this->lockCoupon($couponCode, $subtotal);
            $totals = $this->calculator->calculate($this->carts->lines($items), $coupon);

            $order = $user->orders()->create([
                'checkout_token' => $checkoutToken,
                'order_number' => 'ARMA-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'address' => $address,
                'subtotal' => Money::toDecimal($totals->subtotal),
                'discount' => Money::toDecimal($totals->discount),
                'shipping' => Money::toDecimal($totals->shipping),
                'total' => Money::toDecimal($totals->total),
                'payment_status' => $this->gateway instanceof DirectPaymentGateway ? PaymentStatus::Paid : PaymentStatus::Pending,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
            ]);

            foreach ($items->groupBy(fn (CartItem $item) => $item->product->seller_id) as $sellerId => $sellerItems) {
                $this->createSubOrder($order, (int) $sellerId, $sellerItems, $totals);
            }

            $coupon?->increment('used_count');
            $cart?->items()->delete();

            // Ödeme en sonda: başarısız olursa yukarıdaki her şey geri alınır.
            // Yönlendirmeli sağlayıcıda (iyzico) sipariş "ödeme bekliyor" kalır, ödeme sonra kesinleşir.
            if ($this->gateway instanceof DirectPaymentGateway) {
                $this->charge($this->gateway, $order, $totals, $paymentPayload);
            }

            return $order;
        });

        if ($notify && $order->wasRecentlyCreated && $order->payment_status === PaymentStatus::Paid) {
            $this->notifier->paid($order);
        }

        return $order;
    }

    /** @return Collection<int, CartItem> */
    private function lockItems(?Cart $cart): Collection
    {
        $items = $cart?->items()->with('product.seller', 'product.category')->get();

        if (! $items || $items->isEmpty()) {
            throw new MarketplaceException('Sepetin boş.');
        }

        // Kilitler hep id sırasıyla alınır; böylece iki sipariş birbirini kilitlemez (deadlock).
        $variants = ProductVariant::query()
            ->whereKey($items->pluck('product_variant_id')->filter())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $variant = $variants->get($item->product_variant_id);
            /** @var Product|null $product */
            $product = $item->product;

            if (! $variant || ! $product?->isVisible()) {
                throw new MarketplaceException('Sepetindeki ürünlerden biri artık satışta değil. Lütfen sepetini kontrol et.');
            }
            if ($item->quantity > $variant->stock) {
                throw new MarketplaceException("\"{$product->name}\" için yeterli stok kalmadı (kalan: {$variant->stock}).");
            }

            $item->setRelation('variant', $variant);
        }

        return $items->toBase();
    }

    private function lockCoupon(?string $code, int $subtotal): ?Coupon
    {
        if (! $code) {
            return null;
        }

        $coupon = Coupon::query()->where('code', $code)->lockForUpdate()->first()
            ?? throw new MarketplaceException('Kupon bulunamadı.');

        if ($problem = $coupon->problemFor($subtotal)) {
            throw new MarketplaceException($problem);
        }

        return $coupon;
    }

    /** @param Collection<int, CartItem> $items */
    private function createSubOrder(Order $order, int $sellerId, Collection $items, CartTotals $totals): void
    {
        $commissions = $items->mapWithKeys(fn (CartItem $item) => [$item->id => $this->commissions->commission(
            Money::toKurus($item->variant->finalPrice()) * $item->quantity,
            $this->commissions->rateFor($item->product),
        )])->all();

        $subOrder = $order->subOrders()->create([
            'seller_id' => $sellerId,
            'status' => SubOrderStatus::Pending,
            'subtotal' => Money::toDecimal($totals->subtotals[$sellerId]),
            'discount' => Money::toDecimal($totals->discounts[$sellerId]),
            'shipping' => Money::toDecimal($totals->shippings[$sellerId]),
            'commission_amount' => Money::toDecimal(array_sum($commissions)),
        ]);

        foreach ($items as $item) {
            $label = $item->variant->label();
            $subOrder->items()->create([
                'variant_id' => $item->variant->id,
                'product_name' => $item->product->name.($label === 'Standart' ? '' : " ({$label})"),
                'price' => $item->variant->finalPrice(),
                'quantity' => $item->quantity,
                'commission_amount' => Money::toDecimal($commissions[$item->id]),
            ]);

            // Kilide ek güvence: stok hiçbir koşulda eksiye düşmez.
            $updated = ProductVariant::query()
                ->whereKey($item->variant->id)
                ->where('stock', '>=', $item->quantity)
                ->decrement('stock', $item->quantity);

            if ($updated === 0) {
                throw new MarketplaceException("\"{$item->product->name}\" az önce tükendi.");
            }
        }
    }

    /** @param array<string, mixed> $payload */
    private function charge(DirectPaymentGateway $gateway, Order $order, CartTotals $totals, array $payload): void
    {
        $result = $gateway->charge($totals->total, $order->order_number, $payload);

        if (! $result->successful) {
            throw new PaymentFailedException($result->message);
        }

        $order->payments()->create([
            'provider' => $gateway->name(),
            'transaction_id' => $result->transactionId,
            'amount' => Money::toDecimal($totals->total),
            'status' => 'successful',
            'raw_response' => $result->raw,
        ]);
    }
}
