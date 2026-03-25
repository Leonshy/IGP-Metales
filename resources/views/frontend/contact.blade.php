@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Contacto</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Contacto</h1>
        <p class="igp-page-subtitle">Estamos para atenderte. Envianos tu consulta y te respondemos a la brevedad.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            {{-- Formulario --}}
            <div class="col-lg-7">
                <div class="igp-form-card">
                    <h2 class="igp-form-card__title mb-4">Envianos un mensaje</h2>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">Nombre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                       id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Apellido <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                       id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Mensaje <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- hCaptcha --}}
                            @if(\App\Helpers\SettingsHelper::hcaptchaSiteKey())
                            <div class="col-12">
                                <div class="h-captcha" data-sitekey="{{ \App\Helpers\SettingsHelper::hcaptchaSiteKey() }}"></div>
                                @error('captcha')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            @endif

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newsletter_consent"
                                           name="newsletter_consent" value="1" {{ old('newsletter_consent', true) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="newsletter_consent">
                                        Quiero recibir noticias, novedades y promociones de IGP Metales.
                                    </label>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-igp-primary btn-lg w-100">
                                    <i class="bi bi-send me-2"></i>Enviar mensaje
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Datos de contacto --}}
            <div class="col-lg-5">
                <div class="igp-contact-info">
                    <h2 class="igp-form-card__title mb-4">Información de contacto</h2>

                    @if($siteSettings->get('address'))
                    <div class="igp-contact-info__item">
                        <div class="igp-contact-info__icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <strong>Dirección</strong>
                            <p>{{ $siteSettings->get('address') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($siteSettings->get('phone'))
                    <div class="igp-contact-info__item">
                        <div class="igp-contact-info__icon"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <strong>Teléfono</strong>
                            <p><a href="tel:{{ $siteSettings->get('phone') }}">{{ $siteSettings->get('phone') }}</a></p>
                        </div>
                    </div>
                    @endif

                    @if($siteSettings->get('whatsapp'))
                    <div class="igp-contact-info__item">
                        <div class="igp-contact-info__icon igp-contact-info__icon--whatsapp"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <strong>WhatsApp</strong>
                            <p><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->get('whatsapp')) }}" target="_blank">{{ $siteSettings->get('whatsapp') }}</a></p>
                        </div>
                    </div>
                    @endif

                    @if($siteSettings->get('email'))
                    <div class="igp-contact-info__item">
                        <div class="igp-contact-info__icon"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <strong>Correo electrónico</strong>
                            <p><a href="mailto:{{ $siteSettings->get('email') }}">{{ $siteSettings->get('email') }}</a></p>
                        </div>
                    </div>
                    @endif

                    @if($siteSettings->get('schedule'))
                    <div class="igp-contact-info__item">
                        <div class="igp-contact-info__icon"><i class="bi bi-clock-fill"></i></div>
                        <div>
                            <strong>Horarios de atención</strong>
                            <p>{{ $siteSettings->get('schedule') }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Mapa --}}
                    @if($siteSettings->get('map_embed'))
                    <div class="igp-contact-map mt-4">
                        {!! $siteSettings->get('map_embed') !!}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if(\App\Helpers\SettingsHelper::hcaptchaSiteKey())
@push('scripts')
<script src="https://js.hcaptcha.com/1/api.js" async defer></script>
@endpush
@endif
@endsection
