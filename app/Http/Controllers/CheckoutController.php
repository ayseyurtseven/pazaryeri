<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = DB::table('carts')->where('user_id', auth()->id())->first();
        $items = $cart ? DB::table('cart_items')
            ->join('products', 'products.id', '=', 'cart_items.product_id')
            ->join('product_variants', 'product_variants.id', '=', 'cart_items.product_variant_id')
            ->where('cart_items.cart_id', $cart->id)
            ->select('cart_items.*', 'products.name', 'product_variants.stock')
            ->get() : collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetinde ürün bulunmuyor.');
        }
        $total = $items->sum(fn ($item) => (float) $item->price * $item->quantity);

        return view('checkout.index', compact('items', 'total'));
    }

    public function place(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:80',
            'district' => 'required|string|max:80',
            'address' => 'required|string|max:1000',
        ]);

        $cart = DB::table('carts')->where('user_id', auth()->id())->first();
        if (! $cart) {
            return redirect()->route('cart.index')->with('error', 'Sepetin boş.');
        }

        $items = DB::table('cart_items')
            ->join('products', 'products.id', '=', 'cart_items.product_id')
            ->join('product_variants', 'product_variants.id', '=', 'cart_items.product_variant_id')
            ->where('cart_items.cart_id', $cart->id)
            ->select('cart_items.*', 'products.name', 'products.seller_id', 'products.status as product_status', 'product_variants.stock')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetin boş.');
        }

        try {
            $order = DB::transaction(function () use ($items, $validated, $cart) {
            foreach ($items as $item) {
                if ($item->product_status !== 'approved' || $item->quantity > $item->stock) {
                    throw new \RuntimeException('Ürünlerden birinin stoğu değişti. Lütfen sepetini kontrol et.');
                }
            }

            $subtotal = $items->sum(fn ($item) => (float) $item->price * $item->quantity);
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => auth()->id(),
                'order_number' => 'ARMA-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'address' => json_encode($validated, JSON_UNESCAPED_UNICODE),
                'subtotal' => $subtotal,
                'discount' => 0,
                'shipping' => 0,
                'total' => $subtotal,
                'payment_status' => 'demo_paid',
                'created_at' => now(), 'updated_at' => now(),
            ]);

            foreach ($items->groupBy('seller_id') as $sellerId => $sellerItems) {
                $subOrderId = DB::table('sub_orders')->insertGetId([
                    'order_id' => $orderId, 'seller_id' => $sellerId,
                    'status' => 'preparing', 'commission_amount' => 0,
                    'created_at' => now(), 'updated_at' => now(),
                ]);

                foreach ($sellerItems as $item) {
                    DB::table('order_items')->insert([
                        'sub_order_id' => $subOrderId,
                        'variant_id' => $item->product_variant_id,
                        'product_name' => $item->name,
                        'price' => $item->price,
                        'quantity' => $item->quantity,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                    DB::table('product_variants')->where('id', $item->product_variant_id)
                        ->decrement('stock', $item->quantity);
                }
            }

            DB::table('payments')->insert([
                'order_id' => $orderId, 'provider' => 'demo',
                'transaction_id' => 'DEMO-' . Str::upper(Str::random(10)),
                'amount' => $subtotal, 'status' => 'successful',
                'raw_response' => json_encode(['message' => 'Eğitim amaçlı demo ödeme; gerçek tahsilat yapılmadı.']),
                'created_at' => now(), 'updated_at' => now(),
            ]);

            DB::table('cart_items')->where('cart_id', $cart->id)->delete();

                return DB::table('orders')->where('id', $orderId)->first();
            });
        } catch (\RuntimeException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'Demo siparişin başarıyla oluşturuldu. Gerçek ödeme alınmadı.');
    }
}
