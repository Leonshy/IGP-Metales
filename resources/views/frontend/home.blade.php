@extends('layouts.app')

@section('title', 'Inicio')
@section('title_suffix', $siteSettings->get('site_name', 'IGP Metales') . ' | Industrias Globales Paraguayas')

@section('og_tags')
<meta property="og:title" content="IGP Metales | Industrias Globales Paraguayas">
<meta property="og:description" content="Líderes en soluciones metálicas industriales en Paraguay. Productos de acero, hierro, servicios de corte, plegado, soldadura y más.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url('/') }}">
@endsection

@section('hero')
{{-- HERO PRINCIPAL --}}
<section class="igp-hero">
    @if($banners->count())
    <div id="heroBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            @foreach($banners as $i => $banner)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" style="@if($banner->media) background-image: url('{{ $banner->media->url }}') @endif">
                <div class="igp-hero-overlay"></div>
                <div class="container igp-hero-content">
                    <div class="row align-items-center min-vh-75">
                        <div class="col-lg-7" data-aos="fade-right">
                            @if($banner->subtitle)
                            <span class="igp-hero-eyebrow">{{ $banner->subtitle }}</span>
                            @endif
                            <h1 class="igp-hero-title">{{ $banner->title }}</h1>
                            @if($banner->description)
                            <p class="igp-hero-lead">{{ $banner->description }}</p>
                            @endif
                            <div class="igp-hero-actions mt-4">
                                @if($banner->cta_text && $banner->cta_url)
                                <a href="{{ $banner->cta_url }}" class="btn btn-igp-accent btn-lg me-3">
                                    {{ $banner->cta_text }} <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                                @endif
                                <a href="{{ route('quote') }}" class="btn btn-outline-light btn-lg">
                                    <i class="bi bi-file-earmark-text me-2"></i>Solicitar Cotización
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
        @endif
    </div>
    @else
    {{-- Hero por defecto sin banners --}}
    <div class="igp-hero-default">
        <div class="igp-hero-overlay"></div>
        <div class="container igp-hero-content">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-7">
                    <span class="igp-hero-eyebrow">Industrias Globales Paraguayas</span>
                    <h1 class="igp-hero-title">Soluciones Metálicas de <span class="text-igp-accent">Alta Precisión</span></h1>
                    <p class="igp-hero-lead">Fabricamos y distribuimos productos metálicos industriales con estándares internacionales. Calidad certificada, servicio técnico especializado y entrega puntual.</p>
                    <div class="igp-hero-actions mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-igp-accent btn-lg me-3">
                            Ver Productos <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('quote') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-file-earmark-text me-2"></i>Solicitar Cotización
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Barra ambiental --}}
    <div class="igp-hero-stats">
        <div class="container">
            <div class="row g-0 align-items-center py-3">
                <div class="col-10">
                    <span class="igp-stat-label mb-0">Nuestra empresa y sus procesos están comprometidos con el cuidado del medio ambiente y la minimización del impacto ambiental en cada etapa productiva</span>
                </div>
                <div class="col-2 d-flex justify-content-center">
                    <i class="bi bi-tree igp-stat-icon"></i>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')

{{-- ═══ SOBRE IGP ═══ --}}
<section class="igp-section igp-section--light py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="igp-section-tag">Industrias Globales Paraguayas</div>
                <h2 class="igp-section-title">Más de dos décadas construyendo el Paraguay industrial</h2>
                <p class="igp-text-lead">IGP Metales es una empresa nacional de referencia en el sector metalúrgico, con operaciones en Villa Hayes, Paraguay. Producimos y comercializamos materiales metálicos de alta calidad bajo los más exigentes estándares internacionales.</p>
                <ul class="igp-feature-list mt-3">
                    <li><i class="bi bi-check2-circle text-igp-accent"></i> Certificaciones ISO internacionales</li>
                    <li><i class="bi bi-check2-circle text-igp-accent"></i> Planta industrial de última generación</li>
                    <li><i class="bi bi-check2-circle text-igp-accent"></i> Equipo técnico especializado</li>
                    <li><i class="bi bi-check2-circle text-igp-accent"></i> Distribución nacional e internacional</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-igp-primary mt-3">Conocer más <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="igp-about-image-block">
                    <img src="{{ asset('images/igp-planta.jpg') }}" alt="Planta industrial IGP Metales" class="img-fluid rounded-2 igp-img-shadow" loading="lazy"
                         onerror="this.src='https://placehold.co/600x420/0a1929/ffc107?text=IGP+Metales'">
                    <div class="igp-about-badge">
                        <i class="bi bi-award-fill"></i>
                        <span>Certificación ISO</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ PRODUCTOS DESTACADOS ═══ --}}
