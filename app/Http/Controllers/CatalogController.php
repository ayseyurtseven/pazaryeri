<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Services\CatalogQuery;
use App\Services\SearchSuggester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, CatalogQuery $catalog, SearchSuggester $suggester): View
    {
        return $this->listing($request, $catalog, $suggester);
    }

    public function category(Request $request, Category $category, CatalogQuery $catalog, SearchSuggester $suggester): View
    {
        return $this->listing($request, $catalog, $suggester, $category);
    }

    private function listing(Request $request, CatalogQuery $catalog, SearchSuggester $suggester, ?Category $category = null): View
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

        $products = $catalog->build($filters)->paginate(24)->withQueryString();
        $correction = null;

        // Sonuç yoksa yazım hatası olabilir: "kulaklk" => "Kulaklık"
        if ($products->total() === 0 && $request->filled('q')) {
            $correction = $suggester->correct($request->string('q')->toString());
            if ($correction) {
                $products = $catalog->build([...$filters, 'q' => $correction])->paginate(24)->withQueryString();
            }
        }

        return view('catalog.index', [
            'products' => $products,
            'correction' => $correction,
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
