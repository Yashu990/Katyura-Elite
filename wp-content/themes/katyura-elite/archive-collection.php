<?php
/**
 * Collection Archive Template
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

get_template_part('templates/header');
?>

<!-- Page Hero -->
<section class="page-hero collections-hero">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content" data-aos="fade-up">
        <h1 class="page-hero-title">
            <?php
            if (is_tax('collection_category')) {
                single_term_title();
                echo ' ' . __('Collection', 'katyura-elite');
            } else {
                _e('Our Collections', 'katyura-elite');
            }
            ?>
        </h1>
        <p class="page-hero-subtitle">
            <?php _e('Timeless Elegance, Crafted to Perfection', 'katyura-elite'); ?>
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="filter-controls" data-aos="fade-up">
            <button class="filter-btn <?php echo !is_tax() ? 'active' : ''; ?>"
                onclick="window.location.href='<?php echo esc_url(get_post_type_archive_link('collection')); ?>'">
                <?php _e('All Collections', 'katyura-elite'); ?>
            </button>

            <?php
            $categories = get_terms(array(
                'taxonomy' => 'collection_category',
                'hide_empty' => true,
            ));

            if ($categories && !is_wp_error($categories)):
                foreach ($categories as $category):
                    $is_active = is_tax('collection_category', $category->slug);
                    ?>
                    <button class="filter-btn <?php echo $is_active ? 'active' : ''; ?>"
                        onclick="window.location.href='<?php echo esc_url(get_term_link($category)); ?>'">
                        <?php echo esc_html($category->name); ?>
                    </button>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Collections Grid -->
<section class="collections-section section">
    <div class="container">
        <div class="collections-grid" id="collections-grid">
            <?php
            if (have_posts()):
                $delay = 0;

                while (have_posts()):
                    the_post();
                    $terms = get_the_terms(get_the_ID(), 'collection_category');
                    $category_slug = $terms && !is_wp_error($terms) ? $terms[0]->slug : 'all';
                    ?>

                    <!-- Collection Item -->
                    <div class="collection-item" data-category="<?php echo esc_attr($category_slug); ?>" data-aos="fade-up"
                        data-aos-delay="<?php echo esc_attr($delay); ?>">
                        <div class="collection-image-wrapper">
                            <?php if (has_post_thumbnail()): ?>
                                <div class="collection-image"
                                    style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'katyura-collection')); ?>');">
                                </div>
                            <?php else: ?>
                                <div class="collection-image"
                                    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);"></div>
                            <?php endif; ?>

                            <?php echo katyura_elite_get_collection_badge(); ?>

                            <div class="collection-quick-view" onclick="window.location.href='<?php the_permalink(); ?>'">
                                <i class="fas fa-search-plus"></i>
                                <span>
                                    <?php _e('Quick View', 'katyura-elite'); ?>
                                </span>
                            </div>
                        </div>

                        <div class="collection-info">
                            <?php
                            if ($terms && !is_wp_error($terms)):
                                echo '<span class="collection-category">' . esc_html($terms[0]->name) . ' ' . __('Collection', 'katyura-elite') . '</span>';
                            endif;
                            ?>

                            <h3 class="collection-title">
                                <?php the_title(); ?>
                            </h3>

                            <p class="collection-description">
                                <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                            </p>

                            <div class="collection-meta">
                                <?php echo katyura_elite_get_collection_price(); ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-text">
                                    <?php _e('Inquire', 'katyura-elite'); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <?php
                    $delay = ($delay + 100) % 400; // Reset every 4 items
                endwhile;
                ?>

            </div>

            <!-- Pagination -->
            <div class="load-more-section" data-aos="fade-up">
                <?php katyura_elite_pagination(); ?>
            </div>

            <?php
            else:
                ?>
            <div class="no-results">
                <h2>
                    <?php _e('No Collections Found', 'katyura-elite'); ?>
                </h2>
                <p>
                    <?php _e('No collections are currently available in this category. Please check back soon.', 'katyura-elite'); ?>
                </p>
                <a href="<?php echo esc_url(get_post_type_archive_link('collection')); ?>" class="btn btn-primary">
                    <?php _e('View All Collections', 'katyura-elite'); ?>
                </a>
            </div>
            <?php
            endif;
            ?>

    </div>
</section>

<?php
get_template_part('templates/footer');
