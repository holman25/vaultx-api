<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController; // <-- Faltaba

// Rutas de autenticación de Breeze (login/register/logout/etc)
require __DIR__.'/auth.php';

// Home -> /app
Route::get('/', fn () => redirect('/app'));

// Panel de usuario (requiere sesión)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect('/app'))->name('dashboard'); // por compatibilidad
    Route::get('/app', fn () => view('dashboard'));

    Route::get('/me/files', [UploadController::class, 'index']);
    Route::post('/upload', [UploadController::class, 'store']);
    Route::delete('/files/{id}', [UploadController::class, 'destroy']);
    Route::get('/files/{id}/download', [UploadController::class, 'download']);

    // Rutas de perfil (las usa el menú de Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Panel admin (requiere rol admin)
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin/settings', [AdminController::class, 'updateSettings']);
    Route::post('/admin/extensions', [AdminController::class, 'updateExtensions']);

    Route::post('/admin/groups', [AdminController::class, 'storeGroup']);
    Route::post('/admin/groups/{id}', [AdminController::class, 'updateGroup']);
    Route::delete('/admin/groups/{id}', [AdminController::class, 'destroyGroup']);
    Route::post('/admin/groups/{id}/attach-user', [AdminController::class, 'attachUser']);
    Route::post('/admin/groups/{id}/detach-user', [AdminController::class, 'detachUser']);
    Route::post('/admin/users/{id}/quota', [AdminController::class, 'updateUserQuota']);
});
