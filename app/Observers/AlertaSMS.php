<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

class AlertaSMS implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // Cuarto observador agregado sin modificar RegistroPesoSubject
        // ni los observadores existentes.
        logger()->info("SMS enviado por nuevo peso del animal {$registro->areteAnimal}.");
    }
}
