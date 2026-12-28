<?php

namespace App\Http\Controllers\Seller;

use App\Actions\Products\SaveProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return view('seller.products.index', [
            'products' => $request->user()->seller->products()->with(['category', 'variants', 'media'])->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Product);
    }

    public function edit(Product $product): View
    {
        $this->authorize('manage', $product);

        return $this->form($product->load('variants', 'media'));
    }

    private function form(Product $product): View
    {
        return view('seller.products.form', [
            'product' => $product,
            'categories' => Category::query()->whereNull('parent_id')->with('children')->orderBy('sort')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request, SaveProductAction $action): RedirectResponse
    {
        $action->execute($request->user()->seller, $request->safe()->except('images'), $request->file('images', []));

        return redirect()->route('seller.products.index')->with('success', 'Ürünün eklendi. Yönetici onaylayınca yayına girer.');
    }

    public function update(ProductRequest $request, Product $product, SaveProductAction $action): RedirectResponse
    {
        $this->authorize('manage', $product);
        $action->execute($request->user()->seller, $request->safe()->except('images'), $request->file('images', []), $product);

        return redirect()->route('seller.products.index')->with('success', 'Ürün güncellendi.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active ? 'Ürün satışa açıldı.' : 'Ürün satıştan kaldırıldı.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        $product->delete();

        return back()->with('success', 'Ürün silindi.');
    }
}
