<div>
    <p class="big-price"><x-price :variant="$variant" /></p>

    @if ($colors->isNotEmpty())
        <strong>Renk</strong>
        <div class="options" role="group" aria-label="Renk">
            @foreach ($colors as $option)
                <button type="button" wire:key="color-{{ $option }}" wire:click="chooseColor(@js($option))"
                    aria-pressed="{{ $color === $option ? 'true' : 'false' }}" @class(['option', 'selected' => $color === $option])>{{ $option }}</button>
            @endforeach
        </div>
    @endif

    @if ($sizes->isNotEmpty())
        <strong>Beden / Boy</strong>
        <div class="options" role="group" aria-label="Beden veya boy">
            @foreach ($sizes as $option)
                <button type="button" wire:key="size-{{ $option }}" wire:click="chooseSize(@js($option))"
                    aria-pressed="{{ $size === $option ? 'true' : 'false' }}"
                    @class(['option', 'selected' => $size === $option, 'unavailable' => ! in_array($option, $availableSizes, true)])>{{ $option }}</button>
            @endforeach
        </div>
    @endif

    @if (! $variant)
        <p class="badge bad">Bu seçenek bulunmuyor</p>
    @elseif ($variant->stock === 0)
        <p class="badge bad">Tükendi</p>
    @else
        <p @class(['badge', 'ok' => $variant->stock > 5, 'bad' => $variant->stock <= 5])>{{ $variant->stock > 5 ? 'Stokta: '.$variant->stock.' adet' : 'Son '.$variant->stock.' adet' }}</p>
    @endif

    <form wire:submit="addToCart" class="row" style="justify-content:flex-start;margin-top:16px">
        <input class="input" style="width:90px" type="number" min="1" max="20" aria-label="Adet" wire:model="quantity">
        <button class="primary-button" type="submit" @disabled(! $variant || $variant->stock === 0)>Sepete ekle</button>
    </form>

    @error('quantity') <div class="flash error"><p>{{ $message }}</p></div> @enderror
    @if ($this->message)
        <div @class(['flash', 'error' => $failed]) role="status">
            <p>{{ $this->message }} @unless ($failed) <a class="text-link" href="{{ route('cart.index') }}">Sepete git</a> @endunless</p>
        </div>
    @endif
</div>
