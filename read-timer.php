<?php
/**
 * Plugin Name: Read Timer Plus
 * Plugin URI: https://github.com/pnncle-elia/PNNCLE-Read-Time
 * Description: Dynamically calculates and displays reading time for blog posts. Compatible with Elementor templates and loop templates.
 * Version: 1.0.0
 * Author: PNNCLE: CODE LAB
 * Author URI: https://github.com/pnncle-elia/PNNCLE-Read-Time
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: read-timer
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('READ_TIMER_VERSION', '1.0.0');
define('READ_TIMER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('READ_TIMER_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Main Read Timer Plus Class
 */
class Read_Timer {
    
    /**
     * Average reading speed (words per minute)
     */
    private $words_per_minute = 200;
    
    /**
     * Meta key for storing reading time
     */
    private $meta_key = '_reading_time';
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Calculate reading time when post is saved
        add_action('save_post', array($this, 'calculate_reading_time'), 10, 2);
        
        // Add reading time to post meta for Elementor
        add_action('elementor/dynamic_tags/register_tags', array($this, 'register_elementor_dynamic_tag'));
        
        // Register Elementor custom widget (support both old and new Elementor versions)
        add_action('elementor/widgets/register', array($this, 'register_elementor_widget'));
        add_action('elementor/widgets/widgets_registered', array($this, 'register_elementor_widget_legacy'));
        
        // Make reading time available in REST API for Elementor
        add_action('rest_api_init', array($this, 'register_reading_time_rest_field'));
        
        // Add reading time as a public meta field for Elementor Meta widget
        add_filter('is_protected_meta', array($this, 'make_reading_time_public'), 10, 2);
        
