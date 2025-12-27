<?php
/**
 * Elementor Reading Time Widget
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Check if Elementor is active
if (!class_exists('\Elementor\Widget_Base')) {
    return;
}

class Read_Timer_Elementor_Widget extends \Elementor\Widget_Base {
    
    /**
     * Get widget name
     */
    public function get_name() {
        return 'reading-time';
    }
    
    /**
     * Get widget title
     */
    public function get_title() {
        return __('Reading Time', 'read-timer');
    }
    
    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-clock';
    }
    
    /**
     * Get widget categories
     */
    public function get_categories() {
        return array('general');
    }
    
    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return array('reading', 'time', 'read', 'timer', 'duration', 'minutes');
    }
    
    /**
     * Register widget controls
     * Supports both old (_register_controls) and new (register_controls) Elementor versions
     */
    protected function register_controls() {
        $this->register_controls_content();
    }
    
    /**
     * Register widget controls (legacy method for Elementor < 3.5)
     */
    protected function _register_controls() {
        $this->register_controls_content();
    }
    
    /**
     * Register widget controls content
     */
    private function register_controls_content() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            array(
                'label' => __('Content', 'read-timer'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );
        
        $this->add_control(
            'custom_label',
            array(
                'label' => __('Custom Label', 'read-timer'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'placeholder' => __('e.g., "Reading time" or "Read"', 'read-timer'),
                'description' => __('Optional custom text to display with the reading time', 'read-timer'),
                'dynamic' => array(
                    'active' => true,
                ),
            )
        );
        
        $this->add_control(
            'label_position',
            array(
                'label' => __('Label Position', 'read-timer'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'after',
                'options' => array(
                    'before' => __('Before', 'read-timer'),
                    'after' => __('After', 'read-timer'),
                ),
                'condition' => array(
                    'custom_label!' => '',
                ),
                'description' => __('Position the custom label before or after the reading time', 'read-timer'),
            )
        );
        
        $this->add_control(
            'html_tag',
            array(
                'label' => __('HTML Tag', 'read-timer'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'span',
                'options' => array(
                    'span' => __('Span', 'read-timer'),
                    'p' => __('Paragraph', 'read-timer'),
                    'div' => __('Div', 'read-timer'),
                    'h1' => __('H1', 'read-timer'),
                    'h2' => __('H2', 'read-timer'),
                    'h3' => __('H3', 'read-timer'),
                    'h4' => __('H4', 'read-timer'),
                    'h5' => __('H5', 'read-timer'),
                    'h6' => __('H6', 'read-timer'),
                ),
                'description' => __('Choose the HTML tag for semantic structure and SEO. Use heading tags (H1-H6) for important content, or span/p/div for regular text.', 'read-timer'),
            )
        );
        
        $this->end_controls_section();
        
        // Style Section
        $this->start_controls_section(
            'style_section',
            array(
                'label' => __('Style', 'read-timer'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );
        
        $this->add_control(
            'text_color',
            array(
                'label' => __('Text Color', 'read-timer'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h1.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h2.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h3.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h4.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h5.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h6.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} p.reading-time' => 'color: {{VALUE}};',
                    '{{WRAPPER}} div.reading-time' => 'color: {{VALUE}};',
                ),
            )
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .reading-time, {{WRAPPER}} h1.reading-time, {{WRAPPER}} h2.reading-time, {{WRAPPER}} h3.reading-time, {{WRAPPER}} h4.reading-time, {{WRAPPER}} h5.reading-time, {{WRAPPER}} h6.reading-time, {{WRAPPER}} p.reading-time, {{WRAPPER}} div.reading-time',
            )
        );
        
        $this->add_responsive_control(
            'text_align',
            array(
                'label' => __('Alignment', 'read-timer'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => array(
                    'left' => array(
                        'title' => __('Left', 'read-timer'),
                        'icon' => 'eicon-text-align-left',
                    ),
                    'center' => array(
                        'title' => __('Center', 'read-timer'),
                        'icon' => 'eicon-text-align-center',
                    ),
                    'right' => array(
                        'title' => __('Right', 'read-timer'),
                        'icon' => 'eicon-text-align-right',
                    ),
                ),
                'default' => 'left',
                'selectors' => array(
                    '{{WRAPPER}} .reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h1.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h2.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h3.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h4.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h5.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} h6.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} p.reading-time' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} div.reading-time' => 'text-align: {{VALUE}};',
                ),
            )
        );
        
        $this->add_control(
            'label_style_heading',
            array(
                'label' => __('Custom Label', 'read-timer'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => array(
                    'custom_label!' => '',
                ),
            )
        );
        
        $this->add_control(
            'label_color',
            array(
                'label' => __('Label Color', 'read-timer'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .reading-time-label' => 'color: {{VALUE}};',
                ),
                'condition' => array(
                    'custom_label!' => '',
                ),
            )
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'label_typography',
                'label' => __('Label Typography', 'read-timer'),
                'selector' => '{{WRAPPER}} .reading-time-label',
                'condition' => array(
                    'custom_label!' => '',
                ),
            )
        );
        
        $this->end_controls_section();
    }
    
    /**
     * Render widget output
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $post_id = get_the_ID();
        
        // Validate post ID
        $post_id = absint($post_id);
        if (!$post_id) {
            echo '<span class="reading-time">' . esc_html__('No post found', 'read-timer') . '</span>';
            return;
        }
        
        // Get reading time in minutes
        if (function_exists('get_reading_time')) {
            $minutes = get_reading_time($post_id);
        } else {
            // Fallback calculation
            $content = get_post_field('post_content', $post_id);
            if (!$content) {
                echo '<span class="reading-time">' . esc_html__('No content', 'read-timer') . '</span>';
                return;
            }
            $content = wp_strip_all_tags($content);
            $content = strip_shortcodes($content);
            $word_count = str_word_count($content);
            $minutes = max(1, ceil($word_count / 200));
        }
        
        // Build the reading time display (always includes "min")
        $time_display = $minutes . ' min';
        
        // Get custom label and position
        $custom_label = isset($settings['custom_label']) ? sanitize_text_field($settings['custom_label']) : '';
        $label_position = isset($settings['label_position']) && in_array($settings['label_position'], array('before', 'after'), true)
            ? $settings['label_position']
            : 'after';
        
        // Build output with label positioning (using normal space, no custom spacing)
        $output_parts = array();
        
        if (!empty($custom_label) && $label_position === 'before') {
            $output_parts[] = '<span class="reading-time-label">' . esc_html($custom_label) . '</span> ';
        }
        
        $output_parts[] = '<span class="reading-time-value">' . esc_html($time_display) . '</span>';
        
        if (!empty($custom_label) && $label_position === 'after') {
            $output_parts[] = ' <span class="reading-time-label">' . esc_html($custom_label) . '</span>';
        }
        
        // Get HTML tag (validate against allowed tags)
        $allowed_tags = array('span', 'p', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6');
        $html_tag = isset($settings['html_tag']) && in_array($settings['html_tag'], $allowed_tags, true)
            ? $settings['html_tag']
            : 'span';
        
        // Sanitize HTML tag
        $html_tag = sanitize_key($html_tag);
        
        // Add wrapper class for styling
        $wrapper_class = 'reading-time';
        if (!empty($custom_label)) {
            $wrapper_class .= ' label-' . esc_attr($label_position);
        }
        
        // Output the reading time with selected HTML tag
        echo '<' . esc_attr($html_tag) . ' class="' . esc_attr($wrapper_class) . '">' . implode('', $output_parts) . '</' . esc_attr($html_tag) . '>';
    }
    
    /**
     * Render widget output in the editor
     * Supports both old (_content_template) and new (content_template) Elementor versions
     */
    protected function content_template() {
        $this->render_content_template();
    }
    
    /**
     * Render widget output in the editor (legacy method for Elementor < 3.5)
     */
    protected function _content_template() {
        $this->render_content_template();
    }
    
    /**
     * Render widget output in the editor
     */
    private function render_content_template() {
        ?>
        <#
        var postId = elementor.config.document.id || 0;
        var minutes = 5; // Preview value
        var customLabel = settings.custom_label || '';
        var labelPosition = settings.label_position || 'after';
        var htmlTag = settings.html_tag || 'span';
        
        // Validate HTML tag
        var allowedTags = ['span', 'p', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        if (allowedTags.indexOf(htmlTag) === -1) {
            htmlTag = 'span';
        }
        
        // Build time display (always includes "min")
        var timeDisplay = minutes + ' min';
        
        // Build output parts (using normal space, no custom spacing)
        var outputParts = [];
        var wrapperClass = 'reading-time';
        
        if (customLabel && labelPosition === 'before') {
            outputParts.push('<span class="reading-time-label">' + customLabel + '</span> ');
        }
        
        outputParts.push('<span class="reading-time-value">' + timeDisplay + '</span>');
        
        if (customLabel && labelPosition === 'after') {
            outputParts.push(' <span class="reading-time-label">' + customLabel + '</span>');
        }
        
        if (customLabel) {
            wrapperClass += ' label-' + labelPosition;
        }
        #>
        <{{{ htmlTag }}} class="{{{ wrapperClass }}}">{{{ outputParts.join('') }}}</{{{ htmlTag }}}>
        <?php
    }
}

