<?php
/**
 * Mock WordPress functions for testing without WordPress
 */

// Mock global post data
$GLOBALS['mock_posts'] = [];
$GLOBALS['mock_post_meta'] = [];
$GLOBALS['current_post_id'] = 0;

/**
 * Mock get_post_meta
 */
function get_post_meta($post_id, $key = '', $single = false) {
    global $mock_post_meta;
    
    if (!isset($mock_post_meta[$post_id])) {
        return $single ? '' : [];
    }
    
    if (empty($key)) {
        return $mock_post_meta[$post_id];
    }
    
    if (!isset($mock_post_meta[$post_id][$key])) {
        return $single ? '' : [];
    }
    
    $value = $mock_post_meta[$post_id][$key];
    
    return $single ? $value : [$value];
}

/**
 * Mock update_post_meta
 */
function update_post_meta($post_id, $key, $value) {
    global $mock_post_meta;
    
    if (!isset($mock_post_meta[$post_id])) {
        $mock_post_meta[$post_id] = [];
    }
    
    $mock_post_meta[$post_id][$key] = $value;
    return true;
}

/**
 * Mock get_the_ID
 */
function get_the_ID() {
    global $current_post_id;
    return $current_post_id;
}

/**
 * Mock get_the_title
 */
function get_the_title($post_id = 0) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    return "Property Title #{$post_id}";
}

/**
 * Mock wp_get_attachment_image_url
 */
function wp_get_attachment_image_url($attachment_id, $size = 'thumbnail') {
    if (!is_numeric($attachment_id)) {
        return false;
    }
    
    // Return fake URL for testing
    return "https://example.com/wp-content/uploads/2025/11/attachment-{$attachment_id}-{$size}.jpg";
}

/**
 * Mock get_the_post_thumbnail_url
 */
function get_the_post_thumbnail_url($post = 0, $size = 'post-thumbnail') {
    if (!$post) {
        $post = get_the_ID();
    }
    
    $thumbnail_id = get_post_meta($post, '_thumbnail_id', true);
    
    if (!$thumbnail_id) {
        return false;
    }
    
    if (is_numeric($thumbnail_id)) {
        return wp_get_attachment_image_url($thumbnail_id, $size);
    }
    
    return false;
}

/**
 * Mock wp_get_attachment_caption
 */
function wp_get_attachment_caption($attachment_id) {
    if (!is_numeric($attachment_id)) {
        return '';
    }
    return "Caption for attachment {$attachment_id}";
}

/**
 * Mock esc_url
 */
function esc_url($url) {
    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}

/**
 * Mock esc_attr
 */
function esc_attr($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Mock es_get_the_field (simplified)
 */
function es_get_the_field($field, $post_id = 0) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $value = get_post_meta($post_id, 'es_property_' . $field, true);
    
    // Handle gallery parsing
    if ($field === 'gallery' && is_string($value)) {
        return array_map('trim', explode(',', $value));
    }
    
    return $value;
}

/**
 * Mock ests (settings function)
 */
function ests($name) {
    $defaults = [
        'default_property_image_id' => 0,
    ];
    
    return isset($defaults[$name]) ? $defaults[$name] : null;
}

/**
 * Mock ES_PLUGIN_URL constant
 */
if (!defined('ES_PLUGIN_URL')) {
    define('ES_PLUGIN_URL', 'https://example.com/wp-content/plugins/estatik/');
}

/**
 * Mock apply_filters
 */
function apply_filters($tag, $value, ...$args) {
    return $value;
}

echo "✅ WordPress mock functions loaded\n";
