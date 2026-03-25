@extends('layouts.admin')
@section('title', isset($post) ? 'Editar Novedad' : 'Nueva Novedad')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($post) ? 'Editar: ' . $post->title : 'Nueva Novedad' }}</h2>
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<form action="{{ isset($post) ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($post)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Columna principal --}}
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Información principal</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $post->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle"
                               value="{{ old('subtitle', $post->subtitle ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug (URL)</label>
                        <input type="text" class="form-control" id="slug" name="slug"
                               value="{{ old('slug', $post->slug ?? '') }}" placeholder="se-genera-automaticamente">
                    </div>
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Extracto</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label for="content" class="form-label">Contenido</label>
                        <textarea class="form-control igp-wysiwyg" id="content" name="content"
                                  rows="12">{{ old('content', $post->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- SEO --}}
            @php $model = $post ?? null @endphp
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
                            <option value="published" {{ old('status', $post->status ?? 'published') === 'published' ? 'selected' : '' }}>Publicado</option>
                            <option value="draft" {{ old('status', $post->status ?? '') === 'draft' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de publicación</label>
                        <input type="date" class="form-control" name="published_at"
                               value="{{ old('published_at', isset($post) && $post->published_at ? $post->published_at->format('Y-m-d') : now()->format('Y-m-d')) }}">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $post->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Destacado (aparece en Inicio)</label>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($post) ? 'Actualizar' : 'Guardar' }}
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
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Imagen destacada --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Imagen destacada</h6></div>
                <div class="card-body">
                    @if(isset($post) && $post->featuredImage)
                    <img src="{{ $post->featuredImage->url }}" alt="" id="previewFeaturedImage" class="rounded mb-2 w-100" style="height:120px;object-fit:cover">
                    @else
                    <div id="previewFeaturedImage" class="igp-admin-no-img-lg mb-2"><i class="bi bi-image"></i></div>
                    @endif
                    <input type="hidden" name="media_id" id="media_id" value="{{ old('media_id', $post->media_id ?? '') }}">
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

