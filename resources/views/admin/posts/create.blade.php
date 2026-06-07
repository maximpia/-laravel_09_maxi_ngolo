@extends('layouts.app')

@section('title', 'Crea Articolo - MyBlog')

@section('content')
<div class="section section-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="section-title">Crea un nuovo articolo</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Errori nel modulo:</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" 
                      class="fade-in needs-validation" novalidate>
                    @csrf

                    <!-- Titolo -->
                    <div class="form-group mb-4">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Titolo articolo
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Inserisci il titolo..." required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Categoria -->
                    <div class="form-group mb-4">
                        <label for="category" class="form-label">
                            <i class="fas fa-tag"></i> Categoria
                        </label>
                        <select class="form-control @error('category') is-invalid @enderror" 
                                id="category" name="category" required>
                            <option value="">Seleziona una categoria</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Estratto -->
                    <div class="form-group mb-4">
                        <label for="excerpt" class="form-label">
                            <i class="fas fa-align-left"></i> Estratto (sommario)
                        </label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                  id="excerpt" name="excerpt" rows="3" 
                                  placeholder="Un breve riassunto dell'articolo..." required>{{ old('excerpt') }}</textarea>
                        <small class="form-text text-muted">Massimo 500 caratteri</small>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Contenuto -->
                    <div class="form-group mb-4">
                        <label for="content" class="form-label">
                            <i class="fas fa-file-alt"></i> Contenuto
                        </label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" name="content" rows="10" 
                                  placeholder="Scrivi il contenuto completo..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Immagine in evidenza -->
                    <div class="form-group mb-4">
                        <label for="featured_image" class="form-label">
                            <i class="fas fa-image"></i> Immagine in evidenza
                        </label>
                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                               id="featured_image" name="featured_image" accept="image/*">
                        <small class="form-text text-muted">
                            Formati: JPEG, PNG, JPG, GIF, WebP (Max 5MB)
                        </small>
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pubblica -->
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="is_published" 
                               name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">
                            <i class="fas fa-globe"></i> Pubblica subito
                        </label>
                    </div>

                    <!-- Pulsanti -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="fas fa-save"></i> Crea articolo
                        </button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-lg">
                            Annulla
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
