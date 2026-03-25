<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', $siteSettings->get('site_name', 'IGP Metales')) | @yield('title_suffix', $siteSettings->get('site_tagline', 'Industrias Globales Paraguayas'))</title>
    <meta name="description" content="@yield('meta_description', $siteSettings->get('site_description', 'Líderes en soluciones metálicas industriales en Paraguay. Acero, hierro, perfiles, servicios de corte, plegado y más.'))">
    @yield('og_tags')
    @if(isset($noIndex) && $noIndex)
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif

    {{-- Favicon --}}
    @if($siteSettings->get('favicon'))
        <link rel="icon" href="{{ $siteSettings->get('favicon') }}" type="image/x-icon">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Barlow:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Custom Styles --}}
    <link rel="stylesheet" href="{{ asset('css/igp.css') }}">

    {{-- Google Analytics --}}
    @if($siteSettings->get('google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings->get('google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $siteSettings->get('google_analytics_id') }}');
    </script>
    @endif

    {{-- Custom head scripts --}}
    {!! $siteSettings->get('custom_scripts_head') !!}

    @stack('styles')
</head>
<body>

{{-- Meta Pixel --}}
@if($siteSettings->get('meta_pixel_id'))
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '{{ $siteSettings->get('meta_pixel_id') }}');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $siteSettings->get('meta_pixel_id') }}&ev=PageView&noscript=1"/></noscript>
@endif

@include('partials.navbar')

@yield('hero')

<main>
    @yield('content')
</main>

@include('partials.footer')

{{-- WhatsApp Float Button --}}
@if($siteSettings->get('whatsapp'))
<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->get('whatsapp')) }}"
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
@endif

{{-- Lightbox Modal --}}
<div class="modal fade" id="igpLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 pb-0 px-3 pt-3 justify-content-end">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-2 text-center" id="igpLightboxBody"></div>
            <div class="modal-footer border-0 pt-0 flex-column align-items-start px-3 pb-3" id="igpLightboxFooter" style="display:none!important">
                <p class="text-white fw-semibold mb-0" id="igpLightboxTitle"></p>
                <p class="text-white-50 small mb-0" id="igpLightboxDesc"></p>
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/igp.js') }}"></script>

{!! $siteSettings->get('custom_scripts_body') !!}

@stack('scripts')
</body>
</html>
