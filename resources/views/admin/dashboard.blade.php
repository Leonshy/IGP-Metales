@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--blue">
            <div class="igp-stat-card__icon"><i class="bi bi-box-seam"></i></div>
            <div class="igp-stat-card__value">{{ $stats['products'] }}</div>
            <div class="igp-stat-card__label">Productos</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--teal">
            <div class="igp-stat-card__icon"><i class="bi bi-gear-wide-connected"></i></div>
            <div class="igp-stat-card__value">{{ $stats['services'] }}</div>
            <div class="igp-stat-card__label">Servicios</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--orange">
            <div class="igp-stat-card__icon"><i class="bi bi-newspaper"></i></div>
            <div class="igp-stat-card__value">{{ $stats['posts'] }}</div>
            <div class="igp-stat-card__label">RSE</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--purple">
            <div class="igp-stat-card__icon"><i class="bi bi-file-earmark-text"></i></div>
            <div class="igp-stat-card__value">{{ $stats['documents'] }}</div>
            <div class="igp-stat-card__label">Documentos</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--green">
            <div class="igp-stat-card__icon"><i class="bi bi-envelope"></i></div>
            <div class="igp-stat-card__value">{{ $stats['contacts'] }}</div>
            <div class="igp-stat-card__label">Contactos nuevos</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-2">
        <div class="igp-stat-card igp-stat-card--yellow">
            <div class="igp-stat-card__icon"><i class="bi bi-file-earmark-check"></i></div>
            <div class="igp-stat-card__value">{{ $stats['quotes'] }}</div>
            <div class="igp-stat-card__label">Cotizaciones nuevas</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Accesos rápidos --}}
    <div class="col-lg-4">
        <div class="card igp-admin-card h-100">
            <div class="card-header"><h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Accesos rápidos</h5></div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo producto
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo servicio
                    </a>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-plus-circle me-2"></i>Nueva novedad
                    </a>
                    <a href="{{ route('admin.documents.create') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo documento
                    </a>
                    <a href="{{ route('admin.media.index') }}" class="btn btn-outline-secondary text-start">
                        <i class="bi bi-folder2-open me-2"></i>Biblioteca de medios
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimas consultas --}}
    <div class="col-lg-8">
        <div class="card igp-admin-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Últimas consultas</h5>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover igp-admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentContacts as $contact)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact) }}">{{ $contact->full_name }}</a>
                                </td>
                                <td class="text-muted small">{{ $contact->email }}</td>
                                <td>
                                    <span class="badge {{ $contact->type === 'quote' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                        {{ $contact->type === 'quote' ? 'Cotización' : 'Contacto' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $contact->status === 'new' ? 'bg-danger' : 'bg-success' }}">
                                        {{ $contact->status === 'new' ? 'Nuevo' : ucfirst($contact->status) }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $contact->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay consultas recientes</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
