<x-shop :title="$seller->store_name">
    <div class="site-container page">
        <h1>{{ $seller->store_name }}</h1>
        <p class="muted">{{ $seller->description }}</p>
        <div class="product-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p>Bu mağazada henüz ürün yok.</p>
            @endforelse
        </div>
        <div class="pager">{{ $products->links() }}</div>
    </div>
</x-shop>
