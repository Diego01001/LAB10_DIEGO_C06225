<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $algoritmoEstimacion
    ) {
    }

    public function cambiarEstrategia(IAlgoritmoEstimacion $algoritmoEstimacion): void
    {
        $this->algoritmoEstimacion = $algoritmoEstimacion;
    }

    public function estimar(array $datosEntrada): ResultadoEstimacion
    {
        // No hay if-else ni switch para seleccionar el algoritmo.
        // El contexto delega en la estrategia recibida.
        return $this->algoritmoEstimacion->ejecutar($datosEntrada);
    }
}
