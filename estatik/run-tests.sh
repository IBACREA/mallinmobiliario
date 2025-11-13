#!/bin/bash
# Script para ejecutar pruebas PHPUnit
# =====================================

echo ""
echo "========================================"
echo "  ESTATIK - PRUEBAS UNITARIAS"
echo "========================================"
echo ""

# Verificar si Composer está instalado
if ! command -v composer &> /dev/null; then
    echo "[ERROR] Composer no encontrado."
    echo "Por favor instala Composer desde: https://getcomposer.org/download/"
    echo ""
    exit 1
fi

# Verificar si las dependencias están instaladas
if [ ! -d "vendor" ]; then
    echo "[INFO] Instalando dependencias..."
    composer install
    if [ $? -ne 0 ]; then
        echo "[ERROR] No se pudieron instalar las dependencias."
        exit 1
    fi
    echo ""
fi

# Ejecutar pruebas
echo "[INFO] Ejecutando pruebas unitarias..."
echo ""

vendor/bin/phpunit --colors=always --testdox

# Verificar resultado
if [ $? -eq 0 ]; then
    echo ""
    echo "========================================"
    echo "  ✅ TODAS LAS PRUEBAS PASARON"
    echo "========================================"
else
    echo ""
    echo "========================================"
    echo "  ❌ ALGUNAS PRUEBAS FALLARON"
    echo "========================================"
fi

echo ""
