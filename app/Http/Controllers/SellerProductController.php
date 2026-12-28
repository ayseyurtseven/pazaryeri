<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerProductController extends Controller
{
    public function create()
    {
        $seller = auth()->user()->seller;

        abort_unless($seller && auth()->user()->role === 'seller' && $seller->status === 'approved', 403, 'Onaylı satıcı hesabı gereklidir.');

        $categories = Category::orderBy('name')->get();

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $seller = auth()->user()->seller;

        abort_unless($seller && auth()->user()->role === 'seller' && $seller->status === 'approved', 403, 'Onaylı satıcı hesabı gereklidir.');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $seller, $imagePath) {
                $product = Product::create([
                    'seller_id' => $seller->id,
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
                    'description' => $validated['description'] ?? null,
                    'status' => 'pending',
                    'image_path' => $imagePath,
                ]);

                $product->variants()->create([
                    'sku' => 'SKU-' . Str::upper(Str::random(12)),
                    'price' => $validated['price'],
                    'stock' => $validated['stock'],
                ]);
            });
        } catch (\Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('seller.products.create')
            ->with('success', 'Ürünün başarıyla eklendi. Admin onayı bekleniyor.');
    }
}
