@echo off
echo 🚀 Iniciando aplicación Laravel de Productos...
echo.

REM Verificar si composer install fue ejecutado
if not exist "vendor" (
    echo 📦 Instalando dependencias de Composer...
    call composer install
    echo.
)

REM Verificar si existe .env
if not exist ".env" (
    echo ⚙️ Copiando archivo de configuración...
    copy .env.example .env
    php artisan key:generate
    echo.
)

REM Verificar si existe la base de datos
if not exist "database\database.sqlite" (
    echo 🗄️ Creando base de datos SQLite...
    type nul > database\database.sqlite
    echo.
)

REM Ejecutar migraciones
echo 📊 Ejecutando migraciones...
php artisan migrate --force
echo.

echo ✅ Aplicación lista!
echo.
echo Para iniciar el servidor ejecuta:
echo    php artisan serve
echo.
echo Luego abre en tu navegador:
echo    http://localhost:8000
echo.

pause
