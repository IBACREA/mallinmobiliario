<?php
/**
 * PHPUnit Bootstrap for Estatik Plugin Tests
 */

// Define test constants
define('ES_TEST_MODE', true);

// Load WordPress test environment if available
$_tests_dir = getenv('WP_TESTS_DIR');

if (!$_tests_dir) {
    $_tests_dir = rtrim(sys_get_temp_dir(), '/\\') . '/wordpress-tests-lib';
}

// If WordPress test suite is not available, mock WordPress functions
if (!file_exists($_tests_dir . '/includes/functions.php')) {
    echo "⚠️  WordPress test suite not found. Using mock functions.\n";
    require_once __DIR__ . '/mocks/wordpress-mocks.php';
} else {
    // Load WordPress test suite
    require_once $_tests_dir . '/includes/functions.php';
    
    function _manually_load_plugin() {
        require dirname(__DIR__) . '/estatik.php';
    }
    
    tests_add_filter('muplugins_loaded', '_manually_load_plugin');
    
    require $_tests_dir . '/includes/bootstrap.php';
}

// Load plugin helper functions that we're testing
require_once dirname(__DIR__) . '/includes/helper-functions.php';
require_once dirname(__DIR__) . '/includes/loop-functions.php';

echo "✅ Bootstrap completed successfully\n";
