<?php

namespace App\Domain;

class Brahman extends Raza
{
    public function __construct()
    {
        parent::__construct('Brahman', 1.08);
    }

    public function descripcion(): string
    {
        return 'Raza Brahman registrada para BovWeight CR.';
    }
}