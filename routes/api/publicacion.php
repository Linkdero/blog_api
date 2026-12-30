<?php

use App\Http\Controllers\Api\BlogPublicacion\BlogPublicacionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin,editor,lector'])->group(function (): void {
    Route::get('/publicaciones/getPublicaciones', [BlogPublicacionController::class, 'getPublicaciones']);
    Route::get('/publicaciones/getPublicacion', [BlogPublicacionController::class, 'getPublicacion']);
    Route::get('/categorias/getCategorias', [BlogPublicacionController::class, 'getCategorias']);
});

Route::middleware(['auth:sanctum', 'role:admin,editor'])->group(function (): void {
    Route::post('/publicaciones/setPublicacion', [BlogPublicacionController::class, 'setPublicacion']);
    Route::put('/publicaciones/setPublicacion', [BlogPublicacionController::class, 'setPublicacion']);
    Route::delete('/publicaciones/setEliminarPublicacion', [BlogPublicacionController::class, 'setEliminarPublicacion']);
});
