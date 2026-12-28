<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogQuery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function products(Request $request, CatalogQuery $catalog): AnonymousResourceCollection
    {
        $perPage = min(50, max(1, $request->integer('per_page', 20)));

        return ProductResource::collection(
            $catalog->build($request->only(CatalogQuery::FILTERS))->paginate($perPage)->withQueryString(),
        );
    }

    public function product(string $slug): ProductResource
    {
        return new ProductResource(Product::query()->visible()->forCards()->where('slug', $slug)->firstOrFail());
    }

    public function categories(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::query()->whereNull('parent_id')->with('children')->orderBy('sort')->get());
    }
}
