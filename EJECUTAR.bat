@echo off
title TalentMatch AI (Laravel)
color 0A
cd /d "%~dp0"

set "PHP="
where php >nul 2>nul
if not errorlevel 1 set "PHP=php"
if not defined PHP if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if not defined PHP (
    echo [ERROR] No se encontro PHP. Instale PHP o verifique XAMPP en C:\xampp
    pause
    exit /b 1
)

set "MYSQL="
where mysql >nul 2>nul
if not errorlevel 1 set "MYSQL=mysql"
if not defined MYSQL if exist "C:\xampp\mysql\bin\mysql.exe" set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
if not defined MYSQL (
    echo [ERROR] No se encontro MySQL. Encienda MySQL en XAMPP o agregue mysql al PATH.
    pause
    exit /b 1
)
if not exist vendor\autoload.php (
    echo [ERROR] Falta la carpeta vendor. Ejecute: composer install
    pause
    exit /b
)

echo [1] Creando la base de datos talentmatch_db...
"%MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS talentmatch_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
if errorlevel 1 (
    echo [ERROR] No se pudo conectar a MySQL. Encienda MySQL en XAMPP.
    pause
    exit /b
)

if not exist storage\framework\views mkdir storage\framework\views
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\cache\data mkdir storage\framework\cache\data
if not exist storage\logs mkdir storage\logs

if not exist .env (
    copy .env.example .env >nul
    "%PHP%" artisan key:generate
)
"%PHP%" artisan optimize:clear >nul

echo [2] Creando tablas y datos de demostracion...
"%PHP%" artisan migrate:fresh --seed --force

echo.
echo ==========================================================
echo   http://127.0.0.1:8000
echo   admin@talentmatch.test / Demo2026!
echo   reclutador@techsolutions.test / Demo2026!
echo   postulante1@demo.test / Demo2026!
echo   Para la IA: poner GEMINI_API_KEY en el archivo .env
echo ==========================================================
start http://127.0.0.1:8000
"%PHP%" artisan serve
pause
