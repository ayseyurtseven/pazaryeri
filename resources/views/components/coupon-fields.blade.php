@props(['coupon' => null])
<div class="form-grid">
    <label class="field"><span>Kod</span><input class="input" name="code" value="{{ $coupon?->code }}" maxlength="30" required></label>
    <label class="field"><span>Tür</span><select class="input" name="type"><option value="percentage">Yüzde</option><option value="fixed" @selected($coupon?->type === 'fixed')>Tutar (₺)</option></select></label>
    <label class="field"><span>Değer</span><input class="input" type="number" step="0.01" min="0.01" name="value" value="{{ $coupon?->value }}" required></label>
    <label class="field"><span>En az sepet ₺</span><input class="input" type="number" step="0.01" min="0" name="min_total" value="{{ $coupon?->min_total }}"></label>
    <label class="field"><span>Başlangıç</span><input class="input" type="datetime-local" name="starts_at" value="{{ $coupon?->starts_at?->format('Y-m-d\TH:i') }}"></label>
    <label class="field"><span>Bitiş</span><input class="input" type="datetime-local" name="ends_at" value="{{ $coupon?->ends_at?->format('Y-m-d\TH:i') }}"></label>
    <label class="field"><span>Kullanım sınırı</span><input class="input" type="number" min="1" name="usage_limit" value="{{ $coupon?->usage_limit }}"></label>
</div>
<label class="check"><input type="checkbox" name="is_active" value="1" @checked($coupon?->is_active ?? true)><span>Aktif</span></label>
