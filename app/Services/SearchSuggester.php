<?php

namespace App\Services;

use Illuminate\Support\Str;

/** Yazım hatası düzeltici: aranan her sözcüğü, vitrindeki en yakın sözcükle değiştirir. */
class SearchSuggester
{
    public function __construct(private readonly StorefrontCache $storefront) {}

    /** Düzeltilmiş arama; önerecek bir şey yoksa null. */
    public function correct(string $term): ?string
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($words === [] || count($words) > 6) {
            return null;
        }

        $corrected = [];
        foreach ($words as $word) {
            $match = $this->closest($word);
            if ($match === null) {
                return null;
            }
            $corrected[] = $match;
        }

        $result = implode(' ', $corrected);

        return $result === $term ? null : $result;
    }

    private function closest(string $word): ?string
    {
        // Türkçe harfler sadeleştirilir: "gomlek" ile "Gömlek" aynı sayılır.
        $needle = Str::lower(Str::ascii($word));
        $length = strlen($needle);
        if ($length < 3 || $length > 40) {
            return null;
        }

        $allowed = $length <= 4 ? 1 : 2;
        $best = null;
        $bestDistance = $allowed + 1;

        foreach ($this->storefront->searchWords() as $candidate) {
            $distance = levenshtein($needle, Str::lower(Str::ascii($candidate)));
            if ($distance < $bestDistance) {
                [$best, $bestDistance] = [$candidate, $distance];
            }
        }

        return $best;
    }
}
