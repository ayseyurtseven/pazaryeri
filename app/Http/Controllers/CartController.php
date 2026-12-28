<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        abort_unless($product->status === 'approved', 404);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:20',
            'variant_id' => 'required|integer',
        ]);

        $variant = $product->variants()
            ->where('id', $request->variant_id)
            ->firstOrFail();

        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Yeterli stok bulunmuyor.');
        }

        try {
            DB::transaction(function () use ($request, $product, $variant) {
            $cart = DB::table('carts')
                ->where('user_id', auth()->id())
                ->first();

            if (!$cart) {
                $cartId = DB::table('carts')->insertGetId([
                    'user_id' => auth()->id(),
                    'session_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $cartId = $cart->id;
            }

            $item = DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->where('product_variant_id', $variant->id)
                ->first();

            if ($item) {
                $newQuantity = $item->quantity + $request->quantity;

                if ($newQuantity > $variant->stock) {
                    throw new \RuntimeException('Yeterli stok bulunmuyor.');
                }

                DB::table('cart_items')
                    ->where('id', $item->id)
                    ->update([
                        'quantity' => $newQuantity,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('cart_items')->insert([
                    'cart_id' => $cartId,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $request->quantity,
                    'price' => $variant->discount_price ?? $variant->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('cart.index')
            ->with('success', 'Ürün sepetine eklendi.');
    }

    public function index()
    {
        $cart = DB::table('carts')
            ->where('user_id', auth()->id())
            ->first();

        $items = $cart
            ? DB::table('cart_items')
                ->join('products', 'products.id', '=', 'cart_items.product_id')
                ->join('product_variants', 'product_variants.id', '=', 'cart_items.product_variant_id')
                ->where('cart_items.cart_id', $cart->id)
                ->select('cart_items.*', 'products.name', 'products.slug', 'product_variants.stock')
                ->get()
            : collect();

        $total = $items->sum(fn ($item) => $item->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        $item = DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->where('cart_items.id', $id)
            ->where('carts.user_id', auth()->id())
            ->select('cart_items.*')
            ->first();

        abort_unless($item, 404);

        $variant = DB::table('product_variants')
            ->where('id', $item->product_variant_id)
            ->first();

        if (!$variant || $request->quantity > $variant->stock) {
            return back()->with('error', 'İstenen miktarda stok bulunmuyor.');
        }

        DB::table('cart_items')->where('id', $id)->update([
            'quantity' => $request->quantity,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Sepet güncellendi.');
    }

    public function remove($id)
    {
        DB::table('cart_items')
            ->where('id', $id)
            ->whereIn('cart_id', DB::table('carts')
                ->select('id')
                ->where('user_id', auth()->id()))
            ->delete();

        return back()->with('success', 'Ürün sepetten çıkarıldı.');
    }

    public function toggleFavorite(Product $product)
    {
        abort_unless($product->status === 'approved', 404);

        $favorite = DB::table('favorites')
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($favorite) {
            DB::table('favorites')->where('id', $favorite->id)->delete();
            $message = 'Favorilerinden çıkarıldı.';
        } else {
            DB::table('favorites')->insert([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $message = 'Favorilerine eklendi.';
        }

        return back()->with('success', $message);
    }

    public function favorites()
    {
        $products = Product::whereIn('id', function ($query) {
            $query->select('product_id')
                ->from('favorites')
                ->where('user_id', auth()->id());
        })->where('status', 'approved')->with(['category', 'variants'])->get();

        return view('favorites.index', compact('products'));
    }
}
