@extends('layouts.admin')
@section('title', 'Banners')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Banners</h2>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-lg me-2"></i>Nuevo banner
    </a>
</div>

<div class="card igp-admin-card">
    <div class="card-body p-0">
        @if($banners->isEmpty())
        <div class="text-center text-muted py-5">
            <i class="bi bi-image fs-1 d-block mb-3"></i>
            No hay banners creados aún.
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px">Imagen</th>
                        <th>Título</th>
                        <th>Posición</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th style="width:130px"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($banners as $banner)
                    <tr>
                        <td>
                            @if($banner->media)
                                <img src="{{ $banner->media->url }}" alt="{{ $banner->title }}"
                                     class="rounded" style="width:70px;height:45px;object-fit:cover">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                     style="width:70px;height:45px">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $banner->title }}</div>
                            @if($banner->subtitle)
                            <small class="text-muted">{{ $banner->subtitle }}</small>
                            @endif
                        </td>
                        <td><span class="badge bg-secondary">{{ $banner->position }}</span></td>
                        <td>{{ $banner->order }}</td>
                        <td>
                            @if($banner->is_active)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.banners.edit', $banner) }}"
                               class="btn btn-sm btn-outline-secondary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('¿Eliminar este banner?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
