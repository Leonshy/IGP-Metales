@extends('layouts.admin')
@section('title', 'Configuración General')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Configuración General</h2>
</div>

{{-- Tabs de configuración --}}
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.settings.general') }}">General</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.contact') }}">Contacto</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.social') }}">Redes Sociales</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.integrations') }}">Integraciones</a>
    </li>
</ul>

<form action="{{ route('admin.settings.general.save') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Identidad del sitio</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="site_name" class="form-label">Nombre del sitio <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('site_name') is-invalid @enderror"
                               id="site_name" name="site_name"
                               value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                        @error('site_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="site_tagline" class="form-label">Eslogan / Tagline</label>
                        <input type="text" class="form-control" id="site_tagline" name="site_tagline"
                               value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}">
                    </div>
                    <div class="mb-0">
                        <label for="site_description" class="form-label">Descripción del sitio</label>
                        <textarea class="form-control" id="site_description" name="site_description"
                                  rows="3">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                        <div class="form-text">Se usa como meta description predeterminada en el sitio.</div>
                    </div>
                </div>
            </div>

            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Logo y Favicon</h6></div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="logo_file" class="form-label">Logo del sitio</label>
                            @if(!empty($settings['logo']))
                            <div class="mb-2">
                                <img src="{{ $settings['logo'] }}" alt="Logo actual" class="img-thumbnail" style="max-height:80px">
                                <div class="form-text">Logo actual</div>
                            </div>
                            @endif
                            <input type="file" class="form-control @error('logo_file') is-invalid @enderror"
                                   id="logo_file" name="logo_file" accept="image/*">
                            @error('logo_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Formatos: PNG, SVG, WebP. Recomendado: fondo transparente.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="favicon_file" class="form-label">Favicon</label>
                            @if(!empty($settings['favicon']))
                            <div class="mb-2">
                                <img src="{{ $settings['favicon'] }}" alt="Favicon actual" class="img-thumbnail" style="max-height:32px">
                                <div class="form-text">Favicon actual</div>
                            </div>
                            @endif
                            <input type="file" class="form-control @error('favicon_file') is-invalid @enderror"
                                   id="favicon_file" name="favicon_file" accept="image/*,.ico">
                            @error('favicon_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Formatos: ICO, PNG. Tamaño: 32x32 o 64x64 px.</div>
                        </div>
                    </div>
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
