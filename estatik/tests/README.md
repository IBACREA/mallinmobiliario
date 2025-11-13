# 🧪 Pruebas Unitarias - Estatik Plugin

## 📋 Instrucciones de Instalación y Ejecución

### 1️⃣ Instalar Dependencias

```bash
# Navega a la carpeta del plugin
cd c:\Users\Usuario\Documents\estatik

# Instala Composer (si no lo tienes)
# Descarga desde: https://getcomposer.org/download/

# Instala PHPUnit y dependencias
composer install
```

### 2️⃣ Ejecutar Todas las Pruebas

```bash
# Opción 1: Usando composer
composer test

# Opción 2: Usando PHPUnit directamente
vendor\bin\phpunit

# Opción 3: Con más detalles
vendor\bin\phpunit --verbose

# Opción 4: Con colores en Windows
vendor\bin\phpunit --colors=always
```

### 3️⃣ Ejecutar Pruebas Específicas

```bash
# Solo pruebas de helper functions
vendor\bin\phpunit tests/Test_Helper_Image_Functions.php

# Solo pruebas de loop functions
vendor\bin\phpunit tests/Test_Loop_Functions.php

# Ejecutar un test específico
vendor\bin\phpunit --filter test_get_property_thumbnail_url_with_wasi_url
```

### 4️⃣ Ver Cobertura de Código

```bash
# Generar reporte de cobertura en HTML
composer test-coverage

# Ver en navegador
start coverage-html/index.html
```

### 5️⃣ Modo Desarrollo (Watch)

```bash
# Instalar herramienta de watch (opcional)
composer require --dev phpunit/php-code-coverage

# Ejecutar tests cada vez que cambies código
# (requiere herramienta adicional como phpunit-watcher)
```

## 📊 Pruebas Incluidas

### ✅ Test_Helper_Image_Functions.php (14 tests)

1. `test_get_property_thumbnail_url_with_wasi_url` - URL de WASI
2. `test_get_property_thumbnail_url_with_attachment_id` - ID de attachment
3. `test_get_property_thumbnail_url_with_no_thumbnail` - Sin thumbnail
4. `test_get_property_gallery_images_with_urls` - Galería con URLs
5. `test_get_property_gallery_images_with_attachment_ids` - Galería con IDs
6. `test_get_property_gallery_images_with_mixed_types` - Galería mixta
7. `test_get_property_gallery_images_empty` - Galería vacía
8. `test_get_image_url_with_url` - Helper con URL
9. `test_get_image_url_with_attachment_id` - Helper con ID
10. `test_get_image_url_with_invalid_input` - Entrada inválida
11. `test_url_validation_formats` - Varios formatos de URL
12. `test_gallery_with_special_characters_in_urls` - Caracteres especiales
13. `test_backward_compatibility_numeric_strings` - Strings numéricos
14. `test_display_property_thumbnail` - Mostrar thumbnail

### ✅ Test_Loop_Functions.php (10 tests)

1. `test_get_featured_image_url_with_wasi_url` - Imagen destacada con URL WASI
2. `test_get_featured_image_url_with_attachment_id` - Imagen destacada con ID
3. `test_fallback_to_gallery_with_url` - Fallback a galería (URL)
4. `test_fallback_to_gallery_with_attachment_id` - Fallback a galería (ID)
5. `test_fallback_to_default_svg` - Fallback a SVG por defecto
6. `test_with_current_post_id` - Con post actual
7. `test_image_priority` - Prioridad de imágenes
8. `test_fallback_to_mixed_gallery` - Fallback a galería mixta
9. `test_with_empty_gallery` - Galería vacía
10. `test_image_size_parameter` - Parámetro de tamaño

## 🎯 Resultados Esperados

```
PHPUnit 9.5.x by Sebastian Bergmann and contributors.

Runtime:       PHP 8.x
Configuration: phpunit.xml

Test_Helper_Image_Functions
 ✔ Get property thumbnail url with wasi url
 ✔ Get property thumbnail url with attachment id
 ✔ Get property thumbnail url with no thumbnail
 ✔ Get property gallery images with urls
 ✔ Get property gallery images with attachment ids
 ✔ Get property gallery images with mixed types
 ✔ Get property gallery images empty
 ✔ Get image url with url
 ✔ Get image url with attachment id
 ✔ Get image url with invalid input
 ✔ Url validation formats
 ✔ Gallery with special characters in urls
 ✔ Backward compatibility numeric strings

Test_Loop_Functions
 ✔ Get featured image url with wasi url
 ✔ Get featured image url with attachment id
 ✔ Fallback to gallery with url
 ✔ Fallback to gallery with attachment id
 ✔ Fallback to default svg
 ✔ With current post id
 ✔ Image priority
 ✔ Fallback to mixed gallery
 ✔ With empty gallery
 ✔ Image size parameter

Time: 00:00.123, Memory: 10.00 MB

OK (24 tests, 48 assertions)
```

## 🐛 Solución de Problemas

### Error: "composer not found"
```bash
# Instala Composer desde: https://getcomposer.org/download/
```

### Error: "PHPUnit not found"
```bash
# Instala las dependencias primero
composer install
```

### Error: "Class not found"
```bash
# Regenera el autoload
composer dump-autoload
```

### Tests fallan
```bash
# Ver más detalles
vendor\bin\phpunit --verbose --debug

# Ver qué prueba específica falla
vendor\bin\phpunit --testdox
```

## 📈 Interpretación de Resultados

- ✅ **OK (24 tests, 48 assertions)** - Todas las pruebas pasaron
- ❌ **FAILURES!** - Algunas pruebas fallaron (revisar output)
- ⚠️ **WARNINGS** - Hay advertencias (revisar código)
- 🔶 **RISKY** - Pruebas sin assertions (agregar más verificaciones)

## 🔄 Integración Continua

Para ejecutar automáticamente en cada commit:

```yaml
# .github/workflows/tests.yml (si usas GitHub)
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - uses: php-actions/composer@v6
      - run: composer test
```

## 📚 Documentación Adicional

- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [WordPress Plugin Testing](https://make.wordpress.org/cli/handbook/plugin-unit-tests/)
- [Composer Documentation](https://getcomposer.org/doc/)
