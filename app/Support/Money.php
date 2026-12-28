<?php

namespace App\Support;

/** Para hesapları kuruş (tam sayı) üzerinden yapılır; böylece float yuvarlama hatası oluşmaz. */
final class Money
{
    public static function toKurus(string|int|float|null $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    /**
     * Veritabanındaki decimal(10,2) alanlar için: 12345 => "123.45"
     *
     * @return numeric-string
     */
    public static function toDecimal(int $kurus): string
    {
        return number_format($kurus / 100, 2, '.', '');
    }

    /** Ekranda göstermek için: "1234.5" => "₺1.234,50" */
    public static function format(string|int|float|null $amount): string
    {
        return '₺'.number_format((float) $amount, 2, ',', '.');
    }

    public static function percent(int $kurus, string|int|float $rate): int
    {
        return (int) round($kurus * (float) $rate / 100);
    }

    /**
     * Bir tutarı ağırlıklara göre kuruş kaybetmeden paylaştırır.
     *
     * @param  array<int, int>  $weights
     * @return array<int, int>
     */
    public static function allocate(int $amount, array $weights): array
    {
        $total = array_sum($weights);
        $shares = array_map(fn (int $weight) => $total > 0 ? intdiv($amount * $weight, $total) : 0, $weights);
        $remainder = $total > 0 ? $amount - array_sum($shares) : 0;

        foreach (array_keys($shares) as $key) {
            if ($remainder <= 0) {
                break;
            }
            $shares[$key]++;
            $remainder--;
        }

        return $shares;
    }
}
