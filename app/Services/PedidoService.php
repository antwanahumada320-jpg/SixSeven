<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoService
{
    public function crear(User $vendedor, int $clienteId, array $items): Pedido
    {
        return DB::transaction(function () use ($vendedor, $clienteId, $items) {
            $pedido = Pedido::create([
                'cliente_id' => $clienteId,
                'user_id' => $vendedor->id,
                'estado' => 'pendiente',
                'total_cop' => 0,
            ]);

            $total = 0;
            foreach ($items as $item) {
                $producto = Producto::query()->lockForUpdate()->findOrFail($item['producto_id']);
                $cantidad = (int) $item['cantidad'];

                if (!$producto->activo) {
                    throw ValidationException::withMessages(['items' => "El producto {$producto->nombre} no está disponible."]);
                }
                if ($producto->stock < $cantidad) {
                    throw ValidationException::withMessages(['items' => "Stock insuficiente de {$producto->nombre}. Disponible: {$producto->stock}."]);
                }

                $producto->decrement('stock', $cantidad);
                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio_cop,
                ]);
                $total += ((float) $producto->precio_cop) * $cantidad;
            }

            $pedido->update(['total_cop' => round($total, 2)]);
            return $pedido->load(['cliente', 'vendedor', 'detalles.producto']);
        });
    }
}
