<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

class ReporteService
{
    public function __construct(
        private IAnimalRepository $animalRepository
    ) {
    }

    public function generarReportePorRancho(int $ranchoId): array
    {
        $animales = $this->animalRepository->findAllByRancho($ranchoId);

        return [
            'rancho_id' => $ranchoId,
            'total_animales' => count($animales),
            'animales' => $animales,
        ];
    }
}