@if($featuredProducts->count())
<section class="igp-section py-5">
    <div class="container">
        <div class="igp-section-header text-center mb-5">
            <div class="igp-section-tag">Catálogo</div>
            <h2 class="igp-section-title">Nuestros Productos</h2>
            <p class="igp-section-subtitle">Amplia gama de materiales metálicos para la industria y la construcción</p>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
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
                        @if($product->subtitle)
                        <p class="igp-product-card__subtitle">{{ $product->subtitle }}</p>
                        @endif
                        <div class="igp-product-card__actions">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-igp-primary">Ver detalle</a>
                            <a href="{{ route('quote', ['producto' => $product->id]) }}" class="btn btn-sm btn-outline-igp-accent">Cotizar</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-igp-primary btn-lg">Ver todos los productos <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══ SERVICIOS DESTACADOS ═══ --}}
@if($featuredServices->count())
<section class="igp-section igp-section--dark py-5">
    <div class="container">
        <div class="igp-section-header text-center mb-5">
            <div class="igp-section-tag igp-section-tag--accent">Capacidad Industrial</div>
            <h2 class="igp-section-title text-white">Nuestros Servicios</h2>
            <p class="igp-section-subtitle text-light">Soluciones técnicas integrales para la industria metalúrgica</p>
        </div>
        <div class="row g-4">
            @foreach($featuredServices as $service)
            <div class="col-sm-6 col-lg-4">
                <div class="igp-service-card">
                    <div class="igp-service-card__icon">
                        @if($service->icon)
                            <i class="bi bi-{{ $service->icon }}"></i>
                        @else
                            <i class="bi bi-gear-fill"></i>
                        @endif
                    </div>
                    <h3 class="igp-service-card__title">{{ $service->title }}</h3>
                    @if($service->subtitle)
                    <p class="igp-service-card__desc">{{ $service->subtitle }}</p>
                    @endif
                    <a href="{{ route('services.show', $service->slug) }}" class="igp-service-card__link">
                        Más información <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}" class="btn btn-igp-accent btn-lg">Ver todos los servicios <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══ CALIDAD Y CERTIFICACIONES ═══ --}}
@if($certifications->count())
<section class="igp-section py-5">
    <div class="container">
        <div class="igp-section-header text-center mb-5">
            <div class="igp-section-tag">Excelencia</div>
            <h2 class="igp-section-title">Calidad Certificada</h2>
            <p class="igp-section-subtitle">Operamos bajo estándares internacionales que garantizan la excelencia en cada proceso</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($certifications as $cert)
            <div class="col-sm-6 col-lg-3">
                <div class="igp-cert-card text-center">
                    @if($cert->image)
                        <img src="{{ $cert->image->url }}" alt="{{ $cert->title }}" class="igp-cert-card__image mb-3" loading="lazy">
                    @else
                        <div class="igp-cert-card__icon mb-3"><i class="bi bi-award"></i></div>
                    @endif
                    <h4 class="igp-cert-card__title">{{ $cert->title }}</h4>
                    @if($cert->subtitle)
                    <p class="igp-cert-card__subtitle">{{ $cert->subtitle }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('quality') }}" class="btn btn-igp-primary">Ver certificaciones <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══ CTA COTIZACIÓN ═══ --}}
