<x-shop title="Hesabım">
    <div class="site-container page">
        <h1>Merhaba, {{ $user->name }}</h1>
        <div class="stats">
            @foreach ([
                ['orders.index', 'Siparişlerim', $user->orders_count],
                ['favorites.index', 'Favorilerim', $user->favorites_count],
                ['addresses.index', 'Adreslerim', $user->addresses_count],
                ['notifications.index', 'Okunmamış bildirim', $user->unread_notifications_count],
            ] as [$route, $label, $count])
                <a class="card" href="{{ route($route) }}">{{ $label }}<strong>{{ $count }}</strong></a>
            @endforeach
        </div>
        @unless ($user->hasVerifiedEmail())
            <div class="card row"><span>E-posta adresin doğrulanmamış.</span><form method="POST" action="{{ route('verification.send') }}">@csrf<button class="ghost-button">Doğrulama e-postası gönder</button></form></div>
        @endunless
        <a class="ghost-button" href="{{ route('profile.edit') }}">Profil ve şifre</a>
        @if (! $user->isApprovedSeller() && ! $user->isAdmin()) <a class="ghost-button" href="{{ route('seller.apply') }}">Satıcı ol</a> @endif
    </div>
</x-shop>
