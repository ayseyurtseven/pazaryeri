<x-shop title="Favorilerim">
    <div class="site-container page">
        <h1>Favorilerim</h1>
        @if ($products->isEmpty())
            <p>Henüz favorin yok. Beğendiğin ürünün sayfasında "Favorilere ekle"ye bas.</p>
            <a class="primary-button" href="{{ route('catalog.index') }}">Ürünlere bak</a>
        @else
            <div class="product-grid">
                @foreach ($products as $product) <x-product-card :product="$product" /> @endforeach
            </div>
            <div class="pager">{{ $products->links() }}</div>
        @endif
    </div>
</x-shop>
