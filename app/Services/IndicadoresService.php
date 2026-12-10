<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

/**
 * Servicio unificado para indicadores externos:
 * - Departamentos y ciudades de Colombia (API Colombia)
 * - TRM (datos.gov.co) para conversión COP → USD
 */
class IndicadoresService
{
    public function departamentos(): ?array
    {
        return Cache::remember('sixseven.colombia.departamentos', now()->addMinutes(10), function () {
            try {
                $url = rtrim(config('services.colombia.url'), '/') . '/Department';
                $response = Http::acceptJson()->timeout(10)->get($url);
                return $response->successful() && is_array($response->json()) ? $response->json() : null;
            } catch (ConnectionException) {
                return null;
            }
        });
    }

    public function ciudades(int $departamentoId): ?array
    {
        return Cache::remember("sixseven.colombia.ciudades.{$departamentoId}", now()->addMinutes(10), function () use ($departamentoId) {
            try {
                $url = rtrim(config('services.colombia.url'), '/') . "/Department/{$departamentoId}/cities";
                $response = Http::acceptJson()->timeout(10)->get($url);
                return $response->successful() && is_array($response->json()) ? $response->json() : null;
            } catch (ConnectionException) {
                return null;
            }
        });
    }

    /**
     * Devuelve la TRM más reciente: ['valor' => float, 'fecha' => string] o null.
     */
    public function trm(): ?array
    {
        return Cache::remember('sixseven.trm.actual', now()->addMinutes(10), function () {
            try {
                $response = Http::acceptJson()->timeout(10)->get(config('services.trm.url'), [
                    '$limit' => 1,
                    '$order' => 'vigenciadesde DESC',
                ]);

                if ($response->failed() || ! is_array($response->json()) || empty($response->json()[0])) {
                    return null;
                }

                $row = $response->json()[0];
                $valor = (float) str_replace(',', '.', $row['valor'] ?? 0);

                if ($valor <= 0) {
                    return null;
                }

                return [
                    'valor' => $valor,
                    'fecha' => $row['vigenciadesde'] ?? ($row['vigenciahasta'] ?? null),
                    'unidad' => $row['unidad'] ?? 'COP',
                ];
            } catch (ConnectionException) {
                return null;
            }
        });
    }

    /** Convierte un monto COP a USD usando la TRM actual. */
    public function copAUsd(float $precioCop): ?float
    {
        $trm = $this->trm();
        if (! $trm || $trm['valor'] <= 0) {
            return null;
        }

        return round($precioCop / $trm['valor'], 2);
    }
}
