<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Services\CatalogQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, CatalogQuery $catalog): View
    {
        return $this->listing($request, $catalog);
    }

    public function category(Request $request, Category $category, CatalogQuery $catalog): View
    {
        return $this->listing($request, $catalog, $category);
    }

    private function listing(Request $request, CatalogQuery $catalog, ?Category $category = null): View
    {
        // ?q[]=x gibi bozuk adresler hata vermesin, yok sayılsın.
        foreach (CatalogQuery::FILTERS as $key) {
            if (is_array($request->query($key))) {
                $request->query->remove($key);
            }
        }

        $filters = $request->only(CatalogQuery::FILTERS);
        if ($category) {
            $filters['kategori'] = $category->slug;
        }

        return view('catalog.index', [
            'products' => $catalog->build($filters)->paginate(24)->withQueryString(),
            'category' => $category?->load('parent'),
            'brands' => Brand::query()->orderBy('name')->get(['name', 'slug']),
            'colors' => ProductVariant::query()->whereNotNull('color')->distinct()->orderBy('color')->pluck('color'),
            'sizes' => ProductVariant::query()->whereNotNull('size')->distinct()->orderBy('size')->pluck('size'),
            'sorts' => CatalogQuery::SORTS,
        ]);
    }

    public function store(string $slug): View
    {
        $seller = Seller::query()->where('slug', $slug)->where('status', ApprovalStatus::Approved)->firstOrFail();

        return view('catalog.store', [
            'seller' => $seller,
            'products' => Product::query()->visible()->forCards()->where('seller_id', $seller->id)->latest()->paginate(24),
        ]);
    }
}
