@extends('layouts.admin')
@section('title', 'Certificaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Certificaciones</h2>
    <a href="{{ route('admin.certifications.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva certificación
    </a>
</div>

<div class="card igp-admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover igp-admin-table mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th style="width:60px">Img</th>
                        <th>Título</th>
                        <th>Subtítulo</th>
                        <th>Activo</th>
                        <th>Orden</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certifications as $certification)
                    <tr>
                        <td class="text-muted small">{{ $certification->id }}</td>
                        <td>
                            @if($certification->featuredImage)
                            <img src="{{ $certification->featuredImage->url }}" alt="" width="44" height="44" class="rounded object-fit-cover">
                            @else
                            <div class="igp-admin-no-img"><i class="bi bi-patch-check"></i></div>
                            @endif
                        </td>
                        <td><strong>{{ $certification->title }}</strong></td>
                        <td class="text-muted small">{{ Str::limit($certification->subtitle ?? '—', 60) }}</td>
                        <td>
                            <span class="badge {{ $certification->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $certification->is_active ? 'Sí' : 'No' }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $certification->order }}</td>
                        <td>
                            <a href="{{ route('admin.certifications.edit', $certification) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.certifications.destroy', $certification) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta certificación?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No hay certificaciones aún. <a href="{{ route('admin.certifications.create') }}">Crear la primera</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
