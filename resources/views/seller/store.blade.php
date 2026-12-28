<x-panel title="Mağaza bilgileri" area="seller">
    <form class="card" style="max-width:640px" method="POST" action="{{ route('seller.store.update') }}">
        @csrf @method('PATCH')
        <x-store-fields :seller="$seller" />
        <button class="primary-button">Kaydet</button>
        <a class="ghost-button" href="{{ route('stores.show', $seller->slug) }}">Mağazayı gör</a>
    </form>
</x-panel>
