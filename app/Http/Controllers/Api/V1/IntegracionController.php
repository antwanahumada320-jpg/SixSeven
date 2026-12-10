<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Services\IndicadoresService;

class IntegracionController extends Controller
{
    public function departamentos(IndicadoresService $indicadores)
    {
        $datos = $indicadores->departamentos();

        return $datos === null
            ? response()->json(['mensaje' => 'El servicio de departamentos no está disponible.'], 503)
            : response()->json(['data' => $datos]);
    }

    public function ciudades(int $departamento, IndicadoresService $indicadores)
    {
        $datos = $indicadores->ciudades($departamento);

        return $datos === null
            ? response()->json(['mensaje' => 'No fue posible consultar las ciudades.'], 503)
            : response()->json(['data' => $datos]);
    }

    public function trm(IndicadoresService $indicadores)
    {
        $dato = $indicadores->trm();

        return $dato === null
            ? response()->json(['mensaje' => 'No fue posible consultar la TRM.'], 503)
            : response()->json(['data' => $dato]);
    }

    public function tiendas()
    {
        $tiendas = Cliente::query()
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->orderBy('nombre')
            ->get()
            ->map(fn (Cliente $tienda) => [
                'id' => $tienda->id,
                'nombre' => $tienda->nombre,
                'telefono' => $tienda->telefono,
                'departamento' => $tienda->departamento,
                'ciudad' => $tienda->ciudad,
                'direccion' => $tienda->direccion,
                'latitud' => (float) $tienda->latitud,
                'longitud' => (float) $tienda->longitud,
            ])
            ->values();

        return response()->json([
            'data' => $tiendas,
            'total' => $tiendas->count(),
        ]);
    }
}
