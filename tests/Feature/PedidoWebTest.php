<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_de_creacion_muestra_cliente_y_productos_disponibles(): void
    {
        $usuario = User::factory()->create();
        Cliente::create([
            'nombre' => 'Comercial Centro',
            'nit_o_cedula' => '800100200',
            'telefono' => '3001112233',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá',
            'direccion' => 'Carrera 1',
        ]);
        Producto::create([
            'nombre' => 'Detergente',
            'sku' => 'DET-100',
            'precio_cop' => 8500,
            'stock' => 20,
            'activo' => true,
        ]);

        $this->actingAs($usuario)
            ->get('/pedidos/crear')
            ->assertOk()
            ->assertSee('Crear pedido')
            ->assertSee('Comercial Centro')
            ->assertSee('Detergente')
            ->assertSee('Total del pedido');
    }

    public function test_pedido_web_registra_detalles_y_actualiza_stock(): void
    {
        $usuario = User::factory()->create();
        $cliente = Cliente::create([
            'nombre' => 'Comercial Norte',
            'nit_o_cedula' => '800100201',
            'telefono' => '3001112234',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Bogotá',
            'direccion' => 'Carrera 2',
        ]);
        $producto = Producto::create([
            'nombre' => 'Jabón',
            'sku' => 'JAB-100',
            'precio_cop' => 7200,
            'stock' => 10,
            'activo' => true,
        ]);

        $this->actingAs($usuario)
            ->post('/pedidos', [
                'cliente_id' => $cliente->id,
                'items' => [
                    $producto->id => [
                        'producto_id' => $producto->id,
                        'cantidad' => 3,
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'stock' => 7,
        ]);
        $this->assertDatabaseHas('pedidos', [
            'cliente_id' => $cliente->id,
            'user_id' => $usuario->id,
            'total_cop' => 21600,
        ]);
    }
}
