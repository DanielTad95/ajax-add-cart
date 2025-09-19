<?php
/**
 * Functions for N1 Interactive Casino Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function n1_interactive_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'n1_interactive_setup');

// Enqueue styles and scripts
function n1_interactive_scripts() {
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&family=Noto+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap', false);
    
    // Swiper CSS and JS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    
    wp_enqueue_style('n1-interactive-style', get_stylesheet_uri());
    
    // Add background pattern with correct URL
    $uploads_url = get_uploads_url();
    $custom_css = "
        body {
            background-image: url('{$uploads_url}/2025/09/bg-pattern-05.webp') !important;
        }
    ";
    wp_add_inline_style('n1-interactive-style', $custom_css);
    
    // Theme JS
    wp_enqueue_script('n1-interactive-js', get_template_directory_uri() . '/js/theme.js', array('swiper-js'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'n1_interactive_scripts');

// Remove WordPress auto-generated contain-intrinsic-size styles
function remove_contain_intrinsic_size_styles() {
    // Remove the wp_img_tag_add_loading_optimization_attrs filter that adds contain-intrinsic-size
    remove_filter('wp_img_tag_add_loading_optimization_attrs', 'wp_img_tag_add_loading_optimization_attrs', 10);
    
    // Also remove the action that prints the styles to head
    remove_action('wp_head', 'wp_print_media_query_styles');
    remove_action('wp_footer', 'wp_print_media_query_styles');
}
add_action('init', 'remove_contain_intrinsic_size_styles');

// Remove speculative loading (speculation rules)
function remove_speculative_loading() {
    remove_action('wp_footer', 'wp_print_speculation_rules');
}
add_action('init', 'remove_speculative_loading');

// Helper function to get uploads URL
function get_uploads_url() {
    $upload_dir = wp_upload_dir();
    return $upload_dir['baseurl'];
}

// Register custom post type for slots
function register_slots_post_type() {
    $args = array(
        'public' => true,
        'label' => 'Slots',
        'labels' => array(
            'name' => 'Slots',
            'singular_name' => 'Slot',
            'add_new' => 'Add New Slot',
            'add_new_item' => 'Add New Slot',
            'edit_item' => 'Edit Slot',
            'new_item' => 'New Slot',
            'view_item' => 'View Slot',
            'search_items' => 'Search Slots',
            'not_found' => 'No slots found',
            'not_found_in_trash' => 'No slots found in trash'
        ),
        'supports' => array('title', 'thumbnail', 'excerpt', 'editor'),
        'has_archive' => true,
        'menu_icon' => 'dashicons-games',
        'show_in_rest' => true,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'slots'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 5
    );
    register_post_type('slot', $args);
}
add_action('init', 'register_slots_post_type');

// AJAX handler for adding new slot with image upload
function add_new_slot_ajax() {
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'slot_nonce')) {
        wp_die('Security check failed');
    }
    
    $slot_name = sanitize_text_field($_POST['slot_name']);
    
    if (empty($slot_name)) {
        wp_send_json_error('Slot name is required');
    }
    
    // Create new post
    $post_id = wp_insert_post(array(
        'post_title' => $slot_name,
        'post_type' => 'slot',
        'post_status' => 'publish'
    ));
    
    if ($post_id) {
        // Handle image upload
        if (!empty($_FILES['slot_image'])) {
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');
            
            $attachment_id = media_handle_upload('slot_image', $post_id);
            
            if (!is_wp_error($attachment_id)) {
                // Set as featured image
                set_post_thumbnail($post_id, $attachment_id);
                
                // Generate short alt text from filename
                $filename = $_FILES['slot_image']['name'];
                $alt_text = generate_short_alt_from_filename($filename);
                
                // Update attachment alt text
                update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt_text);
            }
        }
        
        wp_send_json_success(array(
            'message' => 'Slot added successfully!',
            'post_id' => $post_id,
            'slot_name' => $slot_name
        ));
    } else {
        wp_send_json_error('Failed to create slot');
    }
}
add_action('wp_ajax_add_slot', 'add_new_slot_ajax');
add_action('wp_ajax_nopriv_add_slot', 'add_new_slot_ajax');

// Helper function to generate short alt text from filename
function generate_short_alt_from_filename($filename) {
    // Remove file extension
    $name = pathinfo($filename, PATHINFO_FILENAME);
    
    // Replace common separators with spaces
    $name = str_replace(['_', '-', '.'], ' ', $name);
    
    // Remove excessive numbers (but keep meaningful ones)
    $name = preg_replace('/\b\d{3,}\b/', '', $name); // Remove 3+ digit numbers
    $name = preg_replace('/\d+x\d+/', '', $name); // Remove dimensions like 300x200
    
    // Remove special characters but keep letters, numbers, and spaces
    $name = preg_replace('/[^a-zA-Z0-9\s]/', '', $name);
    
    // Clean up multiple spaces
    $name = preg_replace('/\s+/', ' ', $name);
    
    // Convert to lowercase and trim
    $name = trim(strtolower($name));
    
    // Capitalize first letter of each word
    $name = ucwords($name);
    
    // Limit to 3-4 words maximum for short alt
    $words = explode(' ', $name);
    $words = array_filter($words, function($word) {
        return strlen(trim($word)) > 1; // Remove single characters
    });
    
    if (count($words) > 4) {
        $words = array_slice($words, 0, 4);
    }
    
    $alt_text = implode(' ', $words);
    
    // If result is empty or too short, use generic alt based on filename
    if (empty($alt_text) || strlen($alt_text) < 3) {
        // Try to extract at least something meaningful
        $original_name = pathinfo($filename, PATHINFO_FILENAME);
        if (preg_match('/[a-zA-Z]+/', $original_name, $matches)) {
            $alt_text = ucfirst(strtolower($matches[0])) . ' Slot';
        } else {
            $alt_text = 'Game Slot';
        }
    }
    
    return $alt_text;
}

// Function to update alt attributes for existing attachments
function update_existing_alt_attributes() {
    // Get all attachments that don't have alt text
    $attachments = get_posts(array(
        'post_type' => 'attachment',
        'post_mime_type' => 'image',
        'posts_per_page' => -1,
        'meta_query' => array(
            'relation' => 'OR',
            array(
                'key' => '_wp_attachment_image_alt',
                'compare' => 'NOT EXISTS'
            ),
            array(
                'key' => '_wp_attachment_image_alt',
                'value' => '',
                'compare' => '='
            )
        )
    ));
    
    foreach ($attachments as $attachment) {
        $filename = get_post_meta($attachment->ID, '_wp_attached_file', true);
        if ($filename) {
            $filename = basename($filename);
            $alt_text = generate_short_alt_from_filename($filename);
            update_post_meta($attachment->ID, '_wp_attachment_image_alt', $alt_text);
        }
    }
}

// Run this function once to update existing images
// Uncomment the line below to run it once, then comment it back
// add_action('init', 'update_existing_alt_attributes');

// AJAX handler for deleting slot
function delete_slot_ajax() {
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'slot_nonce')) {
        wp_die('Security check failed');
    }
    
    $post_id = intval($_POST['post_id']);
    
    if (wp_delete_post($post_id, true)) {
        wp_send_json_success('Slot deleted successfully!');
    } else {
        wp_send_json_error('Failed to delete slot');
    }
}
add_action('wp_ajax_delete_slot', 'delete_slot_ajax');
add_action('wp_ajax_nopriv_delete_slot', 'delete_slot_ajax');

// Add AJAX URL and nonce to frontend
function add_ajax_data() {
    wp_localize_script('n1-interactive-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('slot_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'add_ajax_data');

// Remove admin bar for cleaner preview
function remove_admin_bar() {
    return false;
}
add_filter('show_admin_bar', 'remove_admin_bar');
?>