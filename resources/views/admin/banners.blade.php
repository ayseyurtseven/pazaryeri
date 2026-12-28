<x-panel title="Bannerlar">
    <form class="card" method="POST" enctype="multipart/form-data" action="{{ route('admin.banners.store') }}">@csrf<h2>Yeni banner</h2><x-banner-fields /><button class="primary-button">Ekle</button></form>
    @foreach ($banners as $banner)
        <x-crud-row :label="$banner->title.($banner->is_active ? '' : ' · pasif')" :files="true" :update="route('admin.banners.update', $banner)" :destroy="route('admin.banners.destroy', $banner)">
            <img src="{{ $banner->imageUrl() }}" alt="" style="max-width:260px;margin-bottom:12px"><x-banner-fields :banner="$banner" />
        </x-crud-row>
    @endforeach
</x-panel>
