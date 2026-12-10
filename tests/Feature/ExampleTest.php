<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_el_listado_de_productos_muestra_su_contenido(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->get('/productos')
            ->assertOk()
            ->assertSee('Productos')
            ->assertSee('Nuevo producto');
        $this->assertSame('/productos', route('productos.index', [], false));
    }

    public function test_el_listado_de_clientes_muestra_su_contenido(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->get('/clientes')
            ->assertOk()
            ->assertSee('Clientes')
            ->assertSee('Registrar cliente');
        $this->assertSame('/clientes', route('clientes.index', [], false));
    }
}
