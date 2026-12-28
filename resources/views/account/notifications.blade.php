<x-shop title="Bildirimler">
    <div class="site-container page">
        <h1>Bildirimler</h1>
        @forelse ($notifications as $notification)
            <a class="card" style="display:block" href="{{ $notification->data['url'] ?? route('account.index') }}">
                <div class="row"><strong>{{ $notification->data['title'] }}</strong><span class="muted small">{{ $notification->created_at->format('d.m.Y H:i') }}</span></div>
                <p style="margin:6px 0 0">{{ $notification->data['body'] }}</p>
            </a>
        @empty
            <p>Henüz bildirimin yok.</p>
        @endforelse
        <div class="pager">{{ $notifications->links() }}</div>
    </div>
</x-shop>
