<?php

use App\Http\Controllers\Admin\InicioController;
use App\Http\Controllers\Admin\InsumosController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\ProductosController;
use App\Http\Controllers\Admin\ProveedoresController;
use App\Http\Controllers\Admin\ReportesController;
use App\Http\Controllers\Admin\UsuariosController;
use App\Http\Controllers\Admin\VentasController;
use App\Http\Controllers\Cajero\InicioController as CajeroInicioController;
use App\Http\Controllers\Cajero\VentasController as CajeroVentasController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ── RUTAS ADMIN ──
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/inicio',      [InicioController::class, 'index'])->name('inicio');

    // Ventas
    Route::get('/ventas',           [VentasController::class, 'index'])->name('ventas');
    Route::post('/ventas',          [VentasController::class, 'store'])->name('ventas.store');
    Route::get('/ventas/{venta}',   [VentasController::class, 'show'])->name('ventas.show');
    Route::delete('/ventas/{venta}',[VentasController::class, 'destroy'])->name('ventas.destroy');
    Route::get('/inventario',                          [InventarioController::class, 'index'])->name('inventario');
    Route::patch('/inventario/{inventario}/ajustar',   [InventarioController::class, 'ajustar'])->name('inventario.ajustar');
    Route::get('/inventario/{insumo}/historial',       [InventarioController::class, 'historial'])->name('inventario.historial');
    // Productos
    Route::get('/productos',              [ProductosController::class, 'index'])->name('productos');
    Route::post('/productos',             [ProductosController::class, 'store'])->name('productos.store');
    Route::put('/productos/{producto}',   [ProductosController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}',[ProductosController::class, 'destroy'])->name('productos.destroy');
    // Proveedores
    Route::get('/proveedores',                  [ProveedoresController::class, 'index'])->name('proveedores');
    Route::post('/proveedores',                 [ProveedoresController::class, 'store'])->name('proveedores.store');
    Route::put('/proveedores/{proveedor}',      [ProveedoresController::class, 'update'])->name('proveedores.update');
    Route::delete('/proveedores/{proveedor}',   [ProveedoresController::class, 'destroy'])->name('proveedores.destroy');
    // Insumos
    Route::get('/insumos',               [InsumosController::class, 'index'])->name('insumos');
    Route::post('/insumos',              [InsumosController::class, 'store'])->name('insumos.store');
    Route::put('/insumos/{insumo}',      [InsumosController::class, 'update'])->name('insumos.update');
    Route::delete('/insumos/{insumo}',   [InsumosController::class, 'destroy'])->name('insumos.destroy');
    // Reportes
    Route::get('/reportes',          [ReportesController::class, 'index'])->name('reportes');
    Route::get('/reportes/imprimir', [ReportesController::class, 'imprimir'])->name('reportes.imprimir');

    // Usuarios
    Route::get('/usuarios',                     [UsuariosController::class, 'index'])->name('usuarios');
    Route::post('/usuarios',                    [UsuariosController::class, 'store'])->name('usuarios.store');
    Route::put('/usuarios/{usuario}',           [UsuariosController::class, 'update'])->name('usuarios.update');
    Route::patch('/usuarios/{usuario}/estado',  [UsuariosController::class, 'toggleEstado'])->name('usuarios.estado');
    Route::delete('/usuarios/{usuario}',        [UsuariosController::class, 'destroy'])->name('usuarios.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── RUTAS CAJERO ──
Route::middleware(['auth', 'cajero'])->prefix('cajero')->name('cajero.')->group(function () {
    Route::get('/inicio', [CajeroInicioController::class, 'index'])->name('inicio');
    Route::get('/ventas',           [CajeroVentasController::class, 'index'])->name('ventas');
    Route::post('/ventas',          [CajeroVentasController::class, 'store'])->name('ventas.store');
    Route::get('/ventas/{venta}',   [CajeroVentasController::class, 'show'])->name('ventas.show');
    Route::delete('/ventas/{venta}',[CajeroVentasController::class, 'destroy'])->name('ventas.destroy');
    Route::get('/productos',        [ProductosController::class, 'index'])->name('productos');
    Route::get('/reportes',         [ReportesController::class, 'index'])->name('reportes');
    Route::get('/reportes/imprimir',[ReportesController::class, 'imprimir'])->name('reportes.imprimir');
});

require __DIR__.'/auth.php';
