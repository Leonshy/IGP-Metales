@extends('layouts.admin')
@section('title', 'RSE')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">RSE</h2>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-igp-primary">
        <i class="bi bi-plus-circle me-2"></i>Nueva publicación RSE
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
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td class="text-muted small">{{ $post->id }}</td>
                        <td>
                            @if($post->featuredImage)
                            <img src="{{ $post->featuredImage->url }}" alt="" width="44" height="44" class="rounded object-fit-cover">
                            @else
                            <div class="igp-admin-no-img"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            @if($post->subtitle)<br><small class="text-muted">{{ Str::limit($post->subtitle, 60) }}</small>@endif
                        </td>
                        <td class="text-muted small">{{ $post->category?->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $post->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $post->status === 'published' ? 'Publicado' : 'Borrador' }}
                            </span>
                            @if($post->is_featured)
                            <span class="badge bg-warning text-dark ms-1"><i class="bi bi-star-fill"></i></span>
                            @endif
                        </td>
                        <td class="text-muted small">
                            {{ $post->published_at ? $post->published_at->format('d/m/Y') : '—' }}
                        </td>
                        <td>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta novedad?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No hay publicaciones RSE aún. <a href="{{ route('admin.posts.create') }}">Crear la primera</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($posts->hasPages())
    <div class="card-footer">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
