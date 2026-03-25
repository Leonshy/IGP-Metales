@extends('layouts.admin')
@section('title', 'Documentos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Documentos</h2>
    <a href="{{ route('admin.documents.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo documento
    </a>
</div>

<div class="card igp-admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover igp-admin-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td class="text-muted small">{{ $document->id }}</td>
                        <td>
                            <strong>{{ $document->title }}</strong>
                            @if($document->subtitle)<br><small class="text-muted">{{ Str::limit($document->subtitle, 60) }}</small>@endif
                        </td>
                        <td class="text-muted small">{{ $document->category?->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $document->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $document->status === 'published' ? 'Publicado' : 'Borrador' }}
                            </span>
                            @if($document->is_featured)
                            <span class="badge bg-warning text-dark ms-1"><i class="bi bi-star-fill"></i></span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $document->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.documents.edit', $document) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.documents.destroy', $document) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este documento?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No hay documentos aún. <a href="{{ route('admin.documents.create') }}">Crear el primero</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($documents->hasPages())
    <div class="card-footer">{{ $documents->links() }}</div>
    @endif
</div>
@endsection
