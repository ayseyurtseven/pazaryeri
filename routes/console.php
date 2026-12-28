<?php

use App\Actions\Sellers\GeneratePayoutsAction;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('hakedis:hesapla {ay? : YYYY-AA biçiminde; boşsa geçen ay}', function (GeneratePayoutsAction $action) {
    $input = $this->argument('ay');
    $month = is_string($input)
        ? CarbonImmutable::createFromFormat('!Y-m', $input)
        : CarbonImmutable::now()->startOfMonth()->subMonth();

    $this->info($action->execute($month).' satıcının hakedişi hesaplandı ('.$month->format('Y-m').').');
})->purpose('Teslim edilen siparişlerden satıcı hakedişlerini hesaplar');

Schedule::command('hakedis:hesapla')->monthlyOn(1, '03:00');
