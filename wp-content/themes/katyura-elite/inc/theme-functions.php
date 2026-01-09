<?php
/**
 * Theme Helper Functions
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get collection category badge
 */
function katyura_elite_get_collection_badge($post_id = null)
{

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $limited = get_post_meta($post_id, '_collection_limited_edition', true);

    if ($limited) {
        return '<div class="collection-badge limited">Limited Edition</div>';
    }

    // Check if post is recent (within last 30 days)
    $post_date = get_the_date('U', $post_id);
    $current_date = current_time('timestamp');
    $days_old = ($current_date - $post_date) / DAY_IN_SECONDS;

    if ($days_old <= 30) {
        return '<div class="collection-badge new">New Arrival</div>';
    }

    return '';
}

/**
 * Get collection price
 */
function katyura_elite_get_collection_price($post_id = null)
{

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $price = get_post_meta($post_id, '_collection_price', true);

    if ($price) {
        return '<span class="collection-price">' . esc_html($price) . '</span>';
    }

    return '<span class="collection-price">Request Price</span>';
}

/**
 * Get collection availability
 */
function katyura_elite_get_collection_availability($post_id = null)
{

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $availability = get_post_meta($post_id, '_collection_availability', true);

    if (!$availability) {
        $availability = 'available';
    }

    $labels = array(
        'available' => __('Available', 'katyura-elite'),
        'made-to-order' => __('Made to Order', 'katyura-elite'),
        'sold-out' => __('Sold Out', 'katyura-elite'),
    );

    return isset($labels[$availability]) ? $labels[$availability] : $labels['available'];
}

/**
 * Get collection categories
 */
function katyura_elite_get_collection_categories($post_id = null)
{

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $terms = get_the_terms($post_id, 'collection_category');

    if (!$terms || is_wp_error($terms)) {
        return '';
    }

    $output = '<div class="collection-categories">';

    foreach ($terms as $term) {
        $output .= '<span class="collection-category">' . esc_html($term->name) . '</span>';
    }

    $output .= '</div>';

    return $output;
}

/**
 * Get logo
 */
function katyura_elite_get_logo()
{

    if (has_custom_logo()) {
        the_custom_logo();
    } else {
        ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <span class="logo-text">KATYURA ELITE</span>
            <span class="logo-tagline">
                <?php _e('Luxury Crafted for the Exceptional Woman', 'katyura-elite'); ?>
            </span>
        </a>
        <?php
    }
}

/**
 * Get primary navigation
 */
function katyura_elite_get_primary_nav()
{

    if (has_nav_menu('primary')) {
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => 'nav',
            'container_class' => 'nav',
            'container_id' => 'nav-menu',
            'menu_class' => 'nav-list',
            'walker' => new Katyura_Elite_Walker_Nav_Menu(),
        ));
    } else {
        ?>
        <nav class="nav" id="nav-menu">
            <ul class="nav-list">
                <li><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link">
                        <?php _e('Home', 'katyura-elite'); ?>
                    </a></li>
                <li><a href="<?php echo esc_url(home_url('/collections')); ?>" class="nav-link">
                        <?php _e('Collections', 'katyura-elite'); ?>
                    </a></li>
                <li><a href="<?php echo esc_url(home_url('/about')); ?>" class="nav-link">
                        <?php _e('About', 'katyura-elite'); ?>
                    </a></li>
                <li><a href="<?php echo esc_url(home_url('/bespoke')); ?>" class="nav-link">
                        <?php _e('Bespoke', 'katyura-elite'); ?>
                    </a></li>
                <li><a href="<?php echo esc_url(home_url('/contact')); ?>" class="nav-link">
                        <?php _e('Contact', 'katyura-elite'); ?>
                    </a></li>
            </ul>
        </nav>
        <?php
    }
}

/**
 * Get social links
 */
