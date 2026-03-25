@extends('layouts.app')
@section('title', 'Galería')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Galería</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Galería Multimedia</h1>
        <p class="igp-page-subtitle">Instalaciones, procesos industriales y proyectos de IGP Metales</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="igp-filter-bar mb-4">
            <a href="{{ route('gallery') }}" class="btn btn-sm {{ $type === 'all' ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Todos</a>
            <a href="{{ route('gallery', ['tipo' => 'image']) }}" class="btn btn-sm {{ $type === 'image' ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Imágenes</a>
            <a href="{{ route('gallery', ['tipo' => 'video']) }}" class="btn btn-sm {{ $type === 'video' ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Videos</a>
        </div>

        <div class="row g-3">
            @forelse($items as $item)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="igp-gallery-item">
                    @if($item->type === 'video')
                        <div class="igp-gallery-item__video-thumb igp-lightbox-trigger"
                             data-type="video"
                             data-video-url="{{ $item->video_url }}"
                             data-title="{{ $item->title }}"
                             data-desc="{{ $item->description }}"
                             style="cursor:pointer">
                            @if($item->thumbnail)
                                <img src="{{ $item->thumbnail }}" alt="{{ $item->title ?? 'Video IGP' }}" loading="lazy">
                            @elseif($item->media)
                                <img src="{{ $item->media->url }}" alt="{{ $item->title ?? 'Video IGP' }}" loading="lazy">
                            @else
                                <div class="igp-gallery-item__placeholder"><i class="bi bi-play-circle-fill"></i></div>
                            @endif
                            <div class="igp-gallery-item__overlay">
                                <i class="bi bi-play-circle-fill igp-gallery-item__play-icon"></i>
                            </div>
                        </div>
                    @else
                        <div class="igp-gallery-item__link igp-lightbox-trigger"
                             data-type="image"
                             data-src="{{ $item->media?->url }}"
                             data-title="{{ $item->title }}"
                             data-desc="{{ $item->description }}"
                             style="cursor:pointer">
                            @if($item->media)
                                <img src="{{ $item->media->url }}" alt="{{ $item->title ?? 'IGP Metales' }}" loading="lazy">
                            @else
                                <div class="igp-gallery-item__placeholder"><i class="bi bi-image"></i></div>
                            @endif
                            <div class="igp-gallery-item__overlay">
                                <i class="bi bi-zoom-in"></i>
                            </div>
                        </div>
                    @endif
                    @if($item->title || $item->description)
                    <div class="igp-gallery-item__caption">
                        @if($item->title)<strong class="d-block">{{ $item->title }}</strong>@endif
                        @if($item->description)<span class="small text-muted">{{ $item->description }}</span>@endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No hay elementos en la galería aún.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $items->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
