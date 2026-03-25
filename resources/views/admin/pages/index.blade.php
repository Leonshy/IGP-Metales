@extends('layouts.admin')
@section('title', 'Páginas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Páginas</h2>
    <a href="{{ route('admin.pages.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva página
    </a>
</div>

<div class="card igp-admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover igp-admin-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Sección</th>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Orden</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                    <tr>
                        <td class="text-muted small">{{ $page->id }}</td>
                        <td>
                            <span class="badge bg-info text-dark text-capitalize">{{ $page->section }}</span>
                        </td>
                        <td>
                            <strong>{{ $page->title }}</strong>
                            @if($page->subtitle)<br><small class="text-muted">{{ Str::limit($page->subtitle, 60) }}</small>@endif
                        </td>
                        <td>
                            <span class="badge {{ $page->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $page->status === 'published' ? 'Publicado' : 'Borrador' }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $page->order }}</td>
                        <td>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta página?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No hay páginas aún. <a href="{{ route('admin.pages.create') }}">Crear la primera</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pages->hasPages())
    <div class="card-footer">{{ $pages->links() }}</div>
    @endif
</div>
@endsection
