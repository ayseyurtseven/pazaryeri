<?php

use App\Actions\Orders\ExpireUnpaidOrdersAction;
use App\Actions\Sellers\GeneratePayoutsAction;
use App\Support\StockPhotos;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;

Artisan::command('hakedis:hesapla {ay? : YYYY-AA biçiminde; boşsa geçen ay}', function (GeneratePayoutsAction $action) {
    $input = $this->argument('ay');
    $month = is_string($input)
        ? CarbonImmutable::createFromFormat('!Y-m', $input)
        : CarbonImmutable::now()->startOfMonth()->subMonth();

    $this->info($action->execute($month).' satıcının hakedişi hesaplandı ('.$month->format('Y-m').').');
})->purpose('Teslim edilen siparişlerden satıcı hakedişlerini hesaplar');

Schedule::command('hakedis:hesapla')->monthlyOn(1, '03:00');

Artisan::command('odeme:suresi-dolan', function (ExpireUnpaidOrdersAction $action) {
    $this->info($action->execute().' yarım kalmış ödeme incelendi.');
})->purpose('Ödeme sayfasında yarım bırakılan siparişleri kapatır, stoğu geri verir');

Schedule::command('odeme:suresi-dolan')->everyTenMinutes();

Artisan::command('gorsel:kontrol', function () {
    $broken = [];

    foreach (StockPhotos::PRODUCTS as $name => $photo) {
        try {
            $ok = Http::timeout(15)->get(StockPhotos::url($photo, 50))->successful();
        } catch (ConnectionException) {
            $ok = false;
        }
        $this->output->write($ok ? '.' : 'X');
        if (! $ok) {
            $broken[] = $name;
        }
    }

    $this->newLine();
    $broken === []
        ? $this->info(count(StockPhotos::PRODUCTS).' ürün görselinin hepsi açılıyor.')
        : $this->error('Açılmayan görseller: '.implode(', ', $broken));
})->purpose('Örnek ürün fotoğraflarının açılıp açılmadığını denetler');
