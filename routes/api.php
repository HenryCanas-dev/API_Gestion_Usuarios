<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;


// Ruta para login
Route::post('/login', [AuthController::class, 'login']);

// Ruta para registro (NUEVA)
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas por token
Route::middleware('auth:sanctum')->group(function () {

    // CRUD Usuarios
    Route::apiResource('users', UserController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Estadísticas
    Route::get('/stats/users', [UserController::class, 'stats']);
});


// Ruta base para probar que la API funciona
Route::get('/', function () {
    return ["message" => "API funcionando localmente"];
});
