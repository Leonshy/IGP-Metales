@extends('layouts.app')
@section('title', $document->meta_title)

@section('content')
<div class="igp-page-header{{ $document->featuredImage ? ' has-bg-image' : '' }}"
     @if($document->featuredImage) style="background-image: url('{{ $document->featuredImage->url }}')" @endif>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('documents.index') }}">Documentos</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($document->title, 50) }}</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $document->title }}</h1>
        @if($document->subtitle)<p class="igp-page-subtitle">{{ $document->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if($document->content)
                <div class="igp-prose">{!! $document->content !!}</div>
                @endif
                @if($document->attachment)
                <div class="igp-doc-download-box mt-4">
                    <i class="bi bi-file-earmark-pdf text-igp-accent fs-2 me-3"></i>
                    <div>
                        <strong>Documento disponible para descarga</strong>
                        <p class="small text-muted mb-0">Descargá el documento técnico completo en formato PDF.</p>
                    </div>
                    <a href="{{ $document->attachment }}" class="btn btn-igp-accent ms-auto" download>
                        <i class="bi bi-download me-2"></i>Descargar
                    </a>
                </div>
                @endif
            </div>
            <div class="col-lg-4">
                <div class="igp-service-sidebar">
                    <h5 class="mb-3">Información del documento</h5>
                    @if($document->category)
                    <div class="igp-sidebar-info-item">
                        <strong>Categoría:</strong> {{ $document->category->name }}
                    </div>
                    @endif
                    @if($document->published_at)
                    <div class="igp-sidebar-info-item">
                        <strong>Publicado:</strong> {{ $document->published_at->format('d M Y') }}
                    </div>
                    @endif
                    @if($document->user)
                    <div class="igp-sidebar-info-item">
                        <strong>Autor:</strong> {{ $document->user->name }}
                    </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('contact') }}" class="btn btn-igp-primary w-100">
                            <i class="bi bi-envelope me-2"></i>Consultar
                        </a>
                    </div>
                </div>

                @if($related->count())
                <div class="igp-service-sidebar mt-3">
                    <h5 class="mb-3">Más documentos</h5>
                    @foreach($related as $rel)
                    <a href="{{ route('documents.show', $rel->slug) }}" class="igp-related-item d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-file-earmark-text text-igp-accent mt-1"></i>
                        <span class="small">{{ $rel->title }}</span>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
