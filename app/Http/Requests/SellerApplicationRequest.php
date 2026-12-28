<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SellerApplicationRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('sellers')->ignore($this->user()->seller?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'tax_number' => ['required', 'digits_between:10,11'],
            'iban' => ['required', 'regex:/^TR\d{24}$/'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['iban' => strtoupper((string) preg_replace('/\s+/', '', (string) $this->input('iban')))]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['iban.regex' => 'IBAN, TR ile başlamalı ve ardından 24 rakam gelmeli.'];
    }
}
