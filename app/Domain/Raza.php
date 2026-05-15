<?php

namespace App\Domain;

abstract class Raza
{
    public function __construct(
        protected string $nombre,
        protected float $factorPeso
    ) {
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getFactorPeso(): float
    {
        return $this->factorPeso;
    }

    abstract public function descripcion(): string;
}