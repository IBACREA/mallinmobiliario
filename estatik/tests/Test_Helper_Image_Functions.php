<?php
/**
 * Test Helper Functions for Image URL/ID Compatibility
 *
 * @package Estatik
 */

use PHPUnit\Framework\TestCase;

class Test_Helper_Image_Functions extends TestCase {

    /**
     * Setup before each test
     */
    protected function setUp(): void {
        parent::setUp();
        
        // Reset global mock data
        global $mock_post_meta, $current_post_id;
        $mock_post_meta = [];
        $current_post_id = 0;
    }

    /**
     * Test es_get_property_thumbnail_url with URL string (WASI)
     */
    public function test_get_property_thumbnail_url_with_wasi_url() {
        $post_id = 123;
        $wasi_url = 'https://wasi.co/storage/images/property/12345/main.jpg';
        
        update_post_meta($post_id, '_thumbnail_id', $wasi_url);
        
        $result = es_get_property_thumbnail_url($post_id, 'full');
        
        $this->assertEquals($wasi_url, $result, 'Should return WASI URL directly');
    }

    /**
     * Test es_get_property_thumbnail_url with attachment ID (legacy)
     */
    public function test_get_property_thumbnail_url_with_attachment_id() {
        $post_id = 456;
        $attachment_id = 789;
        
        update_post_meta($post_id, '_thumbnail_id', $attachment_id);
        
        $result = es_get_property_thumbnail_url($post_id, 'large');
        
        $this->assertStringContainsString('attachment-789-large.jpg', $result, 'Should return attachment URL');
        $this->assertStringContainsString('https://', $result, 'Should be a valid URL');
    }

    /**
     * Test es_get_property_thumbnail_url with no thumbnail
     */
    public function test_get_property_thumbnail_url_with_no_thumbnail() {
        $post_id = 999;
        
        $result = es_get_property_thumbnail_url($post_id, 'full');
        
        $this->assertFalse($result, 'Should return false when no thumbnail exists');
    }

    /**
     * Test es_get_property_gallery_images with WASI URLs
     */
    public function test_get_property_gallery_images_with_urls() {
        $post_id = 111;
        $gallery_urls = 'https://wasi.co/img1.jpg,https://wasi.co/img2.jpg,https://wasi.co/img3.jpg';
        
        update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
        
        $result = es_get_property_gallery_images($post_id);
        
        $this->assertCount(3, $result, 'Should return 3 images');
        $this->assertEquals('https://wasi.co/img1.jpg', $result[0]['url'], 'First image URL should match');
        $this->assertEquals('url', $result[0]['type'], 'Type should be "url"');
        $this->assertEquals('https://wasi.co/img1.jpg', $result[0]['id'], 'ID should equal URL for WASI images');
    }

    /**
     * Test es_get_property_gallery_images with attachment IDs (legacy)
     */
    public function test_get_property_gallery_images_with_attachment_ids() {
        $post_id = 222;
        $gallery_ids = '100,101,102';
        
        update_post_meta($post_id, 'es_property_gallery', $gallery_ids);
        
        $result = es_get_property_gallery_images($post_id);
        
        $this->assertCount(3, $result, 'Should return 3 images');
        $this->assertEquals('attachment_id', $result[0]['type'], 'Type should be "attachment_id"');
        $this->assertEquals(100, $result[0]['id'], 'ID should be numeric');
        $this->assertStringContainsString('attachment-100', $result[0]['url'], 'URL should contain attachment ID');
    }

    /**
     * Test es_get_property_gallery_images with mixed URLs and IDs
     */
    public function test_get_property_gallery_images_with_mixed_types() {
        $post_id = 333;
        $mixed_gallery = 'https://wasi.co/img1.jpg,200,https://wasi.co/img2.jpg,201';
        
        update_post_meta($post_id, 'es_property_gallery', $mixed_gallery);
        
        $result = es_get_property_gallery_images($post_id);
        
        $this->assertCount(4, $result, 'Should return 4 images');
        
        // First item should be URL
        $this->assertEquals('url', $result[0]['type']);
        $this->assertEquals('https://wasi.co/img1.jpg', $result[0]['url']);
        
        // Second item should be attachment ID
        $this->assertEquals('attachment_id', $result[1]['type']);
        $this->assertEquals(200, $result[1]['id']);
        
        // Third item should be URL
        $this->assertEquals('url', $result[2]['type']);
        
        // Fourth item should be attachment ID
        $this->assertEquals('attachment_id', $result[3]['type']);
    }

    /**
     * Test es_get_property_gallery_images with empty gallery
     */
    public function test_get_property_gallery_images_empty() {
        $post_id = 444;
        
        $result = es_get_property_gallery_images($post_id);
        
        $this->assertEmpty($result, 'Should return empty array when no gallery exists');
    }

    /**
     * Test es_get_image_url helper with URL
     */
    public function test_get_image_url_with_url() {
        $url = 'https://wasi.co/storage/images/test.jpg';
        
        $result = es_get_image_url($url, 'large');
        
        $this->assertEquals($url, $result, 'Should return URL unchanged');
    }

    /**
     * Test es_get_image_url helper with attachment ID
     */
    public function test_get_image_url_with_attachment_id() {
        $attachment_id = 500;
        
        $result = es_get_image_url($attachment_id, 'medium');
        
        $this->assertStringContainsString('attachment-500-medium.jpg', $result);
    }

    /**
     * Test es_get_image_url helper with invalid input
     */
    public function test_get_image_url_with_invalid_input() {
        $result1 = es_get_image_url('not-a-url', 'full');
        $this->assertFalse($result1, 'Should return false for invalid string');
        
        $result2 = es_get_image_url(0, 'full');
        $this->assertFalse($result2, 'Should return false for zero');
        
        $result3 = es_get_image_url(-5, 'full');
        $this->assertFalse($result3, 'Should return false for negative number');
    }

    /**
     * Test URL validation with various formats
     */
    public function test_url_validation_formats() {
        $valid_urls = [
            'https://wasi.co/storage/images/property/12345/main.jpg',
            'https://cdn.wasi.co/img/gallery/abc123.png',
            'http://wasi.co/images/test.jpg',
            'https://wasi.co/path/to/image.webp',
        ];
        
        foreach ($valid_urls as $url) {
            $post_id = rand(1000, 9999);
            update_post_meta($post_id, '_thumbnail_id', $url);
            
            $result = es_get_property_thumbnail_url($post_id);
            
            $this->assertEquals($url, $result, "Should handle URL format: {$url}");
        }
    }

    /**
     * Test gallery with URLs containing special characters
     */
    public function test_gallery_with_special_characters_in_urls() {
        $post_id = 555;
        $gallery = 'https://wasi.co/images/property-name_123.jpg,https://wasi.co/photos/test%20image.jpg';
        
        update_post_meta($post_id, 'es_property_gallery', $gallery);
        
        $result = es_get_property_gallery_images($post_id);
        
        $this->assertCount(2, $result);
        $this->assertStringContainsString('property-name_123', $result[0]['url']);
        $this->assertStringContainsString('test%20image', $result[1]['url']);
    }

    /**
     * Test backward compatibility with numeric strings
     */
    public function test_backward_compatibility_numeric_strings() {
        $post_id = 666;
        
        // Test string "123" (should be treated as ID)
        update_post_meta($post_id, '_thumbnail_id', '123');
        $result = es_get_property_thumbnail_url($post_id);
        
        $this->assertNotFalse($result, 'Should handle numeric string as ID');
        $this->assertStringContainsString('attachment-123', $result);
    }
}
