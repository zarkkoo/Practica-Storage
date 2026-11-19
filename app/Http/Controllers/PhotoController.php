<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PhotoController extends Controller
{
    public function index()
    {
        try {
            $photos = Photo::latest()->get();

            return view('photos.index', compact('photos'));
        } catch (Throwable $e) {
            report($e);

            return view('photos.index', ['photos' => collect()])
                ->with('error', 'No se pudo cargar la galería.');
        }
    }

    public function store(Request $request)
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'file' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            ], [
                'title.required' => 'El título es obligatorio.',
                'file.required' => 'Selecciona una imagen.',
                'file.image' => 'El archivo debe ser una imagen.',
                'file.mimes' => 'Formatos permitidos: JPG, JPEG, PNG, GIF y WEBP.',
                'file.max' => 'La imagen no puede superar los 5 MB.',
            ]);

            $newPath = $request->file('file')->store('photos', 'public');

            Photo::create([
                'title' => $validated['title'],
                'path' => $newPath,
            ]);

            return redirect()->route('photos.index')
                ->with('success', 'Imagen subida correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo subir la imagen. Inténtalo de nuevo.');
        }
    }

    public function update(Request $request, int $id)
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            ], [
                'title.required' => 'El título es obligatorio.',
                'file.image' => 'El archivo debe ser una imagen.',
                'file.mimes' => 'Formatos permitidos: JPG, JPEG, PNG, GIF y WEBP.',
                'file.max' => 'La imagen no puede superar los 5 MB.',
            ]);

            $photo = Photo::findOrFail($id);
            $oldPath = $photo->path;

            if ($request->hasFile('file')) {
                $newPath = $request->file('file')->store('photos', 'public');
            }

            $photo->update([
                'title' => $validated['title'],
                'path' => $newPath ?? $oldPath,
            ]);

            if ($newPath && $oldPath) {
                Storage::disk('public')->delete($oldPath);
            }

            return redirect()->route('photos.index')
                ->with('success', 'Imagen actualizada correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo actualizar la imagen.');
        }
    }

    public function destroy(int $id)
    {
        try {
            $photo = Photo::findOrFail($id);
            $path = $photo->path;

            $photo->delete();

            if ($path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()->route('photos.index')
                ->with('success', 'Imagen eliminada correctamente.');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('photos.index')
                ->with('error', 'No se pudo eliminar la imagen.');
        }
    }
}
