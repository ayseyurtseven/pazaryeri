<x-shop>
    @if ($banners)
        <section class="hero site-container" x-data="{ current: 0, total: {{ count($banners) }} }">
            @foreach ($banners as $index => $banner)
                <div class="hero-panel" x-show="current === {{ $index }}" @if ($index > 0) x-cloak style="display:none" @endif
                    data-image="{{ \App\Models\Banner::resolveUrl($banner['image']) }}">
                    <div class="hero-content">
                        <h1>{{ $banner['title'] }}</h1>
                        @if ($banner['url'])
                            <a href="{{ $banner['url'] }}" class="primary-button">Alışverişe başla</a>
                        @endif
                    </div>
                </div>
            @endforeach
            @if (count($banners) > 1)
                <div class="options" style="justify-content:center;margin-top:14px">
                    @foreach ($banners as $index => $banner)
                        <button type="button" class="option" x-on:click="current = {{ $index }}" x-bind:class="{ selected: current === {{ $index }} }" aria-label="{{ $banner['title'] }}">{{ $index + 1 }}</button>
                    @endforeach
                </div>
            @endif
        </section>
        <script>
            document.querySelectorAll('.hero-panel[data-image]').forEach((panel) => {
                panel.style.backgroundImage = 'linear-gradient(90deg, rgba(35,13,17,.95), rgba(55,23,28,.75) 50%, rgba(55,23,28,.15)), url("' + encodeURI(decodeURI(panel.dataset.image)) + '")';
            });
        </script>
    @endif

    <section class="section site-container">
        <div class="section-heading"><h2>Kategoriler</h2><a href="{{ route('catalog.index') }}" class="text-link">Tüm ürünler</a></div>
        <div class="category-grid">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category['slug']) }}" class="category-card">
                    <h3>{{ $category['name'] }}</h3>
                    <p>{{ collect($category['children'])->pluck('name')->take(3)->implode(', ') }}</p>
                </a>
            @endforeach
        </div>
    </section>

    @foreach (['Çok satanlar' => $bestSellers, 'Yeni gelenler' => $newest] as $heading => $products)
        @if ($products->isNotEmpty())
            <section class="section site-container">
                <div class="section-heading"><h2>{{ $heading }}</h2></div>
                <div class="product-grid">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    <section class="site-container promo">
        <div>
            <h2>Kendi mağazanı aç</h2>
            <p>Başvurunu gönder, onaylanınca ürünlerini satmaya başla.</p>
        </div>
        <a href="{{ route('seller.apply') }}" class="primary-button">Satıcı ol</a>
    </section>
</x-shop>
