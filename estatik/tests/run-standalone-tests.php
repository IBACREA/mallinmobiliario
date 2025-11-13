<?php
/**
 * Standalone Test Runner - No requiere PHPUnit ni Composer
 * Ejecuta pruebas básicas de las funciones de imágenes
 */

// Colores para consola Windows
function color_text($text, $color = 'white') {
    $colors = [
        'green' => "\033[32m",
        'red' => "\033[31m",
        'yellow' => "\033[33m",
        'blue' => "\033[34m",
        'white' => "\033[37m",
        'reset' => "\033[0m"
    ];
    
    return $colors[$color] . $text . $colors['reset'];
}

// Contador de pruebas
$tests_passed = 0;
$tests_failed = 0;
$tests_total = 0;

/**
 * Función de assertion simple
 */
function assert_equals($expected, $actual, $message = '') {
    global $tests_passed, $tests_failed, $tests_total;
    $tests_total++;
    
    if ($expected === $actual) {
        $tests_passed++;
        echo color_text("  ✔ PASS: ", 'green') . $message . "\n";
        return true;
    } else {
        $tests_failed++;
        echo color_text("  ✖ FAIL: ", 'red') . $message . "\n";
        echo "    Expected: " . var_export($expected, true) . "\n";
        echo "    Actual:   " . var_export($actual, true) . "\n";
        return false;
    }
}

function assert_true($value, $message = '') {
    return assert_equals(true, $value, $message);
}

function assert_false($value, $message = '') {
    return assert_equals(false, $value, $message);
}

