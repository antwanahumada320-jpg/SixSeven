<?php

namespace App\Services;

/**
 * Compatibilidad: delega en IndicadoresService.
 * Preferir inyectar IndicadoresService en código nuevo.
 */
class TrmService
{
    public function __construct(private IndicadoresService $indicadores) {}

    public function actual(): ?array
    {
        return $this->indicadores->trm();
    }
}
