<?php

use App\Http\Controllers\Api\InscripcionController;
use App\Http\Controllers\Api\TallerController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::apiResource('talleres', TallerController::class)
        ->parameters(['talleres' => 'taller'])
        ->only(['index', 'show', 'store', 'update', 'destroy']);
    Route::post('talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
});
