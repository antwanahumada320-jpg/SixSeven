<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Services\IndicadoresService;
use Illuminate\Http\Request;

class ProductoWebController extends Controller
{
    public function index(Request $request, IndicadoresService $indicadores)
    {
        $query = Producto::query()->orderBy('nombre');

        if ($request->filled('buscar')) {
            $buscar = $request->string('buscar')->toString();
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('sku', 'like', "%{$buscar}%");
            });
        }

        $trm = $indicadores->trm();

        return view('productos.index', [
            'productos' => $query->paginate(12)->withQueryString(),
            'trm' => $trm,
            'trmError' => $trm === null,
        ]);
    }

    public function create()
    {
        return view('productos.form', ['producto' => new Producto()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'sku' => 'required|string|max:40|unique:productos,sku',
            'descripcion' => 'nullable|string|max:2000',
            'precio_cop' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ]);
        $data['activo'] = $request->boolean('activo', true);

        Producto::create($data);

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.form', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'sku' => 'required|string|max:40|unique:productos,sku,' . $producto->id,
            'descripcion' => 'nullable|string|max:2000',
            'precio_cop' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ]);
        $data['activo'] = $request->boolean('activo');

        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detallesPedido()->exists()) {
            return back()->with('error', 'No se puede eliminar: el producto aparece en pedidos. Desactívalo en su lugar.');
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }
}
