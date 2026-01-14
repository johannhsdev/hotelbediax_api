<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\DestionationController;


Route::post('/login', [LoginController::class, 'login'])->name('login'); // Iniciar sesión
Route::post('/logout', LogoutController::class)->middleware('auth:sanctum')->name('logout'); // Cerrar Sesión


Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('destionations', DestionationController::class); // Rutas de Destinos
});
