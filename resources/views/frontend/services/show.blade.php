@extends('layouts.app')
@section('title', $service->meta_title)

@section('content')
<div class="igp-page-header has-bg-image" style="background-color: rgba(10,25,41,0.95)">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Servicios</a></li>
                <li class="breadcrumb-item active">{{ $service->title }}</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 mb-2">
            <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-10 flex-shrink-0"
                 style="width:56px;height:56px">
                <i class="bi bi-{{ $service->icon ?? 'gear-fill' }} text-white" style="font-size:1.6rem"></i>
            </div>
            <h1 class="igp-page-title mb-0">{{ $service->title }}</h1>
        </div>
        @if($service->subtitle)<p class="igp-page-subtitle">{{ $service->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if($service->content)
                <div class="igp-prose">{!! $service->content !!}</div>
                @endif
                @if($service->attachment)
                <a href="{{ $service->attachment }}" class="btn btn-outline-secondary mt-4" download>
                    <i class="bi bi-download me-2"></i>Descargar información
                </a>
                @endif
            </div>
            <div class="col-lg-4">
                <div class="igp-service-sidebar">
                    <h4 class="mb-3">¿Te interesa este servicio?</h4>
                    <p class="small text-muted mb-3">Completá el formulario y te contactamos con una propuesta personalizada.</p>
                    <a href="{{ route('quote', ['servicio' => $service->id]) }}" class="btn btn-igp-accent w-100 mb-2">
                        <i class="bi bi-file-earmark-text me-2"></i>Solicitar Cotización
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-envelope me-2"></i>Hacer una consulta
                    </a>
                    @if($siteSettings->get('whatsapp'))
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->get('whatsapp')) }}?text=Hola, me interesa el servicio: {{ urlencode($service->title) }}"
                       class="btn btn-igp-whatsapp w-100 mt-2" target="_blank">
                        <i class="bi bi-whatsapp me-2"></i>Consultar por WhatsApp
                    </a>
                    @endif
                    @if($related->count())
                    <div class="mt-4 pt-4 border-top">
                        <h5 class="mb-3">Otros servicios</h5>
                        @foreach($related as $rel)
                        <a href="{{ route('services.show', $rel->slug) }}" class="igp-related-item d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-chevron-right text-igp-accent"></i>
                            <span>{{ $rel->title }}</span>
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
