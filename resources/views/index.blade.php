@extends('layouts.app')

@section('title', 'Home - MyBlog')

@section('content')
<!-- ============ HERO SECTION ============ -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Benvenuto su MaxiBlog</h1>
            <p>Scopri articoli interessanti, tutorial e consigli professionali</p>
            <div class="mt-5">
                <a href="{{ route('posts') }}" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-book"></i> Leggi gli articoli
                </a>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-pen"></i> Scrivi un articolo
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============ ARTICOLI RECENTI ============ -->
<section class="section section-light">
    <div class="container">
        <h2 class="section-title">Articoli Recenti</h2>
        
        @if($recent_posts->count() > 0)
            <div class="row g-4">
                @foreach($recent_posts as $post)
                    <div class="col-lg-4 col-md-6 fade-on-scroll">
                        <div class="card post-card">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                     alt="{{ $post->title }}" class="card-img-top">
                            @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <i class="fas fa-image fa-3x text-white opacity-50"></i>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <span class="badge">{{ $post->category }}</span>
                                <h5 class="card-title">{{ Str::limit($post->title, 60) }}</h5>
                                <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                                
                                <div class="post-meta">
                                    <span title="Visualizzazioni">
                                        <i class="fas fa-eye"></i> {{ $post->views }}
                                    </span>
                                    <span title="Data">
                                        <i class="fas fa-calendar"></i> {{ $post->published_at->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="card-footer bg-white border-0">
                                <a href="{{ route('posts.show', $post->slug) }}" 
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-arrow-right"></i> Leggi di più
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('posts') }}" class="btn btn-primary btn-lg">
                    Vedi tutti gli articoli
                </a>
            </div>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Nessun articolo disponibile al momento.
            </div>
        @endif
    </div>
</section>

<!--  ARTICOLI POPOLARI -->
@if($popular_posts->count() > 0)
    <section class="section">
        <div class="container">
            <h2 class="section-title">Articoli Popolari</h2>
            
            <div class="row g-4">
                @foreach($popular_posts as $post)
                    <div class="col-lg-3 col-md-6 fade-on-scroll">
                        <a href="{{ route('posts.show', $post->slug) }}" 
                           class="card post-card no-decoration">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                     alt="{{ $post->title }}" class="card-img-top">
                            @else
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image fa-3x text-white opacity-50"></i>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <span class="badge">{{ $post->category }}</span>
                                <h5 class="card-title">{{ Str::limit($post->title, 50) }}</h5>
                                <div class="post-meta mt-3">
                                    <span><i class="fas fa-eye text-accent"></i> {{ $post->views }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<!-- ============ CTA SECTION ============ -->
<section class="bg-gradient text-white py-5">
    <div class="container text-center">
        <h2 class="mb-4">Pronto a condividere la tua storia?</h2>
        <p class="lead mb-4">Pubblica il tuo primo articolo ora e unisciti alla nostra comunità.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-light btn-lg">
            <i class="fas fa-plus"></i> Crea un articolo
        </a>
    </div>
</section>
@endsection
