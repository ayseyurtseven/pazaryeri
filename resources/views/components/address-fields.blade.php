@props(['address' => null, 'required' => 'true'])
<div class="form-grid">
    <label class="field"><span>İl</span>
        <select class="input" name="city" x-bind:required="{{ $required }}">
            <option value="">Seç</option>
            @foreach (config('marketplace.cities') as $city)
                <option @selected(old('city', $address?->city) === $city)>{{ $city }}</option>
            @endforeach
        </select>
    </label>
    <label class="field"><span>İlçe</span><input class="input" name="district" value="{{ old('district', $address?->district) }}" maxlength="80" x-bind:required="{{ $required }}"></label>
</div>
<label class="field"><span>Açık adres</span><textarea class="input" name="full_address" rows="3" minlength="10" maxlength="1000" x-bind:required="{{ $required }}">{{ old('full_address', $address?->full_address) }}</textarea></label>
