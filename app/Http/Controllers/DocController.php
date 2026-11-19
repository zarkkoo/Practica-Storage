<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class DocController extends Controller
{
    public function index()
    {
        try {
            $docs = Doc::latest()->get();

            return view('docs.index', compact('docs'));
        } catch (Throwable $e) {
            report($e);

            return view('docs.index', ['docs' => collect()])
                ->with('error', 'No se pudo cargar el gestor de documentos.');
        }
    }

    public function store(Request $request)
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            ], [
                'title.required' => 'El título es obligatorio.',
                'file.required' => 'Selecciona un documento PDF.',
                'file.mimes' => 'Solo se permiten documentos PDF.',
                'file.max' => 'El PDF no puede superar los 10 MB.',
            ]);

            $newPath = $request->file('file')->store('docs', 'public');

            Doc::create([
                'title' => $validated['title'],
                'path' => $newPath,
            ]);

            return redirect()->route('docs.index')
                ->with('success', 'Documento subido correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo subir el documento.');
        }
    }

    public function update(Request $request, int $id)
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            ], [
                'title.required' => 'El título es obligatorio.',
                'file.mimes' => 'Solo se permiten documentos PDF.',
                'file.max' => 'El PDF no puede superar los 10 MB.',
            ]);

            $doc = Doc::findOrFail($id);
            $oldPath = $doc->path;

            if ($request->hasFile('file')) {
                $newPath = $request->file('file')->store('docs', 'public');
            }

            $doc->update([
                'title' => $validated['title'],
                'path' => $newPath ?? $oldPath,
            ]);

            if ($newPath && $oldPath) {
                Storage::disk('public')->delete($oldPath);
            }

            return redirect()->route('docs.index')
                ->with('success', 'Documento actualizado correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo actualizar el documento.');
        }
    }

    public function destroy(int $id)
    {
        try {
            $doc = Doc::findOrFail($id);
            $path = $doc->path;

            $doc->delete();

            if ($path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()->route('docs.index')
                ->with('success', 'Documento eliminado correctamente.');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('docs.index')
                ->with('error', 'No se pudo eliminar el documento.');
        }
    }
}
