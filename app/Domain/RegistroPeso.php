<?php

namespace App\Domain;

use DateTimeImmutable;

class RegistroPeso
{
    public function __construct(
        public readonly string $areteAnimal,
        public readonly float $pesoKg,
        public readonly DateTimeImmutable $fechaRegistro,
        public readonly string $metodoEstimacion
    ) {
    }
}