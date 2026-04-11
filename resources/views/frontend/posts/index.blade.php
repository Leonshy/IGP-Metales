@extends('layouts.app')
@section('title', 'RSE')

@section('content')
<div class="igp-page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">RSE</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">Responsabilidad Social Empresarial</h1>
        <p class="igp-page-subtitle">Conocé las acciones que llevamos adelante para contribuir al bienestar de nuestra comunidad, el cuidado del medio ambiente y el desarrollo sostenible de la sociedad paraguaya</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        {{-- Featured post --}}
        @if($featured && !request('categoria'))
        <div class="igp-featured-post mb-5">
            <div class="row g-0">
                <div class="col-md-6">
                    @if($featured->featuredImage)
                    <img src="{{ $featured->featuredImage->url }}" alt="{{ $featured->title }}" class="img-fluid h-100 object-fit-cover" loading="lazy">
                    @else
                    <img src="https://placehold.co/600x380/0a1929/ffc107?text=IGP+RSE" alt="{{ $featured->title }}" class="img-fluid h-100 object-fit-cover" loading="lazy">
                    @endif
                </div>
                <div class="col-md-6 p-4 d-flex flex-column justify-content-center">
                    @if($featured->category)
                    <span class="igp-post-card__category">{{ $featured->category->name }}</span>
                    @endif
                    <h2 class="igp-featured-post__title mt-2">
                        <a href="{{ route('posts.show', $featured->slug) }}">{{ $featured->title }}</a>
                    </h2>
                    <p class="text-muted">{{ $featured->excerpt }}</p>
                    <div class="mt-auto">
                        <a href="{{ route('posts.show', $featured->slug) }}" class="btn btn-igp-primary">Leer más <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Filtros --}}
        @if($categories->count())
        <div class="igp-filter-bar mb-4">
            <a href="{{ route('posts.index') }}" class="btn btn-sm {{ !$activeCategory ? 'btn-igp-primary' : 'btn-outline-secondary' }}">Todos</a>
            @foreach($categories as $cat)
            <a href="{{ route('posts.index', ['categoria' => $cat->slug]) }}"
               class="btn btn-sm {{ $activeCategory?->id === $cat->id ? 'btn-igp-primary' : 'btn-outline-secondary' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="row g-4">
            @forelse($posts as $post)
            <div class="col-md-6 col-lg-4">
                <article class="igp-post-card">
                    <a href="{{ route('posts.show', $post->slug) }}" class="igp-post-card__image-link">
                        @if($post->featuredImage)
                            <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}" loading="lazy">
                        @else
                            <img src="https://placehold.co/400x250/0a1929/ffc107?text=IGP" alt="{{ $post->title }}" loading="lazy">
                        @endif
                    </a>
                    <div class="igp-post-card__body">
                        @if($post->category)
                        <span class="igp-post-card__category">{{ $post->category->name }}</span>
                        @endif
                        <h3 class="igp-post-card__title">
                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <p class="igp-post-card__excerpt">{{ $post->excerpt }}</p>
                        <div class="igp-post-card__meta">
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at?->format('d M Y') }}</span>
                            @if($post->user)<span class="ms-2"><i class="bi bi-person me-1"></i>{{ $post->user->name }}</span>@endif
                        </div>
                    </div>
                </article>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-newspaper fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">No hay publicaciones RSE aún.</p>
            </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $posts->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
