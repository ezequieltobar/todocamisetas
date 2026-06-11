<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TallaController;

// Rutas de Camisetas
Route::apiResource('camisetas', CamisetaController::class);

// Rutas de Clientes
Route::apiResource('clientes', ClienteController::class);

// Rutas de Tallas (anidadas bajo camisetas)
Route::get('camisetas/{id}/tallas', [TallaController::class, 'index']);
Route::post('camisetas/{id}/tallas', [TallaController::class, 'store']);
Route::put('camisetas/{id}/tallas/{tallaId}', [TallaController::class, 'update']);
Route::delete('camisetas/{id}/tallas/{tallaId}', [TallaController::class, 'destroy']);
// Ruta para obtener camiseta con precio final según cliente
Route::get('camisetas/{id}/precio/{clienteId}', [CamisetaController::class, 'precioFinal']);
