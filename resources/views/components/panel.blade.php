@props(['title', 'area' => 'admin'])
@php
    $links = $area === 'admin'
        ? [
            'admin.index' => 'Özet', 'admin.orders' => 'Siparişler', 'admin.sellers' => 'Satıcılar', 'admin.products' => 'Ürünler',
            'admin.reviews' => 'Yorumlar', 'admin.categories.index' => 'Kategoriler', 'admin.brands.index' => 'Markalar',
            'admin.coupons.index' => 'Kuponlar', 'admin.banners.index' => 'Bannerlar', 'admin.users' => 'Kullanıcılar', 'admin.payouts' => 'Hakedişler',
        ]
        : [
            'seller.dashboard' => 'Özet', 'seller.products.index' => 'Ürünlerim', 'seller.orders.index' => 'Siparişler',
            'seller.returns.index' => 'İadeler', 'seller.store.edit' => 'Mağaza bilgileri',
        ];
@endphp
<x-shop :title="$title">
    <div class="site-container page">
        <nav class="panel-nav" aria-label="{{ $area === 'admin' ? 'Yönetim' : 'Satıcı' }} menüsü">
            @foreach ($links as $route => $label)
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs($route)])>{{ $label }}</a>
            @endforeach
        </nav>
        <h1>{{ $title }}</h1>
        {{ $slot }}
    </div>
</x-shop>
