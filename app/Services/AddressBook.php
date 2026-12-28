<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AddressBook
{
    /**
     * İlk adres kendiliğinden varsayılan olur; aynı anda tek varsayılan adres bulunur.
     *
     * @param  array<string, mixed>  $data
     */
    public function save(User $user, array $data, ?Address $address = null): Address
    {
        return DB::transaction(function () use ($user, $data, $address) {
            $others = $user->addresses()->when($address, fn ($query) => $query->whereKeyNot($address->id));
            $data['is_default'] = ! empty($data['is_default']) || ! (clone $others)->where('is_default', true)->exists();

            if ($data['is_default']) {
                $others->update(['is_default' => false]);
            }

            $address ??= $user->addresses()->make();
            $address->fill($data)->save();

            return $address;
        });
    }
}
