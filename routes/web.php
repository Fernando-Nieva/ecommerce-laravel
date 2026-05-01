<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PedidoController;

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
    // Rutas de vendedor - carga de productos
    Route::get('/vendedor/productos', [VendedorController::class, 'crearProducto']);
    Route::post('/vendedor/productos', [VendedorController::class, 'guardarProducto']);
    
    // Rutas de vendedor - solo para Vendedor o Administrador
Route::middleware(['auth', 'rol:Vendedor,Administrador'])->group(function () {
    Route::get('/vendedor/productos', [VendedorController::class, 'crearProducto']);
    Route::post('/vendedor/productos', [VendedorController::class, 'guardarProducto']);
    Route::get('/vendedor/mis-productos', [VendedorController::class, 'misProductos']);
    Route::get('/vendedor/productos/{id}/editar', [VendedorController::class, 'editarProducto']);
    Route::put('/vendedor/productos/{id}', [VendedorController::class, 'actualizarProducto']);
    Route::delete('/vendedor/productos/{id}', [VendedorController::class, 'eliminarProducto']);
});
    
    // Rutas del carrito
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    
    // Rutas de checkout
    Route::get('/checkout', [CarritoController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/procesar', [CarritoController::class, 'procesarCheckout'])->name('checkout.procesar');
    
    // Rutas de administrador
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin/usuario/{id}/rol', [AdminController::class, 'cambiarRol']);
    Route::get('/admin/ventas', [AdminController::class, 'ventas']);
    Route::get('/admin/usuarios', [AdminController::class, 'usuarios']);
    
    // Rutas de pedidos (cliente)
    Route::get('/mis-pedidos', [PedidoController::class, 'index']);
    Route::get('/mis-pedidos/{id}', [PedidoController::class, 'show']);
});