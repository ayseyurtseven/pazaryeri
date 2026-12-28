<x-panel title="Yorumlar">
    @forelse ($reviews as $review)
        <article class="card row">
            <div style="flex:1 1 300px"><strong>{{ $review->product?->name ?? 'Silinmiş ürün' }}</strong> <x-stars :rating="$review->rating" /> <span @class(['badge', 'ok' => $review->is_approved])>{{ $review->is_approved ? 'Yayında' : 'Beklemede' }}</span>
                <p style="margin:6px 0 0">{{ $review->comment }}</p><span class="muted small">{{ $review->user->name }}</span></div>
            <x-decision :action="route('admin.reviews.decide', $review)" :approve="$review->is_approved ? null : 'Yayınla'" reject="Sil" />
        </article>
    @empty
        <p>Yorum yok.</p>
    @endforelse
    <div class="pager">{{ $reviews->links() }}</div>
</x-panel>
