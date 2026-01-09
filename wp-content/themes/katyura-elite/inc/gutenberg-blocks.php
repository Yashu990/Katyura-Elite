<?php
/**
 * Register Custom Gutenberg Blocks
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Hero Banner Block
 */
function katyura_elite_register_hero_block()
{

    // Check if Gutenberg is available
    if (!function_exists('register_block_type')) {
        return;
    }

    // Register Hero Banner block
    register_block_type('katyura-elite/hero-banner', array(
        'editor_script' => 'katyura-elite-blocks-editor',
        'editor_style' => 'katyura-elite-blocks-editor-style',
        'style' => 'katyura-elite-blocks-style',
        'render_callback' => 'katyura_elite_render_hero_block',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => 'ASTRA NOIR',
            ),
            'subtitle' => array(
                'type' => 'string',
                'default' => 'Introducing',
            ),
            'description' => array(
                'type' => 'string',
                'default' => 'Celestial Elegance. Limitless Luxury.',
            ),
            'buttonText' => array(
                'type' => 'string',
                'default' => 'Discover The Collection',
            ),
            'buttonLink' => array(
                'type' => 'string',
                'default' => '/collections/',
            ),
            'backgroundImage' => array(
                'type' => 'string',
                'default' => '',
            ),
            'backgroundImageId' => array(
                'type' => 'number',
                'default' => 0,
            ),
        ),
    ));
}
add_action('init', 'katyura_elite_register_hero_block');

/**
 * Render Hero Banner Block
 */
function katyura_elite_render_hero_block($attributes)
{

    $title = isset($attributes['title']) ? $attributes['title'] : 'ASTRA NOIR';
    $subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Introducing';
    $description = isset($attributes['description']) ? $attributes['description'] : 'Celestial Elegance. Limitless Luxury.';
    $button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : 'Discover The Collection';
    $button_link = isset($attributes['buttonLink']) ? $attributes['buttonLink'] : '/collections/';
    $bg_image = isset($attributes['backgroundImage']) ? $attributes['backgroundImage'] : '';

    // Build inline style for background image
    $inline_style = '';
    if (!empty($bg_image)) {
        $inline_style = sprintf('style="--hero-bg-image: url(%s);"', esc_url($bg_image));
    }

    ob_start();
    ?>

    <!-- Hero Banner Block -->
    <section class="hero katyura-hero-block" id="hero" <?php echo $inline_style; ?>>
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
            <h1 class="hero-subtitle">
                <?php echo esc_html($subtitle); ?>
            </h1>
            <h2 class="hero-title">
                <?php echo esc_html($title); ?>
            </h2>
            <p class="hero-description">
                <?php echo esc_html($description); ?>
            </p>
            <a href="<?php echo esc_url($button_link); ?>" class="btn btn-primary">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>
        <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="800">
            <span>
                <?php _e('Scroll', 'katyura-elite'); ?>
            </span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <?php
    return ob_get_clean();
}

/**
 * Enqueue block editor assets
 */
function katyura_elite_enqueue_block_editor_assets()
{

    wp_enqueue_script(
        'katyura-elite-blocks-editor',
        KATYURA_ELITE_URI . '/assets/js/blocks-editor.js',
        array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
        KATYURA_ELITE_VERSION,
        true
    );

    wp_enqueue_style(
        'katyura-elite-blocks-editor-style',
        KATYURA_ELITE_URI . '/assets/css/blocks-editor.css',
        array('wp-edit-blocks'),
        KATYURA_ELITE_VERSION
    );
}
add_action('enqueue_block_editor_assets', 'katyura_elite_enqueue_block_editor_assets');

/**
 * Enqueue block assets (frontend)
 */
function katyura_elite_enqueue_block_assets()
{

    wp_enqueue_style(
        'katyura-elite-blocks-style',
        KATYURA_ELITE_URI . '/assets/css/hero.css',
        array(),
        KATYURA_ELITE_VERSION
    );
}
add_action('enqueue_block_assets', 'katyura_elite_enqueue_block_assets');

/**
 * Add custom block category
 */
function katyura_elite_block_categories($categories)
{

    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'katyura-elite',
                'title' => __('KATYURA ELITE', 'katyura-elite'),
                'icon' => 'admin-appearance',
            ),
        )
    );
}
add_filter('block_categories_all', 'katyura_elite_block_categories', 10, 1);

/**
 * Register other custom blocks
 */
function katyura_elite_register_collection_grid_block()
{

    if (!function_exists('register_block_type')) {
        return;
    }

    // Featured Collections Block
    register_block_type('katyura-elite/featured-collections', array(
        'render_callback' => 'katyura_elite_render_featured_collections_block',
        'attributes' => array(
            'numberOfItems' => array(
                'type' => 'number',
                'default' => 4,
            ),
            'title' => array(
                'type' => 'string',
                'default' => 'Featured Collections',
            ),
            'subtitle' => array(
                'type' => 'string',
                'default' => 'Latest Masterpieces from Our Atelier',
            ),
        ),
    ));
}
add_action('init', 'katyura_elite_register_collection_grid_block');

/**
 * Render Featured Collections Block
 */
function katyura_elite_render_featured_collections_block($attributes)
{

    $number = isset($attributes['numberOfItems']) ? absint($attributes['numberOfItems']) : 4;
    $title = isset($attributes['title']) ? $attributes['title'] : 'Featured Collections';
    $subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Latest Masterpieces from Our Atelier';

    $featured_collections = katyura_elite_get_featured_collections($number);

    if (!$featured_collections->have_posts()) {
        return '';
    }

    ob_start();
    ?>

    <!-- Featured Collections Block -->
    <section class="featured-collections section katyura-featured-block" id="featured">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <p class="section-subtitle">
                    <?php echo esc_html($subtitle); ?>
                </p>
            </div>

            <div class="featured-grid">
                <?php
                $index = 0;
                $delay = 100;

                while ($featured_collections->have_posts()):
                    $featured_collections->the_post();
                    ?>
                    <div class="featured-item" data-aos="zoom-in" data-aos-delay="<?php echo esc_attr($delay); ?>">
                        <div class="featured-image-wrapper">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="featured-image"
                                    style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'katyura-collection')); ?>');">
                                </div>
                            <?php else: ?>
                                <div class="featured-image featured-<?php echo esc_attr($index + 1); ?>"></div>
                            <?php endif; ?>

                            <?php echo katyura_elite_get_collection_badge(); ?>
                        </div>
                        <div class="featured-info">
                            <h3 class="featured-title">
                                <?php the_title(); ?>
                            </h3>
                            <?php echo katyura_elite_get_collection_categories(); ?>
                            <div class="featured-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-text">
                                    <?php _e('View Collection', 'katyura-elite'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                    $index++;
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
 
 