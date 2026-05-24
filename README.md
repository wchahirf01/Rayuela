# Rayuela

Proyecto intermodular de 2DAW. Una plataforma educativa sencilla con tres roles: alumno, profesor y administrador.

## Tecnologias

- Laravel 12 / PHP 8.2
- MySQL 8
- CSS
- Bootstrap Icons (CDN)
- JavaScript

## Instalacion

```bash
git clone <url-del-repo>
cd rayuela
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Configurar DB_DATABASE, DB_USERNAME y DB_PASSWORD en el archivo .env antes de migrar.

## Usuarios de prueba

| Rol | Email | Contrasena |
|-----|-------|------------|
| Administrador | admin@rayuela.es | admin |
| Profesor | rosa@rayuela.es | rosa |
| Alumno | wissam@rayuela.es | wissam |
