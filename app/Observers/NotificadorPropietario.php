<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

class NotificadorPropietario implements IRegistroPesoObserver
{
    public array $notificaciones = [];

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $this->notificaciones[] = "Propietario notificado para animal {$registro->animalId}.";
    }
}