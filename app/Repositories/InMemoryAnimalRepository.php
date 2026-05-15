<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Models\Animal;

class InMemoryAnimalRepository implements IAnimalRepository
{
    private array $animales = [];

    public function findByArete(string $arete): ?Animal
    {
        foreach ($this->animales as $animal) {
            if ($animal->arete === $arete) {
                return $animal;
            }
        }

        return null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return array_values(array_filter(
            $this->animales,
            fn (Animal $animal) => (int) $animal->rancho_id === $ranchoId
        ));
    }

    public function save(Animal $animal): void
    {
        $this->animales[$animal->arete] = $animal;
    }

    public function delete(int $id): void
    {
        foreach ($this->animales as $indice => $animal) {
            if ((int) $animal->id === $id) {
                unset($this->animales[$indice]);
            }
        }
    }
}