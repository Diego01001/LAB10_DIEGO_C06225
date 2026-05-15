<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $edadMeses = (int) ($datosEntrada['edad_meses'] ?? 24);
        $factorRaza = (float) ($datosEntrada['factor_raza'] ?? 1.0);

        $pesoEstimado = (180 + ($edadMeses * 8.5)) * $factorRaza;

        return new ResultadoEstimacion(
            pesoKg: round($pesoEstimado, 2),
            confianzaPorcentaje: 76.0,
            metodoUsado: 'Tabla de referencia'
        );
    }
}
