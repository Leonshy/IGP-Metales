@extends('layouts.admin')
@section('title', 'Servicios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Servicios</h2>
    <a href="{{ route('admin.services.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo servicio
    </a>
</div>
<div class="card igp-admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover igp-admin-table mb-0">
                <thead><tr><th>Título</th><th>Estado</th><th>Destacado</th><th>Orden</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td><strong>{{ $service->title }}</strong>@if($service->subtitle)<br><small class="text-muted">{{ Str::limit($service->subtitle, 60) }}</small>@endif</td>
                        <td><span class="badge {{ $service->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ $service->status === 'published' ? 'Publicado' : 'Borrador' }}</span></td>
                        <td>{{ $service->is_featured ? '<span class="badge bg-warning text-dark">Sí</span>' : '—' }}</td>
                        <td class="text-muted small">{{ $service->order }}</td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">No hay servicios. <a href="{{ route('admin.services.create') }}">Crear el primero</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())<div class="card-footer">{{ $services->links() }}</div>@endif
</div>
@endsection
