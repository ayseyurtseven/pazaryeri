<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()->visible()->forCards()
            ->with(['reviews' => fn ($query) => $query->where('is_approved', true)->with('user')->latest()->limit(30)])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', [
            'product' => $product,
            'isFavorite' => auth()->check() && $product->favorites()->where('user_id', auth()->id())->exists(),
        ]);
    }
}
