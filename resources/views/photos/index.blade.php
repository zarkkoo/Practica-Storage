@extends('layouts.app')

@section('title', 'Galería de imágenes')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="h3 mb-1">Galería de imágenes</h1>
        <p class="text-secondary mb-0">Sube y administra tus fotografías.</p>
    </div>
    <span class="badge text-bg-secondary">{{ $photos->count() }} imágenes</span>
</div>

<div class="card content-card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Subir una imagen</h2>
        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Título</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Imagen (JPG, PNG, GIF o WEBP; máximo 5 MB)</label>
                    <input type="file" name="file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Subir imagen</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($photos as $photo)
        <div class="col-sm-6 col-lg-4">
            <div class="card content-card h-100 overflow-hidden">
                <a href="{{ Storage::disk('public')->url($photo->path) }}" target="_blank" rel="noopener">
                    <img class="photo-image" src="{{ Storage::disk('public')->url($photo->path) }}" alt="{{ $photo->title }}">
                </a>
                <div class="card-body">
                    <h3 class="h6 text-break">{{ $photo->title }}</h3>

                    <form action="{{ route('photos.update', $photo->id) }}" method="POST" enctype="multipart/form-data" class="border-top pt-3 mt-3">
                        @csrf
                        @method('PUT')
                        <label class="form-label small">Editar título</label>
                        <input type="text" name="title" class="form-control form-control-sm mb-2" value="{{ $photo->title }}" required maxlength="255">
                        <label class="form-label small">Reemplazar imagen (opcional)</label>
                        <input type="file" name="file" class="form-control form-control-sm mb-3" accept="image/jpeg,image/png,image/gif,image/webp">
                        <button class="btn btn-outline-primary btn-sm w-100">Guardar cambios</button>
                    </form>

                    <form action="{{ route('photos.destroy', $photo->id) }}" method="POST" class="mt-2" onsubmit="return confirm('¿Seguro que quieres eliminar esta imagen?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm w-100">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card content-card"><div class="card-body text-center text-secondary py-5">Todavía no has subido imágenes.</div></div>
        </div>
    @endforelse
</div>
@endsection