        // Add shortcode for manual display
        add_shortcode('reading_time', array($this, 'reading_time_shortcode'));
    }
    
    /**
     * Calculate reading time based on post content
     * 
     * @param int $post_id Post ID
     * @param WP_Post|null $post Post object
     * @return int|false Reading time in minutes or false on failure
     */
    public function calculate_reading_time($post_id, $post = null) {
        // Validate post ID
        $post_id = absint($post_id);
        if (!$post_id) {
            return false;
        }
        
        // Skip autosaves and revisions
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return false;
        }
        
        // Skip if not a post
        if (!is_object($post)) {
            $post = get_post($post_id);
        }
        
        if (!$post || !is_a($post, 'WP_Post')) {
            return false;
        }
        
        // Only process 'post' post type by default, but allow filtering
        $allowed_post_types = apply_filters('read_timer_post_types', array('post'));
        if (!in_array($post->post_type, $allowed_post_types, true)) {
            return false;
        }
        
        // Get post content
        $content = isset($post->post_content) ? $post->post_content : '';
        
        // Remove HTML tags
        $content = wp_strip_all_tags($content);
        
        // Remove shortcodes
        $content = strip_shortcodes($content);
        
        // Count words (handle empty content)
        $word_count = str_word_count($content);
        
        // Calculate reading time (round up, minimum 1 minute)
        $words_per_minute = $this->get_words_per_minute();
        $reading_time = max(1, ceil($word_count / $words_per_minute));
        
        // Sanitize reading time (ensure it's a positive integer)
        $reading_time = absint($reading_time);
        
        // Save as post meta (both raw and formatted)
        update_post_meta($post_id, $this->meta_key, $reading_time);
        update_post_meta($post_id, $this->meta_key . '_formatted', $this->format_reading_time($post_id));
        
        return $reading_time;
    }
    
    /**
     * Get reading time for a post
     * 
     * @param int|null $post_id Post ID
     * @return int Reading time in minutes
     */
    public function get_reading_time($post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        
        // Validate post ID
        $post_id = absint($post_id);
        if (!$post_id) {
            return 1; // Default minimum reading time
        }
        
        // Verify post exists
        if (!get_post($post_id)) {
            return 1;
        }
        
        $reading_time = get_post_meta($post_id, $this->meta_key, true);
        
        // If not set, calculate it
        if (!$reading_time) {
            $calculated = $this->calculate_reading_time($post_id);
            $reading_time = $calculated !== false ? $calculated : 1;
        }
        
        return absint($reading_time);
    }
    
    /**
     * Format reading time for display
     * 
     * @param int $post_id Post ID
     * @return string Formatted reading time
     */
    public function format_reading_time($post_id = null) {
        $minutes = $this->get_reading_time($post_id);
        
        if ($minutes === 1) {
            return sprintf(__('%d min read', 'read-timer'), $minutes);
        } else {
            return sprintf(__('%d min read', 'read-timer'), $minutes);
        }
    }
    
    /**
     * Register Elementor dynamic tag
     */
    public function register_elementor_dynamic_tag($dynamic_tags_manager) {
        // Check if Elementor Pro is active
        if (!class_exists('\ElementorPro\Modules\DynamicTags\Tags\Base\Tag')) {
            return;
        }
        
        // Load the dynamic tag class (validate file path)
        $tag_file = READ_TIMER_PLUGIN_DIR . 'includes/class-elementor-reading-time-tag.php';
        if (file_exists($tag_file) && is_readable($tag_file)) {
            require_once $tag_file;
            if (class_exists('\Read_Timer_Elementor_Tag')) {
                $dynamic_tags_manager->register(new \Read_Timer_Elementor_Tag());
            }
        }
    }
    
    /**
     * Register Elementor custom widget (Elementor 3.5+)
     */
    public function register_elementor_widget($widgets_manager) {
        // Check if Elementor is active
        if (!class_exists('\Elementor\Widget_Base')) {
            return;
        }
        
        // Load the widget class (validate file path)
        $widget_file = READ_TIMER_PLUGIN_DIR . 'includes/class-elementor-reading-time-widget.php';
        if (file_exists($widget_file) && is_readable($widget_file)) {
            require_once $widget_file;
            if (class_exists('\Read_Timer_Elementor_Widget')) {
                $widgets_manager->register(new \Read_Timer_Elementor_Widget());
            }
        }
    }
    
    /**
     * Register Elementor custom widget (Legacy - Elementor < 3.5)
     */
    public function register_elementor_widget_legacy($widgets_manager) {
        // Check if Elementor is active
        if (!class_exists('\Elementor\Widget_Base')) {
            return;
        }
        
        // Load the widget class (validate file path)
        $widget_file = READ_TIMER_PLUGIN_DIR . 'includes/class-elementor-reading-time-widget.php';
        if (file_exists($widget_file) && is_readable($widget_file)) {
            require_once $widget_file;
            if (class_exists('\Read_Timer_Elementor_Widget')) {
                $widgets_manager->register_widget_type(new \Read_Timer_Elementor_Widget());
            }
        }
    }
    
    /**
     * Register reading time in REST API for Elementor
     */
    public function register_reading_time_rest_field() {
        // Register for 'post' post type
        register_rest_field('post', 'reading_time', array(
            'get_callback' => array($this, 'get_reading_time_rest'),
            'permission_callback' => array($this, 'rest_permission_check'),
            'schema' => array(
                'description' => __('Reading time in minutes', 'read-timer'),
                'type' => 'integer',
                'context' => array('view', 'edit'),
            ),
        ));
        
        register_rest_field('post', 'reading_time_formatted', array(
            'get_callback' => array($this, 'get_reading_time_formatted_rest'),
            'permission_callback' => array($this, 'rest_permission_check'),
            'schema' => array(
                'description' => __('Formatted reading time', 'read-timer'),
                'type' => 'string',
                'context' => array('view', 'edit'),
            ),
        ));
    }
    
    /**
     * REST API permission callback
     * 
     * @param WP_REST_Request $request REST request object
     * @return bool True if user can read posts
     */
    public function rest_permission_check($request) {
        // Allow reading time to be visible to anyone who can read posts
        return current_user_can('read');
    }
    
    /**
     * Get reading time for REST API
     * 
     * @param array $post Post data array
     * @return int Reading time in minutes
     */
    public function get_reading_time_rest($post) {
        if (!isset($post['id']) || !is_numeric($post['id'])) {
            return 1;
        }
        return $this->get_reading_time(absint($post['id']));
    }
    
    /**
     * Get formatted reading time for REST API
     * 
     * @param array $post Post data array
     * @return string Formatted reading time
     */
    public function get_reading_time_formatted_rest($post) {
        if (!isset($post['id']) || !is_numeric($post['id'])) {
            return $this->format_reading_time(null);
        }
        return $this->format_reading_time(absint($post['id']));
    }
    
    /**
     * Shortcode for displaying reading time
     * 
     * @param array $atts Shortcode attributes
     * @return string Reading time HTML
     */
    public function reading_time_shortcode($atts) {
        // Parse and sanitize attributes
        $atts = shortcode_atts(array(
            'post_id' => null,
            'class' => 'reading-time',
        ), $atts, 'reading_time');
        
        // Sanitize post_id
        $post_id = null;
        if (!empty($atts['post_id'])) {
            $post_id = absint($atts['post_id']);
            // Verify post exists
            if (!$post_id || !get_post($post_id)) {
                return '';
            }
        } else {
            $post_id = get_the_ID();
        }
        
        if (!$post_id) {
            return '';
        }
        
        // Sanitize class attribute
        $class = sanitize_html_class($atts['class']);
        if (empty($class)) {
            $class = 'reading-time';
        }
        
        $reading_time = $this->format_reading_time($post_id);
        
        return '<span class="' . esc_attr($class) . '">' . esc_html($reading_time) . '</span>';
    }
    
    /**
     * Get words per minute setting
     */
    public function get_words_per_minute() {
        return apply_filters('read_timer_words_per_minute', $this->words_per_minute);
    }
    
    /**
     * Get meta key
     */
    public function get_meta_key() {
        return $this->meta_key;
    }
    
    /**
     * Make reading time meta field public for Elementor
     * 
     * @param bool $protected Whether the meta key is protected
     * @param string $meta_key Meta key name
     * @return bool Whether the meta key is protected
     */
    public function make_reading_time_public($protected, $meta_key) {
        // Only make our specific meta keys public, validate the key
        if (is_string($meta_key) && ($meta_key === $this->meta_key || $meta_key === $this->meta_key . '_formatted')) {
            return false; // Make it public
        }
        return $protected;
    }
}