function katyura_elite_get_social_links()
{

    $instagram = get_theme_mod('katyura_instagram_url', '#');
    $pinterest = get_theme_mod('katyura_pinterest_url', '#');
    $facebook = get_theme_mod('katyura_facebook_url', '#');

    ?>
    <div class="social-icons">
        <?php if ($instagram): ?>
            <a href="<?php echo esc_url($instagram); ?>" class="social-icon" aria-label="Instagram" target="_blank"
                rel="noopener">
                <i class="fab fa-instagram"></i>
            </a>
        <?php endif; ?>

        <?php if ($pinterest): ?>
            <a href="<?php echo esc_url($pinterest); ?>" class="social-icon" aria-label="Pinterest" target="_blank"
                rel="noopener">
                <i class="fab fa-pinterest"></i>
            </a>
        <?php endif; ?>

        <?php if ($facebook): ?>
            <a href="<?php echo esc_url($facebook); ?>" class="social-icon" aria-label="Facebook" target="_blank"
                rel="noopener">
                <i class="fab fa-facebook"></i>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Breadcrumbs
 */
function katyura_elite_breadcrumbs()
{

    if (is_front_page()) {
        return;
    }

    $separator = '<i class="fas fa-chevron-right"></i>';
    $home_title = __('Home', 'katyura-elite');

    echo '<div class="breadcrumbs">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . $home_title . '</a>';

    if (is_single()) {

        $post_type = get_post_type();

        if ($post_type == 'collection') {
            echo ' ' . $separator . ' <a href="' . esc_url(get_post_type_archive_link('collection')) . '">' . __('Collections', 'katyura-elite') . '</a>';

            $terms = get_the_terms(get_the_ID(), 'collection_category');
            if ($terms && !is_wp_error($terms)) {
                $term = array_shift($terms);
                echo ' ' . $separator . ' <a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
            }
        }

        echo ' ' . $separator . ' <span>' . get_the_title() . '</span>';

    } elseif (is_page()) {

        if (wp_get_post_parent_id(get_the_ID())) {
            $parent_id = wp_get_post_parent_id(get_the_ID());
            $breadcrumbs = array();

            while ($parent_id) {
                $page = get_post($parent_id);
                $breadcrumbs[] = '<a href="' . esc_url(get_permalink($page->ID)) . '">' . get_the_title($page->ID) . '</a>';
                $parent_id = $page->post_parent;
            }

            $breadcrumbs = array_reverse($breadcrumbs);
            foreach ($breadcrumbs as $crumb) {
                echo ' ' . $separator . ' ' . $crumb;
            }
        }

        echo ' ' . $separator . ' <span>' . get_the_title() . '</span>';

    } elseif (is_post_type_archive('collection')) {

        echo ' ' . $separator . ' <span>' . __('Collections', 'katyura-elite') . '</span>';

    } elseif (is_tax('collection_category')) {

        echo ' ' . $separator . ' <a href="' . esc_url(get_post_type_archive_link('collection')) . '">' . __('Collections', 'katyura-elite') . '</a>';
        echo ' ' . $separator . ' <span>' . single_term_title('', false) . '</span>';

    } elseif (is_search()) {

        echo ' ' . $separator . ' <span>' . __('Search Results', 'katyura-elite') . '</span>';

    } elseif (is_404()) {

        echo ' ' . $separator . ' <span>' . __('404 Not Found', 'katyura-elite') . '</span>';

    }

    echo '</div>';
}

/**
 * Newsletter form shortcode
 */
function katyura_elite_newsletter_form()
{
    ob_start();
    ?>
    <form class="newsletter-form" id="newsletter-form" method="post">
        <input type="email" name="newsletter_email"
            placeholder="<?php esc_attr_e('Enter your email address', 'katyura-elite'); ?>" class="newsletter-input"
            required>
        <button type="submit" class="btn btn-primary">
            <?php _e('Subscribe', 'katyura-elite'); ?>
        </button>
        <?php wp_nonce_field('katyura_newsletter', 'newsletter_nonce'); ?>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('katyura_newsletter', 'katyura_elite_newsletter_form');

/**
 * Handle newsletter subscription
 */
function katyura_elite_handle_newsletter()
{

    if (!isset($_POST['newsletter_email']) || !isset($_POST['newsletter_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['newsletter_nonce'], 'katyura_newsletter')) {
        return;
    }

    $email = sanitize_email($_POST['newsletter_email']);

    if (!is_email($email)) {
        return;
    }

    // Store subscriber in database or send to email service
    // For now, just send notification email to admin

    $subject = __('New Newsletter Subscription', 'katyura-elite');
    $message = sprintf(__('New subscriber: %s', 'katyura-elite'), $email);

    wp_mail(get_option('admin_email'), $subject, $message);

    // You can integrate with services like Mailchimp, ConvertKit, etc.

    wp_redirect(add_query_arg('newsletter', 'subscribed', wp_get_referer()));
    exit;
}
add_action('template_redirect', 'katyura_elite_handle_newsletter');

/**
 * Customizer settings
 */
function katyura_elite_customize_register($wp_customize)
{

    // Social Media Section
    $wp_customize->add_section('katyura_social_media', array(
        'title' => __('Social Media', 'katyura-elite'),
        'priority' => 30,
    ));

    // Instagram URL
    $wp_customize->add_setting('katyura_instagram_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('katyura_instagram_url', array(
        'label' => __('Instagram URL', 'katyura-elite'),
        'section' => 'katyura_social_media',
        'type' => 'url',
    ));

    // Pinterest URL
    $wp_customize->add_setting('katyura_pinterest_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('katyura_pinterest_url', array(
        'label' => __('Pinterest URL', 'katyura-elite'),
        'section' => 'katyura_social_media',
        'type' => 'url',
    ));

    // Facebook URL
    $wp_customize->add_setting('katyura_facebook_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('katyura_facebook_url', array(
        'label' => __('Facebook URL', 'katyura-elite'),
        'section' => 'katyura_social_media',
        'type' => 'url',
    ));
}
add_action('customize_register', 'katyura_elite_customize_register');

/**
 * Get featured collections
 */
function katyura_elite_get_featured_collections($limit = 4)
{

    $args = array(
        'post_type' => 'collection',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    return new WP_Query($args);
}

/**
 * Custom excerpt length for collections
 */
function katyura_elite_collection_excerpt_length($length)
{
    if (get_post_type() == 'collection') {
        return 20;
    }
    return $length;
}
add_filter('excerpt_length', 'katyura_elite_collection_excerpt_length', 999);
