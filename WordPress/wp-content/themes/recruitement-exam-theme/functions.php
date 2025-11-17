<?php
/**
 * Recruitement Exam Theme Functions
 *
 * @package Recruitement_Exam_Theme
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function recruitement_exam_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'recruitement-exam-theme'),
        'footer'  => __('Footer Menu', 'recruitement-exam-theme'),
    ));

    // Set content width
    $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'recruitement_exam_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function recruitement_exam_theme_scripts() {
    // Enqueue main stylesheet (required for theme activation)
    wp_enqueue_style(
        'recruitement-exam-theme-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    // Enqueue additional CSS from assets folder
    wp_enqueue_style(
        'recruitement-exam-theme-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        array('recruitement-exam-theme-style'),
        wp_get_theme()->get('Version')
    );

    // Enqueue jQuery (WordPress includes it)
    wp_enqueue_script('jquery');

    // Enqueue scripts
    wp_enqueue_script(
        'recruitement-exam-theme-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );

    // Localize script for AJAX
    wp_localize_script('recruitement-exam-theme-script', 'themeData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('theme_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'recruitement_exam_theme_scripts');

/**
 * Register Widget Areas
 */
function recruitement_exam_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'recruitement-exam-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'recruitement-exam-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'recruitement-exam-theme'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in your footer.', 'recruitement-exam-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'recruitement_exam_theme_widgets_init');

/**
 * Register Custom Post Types
 */
