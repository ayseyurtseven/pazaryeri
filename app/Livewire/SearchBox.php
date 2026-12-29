<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Product;
use App\Services\CatalogQuery;
use App\Services\SearchSuggester;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Livewire;

/** Yazarken öneri veren arama kutusu. */
class SearchBox extends Component
{
    public string $term = '';

    public function mount(): void
    {
        $query = request()->query('q');
        $this->term = is_string($query) ? $query : '';
    }

    public function render(CatalogQuery $catalog, SearchSuggester $suggester): View
    {
        $term = trim(mb_substr($this->term, 0, 60));
        $products = collect();
        $brands = collect();

        // İlk açılışta değil, yalnızca yazılırken sorgu çalışır.
        if (Livewire::isLivewireRequest() && mb_strlen($term) >= 2) {
            $query = Product::query()->visible();
            $catalog->search($query, $term);
            $products = $query->limit(6)->get(['id', 'name', 'slug']);
            if ($products->isEmpty() && $correction = $suggester->correct($term)) {
                $query = Product::query()->visible();
                $catalog->search($query, $correction);
                $products = $query->limit(6)->get(['id', 'name', 'slug']);
            }
            $brands = Brand::query()->whereLike('name', "%{$term}%")->limit(3)->get(['name', 'slug']);
        }

        return view('livewire.search-box', ['products' => $products, 'brands' => $brands]);
    }
}
