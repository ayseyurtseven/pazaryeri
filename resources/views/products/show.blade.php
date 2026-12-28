<x-shop :title="$product->name">
    <div class="site-container page">
        <div class="product-detail">
            @php($images = $product->galleryUrls())
            <div x-data="{ image: @js($images[0]) }">
                <img class="gallery-main" src="{{ $images[0] }}" x-bind:src="image" alt="{{ $product->name }}">
                @if (count($images) > 1)
                    <div class="gallery-thumbs">
                        @foreach ($images as $image)
                            <button type="button" x-on:click="image = @js($image)" aria-label="{{ $loop->iteration }}. görsel"><img src="{{ $image }}" alt=""></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <div class="product-category">
                    <a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
                    @if ($product->brand) · <a href="{{ route('catalog.index', ['marka' => $product->brand->slug]) }}">{{ $product->brand->name }}</a> @endif
                </div>
                <h1 style="margin:8px 0">{{ $product->name }}</h1>
                <x-stars :rating="$product->rating" :count="$product->review_count" />

                <livewire:product-purchase :product="$product" />

                <p class="line">Satıcı: <a class="text-link" href="{{ route('stores.show', $product->seller->slug) }}">{{ $product->seller->store_name }}</a></p>
                <form action="{{ route('favorites.toggle', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="ghost-button">{{ $isFavorite ? '♥ Favorilerden çıkar' : '♡ Favorilere ekle' }}</button>
                </form>
                @if ($product->description)
                    <p class="line" style="white-space:pre-line">{{ $product->description }}</p>
                @endif
            </div>
        </div>

        <section class="section">
            <h2>Yorumlar</h2>
            @forelse ($product->reviews as $review)
                <article class="card">
                    <strong>{{ $review->user->name }}</strong> <x-stars :rating="$review->rating" />
                    @if ($review->comment) <p style="margin:6px 0 0">{{ $review->comment }}</p> @endif
                </article>
            @empty
                <p class="muted">Henüz yorum yok. Yorumu yalnızca ürünü teslim alanlar yazabilir.</p>
            @endforelse
        </section>
    </div>
</x-shop>
