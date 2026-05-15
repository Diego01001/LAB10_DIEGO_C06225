<?php

namespace App\Domain;

class Nelore extends Raza
{
    public function __construct()
    {
        parent::__construct('Nelore', 1.05);
    }

    public function descripcion(): string
    {
        return 'Raza Nelore registrada para BovWeight CR.';
    }
}