<?php

use App\Http\Controllers\DocController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/photos');

Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
Route::put('/photos/{id}', [PhotoController::class, 'update'])->name('photos.update');
Route::delete('/photos/{id}', [PhotoController::class, 'destroy'])->name('photos.destroy');

Route::get('/docs', [DocController::class, 'index'])->name('docs.index');
Route::post('/docs', [DocController::class, 'store'])->name('docs.store');
Route::put('/docs/{id}', [DocController::class, 'update'])->name('docs.update');
Route::delete('/docs/{id}', [DocController::class, 'destroy'])->name('docs.destroy');
