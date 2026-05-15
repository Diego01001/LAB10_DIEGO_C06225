<?php

namespace App\Contracts;

use App\Domain\ResultadoEstimacion;

interface IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;
}
