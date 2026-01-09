<?php
/**
 * Template Name: About Page
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

get_template_part('templates/header');
?>

<!-- Page Hero -->
<section class="page-hero about-hero">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content" data-aos="fade-up">
        <h1 class="page-hero-title">
            <?php the_title(); ?>
        </h1>
        <p class="page-hero-subtitle">
            <?php _e('Where Artistry Meets Exceptional Luxury', 'katyura-elite'); ?>
        </p>
    </div>
</section>

<!-- Brand Story Section -->
<section class="brand-story section">
    <div class="container">
        <div class="story-grid">
            <div class="story-image" data-aos="fade-right">
                <?php if (has_post_thumbnail()): ?>
                    <div class="story-img"
                        style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(null, 'katyura-hero')); ?>');">
                    </div>
                <?php else: ?>
                    <div class="story-img"
                        style="background: linear-gradient(135deg, #1a1614 0%, #3d2f28 50%, #c9a96e 100%);"></div>
                <?php endif; ?>
                <div class="story-accent"></div>
            </div>
            <div class="story-content" data-aos="fade-left">
                <span class="story-label">
                    <?php _e('The Beginning', 'katyura-elite'); ?>
                </span>
                <h2 class="story-title">
                    <?php _e('A Legacy of Luxury', 'katyura-elite'); ?>
                </h2>
                <div class="story-divider"></div>

                <?php
                // Display page content
                the_content();
                ?>

                <div class="story-stats">
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">
                            <?php _e('Years of Excellence', 'katyura-elite'); ?>
                        </span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">5000+</span>
                        <span class="stat-label">
                            <?php _e('Happy Clients', 'katyura-elite'); ?>
                        </span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">
                            <?php _e('Handcrafted', 'katyura-elite'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Designer Section -->
<section class="designer-section section">
    <div class="container">
        <div class="designer-grid">
            <div class="designer-content" data-aos="fade-right">
                <span class="designer-label">
                    <?php _e('Meet the Visionary', 'katyura-elite'); ?>
                </span>
                <h2 class="designer-title">
                    <?php _e('Yogesh Katyura', 'katyura-elite'); ?>
                </h2>
                <h3 class="designer-subtitle">
                    <?php _e('Founder & Creative Director', 'katyura-elite'); ?>
                </h3>
                <div class="designer-divider"></div>
                <p class="designer-text">
                    <?php _e('"I believe that every woman deserves to feel extraordinary. My designs are not just garments—they are expressions of confidence, elegance, and individuality."', 'katyura-elite'); ?>
                </p>
                <p class="designer-text">
                    <?php _e('With over 15 years of experience in haute couture, Yogesh Katyura has become synonymous with luxury and innovation. Trained in the finest ateliers of Europe and inspired by global aesthetics, his creations blend traditional craftsmanship with contemporary design.', 'katyura-elite'); ?>
                </p>
                <div class="designer-achievements">
                    <h4>
                        <?php _e('Recognitions', 'katyura-elite'); ?>
                    </h4>
                    <ul>
                        <li><i class="fas fa-award"></i>
                            <?php _e('Best Couture Designer 2024', 'katyura-elite'); ?>
                        </li>
                        <li><i class="fas fa-award"></i>
                            <?php _e('Fashion Excellence Award 2023', 'katyura-elite'); ?>
                        </li>
                        <li><i class="fas fa-award"></i>
                            <?php _e('Luxury Brand of the Year 2022', 'katyura-elite'); ?>
                        </li>
                        <li><i class="fas fa-award"></i>
                            <?php _e('Featured in Vogue, Harper\'s Bazaar, Elle', 'katyura-elite'); ?>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="designer-image" data-aos="fade-left">
                <div class="designer-img"
                    style="background: linear-gradient(135deg, #2c1810 0%, #5a3a2a 50%, #c9a96e 100%);"></div>
                <div class="designer-accent"></div>
                <div class="designer-quote">
                    <i class="fas fa-quote-left"></i>
                    <p>
                        <?php _e('Crafting dreams into wearable art', 'katyura-elite'); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Philosophy Section -->
<section class="philosophy-section section">
    <div class="philosophy-overlay"></div>
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">
                <?php _e('Our Philosophy', 'katyura-elite'); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e('The Pillars of KATYURA ELITE', 'katyura-elite'); ?>
            </p>
        </div>

        <div class="philosophy-grid">
            <div class="philosophy-card" data-aos="fade-up" data-aos-delay="100">
                <div class="philosophy-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <h3 class="philosophy-title">
                    <?php _e('Luxury', 'katyura-elite'); ?>
                </h3>
                <p class="philosophy-text">
                    <?php _e('Only the finest materials, sourced from the most prestigious suppliers worldwide. From Italian silk to French lace, every fabric tells a story of excellence.', 'katyura-elite'); ?>
                </p>
            </div>

            <div class="philosophy-card" data-aos="fade-up" data-aos-delay="200">
                <div class="philosophy-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <h3 class="philosophy-title">
                    <?php _e('Exclusivity', 'katyura-elite'); ?>
                </h3>
                <p class="philosophy-text">
                    <?php _e('Limited production ensures that each piece remains rare and special. When you wear KATYURA ELITE, you wear something truly unique.', 'katyura-elite'); ?>
                </p>
            </div>

            <div class="philosophy-card" data-aos="fade-up" data-aos-delay="300">
                <div class="philosophy-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="philosophy-title">
                    <?php _e('Artistry', 'katyura-elite'); ?>
                </h3>
                <p class="philosophy-text">
                    <?php _e('Master artisans dedicate hundreds of hours to each garment. Hand-embroidery, bespoke tailoring, and meticulous attention to every detail.', 'katyura-elite'); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Atelier Carousel Section (Swiper.js) -->
<section class="atelier-section section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">
                <?php _e('Behind the Scenes', 'katyura-elite'); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e('A Glimpse into Our Atelier', 'katyura-elite'); ?>
            </p>
        </div>

        <div class="atelier-carousel-wrapper" data-aos="fade-up">
            <div class="swiper atelierSwiper">
                <div class="swiper-wrapper">
                    <?php
                    // You can use a gallery field or custom field for atelier images
                    // For now, using placeholder gradients
                    $atelier_slides = array(
                        array('title' => __('The Workspace', 'katyura-elite'), 'desc' => __('Where creativity comes to life', 'katyura-elite'), 'gradient' => 'linear-gradient(135deg, #1a1614 0%, #3d2f28 50%, #1a1614 100%)'),
                        array('title' => __('Master Craftsmanship', 'katyura-elite'), 'desc' => __('Hand-embroidery in progress', 'katyura-elite'), 'gradient' => 'linear-gradient(135deg, #c9a96e 0%, #d4af37 50%, #c9a96e 100%)'),
                        array('title' => __('Fabric Selection', 'katyura-elite'), 'desc' => __('Curating the finest materials', 'katyura-elite'), 'gradient' => 'linear-gradient(135deg, #4a7c9e 0%, #7ba5c2 50%, #4a7c9e 100%)'),
                        array('title' => __('Final Touches', 'katyura-elite'), 'desc' => __('Perfection in every detail', 'katyura-elite'), 'gradient' => 'linear-gradient(135deg, #8b0000 0%, #dc143c 50%, #8b0000 100%)'),
                        array('title' => __('The Fitting Room', 'katyura-elite'), 'desc' => __('Ensuring perfect fit and flow', 'katyura-elite'), 'gradient' => 'linear-gradient(135deg, #ffe5e5 0%, #ffcccc 50%, #ffe5e5 100%)'),
                    );

                    foreach ($atelier_slides as $slide):
                        ?>
                        <div class="swiper-slide">
                            <div class="atelier-slide">
                                <div class="atelier-slide-image"
                                    style="background: <?php echo esc_attr($slide['gradient']); ?>;"></div>
                                <div class="atelier-slide-content">
                                    <h3>
                                        <?php echo esc_html($slide['title']); ?>
                                    </h3>
                                    <p>
                                        <?php echo esc_html($slide['desc']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                    endforeach;
                    ?>
                </div>

                <!-- Navigation -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

                <!-- Pagination -->
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="timeline-section section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">
                <?php _e('Our Journey', 'katyura-elite'); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e('Milestones of Excellence', 'katyura-elite'); ?>
            </p>
        </div>

        <div class="timeline">
            <?php
            $timeline_items = array(
                array('year' => '2009', 'title' => __('The Foundation', 'katyura-elite'), 'text' => __('KATYURA ELITE was established with a small atelier and a big dream—to redefine luxury couture for the modern woman.', 'katyura-elite')),
                array('year' => '2012', 'title' => __('First Collection', 'katyura-elite'), 'text' => __('Launch of our debut evening collection, receiving critical acclaim and establishing our signature aesthetic.', 'katyura-elite')),
                array('year' => '2016', 'title' => __('International Recognition', 'katyura-elite'), 'text' => __('Featured in Vogue, Harper\'s Bazaar, and Elle. Our designs graced red carpets and prestigious events worldwide.', 'katyura-elite')),
                array('year' => '2020', 'title' => __('Bespoke Services', 'katyura-elite'), 'text' => __('Launched exclusive bespoke services, offering personalized consultations and custom-tailored masterpieces.', 'katyura-elite')),
                array('year' => '2024', 'title' => __('ASTRA NOIR Collection', 'katyura-elite'), 'text' => __('Introduction of our most ambitious collection yet—ASTRA NOIR, celebrating celestial elegance and limitless luxury.', 'katyura-elite')),
            );

            $is_right = false;
            foreach ($timeline_items as $item):
                $aos = $is_right ? 'fade-left' : 'fade-right';
                ?>
                <div class="timeline-item" data-aos="<?php echo esc_attr($aos); ?>">
                    <div class="timeline-content">
                        <span class="timeline-year">
                            <?php echo esc_html($item['year']); ?>
                        </span>
                        <h3 class="timeline-title">
                            <?php echo esc_html($item['title']); ?>
                        </h3>
                        <p class="timeline-text">
                            <?php echo esc_html($item['text']); ?>
                        </p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <?php
                $is_right = !$is_right;
            endforeach;
            ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section">
    <div class="cta-overlay"></div>
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2 class="cta-title">
                <?php _e('Experience KATYURA ELITE', 'katyura-elite'); ?>
            </h2>
            <p class="cta-subtitle">
                <?php _e('Book a private consultation with our design team and discover the art of bespoke couture', 'katyura-elite'); ?>
            </p>
            <div class="cta-buttons">
                <a href="<?php echo esc_url(home_url('/bespoke')); ?>" class="btn btn-primary">
                    <?php _e('Request Private Consultation', 'katyura-elite'); ?>
                </a>
                <a href="<?php echo esc_url(get_post_type_archive_link('collection')); ?>" class="btn btn-light">
                    <?php _e('Explore Collections', 'katyura-elite'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
get_template_part('templates/footer');
