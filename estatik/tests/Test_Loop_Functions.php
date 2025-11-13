<?php
/**
 * Test Loop Functions for Featured Image URL
 *
 * @package Estatik
 */

use PHPUnit\Framework\TestCase;

class Test_Loop_Functions extends TestCase {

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
     * Test es_get_the_featured_image_url with WASI URL
     */
    public function test_get_featured_image_url_with_wasi_url() {
        $post_id = 100;
        $wasi_url = 'https://wasi.co/storage/images/property/12345/featured.jpg';
        
        update_post_meta($post_id, '_thumbnail_id', $wasi_url);
        
        $result = es_get_the_featured_image_url('large', $post_id);
        
        $this->assertEquals($wasi_url, $result, 'Should return WASI URL directly');
    }

    /**
     * Test es_get_the_featured_image_url with attachment ID
     */
    public function test_get_featured_image_url_with_attachment_id() {
        $post_id = 200;
        $attachment_id = 300;
        
        update_post_meta($post_id, '_thumbnail_id', $attachment_id);
        
        $result = es_get_the_featured_image_url('thumbnail', $post_id);
        
        $this->assertNotFalse($result, 'Should return URL for attachment ID');
        $this->assertStringContainsString('attachment-300', $result);
    }

    /**
     * Test fallback to gallery when no featured image
     */
    public function test_fallback_to_gallery_with_url() {
        $post_id = 400;
        $gallery_urls = 'https://wasi.co/gallery1.jpg,https://wasi.co/gallery2.jpg';
        
        // No featured image set
        update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
        
        $result = es_get_the_featured_image_url('full', $post_id);
        
        $this->assertEquals('https://wasi.co/gallery1.jpg', $result, 'Should use first gallery URL');
    }

    /**
     * Test fallback to gallery with attachment ID
     */
    public function test_fallback_to_gallery_with_attachment_id() {
        $post_id = 500;
        $gallery_ids = '600,601,602';
        
        update_post_meta($post_id, 'es_property_gallery', $gallery_ids);
        
        $result = es_get_the_featured_image_url('medium', $post_id);
        
        $this->assertStringContainsString('attachment-600', $result, 'Should use first gallery attachment');
    }

    /**
     * Test fallback to default SVG when nothing available
     */
    public function test_fallback_to_default_svg() {
        $post_id = 700;
        
        // No featured image, no gallery
        $result = es_get_the_featured_image_url('full', $post_id);
        
        $this->assertStringContainsString('thumb.svg', $result, 'Should fallback to default SVG');
        $this->assertStringContainsString('estatik', $result, 'Should contain plugin path');
    }

    /**
     * Test with current post (no post_id parameter)
     */
    public function test_with_current_post_id() {
        global $current_post_id;
        
        $current_post_id = 800;
        $wasi_url = 'https://wasi.co/current-post-image.jpg';
        
        update_post_meta($current_post_id, '_thumbnail_id', $wasi_url);
        
        // Call without post_id parameter (should use current post)
        $result = es_get_the_featured_image_url('large');
        
        $this->assertEquals($wasi_url, $result, 'Should work with global current post ID');
    }

    /**
     * Test priority: featured image > gallery > default
     */
    public function test_image_priority() {
        $post_id = 900;
        $featured_url = 'https://wasi.co/featured.jpg';
        $gallery_urls = 'https://wasi.co/gallery1.jpg,https://wasi.co/gallery2.jpg';
        
        // Set both featured and gallery
        update_post_meta($post_id, '_thumbnail_id', $featured_url);
        update_post_meta($post_id, 'es_property_gallery', $gallery_urls);
        
        $result = es_get_the_featured_image_url('full', $post_id);
        
        $this->assertEquals($featured_url, $result, 'Featured image should have priority over gallery');
    }

    /**
     * Test with mixed gallery (URLs and IDs)
     */
    public function test_fallback_to_mixed_gallery() {
        $post_id = 1000;
        
        // Gallery with URL first, then IDs
        $mixed_gallery = 'https://wasi.co/first.jpg,1001,1002';
        update_post_meta($post_id, 'es_property_gallery', $mixed_gallery);
        
        $result = es_get_the_featured_image_url('large', $post_id);
        
        $this->assertEquals('https://wasi.co/first.jpg', $result, 'Should use first URL from mixed gallery');
    }

    /**
     * Test with empty gallery array
     */
    public function test_with_empty_gallery() {
        $post_id = 1100;
        
        update_post_meta($post_id, 'es_property_gallery', '');
        
        $result = es_get_the_featured_image_url('full', $post_id);
        
        $this->assertStringContainsString('thumb.svg', $result, 'Should fallback to default when gallery is empty');
    }

    /**
     * Test different image sizes are passed correctly
     */
    public function test_image_size_parameter() {
        $post_id = 1200;
        $attachment_id = 1300;
        
        update_post_meta($post_id, '_thumbnail_id', $attachment_id);
        
        $sizes = ['thumbnail', 'medium', 'large', 'full'];
        
        foreach ($sizes as $size) {
            $result = es_get_the_featured_image_url($size, $post_id);
            
            $this->assertStringContainsString($size, $result, "Should include size '{$size}' in URL");
        }
    }
}
