<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mapa de tiendas · Distribuidora SixSeven</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body class="store-map-page">
    <header class="store-map-header">
        <a class="brand dark-brand" href="{{ url('/') }}"><span class="brand-mark">S</span><span>Distribuidora <b>SixSeven</b></span></a>
        @auth
            <a class="btn secondary" href="{{ route('dashboard') }}">Volver al panel</a>
        @else
            <a class="btn primary" href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </header>
    <main class="store-map-layout">
        <aside class="store-list-panel panel">
            <span class="eyebrow">PUNTOS DE VENTA</span>
            <h1>Tiendas físicas</h1>
            <p class="muted">Consulta dónde adquirir nuestros productos cerca de ti.</p>
            <div id="tiendas-lista" class="tiendas-lista">
                <div class="empty-state">Cargando tiendas...</div>
            </div>
        </aside>
        <section class="store-map-container" aria-label="Mapa de tiendas físicas">
            <div id="store-map"></div>
        </section>
    </main>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const mapa = L.map('store-map').setView([4.60971, -74.08175], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapa);

            const lista = document.getElementById('tiendas-lista');

            try {
                const respuesta = await fetch('/api/v1/tiendas');
                const payload = await respuesta.json();
                if (!respuesta.ok) throw new Error(payload.mensaje || 'No fue posible cargar las tiendas');

                const tiendas = payload.data || [];
                lista.innerHTML = '';

                if (!tiendas.length) {
                    lista.innerHTML = '<div class="empty-state">Aún no hay tiendas con ubicación registrada.</div>';
                    return;
                }

                const marcadores = [];
                tiendas.forEach((tienda) => {
                    const marcador = L.marker([tienda.latitud, tienda.longitud]).addTo(mapa);
                    const popup = `<b>${tienda.nombre}</b><br>${tienda.direccion}<br>${tienda.ciudad}, ${tienda.departamento}<br><a href="tel:${tienda.telefono}">${tienda.telefono}</a>`;
                    marcador.bindPopup(popup);
                    marcadores.push(marcador);

                    const item = document.createElement('article');
                    item.className = 'tienda-item';
                    item.innerHTML = `<button type="button"><b>${tienda.nombre}</b><span>${tienda.direccion}</span><small>${tienda.ciudad}, ${tienda.departamento}</small></button>`;
                    item.querySelector('button').addEventListener('click', () => {
                        mapa.setView([tienda.latitud, tienda.longitud], 16);
                        marcador.openPopup();
                    });
                    lista.appendChild(item);
                });

                const grupo = L.featureGroup(marcadores);
                mapa.fitBounds(grupo.getBounds().pad(0.25));
            } catch (error) {
                lista.innerHTML = `<div class="integration-warning">${error.message}</div>`;
            }
        });
    </script>
</body>
</html>
