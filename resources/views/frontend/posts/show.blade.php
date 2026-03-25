@extends('layouts.app')
@section('title', $post->meta_title)

@section('content')
<div class="igp-page-header{{ $post->featuredImage ? ' has-bg-image' : '' }}"
     @if($post->featuredImage) style="background-image: url('{{ $post->featuredImage->url }}')" @endif>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb igp-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">RSE</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($post->title, 50) }}</li>
            </ol>
        </nav>
        <h1 class="igp-page-title">{{ $post->title }}</h1>
        @if($post->subtitle)<p class="igp-page-subtitle">{{ $post->subtitle }}</p>@endif
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @if($post->category)
                <span class="igp-post-card__category mb-2 d-inline-block">{{ $post->category->name }}</span>
                @endif
                <h1 class="igp-post-detail__title">{{ $post->title }}</h1>
                <div class="igp-post-detail__meta mb-4">
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at?->format('d \d\e F \d\e Y') }}</span>
                    @if($post->user)<span class="mx-2">·</span><span><i class="bi bi-person me-1"></i>{{ $post->user->name }}</span>@endif
                </div>


                <div class="igp-prose">
                    {!! $post->content !!}
                </div>

                {{-- Compartir --}}
                <div class="igp-share-bar mt-5 pt-4 border-top">
                    <span class="me-3">Compartir:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-2">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-linkedin"></i>
                    </a>
                </div>

                {{-- Relacionados --}}
                @if($related->count())
                <div class="mt-5 pt-4 border-top">
                    <h3 class="igp-section-title mb-4">Más RSE</h3>
                    <div class="row g-3">
                        @foreach($related as $rel)
                        <div class="col-md-4">
                            <article class="igp-post-card">
                                <a href="{{ route('posts.show', $rel->slug) }}" class="igp-post-card__image-link">
                                    @if($rel->featuredImage)
                                        <img src="{{ $rel->featuredImage->url }}" alt="{{ $rel->title }}" loading="lazy">
                                    @else
                                        <img src="https://placehold.co/300x180/0a1929/ffc107?text=IGP" alt="{{ $rel->title }}" loading="lazy">
                                    @endif
                                </a>
                                <div class="igp-post-card__body">
                                    <h4 class="igp-post-card__title fs-6">
                                        <a href="{{ route('posts.show', $rel->slug) }}">{{ $rel->title }}</a>
                                    </h4>
                                </div>
                            </article>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
