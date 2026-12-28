@props(['seller' => null])
<label class="field"><span>Mağaza adı</span><input class="input" name="store_name" value="{{ old('store_name', $seller?->store_name) }}" minlength="3" maxlength="80" required></label>
<label class="field"><span>Mağaza açıklaması</span><textarea class="input" name="description" maxlength="1000">{{ old('description', $seller?->description) }}</textarea></label>
<label class="field"><span>Vergi no (10-11 hane)</span><input class="input" name="tax_number" value="{{ old('tax_number', $seller?->tax_number) }}" inputmode="numeric" required></label>
<label class="field"><span>IBAN</span><input class="input" name="iban" value="{{ old('iban', $seller?->iban) }}" placeholder="TR ile başlayan 26 karakter" required></label>
<p class="muted small">Bu bir eğitim projesidir: gerçek vergi numarası veya IBAN girme.</p>
