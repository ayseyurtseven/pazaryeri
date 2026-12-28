<x-shop title="Adreslerim">
    <div class="site-container page" x-data>
        <h1>Adreslerim</h1>
        <div class="split">
            <div>
                @forelse ($addresses as $address)
                    <article class="card">
                        <div class="row"><h3>{{ $address->title }}</h3> @if ($address->is_default) <span class="badge ok">Varsayılan</span> @endif</div>
                        <p>{{ $address->full_address }}<br>{{ $address->district }} / {{ $address->city }}</p>
                        <details>
                            <summary style="cursor:pointer">Düzenle</summary>
                            <form class="line" method="POST" action="{{ route('addresses.update', $address) }}">
                                @csrf @method('PATCH')
                                <label class="field"><span>Başlık</span><input class="input" name="title" value="{{ $address->title }}" required></label>
                                <x-address-fields :address="$address" />
                                <label class="check"><input type="checkbox" name="is_default" value="1" @checked($address->is_default)><span>Varsayılan adres</span></label>
                                <button class="primary-button">Kaydet</button>
                            </form>
                        </details>
                        <form class="line" method="POST" action="{{ route('addresses.destroy', $address) }}">@csrf @method('DELETE')<button class="ghost-button danger">Sil</button></form>
                    </article>
                @empty
                    <p class="muted">Kayıtlı adresin yok.</p>
                @endforelse
            </div>
            <form class="card" method="POST" action="{{ route('addresses.store') }}">
                @csrf
                <h2>Yeni adres</h2>
                <label class="field"><span>Başlık</span><input class="input" name="title" value="{{ old('title') }}" placeholder="Ev, iş" required></label>
                <x-address-fields />
                <label class="check"><input type="checkbox" name="is_default" value="1"><span>Varsayılan adres yap</span></label>
                <button class="primary-button">Adresi kaydet</button>
            </form>
        </div>
    </div>
</x-shop>