function recruitement_exam_theme_register_post_types() {
    // Mental Health Challenges
    register_post_type('mental_health_challenge', array(
        'labels' => array(
            'name'               => __('Mental Health Challenges', 'recruitement-exam-theme'),
            'singular_name'      => __('Mental Health Challenge', 'recruitement-exam-theme'),
            'add_new'            => __('Add New', 'recruitement-exam-theme'),
            'add_new_item'       => __('Add New Challenge', 'recruitement-exam-theme'),
            'edit_item'          => __('Edit Challenge', 'recruitement-exam-theme'),
            'new_item'           => __('New Challenge', 'recruitement-exam-theme'),
            'view_item'          => __('View Challenge', 'recruitement-exam-theme'),
            'search_items'       => __('Search Challenges', 'recruitement-exam-theme'),
            'not_found'          => __('No challenges found', 'recruitement-exam-theme'),
            'not_found_in_trash' => __('No challenges found in Trash', 'recruitement-exam-theme'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-heart',
        'rewrite'      => array('slug' => 'challenges'),
    ));

    // Therapy Values
    register_post_type('therapy_value', array(
        'labels' => array(
            'name'               => __('Therapy Values', 'recruitement-exam-theme'),
            'singular_name'      => __('Therapy Value', 'recruitement-exam-theme'),
            'add_new'            => __('Add New', 'recruitement-exam-theme'),
            'add_new_item'       => __('Add New Value', 'recruitement-exam-theme'),
            'edit_item'          => __('Edit Value', 'recruitement-exam-theme'),
            'new_item'           => __('New Value', 'recruitement-exam-theme'),
            'view_item'          => __('View Value', 'recruitement-exam-theme'),
            'search_items'       => __('Search Values', 'recruitement-exam-theme'),
            'not_found'          => __('No values found', 'recruitement-exam-theme'),
            'not_found_in_trash' => __('No values found in Trash', 'recruitement-exam-theme'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-star-filled',
        'rewrite'      => array('slug' => 'values'),
    ));
}
add_action('init', 'recruitement_exam_theme_register_post_types');

/**
 * Register Custom Taxonomies
 */
function recruitement_exam_theme_register_taxonomies() {
    // Category for Therapy Values
    register_taxonomy('value_category', 'therapy_value', array(
        'labels' => array(
            'name'              => __('Value Categories', 'recruitement-exam-theme'),
            'singular_name'     => __('Value Category', 'recruitement-exam-theme'),
            'search_items'      => __('Search Categories', 'recruitement-exam-theme'),
            'all_items'         => __('All Categories', 'recruitement-exam-theme'),
            'edit_item'         => __('Edit Category', 'recruitement-exam-theme'),
            'update_item'       => __('Update Category', 'recruitement-exam-theme'),
            'add_new_item'      => __('Add New Category', 'recruitement-exam-theme'),
            'new_item_name'     => __('New Category Name', 'recruitement-exam-theme'),
            'menu_name'         => __('Categories', 'recruitement-exam-theme'),
        ),
        'hierarchical' => true,
        'show_ui'      => true,
        'show_admin_column' => true,
        'query_var'    => true,
        'rewrite'      => array('slug' => 'value-category'),
    ));
}
add_action('init', 'recruitement_exam_theme_register_taxonomies');

/**
 * Add Custom Meta Boxes
 */
function recruitement_exam_theme_add_meta_boxes() {
    add_meta_box(
        'challenge_meta',
        __('Challenge Details', 'recruitement-exam-theme'),
        'recruitement_exam_theme_challenge_meta_callback',
        'mental_health_challenge',
        'normal',
        'high'
    );

    add_meta_box(
        'value_meta',
        __('Value Details', 'recruitement-exam-theme'),
        'recruitement_exam_theme_value_meta_callback',
        'therapy_value',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'recruitement_exam_theme_add_meta_boxes');

/**
 * Challenge Meta Box Callback
 */
function recruitement_exam_theme_challenge_meta_callback($post) {
    wp_nonce_field('save_challenge_meta', 'challenge_meta_nonce');
    $icon = get_post_meta($post->ID, '_challenge_icon', true);
    $order = get_post_meta($post->ID, '_challenge_order', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="challenge_icon"><?php _e('Icon', 'recruitement-exam-theme'); ?></label></th>
            <td><input type="text" id="challenge_icon" name="challenge_icon" value="<?php echo esc_attr($icon); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="challenge_order"><?php _e('Order', 'recruitement-exam-theme'); ?></label></th>
            <td><input type="number" id="challenge_order" name="challenge_order" value="<?php echo esc_attr($order); ?>" min="0" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Value Meta Box Callback
 */
function recruitement_exam_theme_value_meta_callback($post) {
    wp_nonce_field('save_value_meta', 'value_meta_nonce');
    $icon = get_post_meta($post->ID, '_value_icon', true);
    $order = get_post_meta($post->ID, '_value_order', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="value_icon"><?php _e('Icon', 'recruitement-exam-theme'); ?></label></th>
            <td><input type="text" id="value_icon" name="value_icon" value="<?php echo esc_attr($icon); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="value_order"><?php _e('Order', 'recruitement-exam-theme'); ?></label></th>
            <td><input type="number" id="value_order" name="value_order" value="<?php echo esc_attr($order); ?>" min="0" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Save Meta Box Data
 */
function recruitement_exam_theme_save_meta_boxes($post_id) {
    // Check nonces
    if (!isset($_POST['challenge_meta_nonce']) && !isset($_POST['value_meta_nonce'])) {
        return;
    }

    // Challenge meta
    if (isset($_POST['challenge_meta_nonce']) && wp_verify_nonce($_POST['challenge_meta_nonce'], 'save_challenge_meta')) {
        if (isset($_POST['challenge_icon'])) {
            update_post_meta($post_id, '_challenge_icon', sanitize_text_field($_POST['challenge_icon']));
        }
        if (isset($_POST['challenge_order'])) {
            update_post_meta($post_id, '_challenge_order', intval($_POST['challenge_order']));
        }
    }

    // Value meta
    if (isset($_POST['value_meta_nonce']) && wp_verify_nonce($_POST['value_meta_nonce'], 'save_value_meta')) {
        if (isset($_POST['value_icon'])) {
            update_post_meta($post_id, '_value_icon', sanitize_text_field($_POST['value_icon']));
        }
        if (isset($_POST['value_order'])) {
            update_post_meta($post_id, '_value_order', intval($_POST['value_order']));
        }
    }
}
add_action('save_post', 'recruitement_exam_theme_save_meta_boxes');

/**
 * Customizer Settings
 */
function recruitement_exam_theme_customize_register($wp_customize) {
    // Add Section
    $wp_customize->add_section('theme_colors', array(
        'title'    => __('Theme Colors', 'recruitement-exam-theme'),
        'priority' => 30,
    ));

    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#8B6F47',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'    => __('Primary Color', 'recruitement-exam-theme'),
        'section'  => 'theme_colors',
        'settings' => 'primary_color',
    )));

    // Header Settings
    $wp_customize->add_section('header_settings', array(
        'title'    => __('Header Settings', 'recruitement-exam-theme'),
        'priority' => 40,
    ));

    $wp_customize->add_setting('location_text', array(
        'default'           => 'Riyadh, Saudi Arabia',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('location_text', array(
        'label'    => __('Location Text', 'recruitement-exam-theme'),
        'section'  => 'header_settings',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('promotional_text', array(
        'default'           => 'Enjoy up to 50% off on your first trip!',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('promotional_text', array(
        'label'    => __('Promotional Text', 'recruitement-exam-theme'),
        'section'  => 'header_settings',
        'type'     => 'text',
    ));
}
add_action('customize_register', 'recruitement_exam_theme_customize_register');

/**
 * Helper Function: Get Mental Health Challenges
 */
function get_mental_health_challenges($limit = 6) {
    $args = array(
        'post_type'      => 'mental_health_challenge',
        'posts_per_page' => $limit,
        'meta_key'       => '_challenge_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    );
    return new WP_Query($args);
}

/**
 * Helper Function: Get Therapy Values
 */
function get_therapy_values($limit = 10, $category = '') {
    $args = array(
        'post_type'      => 'therapy_value',
        'posts_per_page' => $limit,
        'meta_key'       => '_value_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    );

    if (!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'value_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    return new WP_Query($args);
}

/**
 * Add Theme Support for Elementor
 */
function recruitement_exam_theme_elementor_support() {
    // Check if Elementor is installed and activated
    if (did_action('elementor/loaded')) {
        add_theme_support('elementor');
    }
}
add_action('after_setup_theme', 'recruitement_exam_theme_elementor_support');

/**
 * Security: Remove WordPress Version
 */
function recruitement_exam_theme_remove_version() {
    return '';
}
add_filter('the_generator', 'recruitement_exam_theme_remove_version');

/**
 * Security: Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Clean up wp_head
 */
function recruitement_exam_theme_clean_head() {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
}
add_action('init', 'recruitement_exam_theme_clean_head');

