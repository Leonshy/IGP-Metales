@extends('layouts.app')
@section('title', 'Productos')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Productos</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Catálogo de Productos</h1>
        <p class="igp-page-subtitle">Materiales metálicos de alta calidad para la industria y la construcción</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        {{-- Filtros --}}
        @if($categories->count())
        <div class="igp-filter-bar mb-4">
            <a href="{{ route('products.index') }}" class="btn btn-sm {{ !$activeCategory ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Todos</a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['categoria' => $cat->slug]) }}"
               class="btn btn-sm {{ $activeCategory?->id === $cat->id ? 'btn-igp-primary' : 'btn-outline-secondary' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-sm-6 col-lg-4">
                <div class="igp-product-card">
                    <div class="igp-product-card__image">
                        @if($product->featuredImage)
                            <img src="{{ $product->featuredImage->url }}" alt="{{ $product->title }}" loading="lazy">
                        @else
                            <img src="https://placehold.co/400x280/1a2a3a/ffc107?text={{ urlencode($product->title) }}" alt="{{ $product->title }}" loading="lazy">
                        @endif
                        @if($product->category)
                        <span class="igp-product-card__category">{{ $product->category->name }}</span>
                        @endif
                    </div>
                    <div class="igp-product-card__body">
                        <h3 class="igp-product-card__title">{{ $product->title }}</h3>
                        @if($product->subtitle)<p class="igp-product-card__subtitle">{{ $product->subtitle }}</p>@endif
                        <div class="igp-product-card__actions">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-igp-primary">Ver detalle</a>
                            <a href="{{ route('quote', ['producto' => $product->id]) }}" class="btn btn-sm btn-outline-igp-accent">Cotizar</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No hay productos disponibles en esta categoría.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
