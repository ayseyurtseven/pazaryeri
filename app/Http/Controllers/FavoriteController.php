<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        return view('favorites.index', [
            'products' => Product::query()->visible()->forCards()
                ->whereHas('favorites', fn ($query) => $query->where('user_id', $request->user()->id))
                ->latest()->paginate(24),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->isVisible(), 404);
        $removed = $request->user()->favorites()->where('product_id', $product->id)->delete();

        if (! $removed) {
            $request->user()->favorites()->create(['product_id' => $product->id]);
        }

        return back()->with('success', $removed ? 'Favorilerinden çıkarıldı.' : 'Favorilerine eklendi.');
    }
}