function assert_contains($needle, $haystack, $message = '') {
    global $tests_passed, $tests_failed, $tests_total;
    $tests_total++;
    
    if (is_string($haystack) && strpos($haystack, $needle) !== false) {
        $tests_passed++;
        echo color_text("  ✔ PASS: ", 'green') . $message . "\n";
        return true;
    } else {
        $tests_failed++;
        echo color_text("  ✖ FAIL: ", 'red') . $message . "\n";
        echo "    String '{$needle}' not found in '{$haystack}'\n";
        return false;
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo color_text("  ESTATIK - PRUEBAS DE FUNCIONES DE IMÁGENES", 'blue') . "\n";
echo str_repeat("=", 60) . "\n\n";

// Cargar mocks y funciones
require_once __DIR__ . '/mocks/wordpress-mocks.php';
require_once dirname(__DIR__) . '/includes/helper-functions.php';
require_once dirname(__DIR__) . '/includes/loop-functions.php';

echo color_text("📦 Archivos cargados correctamente\n\n", 'green');

// ============================================================================
// SUITE 1: Test es_get_property_thumbnail_url
// ============================================================================

echo color_text("🧪 SUITE 1: es_get_property_thumbnail_url\n", 'yellow');
echo str_repeat("-", 60) . "\n";

// Test 1.1: URL de WASI
$post_id = 100;
$wasi_url = 'https://wasi.co/storage/images/property/12345/main.jpg';
update_post_meta($post_id, '_thumbnail_id', $wasi_url);
$result = es_get_property_thumbnail_url($post_id, 'full');
assert_equals($wasi_url, $result, 'Should return WASI URL directly');

// Test 1.2: ID de attachment
$post_id = 200;
$attachment_id = 300;
update_post_meta($post_id, '_thumbnail_id', $attachment_id);
$result = es_get_property_thumbnail_url($post_id, 'large');
assert_contains('attachment-300', $result, 'Should return attachment URL with ID');

// Test 1.3: Sin thumbnail
$post_id = 999;
$result = es_get_property_thumbnail_url($post_id, 'full');
assert_false($result, 'Should return false when no thumbnail exists');

echo "\n";

// ============================================================================
// SUITE 2: Test es_get_property_gallery_images
// ============================================================================

echo color_text("🧪 SUITE 2: es_get_property_gallery_images\n", 'yellow');
echo str_repeat("-", 60) . "\n";

// Test 2.1: Galería con URLs de WASI
$post_id = 400;
$gallery_urls = 'https://wasi.co/img1.jpg,https://wasi.co/img2.jpg,https://wasi.co/img3.jpg';
update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
$result = es_get_property_gallery_images($post_id);
assert_equals(3, count($result), 'Should return 3 images');
assert_equals('https://wasi.co/img1.jpg', $result[0]['url'], 'First image URL should match');
assert_equals('url', $result[0]['type'], 'Type should be "url"');

// Test 2.2: Galería con IDs de attachment
$post_id = 500;
$gallery_ids = '100,101,102';
update_post_meta($post_id, 'es_property_gallery', $gallery_ids);
$result = es_get_property_gallery_images($post_id);
assert_equals(3, count($result), 'Should return 3 images from IDs');
assert_equals('attachment_id', $result[0]['type'], 'Type should be "attachment_id"');
assert_equals(100, $result[0]['id'], 'ID should be numeric');

// Test 2.3: Galería mixta (URLs + IDs)
$post_id = 600;
$mixed_gallery = 'https://wasi.co/img1.jpg,200,https://wasi.co/img2.jpg,201';
update_post_meta($post_id, 'es_property_gallery', $mixed_gallery);
$result = es_get_property_gallery_images($post_id);
assert_equals(4, count($result), 'Should return 4 images from mixed gallery');
assert_equals('url', $result[0]['type'], 'First item should be URL');
assert_equals('attachment_id', $result[1]['type'], 'Second item should be attachment');

// Test 2.4: Galería vacía
$post_id = 700;
$result = es_get_property_gallery_images($post_id);
assert_true(empty($result), 'Should return empty array for no gallery');

echo "\n";

// ============================================================================
// SUITE 3: Test es_get_image_url (helper)
// ============================================================================

echo color_text("🧪 SUITE 3: es_get_image_url\n", 'yellow');
echo str_repeat("-", 60) . "\n";

// Test 3.1: Con URL
$url = 'https://wasi.co/storage/images/test.jpg';
$result = es_get_image_url($url, 'large');
assert_equals($url, $result, 'Should return URL unchanged');

// Test 3.2: Con ID de attachment
$attachment_id = 500;
$result = es_get_image_url($attachment_id, 'medium');
assert_contains('attachment-500', $result, 'Should contain attachment ID');
assert_contains('medium', $result, 'Should contain size parameter');

// Test 3.3: Con entrada inválida
$result = es_get_image_url('invalid-string', 'full');
assert_false($result, 'Should return false for invalid string');

$result = es_get_image_url(0, 'full');
assert_false($result, 'Should return false for zero');

echo "\n";

// ============================================================================
// SUITE 4: Test es_get_the_featured_image_url
// ============================================================================

echo color_text("🧪 SUITE 4: es_get_the_featured_image_url\n", 'yellow');
echo str_repeat("-", 60) . "\n";

// Test 4.1: Con URL de WASI
$post_id = 800;
$wasi_url = 'https://wasi.co/featured.jpg';
update_post_meta($post_id, '_thumbnail_id', $wasi_url);
$result = es_get_the_featured_image_url('large', $post_id);
assert_equals($wasi_url, $result, 'Featured image should return WASI URL');

// Test 4.2: Fallback a galería con URL
$post_id = 900;
$gallery_urls = 'https://wasi.co/gallery1.jpg,https://wasi.co/gallery2.jpg';
update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
$result = es_get_the_featured_image_url('full', $post_id);
assert_equals('https://wasi.co/gallery1.jpg', $result, 'Should fallback to first gallery URL');

// Test 4.3: Fallback a imagen por defecto
$post_id = 1000;
$result = es_get_the_featured_image_url('full', $post_id);
assert_contains('thumb.svg', $result, 'Should fallback to default SVG');

// Test 4.4: Prioridad featured > gallery
$post_id = 1100;
$featured_url = 'https://wasi.co/featured.jpg';
$gallery_urls = 'https://wasi.co/gallery1.jpg';
update_post_meta($post_id, '_thumbnail_id', $featured_url);
update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
$result = es_get_the_featured_image_url('full', $post_id);
assert_equals($featured_url, $result, 'Featured should have priority over gallery');

echo "\n";

// ============================================================================
// RESUMEN FINAL
// ============================================================================

echo str_repeat("=", 60) . "\n";
echo color_text("  RESUMEN DE PRUEBAS\n", 'blue');
echo str_repeat("=", 60) . "\n";

echo "Total de pruebas: " . $tests_total . "\n";
echo color_text("Pasadas: " . $tests_passed . "\n", 'green');

if ($tests_failed > 0) {
    echo color_text("Fallidas: " . $tests_failed . "\n", 'red');
    echo "\n";
    echo color_text("❌ ALGUNAS PRUEBAS FALLARON\n", 'red');
    exit(1);
} else {
    echo color_text("Fallidas: 0\n", 'green');
    echo "\n";
    echo color_text("✅ TODAS LAS PRUEBAS PASARON EXITOSAMENTE!\n", 'green');
    exit(0);
}
