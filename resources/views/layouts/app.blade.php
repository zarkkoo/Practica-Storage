<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cloud Files')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .navbar-brand { font-weight: 700; letter-spacing: -.4px; }
        .content-card { border: 0; border-radius: 16px; box-shadow: 0 5px 24px rgba(25,35,55,.06); }
        .photo-image { width: 100%; height: 190px; object-fit: cover; }
        .file-icon { font-size: 2rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('photos.index') }}">☁ Cloud Files</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link {{ request()->routeIs('photos.*') ? 'active fw-bold' : '' }}" href="{{ route('photos.index') }}">Fotos</a>
            <a class="nav-link {{ request()->routeIs('docs.*') ? 'active fw-bold' : '' }}" href="{{ route('docs.index') }}">Documentos</a>
        </div>
    </div>
</nav>

<main class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
