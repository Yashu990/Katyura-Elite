<?php
/**
 * Enqueue Scripts and Styles
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue theme styles
 */
function katyura_elite_enqueue_styles()
{

    // Google Fonts
    wp_enqueue_style(
        'katyura-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@200;300;400;500;600;700&display=swap',
        array(),
        null
    );

    // AOS Animation Library CSS
    wp_enqueue_style(
        'aos-css',
        'https://unpkg.com/aos@2.3.1/dist/aos.css',
        array(),
        '2.3.1'
    );

    // Swiper Slider CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11.0.0'
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );

    // Main theme stylesheet
    wp_enqueue_style(
        'katyura-elite-style',
        KATYURA_ELITE_URI . '/assets/css/style.css',
        array(),
        KATYURA_ELITE_VERSION
    );

    // Collections page styles
    if (is_page_template('templates/page-collections.php') || is_post_type_archive('collection') || is_tax('collection_category')) {
        wp_enqueue_style(
            'katyura-elite-collections',
            KATYURA_ELITE_URI . '/assets/css/collections.css',
            array('katyura-elite-style'),
            KATYURA_ELITE_VERSION
        );
    }

    // About page styles
    if (is_page_template('templates/page-about.php')) {
        wp_enqueue_style(
            'katyura-elite-about',
            KATYURA_ELITE_URI . '/assets/css/about.css',
            array('katyura-elite-style'),
            KATYURA_ELITE_VERSION
        );
    }

    // WordPress default stylesheet (required)
    wp_enqueue_style(
        'katyura-elite-wordpress',
        get_stylesheet_uri(),
        array(),
        KATYURA_ELITE_VERSION
    );

}
add_action('wp_enqueue_scripts', 'katyura_elite_enqueue_styles');

/**
 * Enqueue theme scripts
 */
function katyura_elite_enqueue_scripts()
{

    // AOS Animation Library JS
    wp_enqueue_script(
        'aos-js',
        'https://unpkg.com/aos@2.3.1/dist/aos.js',
        array(),
        '2.3.1',
        true
    );

    // Swiper Slider JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11.0.0',
        true
    );

    // Main theme JavaScript
    wp_enqueue_script(
        'katyura-elite-main',
        KATYURA_ELITE_URI . '/assets/js/main.js',
        array('jquery', 'aos-js', 'swiper-js'),
        KATYURA_ELITE_VERSION,
        true
    );

    // Collections page script
    if (is_page_template('templates/page-collections.php') || is_post_type_archive('collection') || is_tax('collection_category')) {
        wp_enqueue_script(
            'katyura-elite-collections',
            KATYURA_ELITE_URI . '/assets/js/collections.js',
            array('jquery', 'katyura-elite-main'),
            KATYURA_ELITE_VERSION,
            true
        );
    }

    // About page script
    if (is_page_template('templates/page-about.php')) {
        wp_enqueue_script(
            'katyura-elite-about',
            KATYURA_ELITE_URI . '/assets/js/about.js',
            array('jquery', 'katyura-elite-main', 'swiper-js'),
            KATYURA_ELITE_VERSION,
            true
        );
    }

    // Localize script for AJAX
    wp_localize_script('katyura-elite-main', 'katyuraElite', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('katyura-elite-nonce'),
        'themeUrl' => KATYURA_ELITE_URI,
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

}
add_action('wp_enqueue_scripts', 'katyura_elite_enqueue_scripts');

/**
 * Enqueue admin styles
 */
function katyura_elite_admin_styles()
{

    wp_enqueue_style(
        'katyura-elite-admin',
        KATYURA_ELITE_URI . '/assets/css/admin.css',
        array(),
        KATYURA_ELITE_VERSION
    );

}
add_action('admin_enqueue_scripts', 'katyura_elite_admin_styles');

/**
 * Enqueue Gutenberg editor styles
 */
function katyura_elite_editor_styles()
{

    // Add editor styles
    add_editor_style(array(
        'assets/css/editor-style.css',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@200;300;400;500;600;700&display=swap'
    ));

}
add_action('after_setup_theme', 'katyura_elite_editor_styles');

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Add async/defer attributes to scripts
 */
function katyura_elite_async_scripts($tag, $handle, $src)
{

    // Scripts to async load
    $async_scripts = array('aos-js', 'swiper-js');

    if (in_array($handle, $async_scripts)) {
        return '<script src="' . $src . '" async></script>' . "\n";
    }

    return $tag;
}
add_filter('script_loader_tag', 'katyura_elite_async_scripts', 10, 3);

/**
 * Preload critical assets
 */
function katyura_elite_preload_assets()
{

    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://unpkg.com">' . "\n";
    echo '<link rel="preconnect" href="https://cdn.jsdelivr.net">' . "\n";

}
add_action('wp_head', 'katyura_elite_preload_assets', 1);
