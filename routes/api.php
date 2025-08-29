<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

//Rutas publicas (no requieren autenticación)
//Rutas para creación de usuarios y login
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

// Rutas protegidas (solo para usuarios autenticados)
//middleware personalizado. Su único objetivo es verificar si la petición incluye un token JWT válido y, de ser así, autenticar al usuario.
//Va a middleware 'auth.jwt' que se creo en el archivo bootstrap/app.php
Route::middleware('auth.jwt')->group(function () { 
    // Rutas para la gestión de productos
    Route::get('/productos/excel', [ProductoController::class, 'exportExcel']);
    Route::get('/productos/pdf', [ProductoController::class, 'exportPdf']);
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/{id}', [ProductoController::class, 'getProductById']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'deleteProduct']);

    // Rutas para la gestión de usuarios
    Route::get('/users/excel', [UserController::class, 'exportExcel'])->middleware('permission:admin');
    Route::get('/users/pdf', [UserController::class, 'exportPdf'])->middleware('permission:admin');
    Route::get('/users', [UserController::class, 'getUsers'])->middleware('permission:admin');
    Route::get('/users/{id}', [UserController::class, 'show'])->middleware('permission:admin');
    Route::put('/users/{id}', [UserController::class, 'update'])->middleware('permission:admin');
    Route::post('/users', [UserController::class, 'addUser'])->middleware('permission:admin');
    Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->middleware('permission:admin');

    // Rutas para la gestión de perfiles (NUEVO)
    Route::get('/profiles/excel', [ProfileController::class, 'exportExcel'])->middleware('permission:admin');
    Route::get('/profiles/pdf', [ProfileController::class, 'exportPdf'])->middleware('permission:admin');
    Route::get('/profiles', [ProfileController::class, 'index'])->middleware('permission:admin');
    Route::post('/profiles', [ProfileController::class, 'store'])->middleware('permission:admin');
    Route::get('/profiles/{id}', [ProfileController::class, 'show'])->middleware('permission:admin');
    Route::put('/profiles/{id}', [ProfileController::class, 'update'])->middleware('permission:admin');
    Route::delete('/profiles/{id}', [ProfileController::class, 'destroy'])->middleware('permission:admin');
});