<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\ClienteWebController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntegracionesWebController;
use App\Http\Controllers\PedidoWebController;
use App\Http\Controllers\ProductoWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : response()->view('auth.login')
);
Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
Route::view('/tiendas', 'tiendas.index')->name('tiendas.index');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('productos', ProductoWebController::class)->except(['show'])->names([
        'index' => 'productos.index',
        'create' => 'productos.create',
        'store' => 'productos.store',
        'edit' => 'productos.edit',
        'update' => 'productos.update',
        'destroy' => 'productos.destroy',
    ]);

    Route::get('/clientes', [ClienteWebController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteWebController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteWebController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/{cliente}', [ClienteWebController::class, 'show'])->whereNumber('cliente')->name('clientes.show');

    Route::get('/pedidos', [PedidoWebController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/crear', [PedidoWebController::class, 'create'])->name('pedidos.create');
    Route::post('/pedidos', [PedidoWebController::class, 'store'])->name('pedidos.store');
    Route::get('/pedidos/{pedido}', [PedidoWebController::class, 'show'])->whereNumber('pedido')->name('pedidos.show');
    Route::patch('/pedidos/{pedido}/estado', [PedidoWebController::class, 'estado'])->whereNumber('pedido')->name('pedidos.estado');

    Route::get('/integraciones', IntegracionesWebController::class)->name('integraciones.index');
});
