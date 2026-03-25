@extends('layouts.app')
@section('title', 'Sobre Nosotros')

@section('content')
<div class="igp-page-header{{ $page?->featuredImage ? ' has-bg-image' : '' }}"
     @if($page?->featuredImage) style="background-image: url('{{ $page->featuredImage->url }}')" @endif>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><span>IGP</span></li>
                <li class="breadcrumb-item active">Sobre nosotros</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $page?->title ?? 'Sobre IGP Metales' }}</h1>
        @if($page?->subtitle)<p class="igp-page-subtitle">{{ $page->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if($page && $page->content)
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="igp-prose">{!! $page->content !!}</div>
                </div>
            </div>
        @else
        {{-- Contenido estático de respaldo --}}
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <div class="igp-section-tag">Nuestra Historia</div>
                <h2 class="igp-section-title">Más de 20 años de excelencia industrial</h2>
                <p>IGP Metales nació como una empresa familiar con visión industrial, comprometida con la calidad y el desarrollo del sector metalúrgico en Paraguay. Desde nuestros inicios, apostamos por la inversión en tecnología, la capacitación de nuestro equipo y la adopción de estándares internacionales.</p>
                <p>Hoy somos una empresa de referencia nacional e internacional, operando desde nuestra planta ubicada en Ruta PY09 Km 35, Villa Hayes, con capacidad para atender proyectos de escala industrial en toda la región.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://placehold.co/600x420/0a1929/ffc107?text=IGP+Metales" alt="IGP Metales" class="img-fluid rounded-2 igp-img-shadow">
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="igp-mvv-card">
                    <div class="igp-mvv-card__icon"><i class="bi bi-bullseye"></i></div>
                    <h3 class="igp-mvv-card__title">Misión</h3>
                    <p>Proveer soluciones metálicas industriales de alta calidad, contribuyendo al desarrollo de la industria paraguaya con estándares internacionales y un servicio técnico excepcional.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="igp-mvv-card">
                    <div class="igp-mvv-card__icon"><i class="bi bi-eye"></i></div>
                    <h3 class="igp-mvv-card__title">Visión</h3>
                    <p>Ser el referente regional más reconocido en el sector metalúrgico, posicionando a Paraguay como productor de materiales metálicos de clase mundial.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="igp-mvv-card">
                    <div class="igp-mvv-card__icon"><i class="bi bi-shield-check"></i></div>
                    <h3 class="igp-mvv-card__title">Valores</h3>
                    <ul class="igp-mvv-list">
                        <li><i class="bi bi-check2"></i> Calidad e innovación</li>
                        <li><i class="bi bi-check2"></i> Compromiso y responsabilidad</li>
                        <li><i class="bi bi-check2"></i> Integridad y transparencia</li>
                        <li><i class="bi bi-check2"></i> Identidad paraguaya</li>
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<section class="igp-cta-section">
    <div class="container">
        <div class="igp-cta-block">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="igp-cta-title">¿Querés conocernos más?</h2>
                    <p class="igp-cta-text">Contactanos para coordinar una visita a nuestra planta o para recibir información sobre nuestros productos y servicios.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact') }}" class="btn btn-igp-accent btn-lg">Contactarnos</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
