@extends('layouts.app')
@section('title', 'Capacitación y Desarrollos')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item">IGP</li>
                <li class="breadcrumb-item active">Capacitación y desarrollos</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $page?->title ?? 'Capacitación y Desarrollos' }}</h1>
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
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="igp-training-card">
                    <div class="igp-training-card__icon"><i class="bi bi-people-fill"></i></div>
                    <h3>Capacitación Interna</h3>
                    <p>Nuestro equipo recibe formación continua en las últimas técnicas metalúrgicas, manejo de equipos industriales de precisión, normas de seguridad y protocolos de calidad.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="igp-training-card">
                    <div class="igp-training-card__icon"><i class="bi bi-mortarboard-fill"></i></div>
                    <h3>Capacitación Externa</h3>
                    <p>Ofrecemos programas de formación técnica para clientes y proveedores, orientados al correcto manejo y especificación de materiales metálicos industriales.</p>
                </div>
            </div>
        </div>
        @endif

        @if($documents->count())
        <div class="mt-4">
            <h3 class="igp-section-title mb-4">Materiales Descargables</h3>
            <div class="row g-3">
                @foreach($documents as $doc)
                <div class="col-md-6 col-lg-4">
                    <div class="igp-doc-card">
                        <i class="bi bi-file-earmark-pdf igp-doc-card__icon"></i>
                        <div>
                            <h5>{{ $doc->title }}</h5>
                            @if($doc->subtitle)<p class="small text-muted">{{ $doc->subtitle }}</p>@endif
                        </div>
                        @if($doc->attachment)
                        <a href="{{ $doc->attachment }}" class="btn btn-sm btn-igp-primary ms-auto" download>
                            <i class="bi bi-download"></i>
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
