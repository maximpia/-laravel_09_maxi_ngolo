@extends('layouts.app')

@section('title', 'Articoli - MyBlog')

@section('content')
<div class="section section-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h1 class="section-title mb-0">
                    @if(isset($query))
                        Risultati di ricerca: "{{ $query }}"
                    @elseif(isset($category))
                        Articoli: {{ $category }}
                    @else
                        Tutti gli articoli
                    @endif
                </h1>
            </div>
            <div class="col-lg-4">
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-plus"></i> Nuovo articolo
                </a>
            </div>
        </div>

        @if($posts->count() > 0)
            <!-- Filtri Categorie -->
            @if(!isset($query))
                <div class="mb-4 pb-4 border-bottom">
                    <h6 class="mb-3">Categorie:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('posts') }}" 
                           class="badge bg-primary" style="cursor: pointer;">
                            Tutte
                        </a>
                        @foreach($categories ?? [] as $cat)
                            <a href="{{ route('posts.category', $cat) }}" 
                               class="badge bg-secondary" style="cursor: pointer;">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="row g-4">
                @foreach($posts as $post)
                    <div class="col-lg-4 col-md-6 fade-on-scroll">
                        <div class="card post-card h-100">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                     alt="{{ $post->title }}" class="card-img-top">
                            @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image fa-3x text-white opacity-50"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <span class="badge mb-3">{{ $post->category }}</span>
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text flex-grow-1">{{ Str::limit($post->excerpt, 100) }}</p>
                                
                                <div class="post-meta">
                                    <span>
                                        <i class="fas fa-eye"></i> {{ $post->views }}
                                    </span>
                                    <span>
                                        <i class="fas fa-calendar"></i> {{ $post->published_at->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="card-footer bg-white border-0">
                                <a href="{{ route('posts.show', $post->slug) }}" 
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-arrow-right"></i> Leggi
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginazione -->
            <div class="d-flex justify-content-center mt-5">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                <p>Nessun articolo trovato.</p>
                <a href="{{ route('posts') }}" class="btn btn-primary btn-sm">
                    Torna agli articoli
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
