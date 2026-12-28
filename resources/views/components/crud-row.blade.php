{{-- Açılır düzenleme satırı: başlık + form + sil --}}
@props(['label', 'update', 'destroy', 'files' => false])
<details class="card">
    <summary style="cursor:pointer">{{ $label }}</summary>
    <form class="line" method="POST" action="{{ $update }}" @if ($files) enctype="multipart/form-data" @endif>
        @csrf @method('PATCH')
        {{ $slot }}
        <button class="primary-button">Kaydet</button>
    </form>
    <form class="line" method="POST" action="{{ $destroy }}" onsubmit="return confirm('Silinsin mi?')">@csrf @method('DELETE')<button class="ghost-button danger">Sil</button></form>
</details>
