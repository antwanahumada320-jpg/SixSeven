<?php

namespace App\Http\Controllers;

use App\Services\IndicadoresService;

class IntegracionesWebController extends Controller
{
    public function __invoke(IndicadoresService $indicadores)
    {
        return view('integraciones.index', [
            'departamentos' => $indicadores->departamentos(),
            'trm' => $indicadores->trm(),
        ]);
    }
}
