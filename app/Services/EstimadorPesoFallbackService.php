<?php

namespace App\Services;

use App\Domain\ResultadoEstimacion;
use App\Strategies\AlgoritmoTablaReferencia;
use RuntimeException;

class EstimadorPesoFallbackService
{
    public function __construct(
        private readonly EstimadorPesoService $estimadorPesoService,
        private readonly AlgoritmoTablaReferencia $algoritmoTablaReferencia
    ) {
    }

    public function estimarConFallback(array $datosEntrada): ResultadoEstimacion
    {
        try {
            return $this->estimadorPesoService->estimar($datosEntrada);
        } catch (RuntimeException) {
            // Demostración del cambio de estrategia en tiempo de ejecución:
            // si YOLOv8 no está disponible, se usa tabla de referencia.
            $this->estimadorPesoService->cambiarEstrategia($this->algoritmoTablaReferencia);

            return $this->estimadorPesoService->estimar($datosEntrada);
        }
    }
}
