<?php
/**
 * KATYURA ELITE Theme Functions
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Theme version
define('KATYURA_ELITE_VERSION', '1.0.0');

// Theme directory path
define('KATYURA_ELITE_DIR', get_template_directory());

// Theme directory URI
define('KATYURA_ELITE_URI', get_template_directory_uri());

/**
 * Load theme functions
 */
require_once KATYURA_ELITE_DIR . '/inc/enqueue-scripts.php';
require_once KATYURA_ELITE_DIR . '/inc/custom-post-types.php';
require_once KATYURA_ELITE_DIR . '/inc/theme-functions.php';
require_once KATYURA_ELITE_DIR . '/inc/gutenberg-blocks.php';
require_once KATYURA_ELITE_DIR . '/inc/gutenberg-blocks-extended.php';

/**
 * Theme Setup
 */
function katyura_elite_setup()
{

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');

    // Set default thumbnail size
    set_post_thumbnail_size(800, 600, true);

    // Add custom image sizes
    add_image_size('katyura-hero', 1920, 1080, true);
    add_image_size('katyura-collection', 800, 1000, true);
    add_image_size('katyura-gallery', 600, 600, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'katyura-elite'),
        'footer' => __('Footer Menu', 'katyura-elite'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Add support for custom header
    add_theme_support('custom-header', array(
        'default-image' => '',
        'width' => 1920,
        'height' => 1080,
        'flex-height' => true,
        'flex-width' => true,
        'header-text' => false,
    ));

    // Add support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'f8f6f4',
    ));

    // Add support for Gutenberg wide images
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for WooCommerce (if needed in future)
    // add_theme_support( 'woocommerce' );

}
add_action('after_setup_theme', 'katyura_elite_setup');

/**
 * Set the content width in pixels
 */
function katyura_elite_content_width()
{
    $GLOBALS['content_width'] = apply_filters('katyura_elite_content_width', 1400);
}
add_action('after_setup_theme', 'katyura_elite_content_width', 0);

/**
 * Register widget areas
 */
function katyura_elite_widgets_init()
{

    register_sidebar(array(
        'name' => __('Footer - Column 1', 'katyura-elite'),
        'id' => 'footer-1',
        'description' => __('Add widgets here to appear in the first footer column.', 'katyura-elite'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Footer - Column 2', 'katyura-elite'),
        'id' => 'footer-2',
        'description' => __('Add widgets here to appear in the second footer column.', 'katyura-elite'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-title">',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => __('Footer - Column 3', 'katyura-elite'),
        'id' => 'footer-3',
        'description' => __('Add widgets here to appear in the third footer column.', 'katyura-elite'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-title">',
        'after_title' => '</h3>',
    ));

}
add_action('widgets_init', 'katyura_elite_widgets_init');

/**
 * Excerpt length
 */
function katyura_elite_excerpt_length($length)
{
    return 30;
}
add_filter('excerpt_length', 'katyura_elite_excerpt_length', 999);

/**
 * Excerpt more
 */
function katyura_elite_excerpt_more($more)
{
    return '...';
}
add_filter('excerpt_more', 'katyura_elite_excerpt_more');

/**
 * Add body classes
 */
function katyura_elite_body_classes($classes)
{

    // Add class if sidebar is active
    if (is_active_sidebar('sidebar-1')) {
        $classes[] = 'has-sidebar';
    }

    // Add class for single collection
    if (is_singular('collection')) {
        $classes[] = 'single-collection';
    }

    return $classes;
}
add_filter('body_class', 'katyura_elite_body_classes');

/**
 * Custom Walker for Navigation Menu
 */
class Katyura_Elite_Walker_Nav_Menu extends Walker_Nav_Menu
{

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {

        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'nav-item';

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';
        $atts['class'] = 'nav-link';

        if ($item->current) {
            $atts['class'] .= ' active';
        }

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);
        $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

/**
 * Pagination function
 */
function katyura_elite_pagination()
{

    if (is_singular()) {
        return;
    }

    global $wp_query;

    if ($wp_query->max_num_pages <= 1) {
        return;
    }

    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
    $max = intval($wp_query->max_num_pages);

    if ($paged >= 1) {
        $links[] = $paged;
    }

    if ($paged >= 3) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }

    if (($paged + 2) <= $max) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }

    echo '<div class="pagination">';

    if (get_previous_posts_link()) {
        printf('<a href="%s" class="pagination-prev"><i class="fas fa-chevron-left"></i></a>', get_previous_posts_page_link());
    }

    if (!in_array(1, $links)) {
        $class = 1 == $paged ? ' active' : '';
        printf('<a href="%s" class="pagination-link%s">%s</a>', esc_url(get_pagenum_link(1)), $class, '1');

        if (!in_array(2, $links)) {
            echo '<span class="pagination-ellipsis">...</span>';
        }
    }

    sort($links);
    foreach ((array) $links as $link) {
        $class = $paged == $link ? ' active' : '';
        printf('<a href="%s" class="pagination-link%s">%s</a>', esc_url(get_pagenum_link($link)), $class, $link);
    }

    if (!in_array($max, $links)) {
        if (!in_array($max - 1, $links)) {
            echo '<span class="pagination-ellipsis">...</span>';
        }

        $class = $paged == $max ? ' active' : '';
        printf('<a href="%s" class="pagination-link%s">%s</a>', esc_url(get_pagenum_link($max)), $class, $max);
    }

    if (get_next_posts_link()) {
        printf('<a href="%s" class="pagination-next"><i class="fas fa-chevron-right"></i></a>', get_next_posts_page_link());
    }

    echo '</div>';
}
