<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        return view('admin.brands', ['brands' => Brand::query()->withCount('products')->orderBy('name')->get()]);
    }

    public function store(BrandRequest $request): RedirectResponse
    {
        Brand::create($this->values($request));

        return back()->with('success', 'Marka eklendi.');
    }

    public function update(BrandRequest $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->values($request, $brand));

        return back()->with('success', 'Marka güncellendi.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return back()->with('success', 'Marka silindi.');
    }

    /** @return array<string, mixed> */
    private function values(BrandRequest $request, ?Brand $brand = null): array
    {
        $name = $request->validated('name');

        return ['name' => $name, 'slug' => $brand->slug ?? Str::slug($name).'-'.Str::lower(Str::random(3))];
    }
}
