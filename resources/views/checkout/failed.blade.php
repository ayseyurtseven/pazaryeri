<x-shop title="Ödeme başarısız">
    <div class="site-container page">
        <h1>Ödeme alınamadı</h1>
        <p>Siparişin oluşturulmadı ve sepetin olduğu gibi duruyor. Başka bir kartla tekrar deneyebilirsin.</p>
        <a class="primary-button" href="{{ route('checkout.index') }}">Tekrar dene</a>
        <a class="ghost-button" href="{{ route('cart.index') }}">Sepete dön</a>
    </div>
</x-shop>
