<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

class WebhookSenasa implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // Simula el envío de datos a SENASA.
        logger()->info("Webhook SENASA enviado para el animal {$registro->areteAnimal}.");
    }
}
