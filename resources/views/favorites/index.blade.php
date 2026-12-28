
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Favorilerim | ARMA</title>
    @vite(['resources/css/app.css'])
    <style>
        body{background:#f5f0e9;color:#421c20;font-family:Georgia,serif;margin:0}
        header{background:#421c20;padding:22px 7%}
        header a{color:white;text-decoration:none}
        main{max-width:1100px;margin:45px auto;padding:20px}
        h1{font-size:38px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px}
        .card{background:white;padding:22px;border-radius:10px}
        .card h3{font-size:22px}
        .category{color:#a17b6c}
        .button{display:inline-block;background:#421c20;color:white;padding:12px 18px;border-radius:6px;text-decoration:none;margin-top:10px}
    </style>
</head>
<body>
<header>
    <a href="{{ route('home') }}">← ARMA Ana Sayfa</a>
</header>

<main>
    <h1>♡ Favorilerim</h1>

    @if($products->isEmpty())
        <p>Henüz favorilerine ürün eklemedin.</p>
        <a class="button" href="{{ route('home') }}">Ürünleri Keşfet</a>
    @else
        <div class="grid">
            @foreach($products as $product)
                <article class="card">
                    <div class="category">{{ $product->category?->name }}</div>
                    <h3>{{ $product->name }}</h3>
                    <p>
                        @if($product->variants->first())
                            ₺{{ number_format((float) ($product->variants->first()->discount_price ?? $product->variants->first()->price), 2, ',', '.') }}
                        @endif
                    </p>
                    <a class="button" href="{{ route('products.show', $product->slug) }}">Ürünü İncele</a>

                    <form action="{{ route('favorites.toggle', $product->id) }}" method="POST">
                        @csrf
                        <button class="button" type="submit">Favorilerden Çıkar</button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</main>
</body>
</html>
