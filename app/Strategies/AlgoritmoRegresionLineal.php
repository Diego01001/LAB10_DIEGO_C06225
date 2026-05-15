<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $perimetroToracico = (float) ($datosEntrada['perimetro_toracico_cm'] ?? 160);
        $largo = (float) ($datosEntrada['largo_cm'] ?? 180);

        $pesoEstimado = (2.3 * $perimetroToracico) + (1.1 * $largo) - 250;

        return new ResultadoEstimacion(
            pesoKg: round(max($pesoEstimado, 0), 2),
            confianzaPorcentaje: 84.0,
            metodoUsado: 'Regresión lineal'
        );
    }
}
