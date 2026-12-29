<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

/** İlçe, formda seçilen ile ait olmalı. */
class DistrictOfCity implements DataAwareRule, ValidationRule
{
    /** @var array<string, mixed> */
    private array $data = [];

    /** @param array<string, mixed> $data */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $city = $this->data['city'] ?? null;

        if (! is_string($city) || ! in_array($value, config('districts')[$city] ?? [], true)) {
            $fail('Seçilen ilçe bu ile ait değil.');
        }
    }
}
