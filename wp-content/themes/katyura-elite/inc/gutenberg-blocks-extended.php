<?php
/**
 * Additional Gutenberg Blocks - Signature Couture, Brand Essence, Newsletter
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Signature Couture Block
 */
function katyura_elite_register_signature_couture_block()
{

    if (!function_exists('register_block_type')) {
        return;
    }

    register_block_type('katyura-elite/signature-couture', array(
        'render_callback' => 'katyura_elite_render_signature_couture_block',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => 'Signature Couture',
            ),
            'subtitle' => array(
                'type' => 'string',
                'default' => 'Handcrafted Excellence in Every Stitch',
            ),
        ),
    ));
}
add_action('init', 'katyura_elite_register_signature_couture_block');

/**
 * Render Signature Couture Block
 */
function katyura_elite_render_signature_couture_block($attributes)
{

    $title = isset($attributes['title']) ? $attributes['title'] : 'Signature Couture';
    $subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Handcrafted Excellence in Every Stitch';

    $categories = get_terms(array(
        'taxonomy' => 'collection_category',
        'hide_empty' => false,
    ));

    if (!$categories || is_wp_error($categories)) {
        return '';
    }

    ob_start();
    ?>

    <!-- Signature Couture Block -->
    <section class="signature-couture section katyura-couture-block" id="signature">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <p class="section-subtitle">
                    <?php echo esc_html($subtitle); ?>
                </p>
            </div>

            <div class="couture-grid">
                <?php
                $delay = 100;
                foreach ($categories as $category):
                    $category_link = get_term_link($category);
                    $category_class = strtolower(str_replace(' ', '-', $category->name)) . '-collection';
                    ?>
                    <div class="couture-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr($delay); ?>">
                        <div class="couture-image-wrapper">
                            <div class="couture-image <?php echo esc_attr($category_class); ?>"></div>
                            <div class="couture-overlay">
                                <h3 class="couture-title">
                                    <?php echo esc_html($category->name); ?>
                                    <?php _e('Collection', 'katyura-elite'); ?>
                                </h3>
                                <p class="couture-description">
                                    <?php echo esc_html($category->description); ?>
                                </p>
                                <a href="<?php echo esc_url($category_link); ?>" class="btn btn-secondary">
                                    <?php _e('View Details', 'katyura-elite'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                    $delay += 100;
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}

/**
 * Register Brand Essence Block
 */
function katyura_elite_register_brand_essence_block()
{

    if (!function_exists('register_block_type')) {
        return;
    }

    register_block_type('katyura-elite/brand-essence', array(
        'render_callback' => 'katyura_elite_render_brand_essence_block',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => 'The Essence of KATYURA ELITE',
            ),
            'subtitle' => array(
                'type' => 'string',
                'default' => 'Luxury. Exclusivity. Artistry.',
            ),
            'description' => array(
                'type' => 'string',
                'default' => 'Each piece is a masterwork of couture craftsmanship, designed by Yogesh Katyura to celebrate the exceptional woman who demands nothing less than perfection.',
            ),
            'buttonText' => array(
                'type' => 'string',
                'default' => 'Learn More',
            ),
            'buttonLink' => array(
                'type' => 'string',
                'default' => '/about/',
            ),
        ),
    ));
}
add_action('init', 'katyura_elite_register_brand_essence_block');

/**
 * Render Brand Essence Block
 */
function katyura_elite_render_brand_essence_block($attributes)
{

    $title = isset($attributes['title']) ? $attributes['title'] : 'The Essence of KATYURA ELITE';
    $subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Luxury. Exclusivity. Artistry.';
    $description = isset($attributes['description']) ? $attributes['description'] : 'Each piece is a masterwork of couture craftsmanship, designed by Yogesh Katyura to celebrate the exceptional woman who demands nothing less than perfection.';
    $button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : 'Learn More';
    $button_link = isset($attributes['buttonLink']) ? $attributes['buttonLink'] : '/about/';

    ob_start();
    ?>

    <!-- Brand Essence Block -->
    <section class="brand-essence section katyura-essence-block" id="brand-essence">
        <div class="brand-essence-overlay"></div>
        <div class="container">
            <div class="brand-essence-content" data-aos="fade-up">
                <h2 class="brand-essence-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <div class="brand-essence-divider"></div>
                <p class="brand-essence-subtitle">
                    <?php echo esc_html($subtitle); ?>
                </p>
                <p class="brand-essence-description">
                    <?php echo esc_html($description); ?>
                </p>
                <a href="<?php echo esc_url($button_link); ?>" class="btn btn-light">
                    <?php echo esc_html($button_text); ?>
                </a>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}

/**
 * Register Newsletter Block
 */
function katyura_elite_register_newsletter_block()
{

    if (!function_exists('register_block_type')) {
        return;
    }

    register_block_type('katyura-elite/newsletter', array(
        'render_callback' => 'katyura_elite_render_newsletter_block',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => 'Join Our Exclusive Circle',
            ),
            'subtitle' => array(
                'type' => 'string',
                'default' => 'Be the first to discover new collections and receive private invitations',
            ),
        ),
    ));
}
add_action('init', 'katyura_elite_register_newsletter_block');

/**
 * Render Newsletter Block
 */
function katyura_elite_render_newsletter_block($attributes)
{

    $title = isset($attributes['title']) ? $attributes['title'] : 'Join Our Exclusive Circle';
    $subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Be the first to discover new collections and receive private invitations';

    ob_start();
    ?>

    <!-- Newsletter Block -->
    <section class="newsletter section katyura-newsletter-block" id="newsletter">
        <div class="container">
            <div class="newsletter-content" data-aos="fade-up">
                <h2 class="newsletter-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <p class="newsletter-subtitle">
                    <?php echo esc_html($subtitle); ?>
                </p>
                <?php echo do_shortcode('[katyura_newsletter]'); ?>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
