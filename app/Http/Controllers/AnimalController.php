<?php

namespace App\Http\Controllers;

use App\Contracts\IRazaFactory;
use App\Services\AnimalService;

class AnimalController extends Controller
{
    public function __construct(
        private AnimalService $animalService,
        private IRazaFactory $razaFactory
    ) {
    }

    public function registrar(): array
    {
        return $this->animalService->registrarAnimal('CR-001', 'Brahman');
    }

    public function crearRazaEjemplo(): array
    {
        $raza = $this->razaFactory->create('Nelore');

        return [
            'raza' => $raza->getNombre(),
            'descripcion' => $raza->descripcion(),
        ];
    }
}