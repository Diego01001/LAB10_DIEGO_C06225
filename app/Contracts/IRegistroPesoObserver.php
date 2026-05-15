<?php

namespace App\Contracts;

use App\Domain\RegistroPeso;

interface IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void;
}