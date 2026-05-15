<?php

namespace App\Domain;

class Angus extends Raza
{
    public function __construct()
    {
        parent::__construct('Angus', 1.03);
    }

    public function descripcion(): string
    {
        return 'Raza Angus agregada sin modificar los puntos de creación.';
    }
}