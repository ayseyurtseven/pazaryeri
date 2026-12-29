<?php

namespace App\Actions\Orders;

use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;

/** Ödemesi tamamlanmayan siparişi kapatır: stok, kupon hakkı ve sepet geri gelir. */
class FailPaymentAction
{
    public function __construct(private readonly CartService $carts) {}

    public function execute(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($order->payment_status !== PaymentStatus::Pending) {
                return;
            }

            $order->update(['payment_status' => PaymentStatus::Failed]);
            $order->payments()->where('status', 'pending')->update(['status' => 'failed']);

            if ($order->coupon_id) {
                Coupon::query()->whereKey($order->coupon_id)->where('used_count', '>', 0)->decrement('used_count');
            }

            $cart = $this->carts->findOrCreate($order->user);
            foreach ($order->subOrders()->with('items')->get() as $subOrder) {
                $subOrder->update(['status' => SubOrderStatus::Cancelled, 'commission_amount' => '0.00']);

                foreach ($subOrder->items as $item) {
                    $variant = ProductVariant::query()->lockForUpdate()->find($item->variant_id);
                    if (! $variant) {
                        continue;
                    }
                    $variant->increment('stock', $item->quantity);

                    try {
                        $this->carts->add($cart, $variant, $item->quantity);
                    } catch (MarketplaceException) {
                        // Ürün bu arada satıştan kalktıysa sepete dönmez.
                    }
                }
            }
        });
    }
}
