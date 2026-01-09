<?php
/**
 * Custom Post Types
 * 
 * @package KATYURA_ELITE
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Collection Custom Post Type
 */
function katyura_elite_register_collection_cpt()
{

    $labels = array(
        'name' => _x('Collections', 'Post Type General Name', 'katyura-elite'),
        'singular_name' => _x('Collection', 'Post Type Singular Name', 'katyura-elite'),
        'menu_name' => __('Collections', 'katyura-elite'),
        'name_admin_bar' => __('Collection', 'katyura-elite'),
        'archives' => __('Collection Archives', 'katyura-elite'),
        'attributes' => __('Collection Attributes', 'katyura-elite'),
        'parent_item_colon' => __('Parent Collection:', 'katyura-elite'),
        'all_items' => __('All Collections', 'katyura-elite'),
        'add_new_item' => __('Add New Collection', 'katyura-elite'),
        'add_new' => __('Add New', 'katyura-elite'),
        'new_item' => __('New Collection', 'katyura-elite'),
        'edit_item' => __('Edit Collection', 'katyura-elite'),
        'update_item' => __('Update Collection', 'katyura-elite'),
        'view_item' => __('View Collection', 'katyura-elite'),
        'view_items' => __('View Collections', 'katyura-elite'),
        'search_items' => __('Search Collection', 'katyura-elite'),
        'not_found' => __('Not found', 'katyura-elite'),
        'not_found_in_trash' => __('Not found in Trash', 'katyura-elite'),
        'featured_image' => __('Collection Image', 'katyura-elite'),
        'set_featured_image' => __('Set collection image', 'katyura-elite'),
        'remove_featured_image' => __('Remove collection image', 'katyura-elite'),
        'use_featured_image' => __('Use as collection image', 'katyura-elite'),
        'insert_into_item' => __('Insert into collection', 'katyura-elite'),
        'uploaded_to_this_item' => __('Uploaded to this collection', 'katyura-elite'),
        'items_list' => __('Collections list', 'katyura-elite'),
        'items_list_navigation' => __('Collections list navigation', 'katyura-elite'),
        'filter_items_list' => __('Filter collections list', 'katyura-elite'),
    );

    $args = array(
        'label' => __('Collection', 'katyura-elite'),
        'description' => __('Luxury couture collections', 'katyura-elite'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'taxonomies' => array('collection_category'),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-admin-appearance',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => true,
        'can_export' => true,
        'has_archive' => 'collections',
        'exclude_from_search' => false,
        'publicly_queryable' => true,
        'capability_type' => 'post',
        'show_in_rest' => true, // Enable Gutenberg editor
        'rewrite' => array(
            'slug' => 'collection',
            'with_front' => false,
        ),
    );

    register_post_type('collection', $args);
}
add_action('init', 'katyura_elite_register_collection_cpt', 0);

/**
 * Register Collection Category Taxonomy
 */
function katyura_elite_register_collection_category_taxonomy()
{

    $labels = array(
        'name' => _x('Collection Categories', 'Taxonomy General Name', 'katyura-elite'),
        'singular_name' => _x('Collection Category', 'Taxonomy Singular Name', 'katyura-elite'),
        'menu_name' => __('Categories', 'katyura-elite'),
        'all_items' => __('All Categories', 'katyura-elite'),
        'parent_item' => __('Parent Category', 'katyura-elite'),
        'parent_item_colon' => __('Parent Category:', 'katyura-elite'),
        'new_item_name' => __('New Category Name', 'katyura-elite'),
        'add_new_item' => __('Add New Category', 'katyura-elite'),
        'edit_item' => __('Edit Category', 'katyura-elite'),
        'update_item' => __('Update Category', 'katyura-elite'),
        'view_item' => __('View Category', 'katyura-elite'),
        'separate_items_with_commas' => __('Separate categories with commas', 'katyura-elite'),
        'add_or_remove_items' => __('Add or remove categories', 'katyura-elite'),
        'choose_from_most_used' => __('Choose from the most used', 'katyura-elite'),
        'popular_items' => __('Popular Categories', 'katyura-elite'),
        'search_items' => __('Search Categories', 'katyura-elite'),
        'not_found' => __('Not Found', 'katyura-elite'),
        'no_terms' => __('No categories', 'katyura-elite'),
        'items_list' => __('Categories list', 'katyura-elite'),
        'items_list_navigation' => __('Categories list navigation', 'katyura-elite'),
    );

    $args = array(
        'labels' => $labels,
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud' => true,
        'show_in_rest' => true,
        'rewrite' => array(
            'slug' => 'collection-category',
            'with_front' => false,
        ),
    );

    register_taxonomy('collection_category', array('collection'), $args);
}
add_action('init', 'katyura_elite_register_collection_category_taxonomy', 0);

/**
 * Insert default collection categories
 */
function katyura_elite_insert_default_categories()
{

    // Check if categories already exist
    if (term_exists('Evening', 'collection_category')) {
        return;
    }

    // Insert categories
    wp_insert_term('Evening', 'collection_category', array(
        'description' => 'Sophisticated evening wear for unforgettable nights',
        'slug' => 'evening',
    ));

    wp_insert_term('Bridal', 'collection_category', array(
        'description' => 'Dream wedding gowns perfectly designed',
        'slug' => 'bridal',
    ));

    wp_insert_term('Resort', 'collection_category', array(
        'description' => 'Effortless elegance for luxury escapes',
        'slug' => 'resort',
    ));
}
add_action('after_switch_theme', 'katyura_elite_insert_default_categories');

/**
 * Register Bespoke Request Custom Post Type
 */
function katyura_elite_register_bespoke_cpt()
{

    $labels = array(
        'name' => _x('Bespoke Requests', 'Post Type General Name', 'katyura-elite'),
        'singular_name' => _x('Bespoke Request', 'Post Type Singular Name', 'katyura-elite'),
        'menu_name' => __('Bespoke Requests', 'katyura-elite'),
        'name_admin_bar' => __('Bespoke Request', 'katyura-elite'),
        'all_items' => __('All Requests', 'katyura-elite'),
        'add_new_item' => __('Add New Request', 'katyura-elite'),
        'add_new' => __('Add New', 'katyura-elite'),
        'new_item' => __('New Request', 'katyura-elite'),
        'edit_item' => __('Edit Request', 'katyura-elite'),
        'update_item' => __('Update Request', 'katyura-elite'),
        'view_item' => __('View Request', 'katyura-elite'),
        'search_items' => __('Search Requests', 'katyura-elite'),
        'not_found' => __('Not found', 'katyura-elite'),
        'not_found_in_trash' => __('Not found in Trash', 'katyura-elite'),
    );

    $args = array(
        'label' => __('Bespoke Request', 'katyura-elite'),
        'description' => __('Custom order and consultation requests', 'katyura-elite'),
        'labels' => $labels,
        'supports' => array('title', 'editor', 'custom-fields'),
        'hierarchical' => false,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-calendar-alt',
        'show_in_admin_bar' => true,
        'show_in_nav_menus' => false,
        'can_export' => true,
        'has_archive' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'capability_type' => 'post',
        'show_in_rest' => true,
    );

    register_post_type('bespoke_request', $args);
}
add_action('init', 'katyura_elite_register_bespoke_cpt', 0);

/**
 * Add custom meta boxes for Collection CPT
 */
function katyura_elite_collection_meta_boxes()
{

    add_meta_box(
        'collection_details',
        __('Collection Details', 'katyura-elite'),
        'katyura_elite_collection_details_callback',
        'collection',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'katyura_elite_collection_meta_boxes');

/**
 * Collection details meta box callback
 */
function katyura_elite_collection_details_callback($post)
{

    wp_nonce_field('katyura_elite_collection_meta', 'katyura_elite_collection_nonce');

    $price = get_post_meta($post->ID, '_collection_price', true);
    $limited = get_post_meta($post->ID, '_collection_limited_edition', true);
    $availability = get_post_meta($post->ID, '_collection_availability', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="collection_price">
                    <?php _e('Price (Optional)', 'katyura-elite'); ?>
                </label></th>
            <td>
                <input type="text" id="collection_price" name="collection_price" value="<?php echo esc_attr($price); ?>"
                    class="regular-text">
                <p class="description">
                    <?php _e('Leave empty to display "Request Price"', 'katyura-elite'); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th><label for="collection_limited_edition">
                    <?php _e('Limited Edition', 'katyura-elite'); ?>
                </label></th>
            <td>
                <input type="checkbox" id="collection_limited_edition" name="collection_limited_edition" value="1" <?php checked($limited, '1'); ?>>
                <label for="collection_limited_edition">
                    <?php _e('This is a limited edition piece', 'katyura-elite'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="collection_availability">
                    <?php _e('Availability', 'katyura-elite'); ?>
                </label></th>
            <td>
                <select id="collection_availability" name="collection_availability">
                    <option value="available" <?php selected($availability, 'available'); ?>>
                        <?php _e('Available', 'katyura-elite'); ?>
                    </option>
                    <option value="made-to-order" <?php selected($availability, 'made-to-order'); ?>>
                        <?php _e('Made to Order', 'katyura-elite'); ?>
                    </option>
                    <option value="sold-out" <?php selected($availability, 'sold-out'); ?>>
                        <?php _e('Sold Out', 'katyura-elite'); ?>
                    </option>
                </select>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save collection meta box data
 */
function katyura_elite_save_collection_meta($post_id)
{

    if (!isset($_POST['katyura_elite_collection_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['katyura_elite_collection_nonce'], 'katyura_elite_collection_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save price
    if (isset($_POST['collection_price'])) {
        update_post_meta($post_id, '_collection_price', sanitize_text_field($_POST['collection_price']));
    }

    // Save limited edition
    if (isset($_POST['collection_limited_edition'])) {
        update_post_meta($post_id, '_collection_limited_edition', '1');
    } else {
        delete_post_meta($post_id, '_collection_limited_edition');
    }

    // Save availability
    if (isset($_POST['collection_availability'])) {
        update_post_meta($post_id, '_collection_availability', sanitize_text_field($_POST['collection_availability']));
    }
}
add_action('save_post_collection', 'katyura_elite_save_collection_meta');

/**
 * Flush rewrite rules on theme activation
 */
function katyura_elite_flush_rewrites()
{
    katyura_elite_register_collection_cpt();
    katyura_elite_register_collection_category_taxonomy();
    katyura_elite_register_bespoke_cpt();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'katyura_elite_flush_rewrites');
