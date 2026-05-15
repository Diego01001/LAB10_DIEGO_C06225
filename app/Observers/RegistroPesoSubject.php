<?php

namespace App\Observers;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;

class RegistroPesoSubject
{
    private array $observadores = [];

    public function suscribir(IRegistroPesoObserver $observador): void
    {
        $this->observadores[] = $observador;
    }

    public function desuscribir(IRegistroPesoObserver $observador): void
    {
        $this->observadores = array_values(array_filter(
            $this->observadores,
            fn (IRegistroPesoObserver $item) => $item !== $observador
        ));
    }

    public function guardar(RegistroPeso $registro): void
    {
        $this->notificar($registro);
    }

    private function notificar(RegistroPeso $registro): void
    {
        foreach ($this->observadores as $observador) {
            $observador->onPesoRegistrado($registro);
        }
    }
}