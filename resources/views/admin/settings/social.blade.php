@extends('layouts.admin')
@section('title', 'Redes Sociales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Redes Sociales</h2>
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
        <a class="nav-link active" href="{{ route('admin.settings.social') }}">Redes Sociales</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.settings.integrations') }}">Integraciones</a>
    </li>
</ul>

<form action="{{ route('admin.settings.social.save') }}" method="POST">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Perfiles en redes sociales</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="social_facebook" class="form-label">Facebook</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-facebook"></i></span>
                            <input type="url" class="form-control @error('social_facebook') is-invalid @enderror"
                                   id="social_facebook" name="social_facebook"
                                   value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                                   placeholder="https://www.facebook.com/empresa">
                            @error('social_facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="social_instagram" class="form-label">Instagram</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                            <input type="url" class="form-control @error('social_instagram') is-invalid @enderror"
                                   id="social_instagram" name="social_instagram"
                                   value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                                   placeholder="https://www.instagram.com/empresa">
                            @error('social_instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="social_linkedin" class="form-label">LinkedIn</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-linkedin"></i></span>
                            <input type="url" class="form-control @error('social_linkedin') is-invalid @enderror"
                                   id="social_linkedin" name="social_linkedin"
                                   value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}"
                                   placeholder="https://www.linkedin.com/company/empresa">
                            @error('social_linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="social_youtube" class="form-label">YouTube</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-youtube"></i></span>
                            <input type="url" class="form-control @error('social_youtube') is-invalid @enderror"
                                   id="social_youtube" name="social_youtube"
                                   value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}"
                                   placeholder="https://www.youtube.com/@empresa">
                            @error('social_youtube')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="social_twitter" class="form-label">X (Twitter)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-twitter-x"></i></span>
                            <input type="url" class="form-control @error('social_twitter') is-invalid @enderror"
                                   id="social_twitter" name="social_twitter"
                                   value="{{ old('social_twitter', $settings['social_twitter'] ?? '') }}"
                                   placeholder="https://twitter.com/empresa">
                            @error('social_twitter')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
            <div class="card igp-admin-card mt-3">
                <div class="card-body">
                    <p class="small text-muted mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Ingresa las URLs completas de cada perfil. Deja en blanco las redes que no utilices y no se mostrarán en el sitio.
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
