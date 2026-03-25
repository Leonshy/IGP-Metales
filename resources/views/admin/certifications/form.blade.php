@extends('layouts.admin')
@section('title', isset($certification) ? 'Editar Certificación' : 'Nueva Certificación')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($certification) ? 'Editar: ' . $certification->title : 'Nueva Certificación' }}</h2>
    <a href="{{ route('admin.certifications.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ isset($certification) ? route('admin.certifications.update', $certification) : route('admin.certifications.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($certification)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Información principal</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $certification->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle"
                               value="{{ old('subtitle', $certification->subtitle ?? '') }}">
                    </div>
                    <div class="mb-0">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="5">{{ old('description', $certification->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Adjunto --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Archivo adjunto (URL)</h6></div>
                <div class="card-body">
                    <input type="text" class="form-control" name="attachment"
                           value="{{ old('attachment', $certification->attachment ?? '') }}"
                           placeholder="URL del certificado (PDF, etc.)">
                    <div class="form-text">Enlace directo al archivo del certificado.</div>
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
                               value="{{ old('order', $certification->order ?? 0) }}" min="0">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $certification->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label">Activo (visible en el sitio)</label>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($certification) ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>

            {{-- Logo / Imagen --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Logo / Imagen</h6></div>
                <div class="card-body">
                    @if(isset($certification) && $certification->featuredImage)
                    <img src="{{ $certification->featuredImage->url }}" alt="" id="previewFeaturedImage" class="rounded mb-2 w-100" style="height:120px;object-fit:cover">
                    @else
                    <div id="previewFeaturedImage" class="igp-admin-no-img-lg mb-2"><i class="bi bi-patch-check"></i></div>
                    @endif
                    <input type="hidden" name="media_id" id="media_id" value="{{ old('media_id', $certification->media_id ?? '') }}">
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
@endpush
