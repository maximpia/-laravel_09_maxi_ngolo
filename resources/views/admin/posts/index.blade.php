@extends('layouts.app')

@section('title', 'Gestione Articoli - MyBlog')

@section('content')
<div class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="section-title mb-0">Gestione Articoli</h1>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Nuovo articolo
            </a>
        </div>

        @if($posts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Titolo</th>
                            <th>Categoria</th>
                            <th>Stato</th>
                            <th>Visualizzazioni</th>
                            <th>Data</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td>
                                    <strong>{{ Str::limit($post->title, 40) }}</strong>
                                    <br>
                                    <small class="text-muted">/{{ $post->slug }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $post->category }}</span>
                                </td>
                                <td>
                                    @if($post->is_published)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Pubblicato
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock"></i> Bozza
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <i class="fas fa-eye"></i> {{ $post->views }}
                                </td>
                                <td>
                                    {{ $post->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.posts.edit', $post) }}" 
                                       class="btn btn-sm btn-warning" title="Modifica">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    @if($post->is_published)
                                        <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-secondary" title="Nascondi">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.posts.publish', $post) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Pubblica">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Elimina"
                                                onclick="return confirm('Sei sicuro?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                <p>Nessun articolo creato.</p>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                    Crea il primo articolo
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
