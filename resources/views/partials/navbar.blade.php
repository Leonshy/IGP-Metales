<nav class="navbar navbar-expand-lg navbar-dark igp-navbar sticky-top" id="mainNavbar">
    <div class="container">
        {{-- Logo --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            @if($siteSettings->get('logo'))
                <img src="{{ $siteSettings->get('logo') }}" alt="{{ $siteSettings->get('site_name', 'IGP Metales') }}" height="100" class="d-inline-block align-top">
            @else
                <span class="igp-brand-text">
                    <span class="igp-brand-igp">IGP</span>
                    <span class="igp-brand-separator"></span>
                    <span class="igp-brand-metales">METALES</span>
                </span>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                </li>

                {{-- IGP Dropdown --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('igp/*') ? 'active' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        IGP
                    </a>
                    <ul class="dropdown-menu igp-dropdown">
                        <li><a class="dropdown-item" href="{{ route('about') }}"><i class="bi bi-building me-2"></i>Sobre nosotros</a></li>
                        <li><a class="dropdown-item" href="{{ route('quality') }}"><i class="bi bi-award me-2"></i>Certificados y calidad</a></li>
                        <li><a class="dropdown-item" href="{{ route('training') }}"><i class="bi bi-mortarboard me-2"></i>Capacitación y desarrollos</a></li>
                        <li><a class="dropdown-item" href="{{ route('documents.index') }}"><i class="bi bi-file-earmark-text me-2"></i>Documentos</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('productos*') ? 'active' : '' }}" href="{{ route('products.index') }}">Productos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('servicios*') ? 'active' : '' }}" href="{{ route('services.index') }}">Servicios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('novedades*') ? 'active' : '' }}" href="{{ route('posts.index') }}">RSE</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('galeria*') ? 'active' : '' }}" href="{{ route('gallery') }}">Galería</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contacto*') ? 'active' : '' }}" href="{{ route('contact') }}">Contacto</a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a class="btn btn-igp-accent btn-sm px-3" href="{{ route('quote') }}">
                        <i class="bi bi-file-earmark-text me-1"></i>Cotizar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
