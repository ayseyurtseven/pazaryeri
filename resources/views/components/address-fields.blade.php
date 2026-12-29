@props(['address' => null, 'required' => 'true'])
@once
    <script>window.armaDistricts = @js(config('districts'));</script>
@endonce
@php
    $city = old('city', $address?->city);
    $district = old('district', $address?->district);
@endphp
<div class="form-grid" x-data="{ city: @js($city ?? ''), district: @js($district ?? ''), all: window.armaDistricts ?? {} }">
    <label class="field"><span>İl</span>
        <select class="input" name="city" x-model="city" x-on:change="district = ''" x-bind:required="{{ $required }}">
            <option value="">Seç</option>
            @foreach (config('marketplace.cities') as $option)
                <option @selected($city === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </label>
    <label class="field"><span>İlçe</span>
        <select class="input" name="district" x-bind:required="{{ $required }}" x-on:change="district = $event.target.value">
            <option value="">İlçe seç</option>
            <template x-for="name in (all[city] ?? [])" x-bind:key="city + name">
                <option x-bind:value="name" x-text="name" x-bind:selected="name === district"></option>
            </template>
        </select>
    </label>
</div>
<label class="field"><span>Açık adres</span><textarea class="input" name="full_address" rows="3" minlength="10" maxlength="1000" x-bind:required="{{ $required }}">{{ old('full_address', $address?->full_address) }}</textarea></label>
