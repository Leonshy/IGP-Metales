# IGP Metales

Sitio web corporativo de **Industrias Globales Paraguayas — IGP Metales**, desarrollado con Laravel. Incluye panel de administración, catálogo de productos y servicios, galería, RSE y formulario de contacto.

## Requisitos

- PHP >= 8.2
- MySQL >= 5.7
- Composer
- Node.js y npm

## Instalación local

```bash
# Clonar el repositorio
git clone git@github.com:Leonshy/IGP-Metales.git
cd IGP-Metales

# Instalar dependencias PHP
composer install

# Instalar dependencias JS
npm install && npm run build

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar la base de datos en .env y luego migrar
php artisan migrate --seed

# Enlace de almacenamiento público
php artisan storage:link
```

## Deploy en producción

```bash
git pull origin main
php artisan config:cache
php artisan view:cache
```

## Variables de entorno importantes

| Variable | Valor recomendado en producción |
|----------|--------------------------------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_LIFETIME` | `60` |

## Panel de administración

Acceso en `/admin`. Requiere usuario con rol `admin` o `editor`.

## Tecnologías

- [Laravel 11](https://laravel.com)
- MySQL
- Bootstrap 5
- TinyMCE
- Vite
