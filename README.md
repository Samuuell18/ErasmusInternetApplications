# SubTracker

Aplicación web para controlar suscripciones y gastos recurrentes (Netflix, Spotify, etc.), relacionándolas con cuentas bancarias y transacciones para ver el gasto mensual de un vistazo.

Proyecto de la asignatura *Internet Applications* durante mi Erasmus en la Politechnika Rzeszowska (Polonia), primavera de 2026.

## Funcionalidades

- Registro e inicio de sesión de usuarios.
- Gestión de suscripciones, cuentas bancarias y transacciones (crear, ver, editar y borrar).
- Rol de administrador con panel para gestionar usuarios y datos.

## Tecnologías

PHP 8.2+, Laravel 12 (MVC, Eloquent, Blade), MySQL y Vite.

## Ejecutar en local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate      # configura antes la conexión MySQL en .env
npm run build
php artisan serve
```

Documentación del proyecto (en inglés): [DOCUMENTATION.md](DOCUMENTATION.md).
