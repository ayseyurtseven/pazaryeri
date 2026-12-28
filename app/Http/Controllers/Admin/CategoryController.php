<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\MarketplaceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories', [
            'categories' => Category::query()->whereNull('parent_id')->orderBy('sort')
                ->with(['children' => fn ($query) => $query->orderBy('sort')->withCount('products')])->withCount('products')->get(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($this->values($request));

        return back()->with('success', 'Kategori eklendi.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($this->values($request, $category));

        return back()->with('success', 'Kategori güncellendi.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists() || $category->products()->withTrashed()->exists()) {
            throw new MarketplaceException('İçinde alt kategori veya ürün olan kategori silinemez.');
        }
        $category->delete();

        return back()->with('success', 'Kategori silindi.');
    }

    /** @return array<string, mixed> */
    private function values(CategoryRequest $request, ?Category $category = null): array
    {
        $data = $request->validated();

        if ($category && ! empty($data['parent_id']) && $category->children()->exists()) {
            throw new MarketplaceException('Alt kategorisi olan bir kategori başka kategorinin altına taşınamaz.');
        }

        // Yayındaki adresler bozulmasın diye slug yalnızca ilk kayıtta üretilir.
        if (! $category) {
            $slug = Str::slug($data['name']);
            $data['slug'] = Category::query()->where('slug', $slug)->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;
        }

        return $data;
    }
}
