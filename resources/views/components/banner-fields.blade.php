@props(['banner' => null])
<div class="form-grid">
    <label class="field"><span>Başlık</span><input class="input" name="title" value="{{ $banner?->title }}" maxlength="120" required></label>
    <label class="field"><span>Bağlantı</span><input class="input" name="url" value="{{ $banner?->url }}" placeholder="/kategori/moda"></label>
    <label class="field"><span>Sıra</span><input class="input" type="number" min="0" name="sort" value="{{ $banner?->sort ?? 0 }}" required></label>
    <label class="field"><span>Görsel (en fazla 4 MB)</span><input class="input" type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $banner)></label>
</div>
<label class="check"><input type="checkbox" name="is_active" value="1" @checked($banner?->is_active ?? true)><span>Aktif</span></label>
