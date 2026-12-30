<?php

use App\Http\Controllers\Api\Health\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health/getHealth', [HealthController::class, 'getHealth']);

require __DIR__.'/api/publicacion.php';
require __DIR__.'/api/autor.php';
