@extends('layouts.admin')
@section('title', 'Configuración de Contacto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Configuración de Contacto</h2>
</div>

{{-- Tabs de configuración --}}
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.general') }}">General</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.settings.contact') }}">Contacto</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.social') }}">Redes Sociales</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.integrations') }}">Integraciones</a>
    </li>
</ul>

<form action="{{ route('admin.settings.contact.save') }}" method="POST">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Datos de contacto</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Teléfono</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control" id="phone" name="phone"
                                       value="{{ old('phone', $settings['phone'] ?? '') }}"
                                       placeholder="+54 11 0000-0000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                       value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}"
                                       placeholder="+54 9 11 0000-0000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email principal</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="{{ old('email', $settings['email'] ?? '') }}"
                                       placeholder="info@empresa.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="contact_email" class="form-label">Email para formularios de contacto</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-inbox"></i></span>
                                <input type="email" class="form-control" id="contact_email" name="contact_email"
                                       value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                                       placeholder="contacto@empresa.com">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Dirección</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" id="address" name="address"
                                       value="{{ old('address', $settings['address'] ?? '') }}"
                                       placeholder="Calle 123, Ciudad, Provincia">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="schedule" class="form-label">Horario de atención</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                <input type="text" class="form-control" id="schedule" name="schedule"
                                       value="{{ old('schedule', $settings['schedule'] ?? '') }}"
                                       placeholder="Lun–Vie 8:00–17:00">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Mapa (Google Maps embed)</h6></div>
                <div class="card-body">
                    <div class="mb-2">
                        <label for="map_embed" class="form-label">Código iframe de Google Maps</label>
                        <textarea class="form-control font-monospace small" id="map_embed" name="map_embed"
                                  rows="6" placeholder='&lt;iframe src="https://www.google.com/maps/embed?pb=..." ...&gt;&lt;/iframe&gt;'>{{ old('map_embed', $settings['map_embed'] ?? '') }}</textarea>
                        <div class="form-text">Pega aquí el código de inserción de Google Maps. Ve a Google Maps &rarr; Compartir &rarr; Insertar un mapa.</div>
                    </div>
                    @if(!empty($settings['map_embed']))
                    <div class="ratio ratio-16x9 mt-2 rounded overflow-hidden">
                        {!! $settings['map_embed'] !!}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card igp-admin-card">
                <div class="card-body">
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>Guardar cambios
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
