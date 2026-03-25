@extends('layouts.admin')
@section('title', isset($service) ? 'Editar Servicio' : 'Nuevo Servicio')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ isset($service) ? 'Editar: '.$service->title : 'Nuevo Servicio' }}</h2>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Volver</a>
</div>

<form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
    @csrf @if(isset($service)) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card igp-admin-card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $service->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtítulo</label>
                        <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $service->subtitle ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $service->slug ?? '') }}">
                    </div>
                    <div>
                        <label class="form-label">Descripción completa</label>
                        <textarea class="form-control igp-wysiwyg" name="content" rows="12">{{ old('content', $service->content ?? '') }}</textarea>
                    </div>
                </div>
            </div>
            @include('admin.partials.seo-fields', ['model' => $service ?? null])
        </div>

        <div class="col-lg-4">
            {{-- Publicar --}}
            <div class="card igp-admin-card mb-4">
                <div class="card-header"><h6 class="mb-0">Publicar</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="status">
                            <option value="published" {{ old('status', $service->status ?? 'published') === 'published' ? 'selected' : '' }}>Publicado</option>
                            <option value="draft" {{ old('status', $service->status ?? '') === 'draft' ? 'selected' : '' }}>Borrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" class="form-control" name="order" value="{{ old('order', $service->order ?? 0) }}" min="0">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label">Destacado</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adjunto (URL)</label>
                        <input type="text" class="form-control" name="attachment" value="{{ old('attachment', $service->attachment ?? '') }}">
                    </div>
                    <button type="submit" class="btn btn-igp-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($service) ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>
            </div>

            {{-- Selector de ícono --}}
            <div class="card igp-admin-card">
                <div class="card-header"><h6 class="mb-0">Ícono del servicio</h6></div>
                <div class="card-body">
                    <input type="hidden" name="icon" id="svcIconInput" value="{{ old('icon', $service->icon ?? 'gear-fill') }}">

                    {{-- Preview del ícono actual --}}
                    <div class="text-center mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light"
                             style="width:80px;height:80px">
                            <i id="svcIconPreview" class="bi bi-{{ old('icon', $service->icon ?? 'gear-fill') }}" style="font-size:2.5rem;color:#0a1929"></i>
                        </div>
                        <p class="small text-muted mt-2 mb-0" id="svcIconName">{{ old('icon', $service->icon ?? 'gear-fill') }}</p>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="openIconPicker">
                        <i class="bi bi-grid-3x3 me-1"></i>Cambiar ícono
                    </button>

                    {{-- Panel de selección (inline, colapsable) --}}
                    <div id="iconPickerPanel" class="mt-3" style="display:none">
                        <input type="text" class="form-control form-control-sm mb-2" id="iconSearch" placeholder="Buscar ícono...">
                        <div id="iconGrid" class="d-flex flex-wrap gap-1 overflow-auto" style="max-height:260px"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    var icons = [
        'gear-fill','gear-wide-connected','tools','wrench','wrench-adjustable',
        'scissors','hammer','bricks','building','building-fill',
        'truck','truck-front','forklift','boxes','box-seam',
        'archive','archive-fill','layers','layers-fill',
        'lightning','lightning-fill','lightning-charge','fire',
        'shield-check','shield-fill-check','award','patch-check',
        'clipboard-check','clipboard-data','bar-chart','bar-chart-fill',
        'graph-up','graph-up-arrow','speedometer','speedometer2',
        'cpu','cpu-fill','motherboard','memory',
        'recycle','recycle-fill','leaf','tree',
        'person-gear','people','people-fill','person-check',
        'headset','chat-dots','chat-square-dots','telephone',
        'send','send-fill','envelope','envelope-fill',
        'file-earmark-check','file-earmark-text','file-earmark-pdf',
        'calendar-check','calendar2-check','clock','alarm',
        'star','star-fill','trophy','medal',
        'hand-thumbs-up','hand-thumbs-up-fill','heart','heart-fill',
        'check-circle','check-circle-fill','check2-circle',
        'exclamation-circle','info-circle','question-circle',
        'house','house-fill','shop','shop-window',
        'globe','globe2','map','geo-alt','geo-alt-fill',
        'cart','cart-fill','cart-check','bag-check',
        'currency-dollar','cash','cash-stack','coin',
        'paint-brush','brush','palette','pen',
        'camera','camera-fill','image','images',
        'laptop','phone','tablet','display',
        'wifi','bluetooth','broadcast','reception-4',
        'lock','lock-fill','shield','key',
        'search','zoom-in','zoom-out','eye',
        'sliders','sliders2','toggles','toggle-on',
        'play-circle','play-btn','collection','collection-fill',
        'robot','stars','magic','infinity',
        'diagram-3','diagram-3-fill','share','share-fill',
        'link','link-45deg','paperclip','pin',
        'flag','flag-fill','bookmark','bookmark-fill'
    ];

    var input   = document.getElementById('svcIconInput');
    var preview = document.getElementById('svcIconPreview');
    var nameEl  = document.getElementById('svcIconName');
    var panel   = document.getElementById('iconPickerPanel');
    var grid    = document.getElementById('iconGrid');
    var search  = document.getElementById('iconSearch');
    var openBtn = document.getElementById('openIconPicker');

    function renderGrid(filter) {
        var filtered = filter
            ? icons.filter(function (ic) { return ic.indexOf(filter) !== -1; })
            : icons;
        grid.innerHTML = '';
        filtered.forEach(function (ic) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.title = ic;
            btn.className = 'btn btn-light p-2 border' + (input.value === ic ? ' border-primary' : '');
            btn.style.cssText = 'width:42px;height:42px;font-size:1.2rem';
            btn.innerHTML = '<i class="bi bi-' + ic + '"></i>';
            btn.addEventListener('click', function () {
                input.value = ic;
                preview.className = 'bi bi-' + ic;
                nameEl.textContent = ic;
                grid.querySelectorAll('button').forEach(function (b) {
                    b.classList.remove('border-primary');
                });
                btn.classList.add('border-primary');
            });
            grid.appendChild(btn);
        });
    }

    openBtn.addEventListener('click', function () {
        var visible = panel.style.display !== 'none';
        panel.style.display = visible ? 'none' : 'block';
        if (!visible) {
            renderGrid('');
            search.focus();
        }
    });

    search.addEventListener('input', function () {
        renderGrid(this.value.trim().toLowerCase());
    });
})();
</script>
@endpush
