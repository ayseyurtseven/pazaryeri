<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons')->ignore($this->route('coupon'))],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => ['required', 'decimal:0,2', 'gt:0', $this->input('type') === 'percentage' ? 'max:100' : 'max:99999'],
            'min_total' => ['nullable', 'decimal:0,2', 'min:0', 'max:999999'],
            'starts_at' => ['nullable', 'date', 'before:2038-01-01'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at', 'before:2038-01-01'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['code' => mb_strtoupper(trim((string) $this->input('code')), 'UTF-8')]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['code.regex' => 'Kupon kodunda yalnızca İngilizce harf, rakam, - ve _ kullanılabilir.'];
    }
}
