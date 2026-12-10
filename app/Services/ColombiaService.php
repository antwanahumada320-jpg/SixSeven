<?php

namespace App\Services;

/**
 * Compatibilidad: delega en IndicadoresService.
 */
class ColombiaService
{
    public function __construct(private IndicadoresService $indicadores) {}

    public function departamentos(): ?array
    {
        return $this->indicadores->departamentos();
    }

    public function ciudades(int $departamentoId): ?array
    {
        return $this->indicadores->ciudades($departamentoId);
    }
}
