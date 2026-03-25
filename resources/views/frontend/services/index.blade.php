@extends('layouts.app')
@section('title', 'Servicios')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Servicios</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Nuestros Servicios</h1>
        <p class="igp-page-subtitle">Soluciones técnicas integrales para proyectos industriales</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-md-6 col-lg-4">
                <div class="igp-service-detail-card">
                    <div class="igp-service-detail-card__icon-header">
                        <i class="bi bi-{{ $service->icon ?? 'gear-fill' }}"></i>
                    </div>
                    <div class="igp-service-detail-card__body">
                        <h3>{{ $service->title }}</h3>
                        @if($service->subtitle)<p class="text-muted small">{{ $service->subtitle }}</p>@endif
                        <div class="mt-auto pt-3 d-flex gap-2">
                            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sm btn-igp-primary">Ver más</a>
                            <a href="{{ route('quote', ['servicio' => $service->id]) }}" class="btn btn-sm btn-outline-igp-accent">Cotizar</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No hay servicios disponibles actualmente.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
