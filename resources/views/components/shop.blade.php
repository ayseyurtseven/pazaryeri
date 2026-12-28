@props(['title' => null])
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#421C20">
    <title>{{ $title ? $title.' | ARMA' : 'ARMA | Keşfet, Beğen, Alışveriş Yap' }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <script>
        try { if (localStorage.getItem('arma-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
        // Yüklenemeyen ürün görsellerinin yerine logo göster.
        document.addEventListener('error', (event) => {
            const image = event.target;
            if (image.tagName === 'IMG' && !image.dataset.fallback) {
                image.dataset.fallback = '1';
                image.style.objectFit = 'contain';
                image.src = @js(asset('arma-cat.png'));
            }
        }, true);
    </script>
    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="top-strip">{{ \App\Support\Money::format(config('marketplace.free_shipping_threshold')) }} VE ÜZERİ ÜCRETSİZ KARGO</div>

    <header>
        <nav class="navbar" aria-label="Ana menü">
            <div class="site-container nav-inner">
                <a href="{{ route('home') }}" class="brand-logo" aria-label="ARMA ana sayfa">
                    <img src="{{ asset('arma-cat.png') }}" class="brand-cat" alt="">
                    <span>Arma</span>
                </a>

                <livewire:search-box />

                <div class="nav-actions">
                    <button type="button" class="icon-button" id="themeToggle" aria-label="Açık veya koyu tema">◐</button>
                    @auth
                        <details class="menu">
                            <summary>Hesabım</summary>
                            <div class="menu-panel">
                                <a href="{{ route('account.index') }}">Hesap özeti</a>
                                <a href="{{ route('orders.index') }}">Siparişlerim</a>
                                <a href="{{ route('favorites.index') }}">Favorilerim</a>
                                <a href="{{ route('notifications.index') }}">Bildirimler</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.index') }}">Yönetim paneli</a>
                                @elseif (auth()->user()->isApprovedSeller())
                                    <a href="{{ route('seller.dashboard') }}">Satıcı paneli</a>
                                @else
                                    <a href="{{ route('seller.apply') }}">Satıcı ol</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">Çıkış yap</button>
                                </form>
                            </div>
                        </details>
                    @else
                        <a class="login-link" href="{{ route('login') }}">Giriş yap</a>
                        <a class="register-link" href="{{ route('register') }}">Kayıt ol</a>
                    @endauth
                    <a href="{{ route('cart.index') }}"
                        x-data="{ count: {{ $cartCount }} }"
                        x-on:cart-updated.window="count = $event.detail.count">Sepet <span class="count" x-text="count">{{ $cartCount }}</span></a>
                </div>
            </div>
        </nav>

        <div class="mega">
            <div class="site-container">
                <details class="menu">
                    <summary>Kategoriler</summary>
                    <div class="menu-panel">
                        @foreach ($menu as $category)
                            <div>
                                <strong><a href="{{ route('categories.show', $category['slug']) }}">{{ $category['name'] }}</a></strong>
                                @foreach ($category['children'] as $child)
                                    <a href="{{ route('categories.show', $child['slug']) }}">{{ $child['name'] }}</a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </details>
                <a href="{{ route('catalog.index') }}">Tüm ürünler</a>
            </div>
        </div>
    </header>

    <main>
        <div class="site-container" role="status">
            @if (session('success'))
                <div class="flash"><p>{{ session('success') }}</p></div>
            @endif
            @if (session('error'))
                <div class="flash error"><p>{{ session('error') }}</p></div>
            @endif
            @if ($errors->any())
                <div class="flash error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        {{ $slot }}
    </main>

    <footer class="footer">
        <div class="site-container">
            <div class="footer-inner">
                <div>
                    <span class="brand-logo"><span>Arma</span></span>
                    <p>Farklı mağazaları tek yerde buluşturan pazaryeri. Eğitim projesidir, gerçek satış yapılmaz.</p>
                </div>
                <div class="footer-links">
                    <a href="{{ route('catalog.index') }}">Ürünler</a>
                    <a href="{{ route('cart.index') }}">Sepet</a>
                    @auth
                        <a href="{{ route('account.index') }}">Hesabım</a>
                    @else
                        <a href="{{ route('login') }}">Giriş yap</a>
                    @endauth
                    <a href="{{ route('seller.apply') }}">Satıcı ol</a>
                </div>
            </div>
            <div class="footer-bottom">© {{ date('Y') }} ARMA</div>
        </div>
    </footer>

    <script>
        document.getElementById('themeToggle').addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('arma-theme', dark ? 'dark' : 'light'); } catch (e) {}
        });
        // Menü dışına tıklayınca açık menüleri kapat.
        document.addEventListener('click', (event) => {
            document.querySelectorAll('details.menu[open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.removeAttribute('open');
            });
        });
    </script>
</body>
</html>
