<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'MyBlog - Un blog professionale moderno')">
    <meta name="keywords" content="@yield('keywords', 'blog, articoli, tecnologia')">
    
    <title>@yield('title', 'MyBlog - Blog Professionale')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('extra-css')
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-feather me-2"></i>MaxiBlog
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('posts') }}">
                            <i class="fas fa-newspaper"></i> Articoli
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> Contatti
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.posts.index') }}">
                            <i class="fas fa-lock"></i> Admin
                        </a>
                    </li>
                </ul>

                <!-- Search Box -->
                <form action="{{ route('search') }}" method="GET" class="search-box">
                    <input type="text" name="q" placeholder="Ricerca..." 
                           value="{{ request('q') }}" class="form-control-sm">
                </form>
            </div>
        </div>
    </nav>

    <!--  MAIN CONTENT  -->
    <main>
        @if($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($message = Session::get('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER  -->
    <footer>
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 footer-section mb-4">
                    <h5><i class="fas fa-feather me-2"></i>MaxiBlog</h5>
                    <p>Un blog per promuovere le idee degli tuoi clienti</p>
                </div>
                <div class="col-lg-4 col-md-6 footer-section mb-4">
                    <h5>Navigazione</h5>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('posts') }}">Articoli</a></li>
                        <li><a href="{{ route('contact') }}">Contatti</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 footer-section mb-4">
                    <h5>Categorie</h5>
                    <ul>
                        <li><a href="{{ route('posts.category', 'Tecnologia') }}">Tecnologia</a></li>
                        <li><a href="{{ route('posts.category', 'Design') }}">Design</a></li>
                        <li><a href="{{ route('posts.category', 'Sviluppo') }}">Sviluppo</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} MaxiBlog. Tutti i diritti riservati. <br>
                Creato con <i class="fas fa-heart text-danger"></i> da maxingolo Team</p>
            </div>
        </div>
    </footer>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @yield('extra-js')
</body>
</html>
