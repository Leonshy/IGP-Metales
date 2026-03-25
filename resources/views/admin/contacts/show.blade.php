@extends('layouts.admin')
@section('title', 'Ver Consulta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Consulta #{{ $contact->id }}</h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
</div>

<div class="row g-4">
    {{-- Datos del contacto --}}
    <div class="col-lg-8">
        <div class="card igp-admin-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Datos del contacto</h6>
                <div>
                    @php
                        $typeColors = ['quote' => 'bg-warning text-dark', 'contact' => 'bg-secondary'];
                        $typeLabels = ['quote' => 'Cotización', 'contact' => 'Contacto'];
                        $statusColors = ['new' => 'bg-danger', 'read' => 'bg-info', 'replied' => 'bg-success', 'archived' => 'bg-secondary'];
                        $statusLabels = ['new' => 'Nuevo', 'read' => 'Leído', 'replied' => 'Respondido', 'archived' => 'Archivado'];
                    @endphp
                    <span class="badge {{ $typeColors[$contact->type] ?? 'bg-secondary' }} me-1">
                        {{ $typeLabels[$contact->type] ?? ucfirst($contact->type) }}
                    </span>
                    <span class="badge {{ $statusColors[$contact->status] ?? 'bg-secondary' }}">
                        {{ $statusLabels[$contact->status] ?? ucfirst($contact->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Nombre completo</label>
                        <p class="fw-semibold mb-0">{{ $contact->full_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Email</label>
                        <p class="mb-0"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                    </div>
                    @if($contact->phone)
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Teléfono</label>
                        <p class="mb-0"><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></p>
                    </div>
                    @endif
                    @if($contact->company)
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Empresa</label>
                        <p class="mb-0">{{ $contact->company }}</p>
                    </div>
                    @endif
                    @if($contact->subject)
                    <div class="col-12">
                        <label class="form-label text-muted small mb-1">Asunto</label>
                        <p class="mb-0">{{ $contact->subject }}</p>
                    </div>
                    @endif
                    <div class="col-12">
                        <label class="form-label text-muted small mb-1">Mensaje</label>
                        <div class="p-3 bg-light rounded">{{ $contact->message }}</div>
                    </div>
                    @if($contact->product)
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Producto de interés</label>
                        <p class="mb-0">{{ $contact->product }}</p>
                    </div>
                    @endif
                    @if($contact->quantity)
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Cantidad</label>
                        <p class="mb-0">{{ $contact->quantity }}</p>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card-footer text-muted small">
                Recibido el {{ $contact->created_at->format('d/m/Y \a \l\a\s H:i') }}
                ({{ $contact->created_at->diffForHumans() }})
            </div>
        </div>
    </div>

    {{-- Panel lateral --}}
    <div class="col-lg-4">
        {{-- Cambiar estado --}}
        <div class="card igp-admin-card mb-4">
            <div class="card-header"><h6 class="mb-0">Cambiar estado</h6></div>
            <div class="card-body">
                <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Estado actual</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ $contact->status === 'new' ? 'selected' : '' }}>Nuevo</option>
                            <option value="read" {{ $contact->status === 'read' ? 'selected' : '' }}>Leído</option>
                            <option value="replied" {{ $contact->status === 'replied' ? 'selected' : '' }}>Respondido</option>
                            <option value="archived" {{ $contact->status === 'archived' ? 'selected' : '' }}>Archivado</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Guardar estado
                    </button>
                </form>
            </div>
        </div>

        {{-- Acciones --}}
        <div class="card igp-admin-card">
            <div class="card-header"><h6 class="mb-0">Acciones</h6></div>
            <div class="card-body d-grid gap-2">
                <a href="mailto:{{ $contact->email }}" class="btn btn-outline-primary">
                    <i class="bi bi-envelope me-2"></i>Responder por email
                </a>
                @if($contact->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}" target="_blank" class="btn btn-outline-success">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                </a>
                @endif
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar esta consulta permanentemente?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-2"></i>Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