<section class="igp-cta-section">
    <div class="container">
        <div class="igp-cta-block">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="igp-cta-title">¿Necesitás materiales metálicos de calidad?</h2>
                    <p class="igp-cta-text">Contactanos para asesorarte sobre los productos y servicios que mejor se adaptan a tu proyecto industrial.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('quote') }}" class="btn btn-igp-accent btn-lg me-2 mb-2">
                        <i class="bi bi-file-earmark-text me-2"></i>Solicitar Cotización
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg mb-2">
                        <i class="bi bi-envelope me-2"></i>Contactarnos
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ PORTAL TÉCNICO ═══ --}}
<section class="igp-section igp-section--light py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="igp-section-tag">Portal Técnico</div>
                <h2 class="igp-section-title">Documentación y Recursos Técnicos</h2>
                <p class="igp-text-lead">Accedé a nuestras fichas técnicas, normas aplicables, especificaciones de materiales y documentación industrial descargable.</p>
                <a href="{{ route('documents.index') }}" class="btn btn-igp-primary mt-3">
                    <i class="bi bi-folder-open me-2"></i>Acceder al Portal Técnico
                </a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="igp-tech-card">
                            <i class="bi bi-file-earmark-pdf igp-tech-card__icon"></i>
                            <h5>Fichas Técnicas</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="igp-tech-card">
                            <i class="bi bi-clipboard-data igp-tech-card__icon"></i>
                            <h5>Normas ASTM</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="igp-tech-card">
                            <i class="bi bi-book igp-tech-card__icon"></i>
                            <h5>Especificaciones</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="igp-tech-card">
                            <i class="bi bi-download igp-tech-card__icon"></i>
                            <h5>Descargas</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ NOVEDADES ═══ --}}
@if($latestPosts->count())
<section class="igp-section py-5">
    <div class="container">
        <div class="igp-section-header text-center mb-5">
            <div class="igp-section-tag">RSE</div>
            <h2 class="igp-section-title">Responsabilidad Social Empresarial</h2>
            <p class="igp-section-subtitle">Conocé las acciones que llevamos adelante para contribuir al bienestar de nuestra comunidad, el cuidado del medio ambiente y el desarrollo sostenible de la sociedad paraguaya</p>
        </div>
        <div class="row g-4">
            @foreach($latestPosts as $post)
            <div class="col-md-4">
                <article class="igp-post-card">
                    <a href="{{ route('posts.show', $post->slug) }}" class="igp-post-card__image-link">
                        @if($post->featuredImage)
                            <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}" loading="lazy">
                        @else
                            <img src="https://placehold.co/400x250/0a1929/ffc107?text=IGP+Noticias" alt="{{ $post->title }}" loading="lazy">
                        @endif
                    </a>
                    <div class="igp-post-card__body">
                        @if($post->category)
                        <span class="igp-post-card__category">{{ $post->category->name }}</span>
                        @endif
                        <h3 class="igp-post-card__title">
                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <p class="igp-post-card__excerpt">{{ $post->excerpt }}</p>
                        <div class="igp-post-card__meta">
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at?->format('d M Y') }}</span>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('posts.index') }}" class="btn btn-igp-primary">Ver mas <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══ GALERÍA PREVIEW ═══ --}}
@if($galleryItems->count())
<section class="igp-section igp-section--dark py-5">
    <div class="container">
        <div class="igp-section-header text-center mb-5">
            <div class="igp-section-tag igp-section-tag--accent">Instalaciones</div>
            <h2 class="igp-section-title text-white">Galería</h2>
        </div>
        <div class="row g-2">
            @foreach($galleryItems->take(8) as $item)
            <div class="col-6 col-md-3">
                <a href="{{ route('gallery') }}" class="igp-gallery-thumb">
                    @if($item->media)
                        <img src="{{ $item->media->url }}" alt="{{ $item->title ?? 'IGP Metales' }}" loading="lazy">
                    @else
                        <img src="https://placehold.co/300x200/1a2a3a/ffc107?text=IGP" alt="IGP Metales" loading="lazy">
                    @endif
                    <div class="igp-gallery-thumb__overlay">
                        <i class="bi bi-zoom-in"></i>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('gallery') }}" class="btn btn-igp-accent btn-lg">Ver galería completa <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ═══ MAPA ═══ --}}
@if($siteSettings->get('map_embed'))
<section class="igp-section-map">
    <div class="container-fluid p-0">
        {!! $siteSettings->get('map_embed') !!}
    </div>
</section>
@endif

@endsection
