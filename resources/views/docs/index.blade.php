@extends('layouts.app')

@section('title', 'Gestor de documentos')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h1 class="h3 mb-1">Gestor de documentos</h1>
        <p class="text-secondary mb-0">Administra tus documentos PDF.</p>
    </div>
    <span class="badge text-bg-secondary">{{ $docs->count() }} documentos</span>
</div>

<div class="card content-card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">Subir un documento</h2>
        <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Título</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Archivo PDF (máximo 10 MB)</label>
                    <input type="file" name="file" class="form-control" accept="application/pdf,.pdf" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Subir documento</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card content-card">
    <div class="list-group list-group-flush">
        @forelse($docs as $doc)
            <div class="list-group-item p-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-3">
                            <span class="file-icon">📄</span>
                            <div>
                                <a class="fw-semibold text-decoration-none" href="{{ Storage::disk('public')->url($doc->path) }}" target="_blank" rel="noopener">
                                    {{ $doc->title }}
                                </a>
                                <div class="small text-secondary">PDF · {{ $doc->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <form action="{{ route('docs.update', $doc->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <label class="form-label small">Título</label>
                            <input type="text" name="title" class="form-control form-control-sm mb-2" value="{{ $doc->title }}" required maxlength="255">
                            <label class="form-label small">Reemplazar PDF (opcional)</label>
                            <input type="file" name="file" class="form-control form-control-sm" accept="application/pdf,.pdf">
                            <button class="btn btn-outline-primary btn-sm mt-2">Guardar cambios</button>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <a class="btn btn-outline-secondary btn-sm w-100 mb-2" href="{{ Storage::disk('public')->url($doc->path) }}" target="_blank" rel="noopener">Abrir PDF ↗</a>
                        <form action="{{ route('docs.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este documento?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm w-100">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-5 text-center text-secondary">Todavía no has subido documentos.</div>
        @endforelse
    </div>
</div>
@endsection
