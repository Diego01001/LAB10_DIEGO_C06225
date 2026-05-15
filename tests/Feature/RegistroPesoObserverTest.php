<?php

namespace Tests\Feature;

use App\Contracts\IRegistroPesoObserver;
use App\Domain\RegistroPeso;
use App\Observers\RegistroPesoSubject;
use DateTimeImmutable;
use Tests\TestCase;

class RegistroPesoObserverTest extends TestCase
{
    public function test_todos_los_observadores_suscritos_reciben_la_notificacion(): void
    {
        $subject = new RegistroPesoSubject();

        $primerObservador = new SpyRegistroPesoObserver();
        $segundoObservador = new SpyRegistroPesoObserver();
        $tercerObservador = new SpyRegistroPesoObserver();

        $subject->suscribir($primerObservador);
        $subject->suscribir($segundoObservador);
        $subject->suscribir($tercerObservador);

        $registro = new RegistroPeso(
            areteAnimal: 'CR-001',
            pesoKg: 425.5,
            fechaRegistro: new DateTimeImmutable('2026-01-01'),
            metodoEstimacion: 'YOLOv8'
        );

        $subject->guardar($registro);

        $this->assertTrue($primerObservador->fueNotificado);
        $this->assertTrue($segundoObservador->fueNotificado);
        $this->assertTrue($tercerObservador->fueNotificado);
    }
}

class SpyRegistroPesoObserver implements IRegistroPesoObserver
{
    public bool $fueNotificado = false;

    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $this->fueNotificado = true;
    }
}