<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'image' => [$this->route('banner') ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'url' => ['nullable', 'string', 'max:255', 'regex:/^(\/(?!\/)|https?:\/\/)/'],
            'sort' => ['required', 'integer', 'between:0,9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
