<?php

namespace App\Contracts;

use App\Domain\Raza;

interface IRazaFactory
{
    public function create(string $nombreRaza): Raza;
}
