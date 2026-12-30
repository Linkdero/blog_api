<?php

use App\Http\Controllers\Api\BlogAutor\BlogAutorController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin,editor,lector'])->group(function (): void {
    Route::get('/autores/getAutores', [BlogAutorController::class, 'getAutores']);
    Route::get('/autores/getAutor', [BlogAutorController::class, 'getAutor']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function (): void {
    Route::post('/autores/setAutor', [BlogAutorController::class, 'setAutor']);
    Route::put('/autores/setAutor', [BlogAutorController::class, 'setAutor']);
    Route::delete('/autores/setEliminarAutor', [BlogAutorController::class, 'setEliminarAutor']);
});
