<?php

namespace App\Http\Requests;

use App\Rules\DistrictOfCity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddressRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80'],
            'city' => ['required', Rule::in(config('marketplace.cities'))],
            'district' => ['required', new DistrictOfCity],
            'full_address' => ['required', 'string', 'min:10', 'max:1000'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
