<?php

namespace App\Strategies;

use App\Contracts\IAlgoritmoEstimacion;
use App\Domain\ResultadoEstimacion;
use RuntimeException;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        if (($datosEntrada['servicio_disponible'] ?? true) === false) {
            throw new RuntimeException('El servicio YOLOv8 no está disponible.');
        }

        // Simulación de llamada HTTP al servicio de IA.
        $alto = (float) ($datosEntrada['alto_cm'] ?? 130);
        $largo = (float) ($datosEntrada['largo_cm'] ?? 180);

        $pesoEstimado = ($alto * $largo) / 95;

        return new ResultadoEstimacion(
            pesoKg: round($pesoEstimado, 2),
            confianzaPorcentaje: 92.5,
            metodoUsado: 'YOLOv8'
        );
    }
}
