@extends('layouts.app')

@section('title', $post->title . ' - MyBlog')
@section('description', $post->excerpt)

@section('content')
<!-- Hero con immagine -->
@if($post->featured_image)
    <div class="hero" style="background-image: url('{{ asset('storage/' . $post->featured_image) }}'); 
                             background-size: cover; background-position: center;">
        <div style="background: rgba(0,0,0,0.6); padding: 100px 0;">
            <div class="container text-white">
                <h1>{{ $post->title }}</h1>
                <div class="d-flex gap-4 justify-content-center mt-4 flex-wrap">
                    <span><i class="fas fa-calendar"></i> {{ $post->published_at->format('d M Y') }}</span>
                    <span><i class="fas fa-eye"></i> {{ $post->views }} visualizzazioni</span>
                    <span class="badge bg-light text-dark">{{ $post->category }}</span>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="hero bg-gradient">
        <div class="container">
            <h1>{{ $post->title }}</h1>
            <div class="d-flex gap-4 justify-content-center mt-4 flex-wrap text-white">
                <span><i class="fas fa-calendar"></i> {{ $post->published_at->format('d M Y') }}</span>
                <span><i class="fas fa-eye"></i> {{ $post->views }} visualizzazioni</span>
                <span class="badge bg-light text-dark">{{ $post->category }}</span>
            </div>
        </div>
    </div>
@endif

<article class="section">
    <div class="container">
        <div class="row">
            <!-- Contenuto principale -->
            <div class="col-lg-8">
                <div class="article-content mb-5 fade-in">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <hr class="my-5">

                <!-- Azioni -->
                <div class="d-flex gap-2 mb-5">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Modifica
                    </a>
                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Sei sicuro?')">
                            <i class="fas fa-trash"></i> Elimina
                        </button>
                    </form>
                </div>

                <hr class="my-5">

                <!-- COMMENTISISASSASSASSASSASSASSAAS -->
                <section class="comments-section">
                    <h3 class="mb-4">Commenti ({{ $comments->count() }})</h3>

                    @if($comments->count() > 0)
                        <div class="mb-5">
                            @foreach($comments as $comment)
                                <div class="comment-card">
                                    <div class="comment-author">
                                        <i class="fas fa-user-circle"></i> {{ $comment->author_name }}
                                    </div>
                                    <div class="comment-date">
                                        {{ $comment->created_at->format('d M Y H:i') }}
                                    </div>
                                    <div class="comment-content mt-2">
                                        {{ $comment->content }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-4">Nessun commento al momento.</p>
                    @endif

                    <!-- Form Commento -->
                    <div class="mt-5 pt-5 border-top">
                        <h4>Aggiungi un commento</h4>
                        <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-4 needs-validation">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="author_name" class="form-label">Il tuo nome</label>
                                <input type="text" class="form-control @error('author_name') is-invalid @enderror" 
                                       id="author_name" name="author_name" required>
                                @error('author_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="author_email" class="form-label">La tua email</label>
                                <input type="email" class="form-control @error('author_email') is-invalid @enderror" 
                                       id="author_email" name="author_email" required>
                                @error('author_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="content" class="form-label">Il tuo commento</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" 
                                          id="content" name="content" rows="5" required></textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-comment"></i> Pubblica commento
                            </button>
                        </form>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Info articolo -->
                <div class="card border-0 shadow-lg mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="fas fa-info-circle"></i> Informazioni</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <strong>Categoria:</strong><br>
                                <a href="{{ route('posts.category', $post->category) }}" class="badge bg-primary">
                                    {{ $post->category }}
                                </a>
                            </li>
                            <li class="mb-3">
                                <strong>Pubblicato:</strong><br>
                                {{ $post->published_at->format('d M Y') }}
                            </li>
                            <li>
                                <strong>Visualizzazioni:</strong><br>
                                {{ $post->views }}
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Articoli correlati -->
                @if($related_posts->count() > 0)
                    <div class="card border-0 shadow-lg">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-link"></i> Articoli correlati
                            </h5>
                            <ul class="list-unstyled">
                                @foreach($related_posts as $related)
                                    <li class="mb-3 pb-3 border-bottom">
                                        <a href="{{ route('posts.show', $related->slug) }}" 
                                           class="text-decoration-none text-primary fw-bold">
                                            {{ Str::limit($related->title, 50) }}
                                        </a>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-eye"></i> {{ $related->views }}
                                        </small>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</article>
@endsection
