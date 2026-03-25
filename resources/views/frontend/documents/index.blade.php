@extends('layouts.app')
@section('title', 'Documentos Técnicos')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Documentos Técnicos</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Portal Técnico Documental</h1>
        <p class="igp-page-subtitle">Fichas técnicas, normas, especificaciones y materiales de referencia</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if($categories->count())
        <div class="igp-filter-bar mb-4">
            <a href="{{ route('documents.index') }}" class="btn btn-sm {{ !$activeCategory ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Todos</a>
            @foreach($categories as $cat)
            <a href="{{ route('documents.index', ['categoria' => $cat->slug]) }}"
               class="btn btn-sm {{ $activeCategory?->id === $cat->id ? 'btn-igp-primary' : 'btn-outline-secondary' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="row g-4">
            @forelse($documents as $doc)
            <div class="col-md-6 col-lg-4">
                <div class="igp-doc-detail-card">
                    <div class="igp-doc-detail-card__header">
                        @if($doc->featuredImage)
                            <img src="{{ $doc->featuredImage->url }}" alt="{{ $doc->title }}" loading="lazy">
                        @else
                            <div class="igp-doc-detail-card__icon-placeholder">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                        @endif
                    </div>
                    <div class="igp-doc-detail-card__body">
                        @if($doc->category)
                        <span class="igp-post-card__category">{{ $doc->category->name }}</span>
                        @endif
                        <h3 class="mt-2">{{ $doc->title }}</h3>
                        @if($doc->subtitle)<p class="text-muted small">{{ $doc->subtitle }}</p>@endif
                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('documents.show', $doc->slug) }}" class="btn btn-sm btn-igp-primary">Ver detalle</a>
                            @if($doc->attachment)
                            <a href="{{ $doc->attachment }}" class="btn btn-sm btn-outline-igp-accent" download>
                                <i class="bi bi-download me-1"></i>Descargar
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-folder-open fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No hay documentos disponibles en esta categoría.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $documents->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
