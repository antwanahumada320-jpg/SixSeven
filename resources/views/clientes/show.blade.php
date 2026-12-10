@extends('layouts.app')
@section('title', $cliente->nombre)
@section('heading', 'Detalle del cliente')
@section('content')

@if(session('success'))
<div class="alert alert-success" style="background:#d1e7dd;border:1px solid #198754;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
    {{ session('success') }}
</div>
@endif

<section class="panel" style="max-width:900px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <div>
            <h2 style="margin-top:0;">{{ $cliente->nombre }}</h2>
            <p><strong>NIT / Cédula:</strong> {{ $cliente->nit_o_cedula }}</p>
            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
            <p><strong>Departamento:</strong> {{ $cliente->departamento }}</p>
            <p><strong>Ciudad:</strong> {{ $cliente->ciudad }}</p>
            <p><strong>Dirección:</strong> {{ $cliente->direccion }}</p>

            @if($cliente->tieneCoordenadas())
                <p><strong>Coordenadas:</strong>
                    <span class="mono">{{ $cliente->latitud }}, {{ $cliente->longitud }}</span>
                </p>
                @if($mapaUrl)
                    <p><a href="{{ $mapaUrl }}" target="_blank" rel="noopener" class="btn primary">Abrir en Google Maps</a></p>
                @endif
            @else
                <div class="alert alert-warning" style="background:#fff3cd;border:1px solid #ffc107;padding:10px 14px;border-radius:8px;">
                    No hay coordenadas disponibles. Configura <code>GOOGLE_MAPS_API_KEY</code> en <code>.env</code> y vuelve a registrar el cliente, o edítalo.
                </div>
            @endif

            <p style="margin-top:20px;">
                <a href="{{ route('clientes.index') }}" class="btn secondary">← Volver al listado</a>
            </p>
        </div>

        <div>
            @if($embedUrl)
                <iframe
                    width="100%"
                    height="320"
                    style="border:0;border-radius:12px;"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="{{ $embedUrl }}">
                </iframe>
            @elseif($mapaUrl)
                <div style="background:#f0f0f0;border-radius:12px;height:320px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;">
                    <p>Mapa embebido no disponible (falta API key).</p>
                    <a href="{{ $mapaUrl }}" target="_blank" rel="noopener" class="btn primary">Ver ubicación en Google Maps</a>
                </div>
            @else
                <div style="background:#f0f0f0;border-radius:12px;height:320px;display:flex;align-items:center;justify-content:center;">
                    <p style="color:#666;">Sin ubicación geográfica</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
