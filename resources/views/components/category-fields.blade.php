@props(['category' => null, 'categories'])
<div class="form-grid">
    <label class="field"><span>Ad</span><input class="input" name="name" value="{{ $category?->name }}" maxlength="80" required></label>
    <label class="field"><span>Üst kategori</span><select class="input" name="parent_id"><option value="">Yok (ana kategori)</option>@foreach ($categories as $parent) @continue($parent->id === $category?->id)<option value="{{ $parent->id }}" @selected($category?->parent_id === $parent->id)>{{ $parent->name }}</option>@endforeach</select></label>
    <label class="field"><span>Komisyon %</span><input class="input" type="number" step="0.01" min="0" max="100" name="commission_rate" value="{{ $category?->commission_rate ?? 10 }}" required></label>
    <label class="field"><span>Sıra</span><input class="input" type="number" min="0" name="sort" value="{{ $category?->sort ?? 0 }}" required></label>
</div>
