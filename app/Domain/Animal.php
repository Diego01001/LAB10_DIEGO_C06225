<?php

namespace App\Domain;

class Animal
{
    public function __construct(
        public ?int $id,
        public string $arete,
        public int $ranchoId,
        public Raza $raza
    ) {
    }
}
