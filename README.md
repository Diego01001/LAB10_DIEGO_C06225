# LAB10_DIEGO_C06225 - Catálogo de Patrones en BovWeight CR

Proyecto Laravel/PHP para el laboratorio de Catálogo de Patrones en BovWeight CR.

## Patrones implementados

- Factory Method: creación centralizada de razas con `RazaFactory`.
- Repository: acceso a animales mediante `IAnimalRepository`.
- Observer: notificación de eventos de `RegistroPeso` a observadores suscritos.
- Strategy: algoritmos intercambiables para estimación de peso.

## Archivos principales

- `Catalogo_Patrones_BovWeight_CR.md`
- `app/Contracts/`
- `app/Domain/`
- `app/Factories/`
- `app/Repositories/`
- `app/Observers/`
- `app/Strategies/`
- `app/Services/`
- `tests/Feature/RegistroPesoObserverTest.php`

## Ejecución

```powershell
composer install --prefer-source
copy .env.example .env
php artisan key:generate
php artisan serve
```

## Pruebas

```powershell
php artisan test --filter=RegistroPesoObserverTest
php artisan test
```
