@extends('layouts.app')
@section('title', 'Crear pedido')
@section('heading', 'Crear pedido')
@section('content')
@if($clientes->isEmpty() || $productos->isEmpty())<div class="alert error">Para crear un pedido necesitas al menos un cliente y un producto activo con stock. Registra esos datos primero.</div>@endif
<div class="order-layout">
    <form method="POST" action="{{ route('pedidos.store') }}" id="order-form" class="panel order-form">
        @csrf
        <label class="order-client">Cliente
            <select name="cliente_id" required>
                <option value="">Selecciona un cliente</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                        {{ $cliente->nombre }} · {{ $cliente->ciudad }}
                    </option>
                @endforeach
            </select>
        </label>

        <div class="inner-heading">
            <div>
                <h3>Productos del pedido</h3>
                <p class="muted">Selecciona los productos y ajusta las cantidades.</p>
            </div>
            <span class="order-selection-count" id="order-selection-count">0 seleccionados</span>
        </div>

        <div class="order-products">
            @forelse($productos as $producto)
                <article class="order-product">
                    <label class="product-select">
                        <input type="checkbox" class="product-toggle" data-target="qty-{{ $producto->id }}"
                            @checked(old('items.' . $producto->id . '.cantidad') !== null)>
                        <span>
                            <b>{{ $producto->nombre }}</b>
                            <small>{{ $producto->sku }} · Stock disponible: {{ $producto->stock }}</small>
                        </span>
                    </label>
                    <strong class="product-price" data-price="{{ $producto->precio_cop }}">
                        ${{ number_format($producto->precio_cop, 0, ',', '.') }}
                    </strong>
                    <div class="quantity-control">
                        <label for="qty-{{ $producto->id }}">Cantidad</label>
                        <input class="quantity" id="qty-{{ $producto->id }}" type="number"
                            name="items[{{ $producto->id }}][cantidad]"
                            value="{{ old('items.' . $producto->id . '.cantidad', 1) }}" min="1"
                            max="{{ $producto->stock }}" data-price="{{ $producto->precio_cop }}"
                            @disabled(old('items.' . $producto->id . '.cantidad') === null)>
                        <input type="hidden" name="items[{{ $producto->id }}][producto_id]"
                            value="{{ $producto->id }}"
                            @disabled(old('items.' . $producto->id . '.cantidad') === null)>
                    </div>
                </article>
            @empty
                <div class="empty-state">No hay productos disponibles con stock.</div>
            @endforelse
        </div>

        <div class="form-actions">
            <a class="btn secondary" href="{{ route('pedidos.index') }}">Cancelar</a>
            <button class="btn primary" id="order-submit" type="submit"
                @disabled($clientes->isEmpty() || $productos->isEmpty())>
                Registrar pedido
            </button>
        </div>
    </form>

    <aside class="panel order-summary" aria-live="polite">
        <span class="eyebrow">RESUMEN</span>
        <h3>Total del pedido</h3>
        <strong class="order-total" id="order-total">$0</strong>
        <div class="order-summary-line">
            <span>Productos</span>
            <b id="order-products-count">0</b>
        </div>
        <div class="order-summary-line">
            <span>Unidades</span>
            <b id="order-units-count">0</b>
        </div>
        <p class="muted small-copy">El stock se actualiza automáticamente al confirmar el pedido.</p>
    </aside>
</div>
@endsection
