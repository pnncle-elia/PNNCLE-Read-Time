<?php
/**
 * Elementor Reading Time Dynamic Tag
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Check if Elementor Pro is active
if (!class_exists('\ElementorPro\Modules\DynamicTags\Tags\Base\Tag')) {
    return;
}

class Read_Timer_Elementor_Tag extends \ElementorPro\Modules\DynamicTags\Tags\Base\Tag {
    
    /**
     * Get tag name
     */
    public function get_name() {
        return 'reading-time';
    }
    
    /**
     * Get tag title
     */
    public function get_title() {
        return __('Reading Time', 'read-timer');
    }
    
    /**
     * Get tag group
     */
    public function get_group() {
        return 'post';
    }
    
    /**
     * Get tag categories
     */
    public function get_categories() {
        return array(
            \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
            \Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY,
        );
    }
    
    /**
     * Render tag output
     */
    public function render() {
        $post_id = get_the_ID();
        
        // Validate post ID
        $post_id = absint($post_id);
        if (!$post_id) {
            return;
        }
        
        $settings = $this->get_settings();
        
        // Validate format setting
        $format = isset($settings['format']) && in_array($settings['format'], array('formatted', 'number'), true)
            ? $settings['format']
            : 'formatted';
        
        // Use helper function if available, otherwise calculate directly
        if (function_exists('get_reading_time') && function_exists('get_reading_time_formatted')) {
            if ($format === 'number') {
                $reading_time = get_reading_time($post_id);
            } else {
                $reading_time = get_reading_time_formatted($post_id);
            }
        } else {
            // Fallback calculation
            $content = get_post_field('post_content', $post_id);
            if (!$content) {
                $reading_time = __('No content', 'read-timer');
            } else {
                $content = wp_strip_all_tags($content);
                $content = strip_shortcodes($content);
                $word_count = str_word_count($content);
                $minutes = max(1, ceil($word_count / 200));
                
                if ($format === 'number') {
                    $reading_time = $minutes;
                } else {
                    $reading_time = sprintf(__('%d min read', 'read-timer'), $minutes);
                }
            }
        }
        
        // Escape output to prevent XSS
        echo esc_html($reading_time);
    }
    
    /**
     * Get panel template setting controls
     */
    protected function _register_controls() {
        $this->add_control(
            'format',
            array(
                'label' => __('Format', 'read-timer'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'formatted',
                'options' => array(
                    'formatted' => __('Formatted (e.g., "5 min read")', 'read-timer'),
                    'number' => __('Number Only (e.g., "5")', 'read-timer'),
                ),
            )
        );
    }
}

