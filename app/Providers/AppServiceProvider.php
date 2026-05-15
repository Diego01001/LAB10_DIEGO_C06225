<?php

namespace App\Providers;

use App\Contracts\IAlgoritmoEstimacion;
use App\Contracts\IAnimalRepository;
use App\Contracts\IRazaFactory;
use App\Factories\RazaFactory;
use App\Repositories\EloquentAnimalRepository;
use App\Strategies\AlgoritmoYolov8;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Factory como singleton, según la instrucción del laboratorio.
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);

        // Repository principal usando Eloquent.
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);

        // Strategy por defecto para estimación de peso.
        $this->app->bind(IAlgoritmoEstimacion::class, AlgoritmoYolov8::class);
    }

    public function boot(): void
    {
        //
    }
}
