<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

class RecalculadorICC implements IRegistroPesoObserver
{
    public bool $iccRecalculado = false;

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $this->iccRecalculado = true;
    }
}