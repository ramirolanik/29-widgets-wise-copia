#!/bin/bash
set -e

cd /var/www

# Composer
if [ ! -f vendor/autoload.php ]; then
    echo "→ Instalando dependencias de Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Node
if [ ! -d node_modules ]; then
    echo "→ Instalando dependencias de Node..."
    npm install
fi

# Generar .env si no existe
if [ ! -f .env ]; then
    echo "→ Copiando archivo .env..."
    cp .env.example .env
fi

# Generar clave si falta o está vacía
if ! grep -q "^APP_KEY=.*" .env || grep -q "^APP_KEY=$" .env; then
    echo "→ Generando clave de aplicación..."
    php artisan key:generate
fi

# Iniciar Vite en segundo plano
echo "→ Iniciando Vite (npm run dev)..."
npm run dev &

# Ejecutar el CMD final (php artisan octane:start...)
echo "→ Iniciando Laravel Octane..."
exec "$@"
