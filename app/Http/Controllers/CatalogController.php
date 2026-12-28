<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with(['category', 'brand', 'seller', 'variants', 'reviews'])
            ->where('status', 'approved')
            ->whereHas('variants', fn ($q) => $q->where('stock', '>', 0));

        if ($term = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', "%{$term}%"));
            });
        }
        if ($request->filled('category')) $query->where('category_id', $request->integer('category'));
        if ($request->filled('brand')) $query->where('brand_id', $request->integer('brand'));
        if ($request->filled('min')) $query->whereHas('variants', fn ($q) => $q->where('price', '>=', $request->float('min')));
        if ($request->filled('max')) $query->whereHas('variants', fn ($q) => $q->where('price', '<=', $request->float('max')));
        match ($request->query('sort')) {
            'price_asc' => $query->withMin('variants', 'price')->orderBy('variants_min_price'),
            'price_desc' => $query->withMax('variants', 'price')->orderByDesc('variants_max_price'),
            'popular' => $query->withCount('favorites')->orderByDesc('favorites_count'),
            default => $query->latest(),
        };

        return view('catalog.index', [
            'products' => $query->paginate(24)->withQueryString(),
            'categories' => Category::orderBy('sort')->orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'filters' => $request->only(['q', 'category', 'brand', 'min', 'max', 'sort']),
        ]);
    }

    public function store(string $slug)
    {
        $seller = \App\Models\Seller::where('slug', $slug)->where('status', 'approved')->firstOrFail();
        $products = Product::with(['category', 'variants'])->where('seller_id', $seller->id)
            ->where('status', 'approved')->latest()->paginate(24);
        return view('catalog.store', compact('seller', 'products'));
    }
}
