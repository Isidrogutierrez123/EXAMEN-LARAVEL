#!/bin/bash

echo "🚀 Iniciando aplicación Laravel de Productos..."
echo ""

# Ir al directorio del proyecto
cd "$(dirname "$0")"

# Verificar si composer install fue ejecutado
if [ ! -d "vendor" ]; then
    echo "📦 Instalando dependencias de Composer..."
    composer install
    echo ""
fi

# Verificar si existe .env
if [ ! -f ".env" ]; then
    echo "⚙️ Copiando archivo de configuración..."
    cp .env.example .env
    php artisan key:generate
    echo ""
fi

# Verificar si existe la base de datos
if [ ! -f "database/database.sqlite" ]; then
    echo "🗄️ Creando base de datos SQLite..."
    touch database/database.sqlite
    echo ""
fi

# Ejecutar migraciones
echo "📊 Ejecutando migraciones..."
php artisan migrate --force
echo ""

echo "✅ Aplicación lista!"
echo ""
echo "Para iniciar el servidor ejecuta:"
echo "   php artisan serve"
echo ""
echo "Luego abre en tu navegador:"
echo "   http://localhost:8000"
echo ""
