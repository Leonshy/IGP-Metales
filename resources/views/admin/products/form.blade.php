@extends('layouts.admin')
@section('title', isset($product) ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($product) ? 'Editar: ' . $product->title : 'Nuevo Producto' }}</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Información principal</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $product->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle"
                               value="{{ old('subtitle', $product->subtitle ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug (URL)</label>
                        <input type="text" class="form-control" id="slug" name="slug"
                               value="{{ old('slug', $product->slug ?? '') }}" placeholder="se-genera-automaticamente">
                    </div>
                    <div class="mb-0">
                        <label for="content" class="form-label">Descripción completa</label>
                        <textarea class="form-control igp-wysiwyg" id="content" name="content"
                                  rows="12">{{ old('content', $product->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SEO --}}
            <div class="card igp-admin-card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-search me-2"></i>SEO</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control" name="meta_title"
                               value="{{ old('meta_title', $product->meta_title ?? '') }}" maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" name="meta_description" rows="2"
                                  maxlength="500">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">OG Title</label>
                            <input type="text" class="form-control" name="og_title"
                                   value="{{ old('og_title', $product->og_title ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">OG Image (URL)</label>
                            <input type="text" class="form-control" name="og_image"
                                   value="{{ old('og_image', $product->og_image ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">OG Description</label>
                            <textarea class="form-control" name="og_description" rows="2">{{ old('og_description', $product->og_description ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="no_index" value="1"
                               {{ old('no_index', $product->no_index ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label small">No indexar esta página (noindex)</label>
                    </div>
                </div>
            </div>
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
                            <option value="published" {{ old('status', $product->status ?? 'published') === 'published' ? 'selected' : '' }}>Publicado</option>
                            <option value="draft" {{ old('status', $product->status ?? '') === 'draft' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" class="form-control" name="order"
                               value="{{ old('order', $product->order ?? 0) }}" min="0">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Destacado (aparece en Inicio)</label>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($product) ? 'Actualizar' : 'Guardar' }}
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
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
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
                    @if(isset($product) && $product->featuredImage)
                    <img src="{{ $product->featuredImage->url }}" alt="" id="previewFeaturedImage" class="rounded mb-2 w-100" style="height:120px;object-fit:cover">
                    @else
                    <div id="previewFeaturedImage" class="igp-admin-no-img-lg mb-2"><i class="bi bi-image"></i></div>
                    @endif
                    <input type="hidden" name="media_id" id="media_id" value="{{ old('media_id', $product->media_id ?? '') }}">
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
                           value="{{ old('attachment', $product->attachment ?? '') }}"
                           placeholder="URL del archivo (PDF, etc.)">
                </div>
            </div>
        </div>
    </div>
</form>

@include('admin.partials.media-picker-modal')
@endsection

