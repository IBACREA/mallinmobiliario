@echo off
REM Ejecutar pruebas sin Composer (standalone)
REM ===========================================

echo.
echo ========================================
echo   ESTATIK - PRUEBAS BASICAS
echo   (Version sin PHPUnit/Composer)
echo ========================================
echo.

REM Cambiar al directorio del plugin
cd /d "%~dp0"

REM Verificar si PHP está disponible
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP no encontrado en el PATH.
    echo Por favor instala PHP desde: https://windows.php.net/download/
    echo.
    pause
    exit /b 1
)

echo [INFO] Ejecutando pruebas basicas...
echo.

REM Ejecutar el script de pruebas standalone
php tests\run-standalone-tests.php

echo.
echo ========================================
echo   PRUEBAS COMPLETADAS
echo ========================================
echo.
pause
