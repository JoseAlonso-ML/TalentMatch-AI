#!/bin/bash
set -e

# Puerto configurable por la plataforma (Render/Railway/Fly/Cloud Run, etc.)
PORT="${PORT:-8080}"
echo ">> Apache escuchará en el puerto ${PORT}"

# Reconfigurar Apache para el puerto indicado
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# APP_KEY: se genera solo si la plataforma no la proporciona y no existe .env
if [ -z "${APP_KEY:-}" ] && [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
    php artisan key:generate --force
fi

echo ">> Generando caché de configuración y rutas..."
php artisan config:clear
php artisan config:cache
php artisan route:cache

echo ">> Ejecutando migraciones..."
php artisan migrate --force

# Seed automático SOLO si la tabla roles está vacía (primer despliegue)
if php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(\App\Models\Rol::query()->exists() ? 0 : 1);'; then
    echo ">> La tabla roles ya contiene datos; se omite el seed."
else
    echo ">> La tabla roles está vacía; ejecutando seed inicial..."
    php artisan db:seed --force
fi

# Enlace simbólico de storage público (CVs, archivos)
php artisan storage:link || true

echo ">> Iniciando servicio..."
exec "$@"
