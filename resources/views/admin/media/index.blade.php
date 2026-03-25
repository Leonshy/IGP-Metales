@extends('layouts.admin')
@section('title', 'Biblioteca de Medios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Biblioteca de Medios</h2>
    <button type="button" class="btn btn-igp-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-cloud-upload me-2"></i>Subir archivo
    </button>
</div>

{{-- Filtros --}}
<div class="card igp-admin-card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.media.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Tipo</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="" {{ !$type ? 'selected' : '' }}>Todos</option>
                    <option value="image" {{ $type === 'image' ? 'selected' : '' }}>Imágenes</option>
                    <option value="video" {{ $type === 'video' ? 'selected' : '' }}>Videos</option>
                    <option value="document" {{ $type === 'document' ? 'selected' : '' }}>Documentos</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Carpeta</label>
                <select name="folder" class="form-select form-select-sm">
                    <option value="" {{ !$folder ? 'selected' : '' }}>Todas las carpetas</option>
                    @foreach($folders as $f)
                    <option value="{{ $f }}" {{ $folder === $f ? 'selected' : '' }}>{{ $f }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Buscar</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       value="{{ $search }}" placeholder="Nombre del archivo...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-igp-primary w-100">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Grid de archivos --}}
<div class="card igp-admin-card">
    <div class="card-body">
        @if($media->isEmpty())
        <div class="text-center text-muted py-5">
            <i class="bi bi-folder2-open fs-1 d-block mb-3"></i>
            No hay archivos con los filtros seleccionados.
        </div>
        @else
        <div class="row g-2">
            @foreach($media as $file)
            @php
                $icon = match(true) {
                    $file->type === 'video'                          => 'bi-play-circle text-secondary',
                    str_contains($file->mime_type ?? '', 'pdf')      => 'bi-file-earmark-pdf text-danger',
                    str_contains($file->mime_type ?? '', 'word')     => 'bi-file-earmark-word text-primary',
                    str_contains($file->mime_type ?? '', 'excel') ||
                    str_contains($file->mime_type ?? '', 'spreadsheet') => 'bi-file-earmark-excel text-success',
                    default                                          => 'bi-file-earmark text-secondary',
                };
            @endphp
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 border igp-media-item" style="cursor:pointer"
                     data-bs-toggle="modal" data-bs-target="#mediaDetailModal"
                     data-type="{{ $file->type }}"
                     data-url="{{ $file->url }}"
                     data-name="{{ $file->name }}"
                     data-mime="{{ $file->mime_type }}"
                     data-size="{{ $file->human_size }}"
                     data-folder="{{ $file->folder }}"
                     data-date="{{ $file->created_at->format('d/m/Y H:i') }}"
                     data-icon="{{ $icon }}">
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light position-relative overflow-hidden" style="height:100px">
                        @if($file->type === 'image')
                            <img src="{{ $file->url }}" alt="{{ $file->name }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <i class="bi {{ $icon }} fs-2"></i>
                        @endif
                        <div class="position-absolute top-0 end-0 m-1" onclick="event.stopPropagation()">
                            <form action="{{ route('admin.media.destroy', $file) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar este archivo?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger p-0" style="width:22px;height:22px;line-height:1">
                                    <i class="bi bi-x" style="font-size:12px"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <p class="card-text small text-truncate mb-0" title="{{ $file->name }}">{{ $file->name }}</p>
                        @if($file->size)
                        <small class="text-muted">{{ $file->human_size }}</small>
                        @endif
                        @if($file->folder)
                        <br><small class="text-muted"><i class="bi bi-folder2 me-1"></i>{{ $file->folder }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @if($media->hasPages())
    <div class="card-footer">{{ $media->links() }}</div>
    @endif
</div>

{{-- Modal de subida --}}
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Subir archivo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="uploadFile" class="form-label">Archivo <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror"
                               id="uploadFile" name="file" required>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Imágenes (JPG, PNG, GIF, WebP, SVG), videos (MP4, WebM) y documentos (PDF, DOC, XLS).</div>
                    </div>
                    <div class="mb-3">
                        <label for="uploadFolder" class="form-label">Carpeta</label>
                        <input type="text" class="form-control" id="uploadFolder" name="folder"
                               list="folderList" placeholder="ej: productos, servicios, blog"
                               value="{{ $folder }}">
                        <datalist id="folderList">
                            @foreach($folders as $f)
                            <option value="{{ $f }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-igp-primary">
                        <i class="bi bi-cloud-upload me-2"></i>Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Modal Detalle de archivo --}}
<div class="modal fade" id="mediaDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-truncate me-3" id="mdTitle"></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                {{-- Miniatura o ícono --}}
                <div id="mdPreview" class="text-center mb-3"></div>

                {{-- URL copiable --}}
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">URL del archivo</label>
                    <div class="input-group input-group-sm">
                        <input type="text" id="mdUrl" class="form-control font-monospace" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="mdCopyBtn" title="Copiar URL">
                            <i class="bi bi-clipboard" id="mdCopyIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Detalles --}}
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Tipo</span>
                        <span id="mdMime" class="text-end"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Tamaño</span>
                        <span id="mdSize"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0" id="mdFolderRow">
                        <span class="text-muted">Carpeta</span>
                        <span id="mdFolder"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Subido el</span>
                        <span id="mdDate"></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var detailModal = document.getElementById('mediaDetailModal');

    detailModal.addEventListener('show.bs.modal', function (e) {
        var card = e.relatedTarget;

        var type    = card.dataset.type;
        var url     = card.dataset.url;
        var name    = card.dataset.name;
        var mime    = card.dataset.mime;
        var size    = card.dataset.size;
        var folder  = card.dataset.folder;
        var date    = card.dataset.date;
        var icon    = card.dataset.icon;

        document.getElementById('mdTitle').textContent = name;
        document.getElementById('mdUrl').value = url;
        document.getElementById('mdMime').textContent = mime || '—';
        document.getElementById('mdSize').textContent = size || '—';
        document.getElementById('mdDate').textContent = date || '—';

        var folderRow = document.getElementById('mdFolderRow');
        if (folder) {
            document.getElementById('mdFolder').textContent = folder;
            folderRow.style.display = '';
        } else {
            folderRow.style.display = 'none';
        }

        var preview = document.getElementById('mdPreview');
        if (type === 'image') {
            preview.innerHTML = '<img src="' + url + '" alt="' + name + '" class="img-fluid rounded" style="max-height:220px;object-fit:contain">';
        } else {
            preview.innerHTML = '<i class="bi ' + icon + '" style="font-size:4rem"></i>';
        }

        // Reset botón copiar
        document.getElementById('mdCopyIcon').className = 'bi bi-clipboard';
    });

    document.getElementById('mdCopyBtn').addEventListener('click', function () {
        var input = document.getElementById('mdUrl');
        navigator.clipboard.writeText(input.value).then(function () {
            document.getElementById('mdCopyIcon').className = 'bi bi-clipboard-check text-success';
            setTimeout(function () {
                document.getElementById('mdCopyIcon').className = 'bi bi-clipboard';
            }, 2000);
        });
    });
});
</script>
@endpush

@endsection
