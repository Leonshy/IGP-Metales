@extends('layouts.admin')
@section('title', isset($document) ? 'Editar Documento' : 'Nuevo Documento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($document) ? 'Editar: ' . $document->title : 'Nuevo Documento' }}</h2>
    <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ isset($document) ? route('admin.documents.update', $document) : route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($document)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Información principal</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $document->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle"
                               value="{{ old('subtitle', $document->subtitle ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug (URL)</label>
                        <input type="text" class="form-control" id="slug" name="slug"
                               value="{{ old('slug', $document->slug ?? '') }}" placeholder="se-genera-automaticamente">
                    </div>
                    <div class="mb-0">
                        <label for="content" class="form-label">Contenido</label>
                        <textarea class="form-control igp-wysiwyg" id="content" name="content"
                                  rows="12">{{ old('content', $document->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SEO --}}
            @php $model = $document ?? null @endphp
            @include('admin.partials.seo-fields')
        </div>

        {{-- Columna lateral --}}
        <div class="col-lg-4">
            {{-- Publicar --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Publicar</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="status">
                            <option value="published" {{ old('status', $document->status ?? 'published') === 'published' ? 'selected' : '' }}>Publicado</option>
                            <option value="draft" {{ old('status', $document->status ?? '') === 'draft' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $document->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Destacado</label>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($document) ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>

            {{-- Categoría --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Categoría</h6></div>
                <div class="card-body">
                    <select class="form-select" name="category_id">
                        <option value="">Sin categoría</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $document->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Imagen destacada --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Imagen destacada</h6></div>
                <div class="card-body">
                    @if(isset($document) && $document->featuredImage)
                    <img src="{{ $document->featuredImage->url }}" alt="" id="previewFeaturedImage" class="rounded mb-2 w-100" style="height:120px;object-fit:cover">
                    @else
                    <div id="previewFeaturedImage" class="igp-admin-no-img-lg mb-2"><i class="bi bi-image"></i></div>
                    @endif
                    <input type="hidden" name="media_id" id="media_id" value="{{ old('media_id', $document->media_id ?? '') }}">
                    <button type="button" class="btn btn-sm btn-outline-secondary w-100 igp-media-picker-btn"
                            data-target="media_id" data-preview="previewFeaturedImage">
                        <i class="bi bi-folder2-open me-1"></i>Seleccionar imagen
                    </button>
                </div>
            </div>

            {{-- Adjunto --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Archivo adjunto (URL)</h6></div>
                <div class="card-body">
                    <input type="text" class="form-control" name="attachment"
                           value="{{ old('attachment', $document->attachment ?? '') }}"
                           placeholder="URL del archivo (PDF, etc.)">
                </div>
            </div>
        </div>
    </div>
</form>

@include('admin.partials.media-picker-modal')
@endsection

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
window.ADMIN_MEDIA_PICKER_URL = '{{ route('admin.media.picker') }}';
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endpush
