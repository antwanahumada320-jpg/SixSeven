<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Services\GoogleMapsService;
use App\Services\IndicadoresService;
use Illuminate\Http\Request;

class ClienteWebController extends Controller
{
    public function index()
    {
        return view('clientes.index', [
            'clientes' => Cliente::orderBy('nombre')->paginate(12),
        ]);
    }

    public function create(IndicadoresService $indicadores)
    {
        return view('clientes.form', [
            'departamentos' => $indicadores->departamentos() ?? [],
            'cliente' => new Cliente(),
        ]);
    }

    public function store(Request $request, GoogleMapsService $maps)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'nit_o_cedula' => 'required|string|max:30|unique:clientes,nit_o_cedula',
            'telefono' => 'required|string|max:30',
            'departamento' => 'required|string|max:100',
            'ciudad' => 'required|string|max:100',
            'direccion' => 'required|string|max:180',
        ]);

        $coords = $maps->geocode($data['direccion'], $data['ciudad'], $data['departamento']);
        if ($coords) {
            $data['latitud'] = $coords['latitud'];
            $data['longitud'] = $coords['longitud'];
        }

        $cliente = Cliente::create($data);

        $mensaje = 'Cliente registrado correctamente.';
        if (! $coords) {
            $mensaje .= ' (No se pudieron obtener coordenadas de Google Maps; puedes agregar la API key en .env)';
        }

        return redirect()->route('clientes.show', $cliente)->with('success', $mensaje);
    }

    public function show(Cliente $cliente, GoogleMapsService $maps)
    {
        return view('clientes.show', [
            'cliente' => $cliente,
            'mapaUrl' => $maps->mapaUrl(
                $cliente->latitud !== null ? (float) $cliente->latitud : null,
                $cliente->longitud !== null ? (float) $cliente->longitud : null,
                $cliente->nombre
            ),
            'embedUrl' => $maps->embedUrl(
                $cliente->latitud !== null ? (float) $cliente->latitud : null,
                $cliente->longitud !== null ? (float) $cliente->longitud : null
            ),
        ]);
    }
}
