<?php

use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\TallerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');
Route::get('/talleres', [PaginaController::class, 'talleres'])->name('publico.talleres');
Route::get('/talleres/{taller}/foto', [PaginaController::class, 'foto'])->name('publico.foto');
Route::get('/talleres/{taller}', [PaginaController::class, 'detalle'])->name('publico.detalle');
Route::post('/talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
Route::prefix('gestion')->group(function (): void {
    Route::resource('talleres', TallerController::class)
        ->parameters(['talleres' => 'taller'])
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::get('talleres/{taller}/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
    Route::resource('inscripciones', InscripcionController::class)
        ->parameters(['inscripciones' => 'inscripcion'])->only(['destroy']);
});
