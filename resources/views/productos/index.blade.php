@extends('layouts.app')
@section('title', 'Productos')
@section('heading', 'Productos')
@section('content')

@if(!empty($trmError) || empty($trm))
<div class="alert alert-warning" style="background:#fff3cd;border:1px solid #ffc107;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
    <strong>⚠ TRM no disponible.</strong>
    No se pudo consultar la tasa de cambio (datos.gov.co). Los precios en USD no se muestran. Revisa la conexión o la URL en <code>.env</code>.
</div>
@else
<div class="alert alert-info" style="background:#e7f3ff;border:1px solid #0d6efd;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:0.9rem;">
    TRM actual: <strong>${{ number_format($trm['valor'], 2, ',', '.') }} COP</strong>
    @if(!empty($trm['fecha'])) · vigencia {{ $trm['fecha'] }} @endif
    (caché 10 min)
</div>
@endif

<div class="toolbar">
    <form method="GET" class="search-form">
        <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o SKU">
        <button class="btn secondary">Buscar</button>
    </form>
    <a href="{{ route('productos.create') }}" class="btn primary">＋ Nuevo producto</a>
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Precio COP / USD</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td>
                        <b>{{ $producto->nombre }}</b>
                        <small class="subline">{{ Str::limit($producto->descripcion, 54) }}</small>
                    </td>
                    <td class="mono">{{ $producto->sku }}</td>
                    <td class="money">
                        ${{ number_format($producto->precio_cop, 0, ',', '.') }} COP
                        <small class="subline">
                            @if($trm && ($trm['valor'] ?? 0) > 0)
                                USD ${{ number_format($producto->precio_cop / $trm['valor'], 2, '.', ',') }}
                            @else
                                USD no disponible
                            @endif
                        </small>
                    </td>
                    <td>
                        <span class="stock {{ $producto->stock < 10 ? 'low' : '' }}">{{ $producto->stock }} uds.</span>
                    </td>
                    <td>
                        <span class="status {{ $producto->activo ? 'confirmado' : 'cancelado' }}">
                            {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('productos.edit', $producto) }}" class="icon-link">Editar</a>
                            <form method="POST" action="{{ route('productos.destroy', $producto) }}" onsubmit="return confirm('¿Eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button class="link-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><div class="empty-state">No hay productos para mostrar.</div></td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $productos->links() }}</div>
</section>
@endsection
