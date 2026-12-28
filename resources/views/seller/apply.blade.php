@use(App\Enums\ApprovalStatus)
<x-shop title="Satıcı ol">
    <div class="site-container page" style="max-width:720px">
        <h1>Satıcı ol</h1>
        @if ($seller?->status === ApprovalStatus::Pending)
            <div class="card"><h2>Başvurun inceleniyor</h2><p>{{ $seller->store_name }} mağazası için başvurun beklemede. Sonucu bildirimlerinden ve e-postandan öğreneceksin.</p></div>
        @elseif ($seller?->status === ApprovalStatus::Approved)
            <div class="card"><p>Mağazan onaylı. Satıcı paneline erişemiyorsan yöneticiye haber ver.</p></div>
        @else
            @if ($seller)
                <div class="flash error" style="margin-bottom:18px"><p>Önceki başvurun reddedildi{{ $seller->rejection_reason ? ': '.$seller->rejection_reason : '.' }} Bilgilerini düzeltip yeniden gönderebilirsin.</p></div>
            @endif
            <form class="card" method="POST" action="{{ route('seller.apply.store') }}">
                @csrf
                <x-store-fields :seller="$seller" />
                <button class="primary-button">Başvuruyu gönder</button>
            </form>
        @endif
    </div>
</x-shop>
