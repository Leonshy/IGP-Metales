@extends('layouts.app')
@section('title', 'Certificados y Calidad')

@section('content')
<div class="igp-page-header{{ $page?->featuredImage ? ' has-bg-image' : '' }}"
     @if($page?->featuredImage) style="background-image: url('{{ $page->featuredImage->url }}')" @endif>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item">IGP</li>
                <li class="breadcrumb-item active">Certificados y calidad</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $page?->title ?? 'Certificados y Calidad' }}</h1>
        @if($page?->subtitle)<p class="igp-page-subtitle">{{ $page->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if($page?->content)
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 igp-prose">{!! $page->content !!}</div>
        </div>
        @else
        <div class="text-center mb-5">
            <p class="lead">En IGP Metales operamos bajo los más exigentes estándares de calidad internacionales. Nuestras certificaciones avalan cada producto y proceso que entregamos al mercado.</p>
        </div>
        @endif

        <div class="row g-4">
            @foreach($certifications as $cert)
            <div class="col-md-6 col-lg-3">
                <div class="igp-cert-detail-card text-center">
                    @if($cert->image)
                        <img src="{{ $cert->image->url }}" alt="{{ $cert->title }}" class="igp-cert-detail-card__img mb-3" loading="lazy">
                    @else
                        <div class="igp-cert-detail-card__icon mb-3"><i class="bi bi-award-fill"></i></div>
                    @endif
                    <h4 class="igp-cert-detail-card__title">{{ $cert->title }}</h4>
                    @if($cert->subtitle)<p class="igp-cert-detail-card__subtitle">{{ $cert->subtitle }}</p>@endif
                    @if($cert->description)<p class="igp-cert-detail-card__desc small">{{ $cert->description }}</p>@endif
                    @if($cert->attachment)
                    <a href="{{ $cert->attachment }}" class="btn btn-sm btn-outline-igp-accent mt-2" download>
                        <i class="bi bi-download me-1"></i>Descargar certificado
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
