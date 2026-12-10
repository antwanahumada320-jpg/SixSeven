<?php

namespace Tests\Feature\Api;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PedidosApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_pedido_guarda_detalles_y_descuenta_stock(): void
    {
        Sanctum::actingAs($user = User::factory()->create());
        $cliente = Cliente::create(['nombre' => 'Tienda Test', 'nit_o_cedula' => '123456', 'telefono' => '3000000000', 'departamento' => 'Cundinamarca', 'ciudad' => 'Soacha', 'direccion' => 'Calle 1']);
        $producto = Producto::create(['nombre' => 'Café', 'sku' => 'CAFE-01', 'precio_cop' => 10000, 'stock' => 10, 'activo' => true]);

        $this->postJson('/api/v1/pedidos', ['cliente_id' => $cliente->id, 'items' => [['producto_id' => $producto->id, 'cantidad' => 2]]])
            ->assertCreated()->assertJsonPath('data.estado', 'pendiente')->assertJsonPath('data.total_cop', 20000);

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 8]);
        $this->assertDatabaseHas('pedidos', ['user_id' => $user->id, 'total_cop' => 20000]);
    }

    public function test_stock_insuficiente_no_crea_el_pedido(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $cliente = Cliente::create(['nombre' => 'Tienda Test', 'nit_o_cedula' => '654321', 'telefono' => '3000000000', 'departamento' => 'Cundinamarca', 'ciudad' => 'Soacha', 'direccion' => 'Calle 1']);
        $producto = Producto::create(['nombre' => 'Café', 'sku' => 'CAFE-02', 'precio_cop' => 10000, 'stock' => 1, 'activo' => true]);

        $this->postJson('/api/v1/pedidos', ['cliente_id' => $cliente->id, 'items' => [['producto_id' => $producto->id, 'cantidad' => 3]]])->assertUnprocessable();
        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 1]);
    }
}