/**
 * Global Read Timer Plus instance
 */
$GLOBALS['read_timer'] = null;

/**
 * Get Read Timer Plus instance
 */
function read_timer() {
    global $read_timer;
    if (is_null($read_timer)) {
        $read_timer = new Read_Timer();
    }
    return $read_timer;
}

/**
 * Initialize the plugin
 */
function read_timer_init() {
    read_timer();
}
add_action('plugins_loaded', 'read_timer_init');

/**
 * Helper function to get reading time
 */
function get_reading_time($post_id = null) {
    return read_timer()->get_reading_time($post_id);
}

/**
 * Helper function to format reading time
 */
function get_reading_time_formatted($post_id = null) {
    return read_timer()->format_reading_time($post_id);
}

/**
 * Activation hook - calculate reading time for all existing posts
 */
register_activation_hook(__FILE__, 'read_timer_activate');

function read_timer_activate() {
    // Check if WordPress is properly loaded
    if (!function_exists('get_posts')) {
        return;
    }
    
    $read_timer = new Read_Timer();
    
    // Get all published posts (limit to prevent timeout on large sites)
    $posts = get_posts(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'numberposts' => 100, // Process in batches to prevent timeout
        'fields' => 'ids', // Only get IDs for performance
    ));
    
    // Calculate reading time for each post
    foreach ($posts as $post_id) {
        $read_timer->calculate_reading_time($post_id);
    }
    
    // Schedule remaining posts to be processed in background
    if (count($posts) >= 100) {
        // Store flag to continue processing
        update_option('read_timer_needs_activation_processing', true);
        // Schedule a cron event to continue (if WP Cron is available)
        if (!wp_next_scheduled('read_timer_process_activation')) {
            wp_schedule_single_event(time() + 60, 'read_timer_process_activation');
        }
    }
}

