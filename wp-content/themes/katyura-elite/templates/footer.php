<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <?php if (is_active_sidebar('footer-1')): ?>
                <div class="footer-section" data-aos="fade-up">
                    <?php dynamic_sidebar('footer-1'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section" data-aos="fade-up">
                    <h3 class="footer-title">
                        <?php _e('About KATYURA ELITE', 'katyura-elite'); ?>
                    </h3>
                    <p class="footer-text">
                        <?php _e('Crafting exceptional couture for the extraordinary woman. Each piece is a testament to luxury, artistry, and timeless elegance.', 'katyura-elite'); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/about')); ?>" class="footer-link">
                        <?php _e('Behind the Scenes', 'katyura-elite'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>

            <?php if (is_active_sidebar('footer-2')): ?>
                <div class="footer-section" data-aos="fade-up" data-aos-delay="100">
                    <?php dynamic_sidebar('footer-2'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="footer-title">
                        <?php _e('Quick Links', 'katyura-elite'); ?>
                    </h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(get_post_type_archive_link('collection')); ?>">
                                <?php _e('Collections', 'katyura-elite'); ?>
                            </a></li>
                        <li><a href="<?php echo esc_url(home_url('/bespoke')); ?>">
                                <?php _e('Bespoke Service', 'katyura-elite'); ?>
                            </a></li>
                        <li><a href="<?php echo esc_url(home_url('/about')); ?>">
                                <?php _e('Our Story', 'katyura-elite'); ?>
                            </a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact')); ?>">
                                <?php _e('Contact', 'katyura-elite'); ?>
                            </a></li>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (is_active_sidebar('footer-3')): ?>
                <div class="footer-section" data-aos="fade-up" data-aos-delay="200">
                    <?php dynamic_sidebar('footer-3'); ?>
                </div>
            <?php else: ?>
                <div class="footer-section" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="footer-title">
                        <?php _e('Connect With Us', 'katyura-elite'); ?>
                    </h3>
                    <?php katyura_elite_get_social_links(); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-bottom">
            <p>
                &copy;
                <?php echo date('Y'); ?>
                <?php bloginfo('name'); ?>.
                <?php _e('All rights reserved.', 'katyura-elite'); ?>
                <?php if (get_theme_mod('katyura_footer_credit', true)): ?>
                    <?php _e('Designed by Yogesh Katyura.', 'katyura-elite'); ?>
                <?php endif; ?>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>

</html>