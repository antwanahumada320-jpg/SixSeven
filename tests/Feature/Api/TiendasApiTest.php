<?php

namespace Tests\Feature;

use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_publica_devuelve_solo_tiendas_con_coordenadas(): void
    {
        Cliente::create([
            'nombre' => 'Tienda Mapa',
            'nit_o_cedula' => '900000001',
            'telefono' => '3000000000',
            'departamento' => 'Cundinamarca',
            'ciudad' => 'Soacha',
            'direccion' => 'Calle 1',
            'latitud' => 4.57937,
            'longitud' => -74.21682,
        ]);

        Cliente::create([
            'nombre' => 'Sin coordenadas',
            'nit_o_cedula' => '900000002',
            'telefono' => '3000000001',
            'departamento' => 'Bogotá D.C.',
            'ciudad' => 'Bogotá',
            'direccion' => 'Calle 2',
        ]);

        $this->getJson('/api/v1/tiendas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.nombre', 'Tienda Mapa')
            ->assertJsonPath('data.0.latitud', 4.57937);
    }

    public function test_pagina_publica_del_mapa_abre_correctamente(): void
    {
        $this->get('/tiendas')
            ->assertOk()
            ->assertSee('Tiendas físicas');
    }
}
