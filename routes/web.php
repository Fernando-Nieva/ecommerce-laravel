<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProveedorController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de productos (públicas)
Route::get('/productos', [ProductoController::class, 'index']);

// Rutas de login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

// ============================================
// RUTAS PROTEGIDAS (requieren autenticación)
// ============================================
Route::middleware('auth')->group(function () {
    
    // ========================================
    // RUTAS DE VENDEDOR (solo Vendedor o Admin)
    // ========================================
    Route::middleware(['rol:Vendedor,Administrador'])->group(function () {
        Route::get('/vendedor/productos', [VendedorController::class, 'crearProducto']);
        Route::post('/vendedor/productos', [VendedorController::class, 'guardarProducto']);
        Route::get('/vendedor/mis-productos', [VendedorController::class, 'misProductos']);
        Route::get('/vendedor/productos/{id}/editar', [VendedorController::class, 'editarProducto']);
        Route::put('/vendedor/productos/{id}', [VendedorController::class, 'actualizarProducto']);
        Route::delete('/vendedor/productos/{id}', [VendedorController::class, 'eliminarProducto']);
    });
    
    // ========================================
    // RUTAS DE PROVEEDOR (solo Proveedor o Admin)
    // ========================================
    Route::middleware(['rol:Proveedor,Administrador'])->group(function () {
        Route::get('/proveedor/mis-productos', [ProveedorController::class, 'misProductos']);
        Route::get('/proveedor/productos', [ProveedorController::class, 'crearProducto']);
        Route::post('/proveedor/productos', [ProveedorController::class, 'guardarProducto']);
        Route::get('/proveedor/productos/{id}/editar', [ProveedorController::class, 'editarProducto']);
        Route::put('/proveedor/productos/{id}', [ProveedorController::class, 'actualizarProducto']);
    });
    
    // ========================================
    // RUTAS DE CLIENTE (solo Cliente)
    // ========================================
    Route::middleware(['rol:Cliente'])->group(function () {
        Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
        Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
        Route::get('/checkout', [CarritoController::class, 'checkout'])->name('checkout');
        Route::post('/checkout/procesar', [CarritoController::class, 'procesarCheckout'])->name('checkout.procesar');
        Route::get('/mis-pedidos', [PedidoController::class, 'index']);
        Route::get('/mis-pedidos/{id}', [PedidoController::class, 'show']);
    });
    
    // ========================================
    // RUTAS DE ADMINISTRADOR (solo Admin)
    // ========================================
    Route::middleware(['rol:Administrador'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index']);
        Route::post('/admin/usuario/{id}/rol', [AdminController::class, 'cambiarRol']);
        Route::get('/admin/ventas', [AdminController::class, 'ventas']);
    });
});