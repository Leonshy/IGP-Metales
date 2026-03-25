@extends('layouts.admin')
@section('title', isset($item) ? 'Editar Elemento de Galería' : 'Nuevo Elemento de Galería')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($item) ? 'Editar: ' . $item->title : 'Nuevo Elemento de Galería' }}</h2>
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ isset($item) ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($item)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Información</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $item->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="3">{{ old('description', $item->description ?? '') }}</textarea>
                    </div>

                    {{-- Tipo --}}
                    <div class="mb-3">
                        <label class="form-label">Tipo <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeImage" value="image"
                                       {{ old('type', $item->type ?? 'image') === 'image' ? 'checked' : '' }}>
                                <label class="form-check-label" for="typeImage">
                                    <i class="bi bi-image me-1"></i>Imagen
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="type" id="typeVideo" value="video"
                                       {{ old('type', $item->type ?? '') === 'video' ? 'checked' : '' }}>
                                <label class="form-check-label" for="typeVideo">
                                    <i class="bi bi-play-circle me-1"></i>Video
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- URL de video (solo para tipo video) --}}
                    <div class="mb-0" id="videoUrlField" style="{{ old('type', $item->type ?? 'image') === 'video' ? '' : 'display:none' }}">
                        <label for="video_url" class="form-label">URL del Video</label>
                        <input type="url" class="form-control @error('video_url') is-invalid @enderror"
                               id="video_url" name="video_url"
                               value="{{ old('video_url', $item->video_url ?? '') }}"
                               placeholder="https://www.youtube.com/watch?v=...">
                        @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Acepta URLs de YouTube o Vimeo.</div>
                    </div>
                </div>
            </div>

            {{-- Thumbnail URL --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">URL de Thumbnail (opcional)</h6></div>
                <div class="card-body">
                    <input type="text" class="form-control" name="thumbnail"
                           value="{{ old('thumbnail', $item->thumbnail ?? '') }}"
                           placeholder="URL de la imagen de previsualización">
                    <div class="form-text">Solo para videos. Si no se especifica, se usará la imagen del media picker.</div>
                </div>
            </div>
        </div>

        {{-- Columna lateral --}}
        <div class="col-lg-4">
            {{-- Guardar --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Configuración</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" class="form-control" name="order"
                               value="{{ old('order', $item->order ?? 0) }}" min="0">
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $item->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Destacado</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label">Activo (visible en el sitio)</label>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($item) ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>

            {{-- Imagen --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Imagen</h6></div>
                <div class="card-body">
                    @if(isset($item) && $item->featuredImage)
                    <img src="{{ $item->featuredImage->url }}" alt="" id="previewFeaturedImage" class="rounded mb-2 w-100" style="height:120px;object-fit:cover">
                    @else
                    <div id="previewFeaturedImage" class="igp-admin-no-img-lg mb-2"><i class="bi bi-image"></i></div>
                    @endif
                    <input type="hidden" name="media_id" id="media_id" value="{{ old('media_id', $item->media_id ?? '') }}">
                    <button type="button" class="btn btn-sm btn-outline-secondary w-100 igp-media-picker-btn"
                            data-target="media_id" data-preview="previewFeaturedImage">
                        <i class="bi bi-folder2-open me-1"></i>Seleccionar imagen
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@include('admin.partials.media-picker-modal')
@endsection

@push('scripts')
<script>
window.ADMIN_MEDIA_PICKER_URL = '{{ route('admin.media.picker') }}';
</script>
<script src="{{ asset('js/admin.js') }}"></script>
<script>
document.querySelectorAll('input[name="type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        var videoField = document.getElementById('videoUrlField');
        videoField.style.display = this.value === 'video' ? '' : 'none';
    });
});
</script>
@endpush
