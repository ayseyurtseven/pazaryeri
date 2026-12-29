<?php

namespace App\Http\Requests;

use App\Rules\DistrictOfCity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $isNew = $this->input('address_id') === 'new';
        $required = Rule::requiredIf($isNew);

        return [
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9 +()-]{10,20}$/'],
            'address_id' => ['required', $isNew ? 'in:new' : Rule::exists('addresses', 'id')->where('user_id', $this->user()->id)],
            'city' => ['nullable', $required, Rule::in(config('marketplace.cities'))],
            'district' => ['nullable', $required, new DistrictOfCity],
            'full_address' => ['nullable', $required, 'string', 'min:10', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
            'demo_card' => ['nullable', Rule::requiredIf(config('marketplace.payment_gateway') === 'demo'), 'in:success,fail'],
            'contract' => ['accepted'],
            'checkout_token' => ['required', 'uuid'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'contract.accepted' => 'Devam etmek için mesafeli satış sözleşmesini onaylamalısın.',
            'phone.regex' => 'Geçerli bir telefon numarası gir.',
            'address_id.required' => 'Bir teslimat adresi seç.',
        ];
    }

    /**
     * Siparişe kopyalanacak adres.
     *
     * @return array<string, string>
     */
    public function shippingAddress(): array
    {
        $contact = $this->safe()->only(['full_name', 'phone']);

        if ($this->input('address_id') === 'new') {
            return [...$contact, ...$this->safe()->only(['city', 'district', 'full_address'])];
        }

        $address = $this->user()->addresses()->findOrFail($this->integer('address_id'));

        return [...$contact, 'city' => $address->city, 'district' => $address->district, 'full_address' => $address->full_address];
    }
}
