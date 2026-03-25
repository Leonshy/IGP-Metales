<footer class="igp-footer">
    <div class="igp-footer-top">
        <div class="container">
            <div class="row g-4">

                {{-- Columna 1: Logo + descripción --}}
                <div class="col-lg-4">
                    <a href="{{ route('home') }}" class="d-inline-block mb-3">
                        @if($siteSettings->get('logo'))
                            <img src="{{ $siteSettings->get('logo') }}" alt="{{ $siteSettings->get('site_name', 'IGP Metales') }}" height="48">
                        @else
                            <span class="igp-brand-text igp-brand-text--light">
                                <span class="igp-brand-igp">IGP</span>
                                <span class="igp-brand-separator"></span>
                                <span class="igp-brand-metales">METALES</span>
                            </span>
                        @endif
                    </a>
                    <p class="igp-footer-desc">
                        {{ $siteSettings->get('site_description', 'Industrias Globales Paraguayas — Líderes en soluciones metálicas industriales de alta calidad para el mercado nacional e internacional.') }}
                    </p>
                    {{-- Redes Sociales --}}
                    <div class="igp-social-links mt-3">
                        @if($siteSettings->get('social_facebook'))
                            <a href="{{ $siteSettings->get('social_facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if($siteSettings->get('social_instagram'))
                            <a href="{{ $siteSettings->get('social_instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if($siteSettings->get('social_linkedin'))
                            <a href="{{ $siteSettings->get('social_linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        @endif
                        @if($siteSettings->get('social_youtube'))
                            <a href="{{ $siteSettings->get('social_youtube') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        @endif
                    </div>
                </div>

                {{-- Columna 2: Navegación --}}
                <div class="col-6 col-lg-2">
                    <h6 class="igp-footer-heading">Navegación</h6>
                    <ul class="igp-footer-list">
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('about') }}">Sobre nosotros</a></li>
                        <li><a href="{{ route('products.index') }}">Productos</a></li>
                        <li><a href="{{ route('services.index') }}">Servicios</a></li>
                        <li><a href="{{ route('posts.index') }}">RSE</a></li>
                        <li><a href="{{ route('gallery') }}">Galería</a></li>
                        <li><a href="{{ route('contact') }}">Contacto</a></li>
                    </ul>
                </div>

                {{-- Columna 3: IGP --}}
                <div class="col-6 col-lg-2">
                    <h6 class="igp-footer-heading">IGP</h6>
                    <ul class="igp-footer-list">
                        <li><a href="{{ route('quality') }}">Certificados y Calidad</a></li>
                        <li><a href="{{ route('training') }}">Capacitación</a></li>
                        <li><a href="{{ route('documents.index') }}">Documentos Técnicos</a></li>
                        <li><a href="{{ route('quote') }}">Solicitar Cotización</a></li>
                    </ul>
                </div>

                {{-- Columna 4: Contacto --}}
                <div class="col-lg-4">
                    <h6 class="igp-footer-heading">Contacto</h6>
                    <ul class="igp-footer-contact-list">
                        @if($siteSettings->get('address'))
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>{{ $siteSettings->get('address') }}</span>
                        </li>
                        @endif
                        @if($siteSettings->get('phone'))
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:{{ $siteSettings->get('phone') }}">{{ $siteSettings->get('phone') }}</a>
                        </li>
                        @endif
                        @if($siteSettings->get('whatsapp'))
                        <li>
                            <i class="bi bi-whatsapp"></i>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->get('whatsapp')) }}" target="_blank">{{ $siteSettings->get('whatsapp') }}</a>
                        </li>
                        @endif
                        @if($siteSettings->get('email'))
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:{{ $siteSettings->get('email') }}">{{ $siteSettings->get('email') }}</a>
                        </li>
                        @endif
                        @if($siteSettings->get('schedule'))
                        <li>
                            <i class="bi bi-clock-fill"></i>
                            <span>{{ $siteSettings->get('schedule') }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="igp-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ $siteSettings->get('site_name', 'IGP Metales') }}. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <p class="mb-0 igp-footer-tagline">Industrias Globales Paraguayas — Hecho en Paraguay</p>
                </div>
            </div>
        </div>
    </div>
</footer>
