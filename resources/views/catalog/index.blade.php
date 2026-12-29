<x-shop :title="$category?->name ?? 'Ürünler'">
    <div class="site-container page">
        <p class="muted small">
            <a href="{{ route('catalog.index') }}">Tüm ürünler</a>
            @if ($category?->parent) / <a href="{{ route('categories.show', $category->parent) }}">{{ $category->parent->name }}</a> @endif
            @if ($category) / {{ $category->name }} @endif
        </p>
        <h1>{{ $category?->name ?? (request('q') ? '"'.request()->string('q').'" için sonuçlar' : 'Tüm ürünler') }}</h1>

        <div class="catalog">
            <details class="card filters" open>
                <summary>Filtrele ve sırala</summary>
                <form method="GET" action="{{ $category ? route('categories.show', $category) : route('catalog.index') }}">
                    @if (request('q')) <input type="hidden" name="q" value="{{ request()->string('q') }}"> @endif
                    <label class="field"><span>Sıralama</span>
                        <select class="input" name="sirala">
                            @foreach ($sorts as $value => $label) <option value="{{ $value }}" @selected(request('sirala') === $value)>{{ $label }}</option> @endforeach
                        </select>
                    </label>
                    <label class="field"><span>Marka</span>
                        <select class="input" name="marka">
                            <option value="">Hepsi</option>
                            @foreach ($brands as $brand) <option value="{{ $brand->slug }}" @selected(request('marka') === $brand->slug)>{{ $brand->name }}</option> @endforeach
                        </select>
                    </label>
                    <div class="form-grid" style="grid-template-columns:1fr 1fr">
                        <label class="field"><span>En az ₺</span><input class="input" type="number" min="0" name="min" value="{{ request()->string('min') }}"></label>
                        <label class="field"><span>En çok ₺</span><input class="input" type="number" min="0" name="max" value="{{ request()->string('max') }}"></label>
                    </div>
                    <label class="field"><span>Renk</span>
                        <select class="input" name="renk">
                            <option value="">Hepsi</option>
                            @foreach ($colors as $color) <option @selected(request('renk') === $color)>{{ $color }}</option> @endforeach
                        </select>
                    </label>
                    <label class="field"><span>Beden / Boy</span>
                        <select class="input" name="beden">
                            <option value="">Hepsi</option>
                            @foreach ($sizes as $size) <option @selected(request('beden') === $size)>{{ $size }}</option> @endforeach
                        </select>
                    </label>
                    <label class="field"><span>Puan</span>
                        <select class="input" name="puan">
                            <option value="">Hepsi</option>
                            @foreach ([4, 3, 2] as $rating) <option value="{{ $rating }}" @selected(request('puan') === (string) $rating)>{{ $rating }} ve üzeri</option> @endforeach
                        </select>
                    </label>
                    <button class="primary-button" style="width:100%">Uygula</button>
                    <p style="text-align:center;margin:12px 0 0"><a class="text-link" href="{{ $category ? route('categories.show', $category) : route('catalog.index') }}">Filtreleri temizle</a></p>
                </form>
            </details>

            <div>
                @if ($correction)
                    <p style="margin-top:0">"{{ request()->string('q') }}" bulunamadı. <strong>"{{ $correction }}"</strong> için sonuçlar gösteriliyor.</p>
                @endif
                <p class="muted" style="margin-top:0">{{ $products->total() }} ürün</p>
                <div class="product-grid">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <p>Bu filtrelere uygun ürün yok. Filtreleri azaltmayı dene.</p>
                    @endforelse
                </div>
                <div class="pager">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
    <script>
        // Telefonda filtreler kapalı başlasın.
        if (matchMedia('(max-width: 900px)').matches) document.querySelector('.filters').removeAttribute('open');
    </script>
</x-shop>
