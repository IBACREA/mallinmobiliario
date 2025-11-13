@echo off
REM Script para ejecutar pruebas PHPUnit en Windows
REM ==============================================

echo.
echo ========================================
echo   ESTATIK - PRUEBAS UNITARIAS
echo ========================================
echo.

REM Verificar si Composer está instalado
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer no encontrado.
    echo Por favor instala Composer desde: https://getcomposer.org/download/
    echo.
    pause
    exit /b 1
)

REM Verificar si las dependencias están instaladas
if not exist "vendor\" (
    echo [INFO] Instalando dependencias...
    composer install
    if %ERRORLEVEL% NEQ 0 (
        echo [ERROR] No se pudieron instalar las dependencias.
        pause
        exit /b 1
    )
    echo.
)

REM Ejecutar pruebas
echo [INFO] Ejecutando pruebas unitarias...
echo.

vendor\bin\phpunit --colors=always --testdox

echo.
echo ========================================
echo   PRUEBAS COMPLETADAS
echo ========================================
echo.

REM Verificar resultado
if %ERRORLEVEL% EQU 0 (
    echo [OK] Todas las pruebas pasaron exitosamente!
) else (
    echo [ERROR] Algunas pruebas fallaron. Revisa el output.
)

echo.
pause
