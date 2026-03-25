@extends('layouts.app')
@section('title', $product->meta_title)

@section('og_tags')
<meta property="og:title" content="{{ $product->og_title ?? $product->title }}">
<meta property="og:description" content="{{ $product->og_description ?? $product->meta_description }}">
<meta property="og:type" content="product">
@endsection

@section('content')
<div class="igp-page-header{{ $product->featuredImage ? ' has-bg-image' : '' }}"
     @if($product->featuredImage) style="background-image: url('{{ $product->featuredImage->url }}')" @endif>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Productos</a></li>
                @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['categoria' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
                @endif
                <li class="breadcrumb-item active">{{ $product->title }}</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $product->title }}</h1>
        @if($product->subtitle)<p class="igp-page-subtitle">{{ $product->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                {{-- Galería --}}
                @if($product->gallery->count() > 0)
                <div class="row g-2 mt-1">
                    @foreach($product->gallery as $img)
                    <div class="col-3">
                        <a href="{{ $img->url }}" data-bs-toggle="lightbox" data-gallery="product-gallery">
                            <img src="{{ $img->url }}" alt="{{ $img->alt ?? $product->title }}" class="img-fluid rounded igp-gallery-thumb-sm">
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            <div class="col-lg-5">
                @if($product->category)
                <span class="igp-product-detail__category">{{ $product->category->name }}</span>
                @endif
                <h1 class="igp-product-detail__title">{{ $product->title }}</h1>
                @if($product->subtitle)
                <p class="igp-product-detail__subtitle">{{ $product->subtitle }}</p>
                @endif
                @if($product->content)
                <div class="igp-prose mt-3">{!! $product->content !!}</div>
                @endif
                @if($product->attachment)
                <a href="{{ $product->attachment }}" class="btn btn-outline-secondary mt-3" download>
                    <i class="bi bi-download me-2"></i>Descargar ficha técnica
                </a>
                @endif
                <div class="igp-product-actions mt-4">
                    <a href="{{ route('quote', ['producto' => $product->id]) }}" class="btn btn-igp-accent btn-lg w-100 mb-2">
                        <i class="bi bi-file-earmark-text me-2"></i>Solicitar Cotización
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-envelope me-2"></i>Hacer una consulta
                    </a>
                </div>
            </div>
        </div>

        {{-- Productos relacionados --}}
        @if($related->count())
        <div class="mt-5 pt-4 border-top">
            <h3 class="igp-section-title mb-4">Productos relacionados</h3>
            <div class="row g-4">
                @foreach($related as $rel)
                <div class="col-sm-6 col-lg-3">
                    <div class="igp-product-card">
                        <div class="igp-product-card__image">
                            @if($rel->featuredImage)
                                <img src="{{ $rel->featuredImage->url }}" alt="{{ $rel->title }}" loading="lazy">
                            @else
                                <img src="https://placehold.co/300x200/1a2a3a/ffc107?text={{ urlencode($rel->title) }}" alt="{{ $rel->title }}" loading="lazy">
                            @endif
                        </div>
                        <div class="igp-product-card__body">
                            <h4 class="igp-product-card__title">{{ $rel->title }}</h4>
                            <a href="{{ route('products.show', $rel->slug) }}" class="btn btn-sm btn-igp-primary mt-2">Ver detalle</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
