<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — IGP Metales Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('styles')
</head>
<body class="igp-admin-body">

<div class="igp-admin-wrapper">

    {{-- SIDEBAR --}}
    <aside class="igp-admin-sidebar" id="adminSidebar">
        <div class="igp-admin-sidebar__brand">
            <span class="igp-admin-brand-logo">
                <span class="fw-bold text-igp-accent">IGP</span>
                <span class="text-white ms-1 small">ADMIN</span>
            </span>
            <button class="igp-admin-sidebar__close d-lg-none" id="closeSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="igp-admin-nav">
            <div class="igp-admin-nav__label">Principal</div>
            <a href="{{ route('admin.dashboard') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>

            <div class="igp-admin-nav__label mt-3">Contenido</div>
            <a href="{{ route('admin.products.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> <span>Productos</span>
            </a>
            <a href="{{ route('admin.services.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-gear-wide-connected"></i> <span>Servicios</span>
            </a>
            <a href="{{ route('admin.posts.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i> <span>RSE</span>
            </a>
            <a href="{{ route('admin.pages.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                <i class="bi bi-layout-text-window"></i> <span>Páginas</span>
            </a>

            <div class="igp-admin-nav__label mt-3">IGP</div>
            <a href="{{ route('admin.banners.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <i class="bi bi-image"></i> <span>Banners</span>
            </a>
            <a href="{{ route('admin.certifications.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.certifications.*') ? 'active' : '' }}">
                <i class="bi bi-award"></i> <span>Certificaciones</span>
            </a>
            <a href="{{ route('admin.documents.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> <span>Documentos</span>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> <span>Galería</span>
            </a>
            <a href="{{ route('admin.media.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> <span>Biblioteca de medios</span>
            </a>

            <div class="igp-admin-nav__label mt-3">Consultas</div>
            <a href="{{ route('admin.contacts.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> <span>Contactos y cotizaciones</span>
            </a>

            @if(auth()->user()->hasRole('admin'))
            <div class="igp-admin-nav__label mt-3">Configuración</div>
            <a href="{{ route('admin.settings.general') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> <span>Configuraciones</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="igp-admin-nav__item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> <span>Usuarios</span>
            </a>
            @endif

            <div class="mt-3 mb-2">
                <a href="{{ route('home') }}" class="igp-admin-nav__item" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> <span>Ver sitio web</span>
                </a>
            </div>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="igp-admin-main">
        {{-- Topbar --}}
        <header class="igp-admin-topbar">
            <button class="igp-admin-topbar__toggle" id="openSidebar">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="igp-admin-topbar__title">@yield('title', 'Panel Admin')</h1>
            <div class="igp-admin-topbar__right">
                <span class="small text-muted me-3 d-none d-md-inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </button>
                </form>
            </div>
        </header>

        <div class="igp-admin-content">
            {{-- Flash messages --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.ADMIN_MEDIA_PICKER_URL = '{{ route('admin.media.picker') }}';</script>
<script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>
<script>
// Fix: limpiar backdrop huérfano al cerrar cualquier modal
document.addEventListener('hidden.bs.modal', function () {
    if (!document.querySelector('.modal.show')) {
        document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    }
});
</script>
@stack('scripts')
</body>
</html>
