<?php

namespace App\Services;

use App\Contracts\IRazaFactory;

class AnimalService
{
    public function __construct(
        private IRazaFactory $razaFactory
    ) {
    }

    public function registrarAnimal(string $arete, string $nombreRaza): array
    {
        $raza = $this->razaFactory->create($nombreRaza);

        return [
            'arete' => $arete,
            'raza' => $raza->getNombre(),
            'factor_peso' => $raza->getFactorPeso(),
            'descripcion' => $raza->descripcion(),
        ];
    }
}