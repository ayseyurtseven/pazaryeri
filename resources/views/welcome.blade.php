
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#421C20">
    <title>ARMA | Keşfet, Beğen, Alışveriş Yap</title>
    @vite(['resources/css/app.css'])
</head>
<body>

    <div class="top-strip">✦ TÜM SİPARİŞLERDE ÜCRETSİZ KARGO ✦</div>

    <nav class="navbar">
        <div class="site-container nav-inner">
            <a href="{{ url('/') }}" class="brand-logo" aria-label="ARMA ana sayfa">
                <img src="{{ asset('arma-cat.png') }}" class="brand-cat" alt="ARMA kedi logosu">
                <span>Arma</span>
            </a>

            <div class="nav-links">
                <a href="{{ url('/') }}">Ana Sayfa</a>
                <a href="#products">Ürünler</a>
                <a href="#categories">Kategoriler</a>
                <a href="#about">Hakkımızda</a>
            </div>

            <div class="nav-actions">
                <button class="icon-button" id="themeToggle" aria-label="Temayı değiştir">☾</button>

                @if (Route::has('login'))
                    @auth
                        <a class="login-link" href="{{ route('dashboard') }}">Hesabım</a>
                        <a class="login-link" href="{{ route('cart.index') }}">Sepet</a>
                        <a class="login-link" href="{{ route('favorites.index') }}">♡ Favoriler</a>
                    @else
                        <a class="login-link" href="{{ route('login') }}">Giriş Yap</a>
                        @if (Route::has('register'))
                            <a class="register-link" href="{{ route('register') }}">Kayıt Ol</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <main>
        <section class="hero site-container">
            <div class="hero-panel">
                <div class="hero-content">
                    <div class="eyebrow">ARMA · Yeni Sezon</div>
                    <h1>Koleksiyonu<br>Keşfet</h1>
                    <p>Zamansız, zarif ve sana özel parçalarla alışverişin keyfini yeniden keşfet.</p>
                    <a href="#products" class="primary-button">Alışverişe Başla →</a>
                </div>
            </div>
        </section>

        <section class="section site-container" id="categories">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">Senin için seçtiklerimiz</div>
                    <h2>Kategorileri Keşfet</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-link">Tüm ürünleri gör →</a>
            </div>

            <div class="category-grid">
                <a href="#products" class="category-card">
                    <div class="category-icon">✧</div>
                    <h3>Moda</h3>
                    <p>Tarzını yansıt</p>
                </a>

                <a href="#products" class="category-card">
                    <div class="category-icon">◇</div>
                    <h3>Aksesuar</h3>
                    <p>Detaylarda güzellik</p>
                </a>

                <a href="#products" class="category-card">
                    <div class="category-icon">⌂</div>
                    <h3>Ev & Yaşam</h3>
                    <p>Yaşam alanına dokunuş</p>
                </a>

                <a href="#products" class="category-card">
                    <div class="category-icon">♡</div>
                    <h3>Kozmetik</h3>
                    <p>Kendine iyi bak</p>
                </a>

                <a href="#products" class="category-card">
                    <div class="category-icon">✿</div>
                    <h3>Diğer</h3>
                    <p>Yeni şeyler keşfet</p>
                </a>
            </div>
        </section>

        <section class="section site-container" id="products">
            <div class="section-heading">
                <div>
                    <div class="section-kicker">ARMA seçkisi</div>
                    <h2>Öne Çıkan Ürünler</h2>
                </div>

                <label class="search-box">
                    <span>⌕</span>
                    <input id="productSearch" type="search" placeholder="Ürün ara...">
                </label>
            </div>

            <div class="product-grid" id="productGrid">

                @forelse ($products as $product)

                    @php
                        $variant = $product->variants->first();
                        $price = $variant?->discount_price ?? $variant?->price;
                        $categoryName = $product->category?->name ?? 'Diğer';
                        $categoryText = mb_strtolower($categoryName, 'UTF-8');

                        $imagePools = [
                            'giyim' => ['photo-1529139574466-a303027c1d8b', 'photo-1483985988355-763728e1935b', 'photo-1490481651871-ab68de25d43d'],
                            'ayakkabı' => ['photo-1542291026-7eec264c27ff', 'photo-1543163521-1bf539c55dd2', 'photo-1460353581641-37baddab0fa2'],
                            'çanta' => ['photo-1584917865442-de89df76afd3', 'photo-1553062407-98eeb64c6a62', 'photo-1590874103328-eac38a683ce7'],
                            'takı' => ['photo-1515562141207-7a88fb7ce338', 'photo-1611652022419-a9419f74343d', 'photo-1617038220319-276d3cfab638'],
                            'saat' => ['photo-1523275335684-37898b6baf30', 'photo-1524592094714-0f0654e20314', 'photo-1434056886845-dac89ffe9b56'],
                            'aksesuar' => ['photo-1508296695146-257a814070b4', 'photo-1511499767150-a48a237f0083'],
                            'kozmetik' => ['photo-1596462502278-27bfdc403348', 'photo-1608248543803-ba4f8c70ae0b', 'photo-1522335789203-aabd1fc54bc9'],
                            'parfüm' => ['photo-1541643600914-78b084683601', 'photo-1594035910387-fea47794261f'],
                            'elektronik' => ['photo-1505740420928-5e560c06d30e', 'photo-1593359677879-a4bb92f829d1'],
                            'ev dekorasyonu' => ['photo-1616486338812-3dadae4b4ace', 'photo-1600210492486-724fe5c67fb0'],
                            'mutfak' => ['photo-1556911220-bff31c812dba', 'photo-1556912172-45b7abe8b7e1'],
                            'kitap' => ['photo-1544947950-fa07a98d237f', 'photo-1512820790803-83ca734da794'],
                            'spor' => ['photo-1461896836934-ffe607ba8211', 'photo-1517836357463-d25dfeac3438'],
                            'oyuncak' => ['photo-1596461404969-9ae70f2830c1', 'photo-1558060370-d644479cb6f7'],
                            'diğer' => ['photo-1490312278390-ab64016e0aa9', 'photo-1513364776144-60967b0f800f'],
                        ];

                        $pool = $imagePools['diğer'];

                        foreach ($imagePools as $keyword => $images) {
                            if (str_contains($categoryText, $keyword)) {
                                $pool = $images;
                                break;
                            }
                        }

                        $imageIndex = abs(crc32($product->name)) % count($pool);

                        $fallbackImage = 'https://images.unsplash.com/' .
                            $pool[$imageIndex] .
                            '?auto=format&fit=crop&w=700&q=80';

                        $imageUrl = $product->image_path
                            ? asset('storage/' . $product->image_path)
                            : $fallbackImage;
                    @endphp

                    <article class="product-card"
                        data-search="{{ $product->name }} {{ $categoryName }}">

                        <div class="product-image">
                            <span class="product-tag">ARMA SEÇKİSİ</span>
                            <img src="{{ $imageUrl }}"
                                alt="{{ $product->name }}"
                                loading="lazy">
                        </div>

                        <div class="product-info">
                            <div class="product-category">{{ $categoryName }}</div>
                            <h3>{{ $product->name }}</h3>

                            <div class="product-footer">
                                <span class="product-price">
                                    @if ($price !== null)
                                        ₺{{ number_format((float) $price, 2, ',', '.') }}
                                    @else
                                        Fiyat belirtilmedi
                                    @endif
                                </span>

                                <a class="add-button"
                                    href="{{ route('products.show', $product->slug) }}">
                                    İncele →
                                </a>
                            </div>
                        </div>
                    </article>

                @empty
                    <p>Henüz listelenecek ürün bulunmuyor.</p>
                @endforelse

            </div>

            <div class="empty-result" id="emptyResult">
                Aradığın ürün bulunamadı. Başka bir kelime deneyebilirsin.
            </div>
        </section>

        <section class="site-container promo" id="about">
            <div>
                <div class="section-kicker">ARMA dünyasına hoş geldin</div>
                <h2>Her mağazada yeni bir keşif.</h2>
                <p>Farklı satıcıları ve ürünleri tek bir yerde buluşturuyoruz.</p>
            </div>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="primary-button">Bize Katıl →</a>
            @endif
        </section>
    </main>

    <footer class="footer">
        <div class="site-container">
            <div class="footer-inner">
                <div>
                    <a href="{{ url('/') }}" class="brand-logo">
                        <img src="{{ asset('arma-cat.png') }}" class="brand-cat" alt="ARMA kedi logosu">
                        <span>Arma</span>
                    </a>
                    <p>Keşfetmenin, beğenmenin ve alışveriş yapmanın yeni yolu.</p>
                </div>

                <div class="footer-links">
                    <a href="{{ url('/') }}">Ana Sayfa</a>
                    <a href="#categories">Kategoriler</a>
                    <a href="#products">Ürünler</a>

                    @if (Route::has('login'))
                        <a href="{{ route('login') }}">Giriş Yap</a>
                    @endif
                </div>
            </div>

            <div class="footer-bottom">
                © {{ date('Y') }} ARMA. Tüm hakları saklıdır.
            </div>
        </div>
    </footer>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('arma-theme');

        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark');
        }

        function updateThemeButton() {
            themeToggle.textContent =
                document.documentElement.classList.contains('dark') ? '☀' : '☾';
        }

        updateThemeButton();

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');

            const theme = document.documentElement.classList.contains('dark')
                ? 'dark'
                : 'light';

            localStorage.setItem('arma-theme', theme);
            updateThemeButton();
        });

        const searchInput = document.getElementById('productSearch');
        const products = document.querySelectorAll('.product-card');
        const emptyResult = document.getElementById('emptyResult');

        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLocaleLowerCase('tr');
            let visibleCount = 0;

            products.forEach(product => {
                const searchableText = product.dataset.search.toLocaleLowerCase('tr');
                const matches = searchableText.includes(searchTerm);

                product.style.display = matches ? '' : 'none';

                if (matches) visibleCount++;
            });

            emptyResult.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    </script>

</body>
</html>
