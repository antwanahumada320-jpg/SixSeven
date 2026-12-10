<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_estado_api_devuelve_ok_y_fecha(): void
    {
        $this->getJson('/api/v1/estado')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['ok', 'fecha']);
    }

    public function test_productos_requiere_token(): void
    {
        $this->getJson('/api/v1/productos')->assertUnauthorized();
    }

    public function test_usuario_autenticado_puede_listar_productos_con_paginacion(): void
    {
        $usuario = User::factory()->create();
        Sanctum::actingAs($usuario);

        Producto::create([
            'nombre' => 'Detergente',
            'sku' => 'TEST-01',
            'precio_cop' => 8500,
            'stock' => 9,
            'activo' => true,
        ]);

        $this->getJson('/api/v1/productos')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'nombre', 'sku', 'precio_cop', 'stock', 'activo']],
                'links',
                'meta',
            ]);
    }

    public function test_filtro_buscar_funciona(): void
    {
        Sanctum::actingAs(User::factory()->create());

        Producto::create([
            'nombre' => 'Café molido',
            'sku' => 'CAFE-1',
            'precio_cop' => 18000,
            'stock' => 20,
            'activo' => true,
        ]);
        Producto::create([
            'nombre' => 'Jabón líquido',
            'sku' => 'ASEO-1',
            'precio_cop' => 7000,
            'stock' => 10,
            'activo' => true,
        ]);

        $this->getJson('/api/v1/productos?buscar=café')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAFE-1');
    }

    public function test_crear_producto_con_datos_invalidos_devuelve_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/productos', [
            'nombre' => '',
            'sku' => '',
            'precio_cop' => -10,
            'stock' => -1,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nombre', 'sku', 'precio_cop', 'stock']);
    }

    public function test_login_con_credenciales_invalidas_devuelve_401(): void
    {
        $this->postJson('/api/v1/login', [
            'email' => 'noexiste@sixseven.local',
            'password' => 'incorrecta',
        ])->assertStatus(401);
    }
}
