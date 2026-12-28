
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sepetim | ARMA</title>
    @vite(['resources/css/app.css'])
    <style>
        body{background:#f5f0e9;color:#421c20;font-family:Georgia,serif;margin:0}
        header{background:#421c20;padding:22px 7%;display:flex;justify-content:space-between}
        header a{color:white;text-decoration:none}
        main{max-width:1000px;margin:45px auto;padding:20px}
        h1{font-size:38px}
        .item{background:white;padding:22px;margin:15px 0;border-radius:10px;display:flex;justify-content:space-between;gap:15px;align-items:center;flex-wrap:wrap}
        button,.checkout{background:#421c20;color:white;border:0;padding:12px 20px;border-radius:6px;cursor:pointer;text-decoration:none}
        input{padding:10px;width:55px;border:1px solid #ddd}
        .total{font-size:25px;text-align:right;margin:30px 0}
        .message{padding:12px;background:#e8eee4;margin:15px 0}
        .remove{background:#9b4545}
    </style>
</head>
<body>
<header>
    <a href="{{ route('home') }}">← ARMA</a>
    <a href="{{ route('favorites.index') }}">♡ Favorilerim</a>
</header>

<main>
    <h1>Alışveriş Sepetim</h1>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message">{{ session('error') }}</div>
    @endif

    @forelse($items as $item)
        <div class="item">
            <div>
                <h3>{{ $item->name }}</h3>
                <p>₺{{ number_format($item->price, 2, ',', '.') }}</p>
            </div>

            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ min(20, $item->stock) }}">
                <button type="submit">Güncelle</button>
            </form>

            <strong>₺{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</strong>

            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="remove" type="submit">Sil</button>
            </form>
        </div>
    @empty
        <p>Sepetin şu anda boş. Hemen alışverişe başla!</p>
        <a class="checkout" href="{{ route('home') }}">Alışverişe Başla</a>
    @endforelse

    @if($items->isNotEmpty())
        <div class="total">
            Toplam: <strong>₺{{ number_format($total, 2, ',', '.') }}</strong>
        </div>
        <a class="checkout" href="{{ route('home') }}">Alışverişe Devam Et</a>
        <a class="checkout" href="{{ route('checkout.index') }}" style="margin-left:10px;background:#783d3b">Siparişi Tamamla →</a>
    @endif
</main>
</body>
</html>
