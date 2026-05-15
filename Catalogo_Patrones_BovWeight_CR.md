# Catálogo de Patrones en BovWeight CR

Este documento resume el análisis previo y la implementación aplicada para el laboratorio de patrones de diseño en BovWeight CR.

La referencia general usada es Refactoring Guru, donde los patrones de diseño se describen como soluciones habituales a problemas comunes de diseño de software y como un lenguaje común para mejorar la comunicación del equipo.

---

## 1. Factory Method — RazaFactory

### Problema identificado

La creación de razas estaba pensada como código disperso en diferentes puntos del sistema, por ejemplo:

```php
new Brahman();
new Nelore();
```

Esto provoca que, si cambia el constructor de una raza o si se agrega una nueva como `Angus`, haya que buscar y modificar varios archivos.

### Solución aplicada

Se creó una factory para centralizar la creación de razas.

Archivos principales:

- `app/Contracts/IRazaFactory.php`
- `app/Factories/RazaFactory.php`
- `app/Domain/Raza.php`
- `app/Domain/Brahman.php`
- `app/Domain/Nelore.php`
- `app/Domain/Angus.php`

La clase `RazaFactory` usa un array asociativo para mapear el nombre de la raza con su clase concreta, evitando el uso de `switch`.

### Participantes del patrón

- **Creator:** `IRazaFactory`
- **ConcreteCreator:** `RazaFactory`
- **Product:** `Raza`
- **ConcreteProduct:** `Brahman`, `Nelore`, `Angus`

### Refactorización realizada

Se dejaron puntos cliente usando la factory por inyección de dependencias:

- `app/Services/AnimalService.php`
- `app/Http/Controllers/AnimalController.php`

---

## 2. Repository — AnimalRepository

### Problema identificado

Las consultas con ORM no deberían estar mezcladas con la lógica de negocio. Si servicios como reportes o estimación usan directamente consultas tipo `Animal::where()`, quedan acoplados a Eloquent.

### Solución aplicada

Se creó una interfaz de repositorio con métodos expresados en lenguaje del dominio.

Archivos principales:

- `app/Contracts/IAnimalRepository.php`
- `app/Repositories/EloquentAnimalRepository.php`
- `app/Repositories/InMemoryAnimalRepository.php`
- `app/Services/ReporteService.php`

### Participantes del patrón

- **Repository Interface:** `IAnimalRepository`
- **Concrete Repository:** `EloquentAnimalRepository`
- **In-Memory Repository:** `InMemoryAnimalRepository`

### Refactorización realizada

`ReporteService` ya no llama directamente al modelo Eloquent. Ahora recibe `IAnimalRepository` por constructor y solicita los animales por rancho mediante `findAllByRancho()`.

---

## 3. Observer — Eventos de RegistroPeso

### Problema identificado

Cuando se registra un peso, pueden existir varios efectos secundarios: notificar al propietario, recalcular ICC, enviar webhook a SENASA o enviar SMS. Si el controlador llama directamente a todos esos procesos, queda acoplado a cada receptor.

### Solución aplicada

Se creó un subject que mantiene una lista de observadores. Al guardar un registro de peso, el subject notifica a todos los observadores suscritos.

Archivos principales:

- `app/Contracts/IRegistroPesoObserver.php`
- `app/Observers/RegistroPesoSubject.php`
- `app/Observers/NotificadorPropietario.php`
- `app/Observers/RecalculadorICC.php`
- `app/Observers/WebhookSenasa.php`
- `app/Observers/AlertaSMS.php`

### Participantes del patrón

- **Subject:** `RegistroPesoSubject`
- **Observer:** `IRegistroPesoObserver`
- **ConcreteObservers:** `NotificadorPropietario`, `RecalculadorICC`, `WebhookSenasa`, `AlertaSMS`

### Demostración de extensibilidad

Se agregó `AlertaSMS` como cuarto observador sin modificar `RegistroPesoSubject` ni los observadores existentes.

### Prueba agregada

Se agregó la prueba:

- `tests/Feature/RegistroPesoObserverTest.php`

La prueba verifica que todos los observadores suscritos reciben la notificación cuando se guarda un registro de peso.

---

## 4. Strategy — Algoritmos de Estimación de Peso

### Problema identificado

La estimación de peso puede tener varios algoritmos: YOLOv8, regresión lineal y tabla de referencia. Si se usan bloques `if-else` dentro de `EstimadorPesoService`, cada nuevo algoritmo obliga a modificar la clase principal.

### Solución aplicada

Cada algoritmo se encapsuló en una clase independiente que implementa una interfaz común.

Archivos principales:

- `app/Contracts/IAlgoritmoEstimacion.php`
- `app/Domain/ResultadoEstimacion.php`
- `app/Strategies/AlgoritmoYolov8.php`
- `app/Strategies/AlgoritmoRegresionLineal.php`
- `app/Strategies/AlgoritmoTablaReferencia.php`
- `app/Services/EstimadorPesoService.php`
- `app/Services/EstimadorPesoFallbackService.php`

### Participantes del patrón

- **Strategy:** `IAlgoritmoEstimacion`
- **ConcreteStrategies:** `AlgoritmoYolov8`, `AlgoritmoRegresionLineal`, `AlgoritmoTablaReferencia`
- **Context:** `EstimadorPesoService`
- **Value Object:** `ResultadoEstimacion`

### Demostración de cambio en tiempo de ejecución

`EstimadorPesoFallbackService` intenta estimar con la estrategia principal. Si el servicio YOLOv8 no está disponible, cambia la estrategia a `AlgoritmoTablaReferencia` y vuelve a ejecutar la estimación.

---

## Registro en el Service Container

En `app/Providers/AppServiceProvider.php` se registraron las dependencias principales:

```php
$this->app->singleton(IRazaFactory::class, RazaFactory::class);
$this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
$this->app->bind(IAlgoritmoEstimacion::class, AlgoritmoYolov8::class);
```

---

## Resumen de cumplimiento

| Patrón | Implementado | Evidencia |
|---|---:|---|
| Factory | Sí | `RazaFactory`, `IRazaFactory`, razas concretas |
| Repository | Sí | `IAnimalRepository`, repositorio Eloquent e InMemory |
| Observer | Sí | Subject, observadores concretos y prueba |
| Strategy | Sí | Interfaz, estrategias concretas, contexto y fallback |
