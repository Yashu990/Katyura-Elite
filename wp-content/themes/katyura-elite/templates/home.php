<?php
/**
 * Template Name: Homepage
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

get_template_part('templates/header');
?>

<!-- Hero Banner -->
<section class="hero" id="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
        <h1 class="hero-subtitle">
            <?php _e('Introducing', 'katyura-elite'); ?>
        </h1>
        <h2 class="hero-title">
            <?php echo get_theme_mod('katyura_hero_title', 'ASTRA NOIR'); ?>
        </h2>
        <p class="hero-description">
            <?php echo get_theme_mod('katyura_hero_subtitle', 'Celestial Elegance. Limitless Luxury.'); ?>
        </p>
        <a href="<?php echo esc_url(get_post_type_archive_link('collection')); ?>" class="btn btn-primary">
            <?php _e('Discover The Collection', 'katyura-elite'); ?>
        </a>
    </div>
    <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="800">
        <span>
            <?php _e('Scroll', 'katyura-elite'); ?>
        </span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Signature Couture Section -->
<section class="signature-couture section" id="signature">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">
                <?php _e('Signature Couture', 'katyura-elite'); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e('Handcrafted Excellence in Every Stitch', 'katyura-elite'); ?>
            </p>
        </div>

        <div class="couture-grid">
            <?php
            // Get collection categories
            $categories = get_terms(array(
                'taxonomy' => 'collection_category',
                'hide_empty' => false,
            ));

            if ($categories && !is_wp_error($categories)):
                $delay = 100;
                foreach ($categories as $category):
                    $category_link = get_term_link($category);
                    $term_id = $category->term_id;

                    // Get featured image for category (if using ACF or similar)
                    $category_class = strtolower(str_replace(' ', '-', $category->name)) . '-collection';
                    ?>
                    <!-- <?php echo esc_html($category->name); ?> Collection -->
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
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Brand Essence Section -->
<section class="brand-essence section" id="brand-essence">
    <div class="brand-essence-overlay"></div>
    <div class="container">
        <div class="brand-essence-content" data-aos="fade-up">
            <h2 class="brand-essence-title">
                <?php _e('The Essence of KATYURA ELITE', 'katyura-elite'); ?>
            </h2>
            <div class="brand-essence-divider"></div>
            <p class="brand-essence-subtitle">
                <?php _e('Luxury. Exclusivity. Artistry.', 'katyura-elite'); ?>
            </p>
            <p class="brand-essence-description">
                <?php echo get_theme_mod('katyura_brand_essence_text', __('Each piece is a masterwork of couture craftsmanship, designed by Yogesh Katyura to celebrate the exceptional woman who demands nothing less than perfection.', 'katyura-elite')); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn-light">
                <?php _e('Learn More', 'katyura-elite'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Featured Collections Section -->
<section class="featured-collections section" id="featured">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">
                <?php _e('Featured Collections', 'katyura-elite'); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e('Latest Masterpieces from Our Atelier', 'katyura-elite'); ?>
            </p>
        </div>

        <div class="featured-grid">
            <?php
            // Get featured collections
            $featured_collections = katyura_elite_get_featured_collections(4);

            if ($featured_collections->have_posts()):
                $index = 0;
                $delay = 100;

                while ($featured_collections->have_posts()):
                    $featured_collections->the_post();
                    $limited = get_post_meta(get_the_ID(), '_collection_limited_edition', true);
                    ?>
                    <!-- Collection Item -->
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
                                <button class="btn-icon" onclick="openLightbox(<?php echo esc_js($index); ?>)">
                                    <i class="fas fa-search-plus"></i>
                                </button>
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
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter section" id="newsletter">
    <div class="container">
        <div class="newsletter-content" data-aos="fade-up">
            <h2 class="newsletter-title">
                <?php _e('Join Our Exclusive Circle', 'katyura-elite'); ?>
            </h2>
            <p class="newsletter-subtitle">
                <?php _e('Be the first to discover new collections and receive private invitations', 'katyura-elite'); ?>
            </p>
            <?php echo do_shortcode('[katyura_newsletter]'); ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightbox">
    <div class="lightbox-overlay" onclick="closeLightbox()"></div>
    <div class="lightbox-content">
        <button class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </button>
        <button class="lightbox-prev" onclick="prevImage()">
            <i class="fas fa-chevron-left"></i>
        </button>
        <img src="" alt="<?php esc_attr_e('Collection Image', 'katyura-elite'); ?>" class="lightbox-image"
            id="lightbox-image">
        <button class="lightbox-next" onclick="nextImage()">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<?php
get_template_part('templates/footer');
