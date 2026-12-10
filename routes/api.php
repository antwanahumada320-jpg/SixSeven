<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ClienteController;
use App\Http\Controllers\Api\V1\IntegracionController;
use App\Http\Controllers\Api\V1\PedidoController;
use App\Http\Controllers\Api\V1\ProductoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Carbon;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/estado', fn () => response()->json(['ok' => true, 'fecha' => now()->toISOString()]));
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Integraciones externas para los selectores de dirección y la TRM.
    Route::get('/departamentos', [IntegracionController::class, 'departamentos']);
    Route::get('/departamentos/{departamento}/ciudades', [IntegracionController::class, 'ciudades'])->whereNumber('departamento');
    Route::get('/trm', [IntegracionController::class, 'trm']);
    Route::get('/tiendas', [IntegracionController::class, 'tiendas']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('productos', ProductoController::class)->names([
            'index' => 'api.productos.index',
            'store' => 'api.productos.store',
            'show' => 'api.productos.show',
            'update' => 'api.productos.update',
            'destroy' => 'api.productos.destroy',
        ]);
        Route::apiResource('clientes', ClienteController::class)->names([
            'index' => 'api.clientes.index',
            'store' => 'api.clientes.store',
            'show' => 'api.clientes.show',
            'update' => 'api.clientes.update',
            'destroy' => 'api.clientes.destroy',
        ]);
        Route::get('/pedidos', [PedidoController::class, 'index']);
        Route::post('/pedidos', [PedidoController::class, 'store']);
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->whereNumber('pedido');
        Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])->whereNumber('pedido');
    });
});
