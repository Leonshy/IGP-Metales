@extends('layouts.admin')
@section('title', 'Integraciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Integraciones</h2>
</div>

{{-- Tabs de configuración --}}
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.general') }}">General</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.contact') }}">Contacto</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.social') }}">Redes Sociales</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.settings.integrations') }}">Integraciones</a>
    </li>
</ul>

<form action="{{ route('admin.settings.integrations.save') }}" method="POST">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Analytics y Tracking --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Analytics y Tracking</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="google_analytics_id" class="form-label">Google Analytics ID</label>
                        <input type="text" class="form-control @error('google_analytics_id') is-invalid @enderror"
                               id="google_analytics_id" name="google_analytics_id"
                               value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}"
                               placeholder="G-XXXXXXXXXX">
                        @error('google_analytics_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">ID de Google Analytics 4. Formato: G-XXXXXXXXXX</div>
                    </div>
                    <div class="mb-0">
                        <label for="meta_pixel_id" class="form-label">Meta Pixel ID (Facebook)</label>
                        <input type="text" class="form-control @error('meta_pixel_id') is-invalid @enderror"
                               id="meta_pixel_id" name="meta_pixel_id"
                               value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}"
                               placeholder="XXXXXXXXXXXXXXXX">
                        @error('meta_pixel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- hCaptcha --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>hCaptcha</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="hcaptcha_site_key" class="form-label">Site Key</label>
                        <input type="text" class="form-control @error('hcaptcha_site_key') is-invalid @enderror"
                               id="hcaptcha_site_key" name="hcaptcha_site_key"
                               value="{{ old('hcaptcha_site_key', $settings['hcaptcha_site_key'] ?? '') }}"
                               placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                        @error('hcaptcha_site_key')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="hcaptcha_secret_key" class="form-label">Secret Key</label>
                        <input type="password" class="form-control @error('hcaptcha_secret_key') is-invalid @enderror"
                               id="hcaptcha_secret_key" name="hcaptcha_secret_key"
                               value="{{ old('hcaptcha_secret_key', $settings['hcaptcha_secret_key'] ?? '') }}"
                               placeholder="ES_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx">
                        @error('hcaptcha_secret_key')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="whatsapp_float_enabled" value="1"
                               {{ old('whatsapp_float_enabled', $settings['whatsapp_float_enabled'] ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Activar botón flotante de WhatsApp</label>
                    </div>
                </div>
            </div>

            {{-- Scripts personalizados --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-code-slash me-2"></i>Scripts personalizados</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="custom_scripts_head" class="form-label">Scripts en &lt;head&gt;</label>
                        <textarea class="form-control font-monospace small @error('custom_scripts_head') is-invalid @enderror"
                                  id="custom_scripts_head" name="custom_scripts_head"
                                  rows="5" placeholder="<!-- Scripts o meta tags para el <head> -->">{{ old('custom_scripts_head', $settings['custom_scripts_head'] ?? '') }}</textarea>
                        @error('custom_scripts_head')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Se insertará justo antes del cierre de la etiqueta <code>&lt;/head&gt;</code>.</div>
                    </div>
                    <div class="mb-0">
                        <label for="custom_scripts_body" class="form-label">Scripts antes de &lt;/body&gt;</label>
                        <textarea class="form-control font-monospace small @error('custom_scripts_body') is-invalid @enderror"
                                  id="custom_scripts_body" name="custom_scripts_body"
                                  rows="5" placeholder="<!-- Scripts para antes del cierre </body> -->">{{ old('custom_scripts_body', $settings['custom_scripts_body'] ?? '') }}</textarea>
                        @error('custom_scripts_body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Se insertará justo antes del cierre de la etiqueta <code>&lt;/body&gt;</code>.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card igp-admin-card mb-3">
                <div class="card-body">
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>Guardar cambios
                    </button>
                </div>
            </div>
            <div class="card igp-admin-card border-warning">
                <div class="card-body">
                    <h6 class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Precaución</h6>
                    <p class="small text-muted mb-0">
                        Los scripts personalizados se ejecutan en todas las páginas del sitio. Asegurate de que el código sea de confianza antes de guardarlo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
