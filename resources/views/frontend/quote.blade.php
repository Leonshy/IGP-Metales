@extends('layouts.app')
@section('title', 'Solicitar Cotización')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Solicitar Cotización</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Solicitar Cotización</h1>
        <p class="igp-page-subtitle">Completá el formulario y te enviaremos una propuesta personalizada a la brevedad.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="igp-form-card">

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('quote.store') }}" method="POST" novalidate>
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
                                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Producto/Servicio --}}
                            <div class="col-12">
                                <label for="product_service_interest" class="form-label">Producto o servicio de interés</label>
                                @if($preselected)
                                    <input type="text" class="form-control" id="product_service_interest"
                                           name="product_service_interest" value="{{ old('product_service_interest', $preselected->title) }}">
                                    @if($productId)
                                        <input type="hidden" name="product_id" value="{{ $productId }}">
                                    @elseif($serviceId)
                                        <input type="hidden" name="service_id" value="{{ $serviceId }}">
                                    @endif
                                @else
                                    <input type="text" class="form-control" id="product_service_interest"
                                           name="product_service_interest" value="{{ old('product_service_interest') }}"
                                           placeholder="Ej: Chapa de acero inoxidable, Servicio de corte...">
                                    <div class="row mt-2 g-2">
                                        <div class="col-md-6">
                                            <select class="form-select" name="product_id">
                                                <option value="">— Seleccionar producto —</option>
                                                @foreach($products as $p)
                                                <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <select class="form-select" name="service_id">
                                                <option value="">— Seleccionar servicio —</option>
                                                @foreach($services as $s)
                                                <option value="{{ $s->id }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>{{ $s->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Mensaje / Descripción del requerimiento <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('message') is-invalid @enderror"
                                          id="message" name="message" rows="5" required
                                          placeholder="Describí tu requerimiento: cantidades, medidas, especificaciones, etc.">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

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
                                <button type="submit" class="btn btn-igp-accent btn-lg w-100">
                                    <i class="bi bi-send me-2"></i>Enviar solicitud de cotización
                                </button>
                            </div>
                        </div>
                    </form>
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
