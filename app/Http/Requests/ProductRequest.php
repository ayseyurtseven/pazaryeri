<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // Formda boş bırakılan ek varyant satırlarını yok say.
        $variants = array_filter(
            (array) $this->input('variants', []),
            fn ($row) => is_array($row) && filled($row['price'] ?? null),
        );

        $this->merge(['variants' => array_values($variants)]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'variants' => ['required', 'array', 'min:1', 'max:30'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.color' => ['nullable', 'string', 'max:40'],
            'variants.*.size' => ['nullable', 'string', 'max:40'],
            'variants.*.price' => ['required', 'decimal:0,2', 'gt:0', 'max:9999999'],
            'variants.*.discount_price' => ['nullable', 'decimal:0,2', 'gt:0', 'lt:variants.*.price'],
            'variants.*.stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_media' => ['nullable', 'array'],
            'remove_media.*' => ['integer'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'variants.required' => 'En az bir varyant için fiyat gir.',
            'variants.*.discount_price.lt' => 'İndirimli fiyat, normal fiyattan düşük olmalı.',
        ];
    }
}
