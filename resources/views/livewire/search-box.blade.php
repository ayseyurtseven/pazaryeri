<div class="nav-search" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
    <form action="{{ route('catalog.index') }}" method="GET" role="search">
        <input class="input" type="search" name="q" placeholder="Ürün veya marka ara" aria-label="Ürün veya marka ara" autocomplete="off"
            wire:model.live.debounce.300ms="term" x-on:input="open = true" x-on:focus="open = true">
        <button type="submit">Ara</button>
    </form>
    @if ($products->isNotEmpty() || $brands->isNotEmpty())
        <div class="suggestions" x-show="open" x-cloak>
            @foreach ($brands as $brand)
                <a href="{{ route('catalog.index', ['marka' => $brand->slug]) }}">{{ $brand->name }} <span class="muted">marka</span></a>
            @endforeach
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
            @endforeach
        </div>
    @endif
</div>
