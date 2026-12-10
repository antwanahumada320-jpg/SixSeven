<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use App\Services\GoogleMapsService;

class ClienteController extends Controller
{
    public function index()
    {
        return ClienteResource::collection(Cliente::orderBy('nombre')->paginate(10));
    }

    public function store(StoreClienteRequest $request, GoogleMapsService $maps)
    {
        $data = $request->validated();

        $coords = $maps->geocode(
            $data['direccion'],
            $data['ciudad'],
            $data['departamento']
        );

        if ($coords) {
            $data['latitud'] = $coords['latitud'];
            $data['longitud'] = $coords['longitud'];
        }

        $cliente = Cliente::create($data);

        return (new ClienteResource($cliente))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Cliente $cliente)
    {
        return new ClienteResource($cliente);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente, GoogleMapsService $maps)
    {
        $data = $request->validated();

        // Re-geocodificar si cambió la dirección
        if (
            isset($data['direccion']) || isset($data['ciudad']) || isset($data['departamento'])
        ) {
            $coords = $maps->geocode(
                $data['direccion'] ?? $cliente->direccion,
                $data['ciudad'] ?? $cliente->ciudad,
                $data['departamento'] ?? $cliente->departamento
            );
            if ($coords) {
                $data['latitud'] = $coords['latitud'];
                $data['longitud'] = $coords['longitud'];
            }
        }

        $cliente->update($data);

        return new ClienteResource($cliente->refresh());
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->pedidos()->exists()) {
            return response()->json([
                'mensaje' => 'No se puede eliminar un cliente que tiene pedidos asociados.',
            ], 409);
        }

        $cliente->delete();

        return response()->noContent();
    }
}
