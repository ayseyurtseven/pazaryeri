<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners', ['banners' => Banner::query()->orderBy('sort')->get()]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        Banner::create($this->values($request));

        return back()->with('success', 'Banner eklendi.');
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->values($request, $banner));

        return back()->with('success', 'Banner güncellendi.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Storage::disk('public')->delete($banner->image);
        $banner->delete();

        return back()->with('success', 'Banner silindi.');
    }

    /** @return array<string, mixed> */
    private function values(BannerRequest $request, ?Banner $banner = null): array
    {
        $data = [...$request->safe()->except('image'), 'is_active' => $request->boolean('is_active')];

        if ($request->hasFile('image')) {
            if ($banner) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        return $data;
    }
}
