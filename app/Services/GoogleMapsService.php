<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;

class GoogleMapsService
{
    /**
     * Geocodifica una dirección completa y devuelve [latitud, longitud] o null.
     * Usa caché de 10 minutos y nunca rompe la aplicación si la API falla o no hay key.
     */
    public function geocode(string $direccion, string $ciudad = '', string $departamento = ''): ?array
    {
        $apiKey = config('services.google_maps.key');

        if (empty($apiKey)) {
            return null;
        }

        $query = trim(implode(', ', array_filter([$direccion, $ciudad, $departamento, 'Colombia'])));
        $cacheKey = 'sixseven.geocode.' . md5($query);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($query, $apiKey) {
            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->get(config('services.google_maps.geocoding_url'), [
                        'address' => $query,
                        'key' => $apiKey,
                        'region' => 'co',
                        'language' => 'es',
                    ]);

                if ($response->failed()) {
                    Log::warning('Google Maps Geocoding falló', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    return null;
                }

                $data = $response->json();

                if (($data['status'] ?? '') !== 'OK' || empty($data['results'][0]['geometry']['location'])) {
                    return null;
                }

                $location = $data['results'][0]['geometry']['location'];

                return [
                    'latitud' => (float) $location['lat'],
                    'longitud' => (float) $location['lng'],
                    'formatted_address' => $data['results'][0]['formatted_address'] ?? $query,
                ];
            } catch (ConnectionException $e) {
                Log::warning('Google Maps Geocoding sin conexión: ' . $e->getMessage());
                return null;
            } catch (\Throwable $e) {
                Log::error('Google Maps Geocoding error: ' . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * Genera URL de enlace a Google Maps para una ubicación.
     */
    public function mapaUrl(?float $lat, ?float $lng, string $label = ''): ?string
    {
        if ($lat === null || $lng === null) {
            return null;
        }

        return "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}";
    }

    /**
     * URL de embed (iframe) para vista de detalle (requiere API key).
     */
    public function embedUrl(?float $lat, ?float $lng, int $zoom = 15): ?string
    {
        if ($lat === null || $lng === null) {
            return null;
        }

        $apiKey = config('services.google_maps.key');
        if (empty($apiKey)) {
            return null;
        }

        return "https://www.google.com/maps/embed/v1/place?key={$apiKey}&q={$lat},{$lng}&zoom={$zoom}";
    }
}
