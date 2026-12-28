<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with([
            'variants',
            'category',
            'seller',
            'seller.user',
            'reviews' => fn ($query) => $query->where('is_approved', true)->with('user')
        ])->where('slug', $slug)->where('status', 'approved')->firstOrFail();

        $variant = $product->variants->first();

        return view('products.show', compact('product', 'variant'));
    }
}
