<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de productos (públicas)
Route::get('/productos', [ProductoController::class, 'index']);

// Rutas de login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

// Rutas protegidas (solo para usuarios logueados)
Route::middleware('auth')->group(function () {
    Route::get('/vendedor/productos', [VendedorController::class, 'crearProducto']);
    Route::post('/vendedor/productos', [VendedorController::class, 'guardarProducto']);
});