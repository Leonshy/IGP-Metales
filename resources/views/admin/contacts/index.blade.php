@extends('layouts.admin')
@section('title', 'Consultas y Cotizaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Consultas y Cotizaciones</h2>
</div>

{{-- Filtros --}}
<div class="card igp-admin-card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.contacts.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Tipo</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Todos los tipos</option>
                    <option value="contact" {{ request('type') === 'contact' ? 'selected' : '' }}>Contacto</option>
                    <option value="quote" {{ request('type') === 'quote' ? 'selected' : '' }}>Cotización</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Estado</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos los estados</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>Nuevo</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Leído</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Respondido</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archivado</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-igp-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
            @if(request('type') || request('status'))
            <div class="col-md-2">
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="bi bi-x-circle me-1"></i>Limpiar
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card igp-admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover igp-admin-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr>
                        <td class="text-muted small">{{ $contact->id }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="fw-semibold text-decoration-none">
                                {{ $contact->full_name }}
                            </a>
                            @if($contact->company)<br><small class="text-muted">{{ $contact->company }}</small>@endif
                        </td>
                        <td class="text-muted small">{{ $contact->email }}</td>
                        <td>
                            <span class="badge {{ $contact->type === 'quote' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                {{ $contact->type === 'quote' ? 'Cotización' : 'Contacto' }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusColors = ['new' => 'bg-danger', 'read' => 'bg-info', 'replied' => 'bg-success', 'archived' => 'bg-secondary'];
                                $statusLabels = ['new' => 'Nuevo', 'read' => 'Leído', 'replied' => 'Respondido', 'archived' => 'Archivado'];
                            @endphp
                            <span class="badge {{ $statusColors[$contact->status] ?? 'bg-secondary' }}">
                                {{ $statusLabels[$contact->status] ?? ucfirst($contact->status) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta consulta?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No hay consultas con los filtros seleccionados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($contacts->hasPages())
    <div class="card-footer">{{ $contacts->links() }}</div>
    @endif
</div>
@endsection
