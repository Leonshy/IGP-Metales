@extends('layouts.admin')
@section('title', 'Galería')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Galería</h2>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nuevo elemento
    </a>
</div>

<div class="card igp-admin-card">
    <div class="card-body">
        @if($items->isEmpty())
        <div class="text-center text-muted py-5">
            No hay elementos en la galería. <a href="{{ route('admin.gallery.create') }}">Agregar el primero</a>
        </div>
        @else
        <div class="row g-3">
            @foreach($items as $item)
            <div class="col-6 col-md-3">
                <div class="card h-100 border">
                    <div class="position-relative">
                        @if($item->type === 'video')
                            @if($item->thumbnail)
                            <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}" class="card-img-top object-fit-cover" style="height:140px">
                            @else
                            <div class="d-flex align-items-center justify-content-center bg-dark text-white" style="height:140px">
                                <i class="bi bi-play-circle fs-2"></i>
                            </div>
                            @endif
                            <span class="position-absolute top-0 end-0 m-1 badge bg-dark">
                                <i class="bi bi-play-fill"></i> Video
                            </span>
                        @else
                            @if($item->media)
                            <img src="{{ $item->media->url }}" alt="{{ $item->title }}" class="card-img-top object-fit-cover" style="height:140px">
                            @else
                            <div class="d-flex align-items-center justify-content-center bg-secondary text-white" style="height:140px">
                                <i class="bi bi-image fs-2"></i>
                            </div>
                            @endif
                            <span class="position-absolute top-0 end-0 m-1 badge bg-primary">
                                <i class="bi bi-image"></i> Imagen
                            </span>
                        @endif
                        @if($item->is_featured)
                        <span class="position-absolute top-0 start-0 m-1 badge bg-warning text-dark">
                            <i class="bi bi-star-fill"></i>
                        </span>
                        @endif
                    </div>
                    <div class="card-body p-2">
                        <p class="card-text small fw-semibold mb-0 text-truncate">{{ $item->title }}</p>
                        <small class="text-muted">Orden: {{ $item->order }}</small>
                    </div>
                    <div class="card-footer p-2 d-flex gap-1">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" class="flex-fill"
                              onsubmit="return confirm('¿Eliminar este elemento?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
    @endif
</div>
@endsection
