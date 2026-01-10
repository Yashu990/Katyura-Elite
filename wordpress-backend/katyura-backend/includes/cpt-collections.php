<?php
/**
 * Collections Custom Post Type
 * 
 * Manages luxury fashion collections for KATYURA ELITE
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Collections CPT Class
 */
class Katyura_CPT_Collections {
    
    /**
     * The single instance of the class
     */
    protected static $_instance = null;
    
    /**
     * Post type slug
     */
    const POST_TYPE = 'katyura_collection';
    
    /**
     * Main Instance
     */
    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'register_post_type'));
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', array($this, 'custom_columns'));
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
    }
    
    /**
     * Register Collections Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Collections', 'Post Type General Name', 'katyura-backend'),
            'singular_name'         => _x('Collection', 'Post Type Singular Name', 'katyura-backend'),
            'menu_name'             => __('Collections', 'katyura-backend'),
            'name_admin_bar'        => __('Collection', 'katyura-backend'),
            'archives'              => __('Collection Archives', 'katyura-backend'),
            'attributes'            => __('Collection Attributes', 'katyura-backend'),
            'parent_item_colon'     => __('Parent Collection:', 'katyura-backend'),
            'all_items'             => __('All Collections', 'katyura-backend'),
            'add_new_item'          => __('Add New Collection', 'katyura-backend'),
            'add_new'               => __('Add New', 'katyura-backend'),
            'new_item'              => __('New Collection', 'katyura-backend'),
            'edit_item'             => __('Edit Collection', 'katyura-backend'),
            'update_item'           => __('Update Collection', 'katyura-backend'),
            'view_item'             => __('View Collection', 'katyura-backend'),
            'view_items'            => __('View Collections', 'katyura-backend'),
            'search_items'          => __('Search Collection', 'katyura-backend'),
            'not_found'             => __('Not found', 'katyura-backend'),
            'not_found_in_trash'    => __('Not found in Trash', 'katyura-backend'),
            'featured_image'        => __('Featured Image', 'katyura-backend'),
            'set_featured_image'    => __('Set featured image', 'katyura-backend'),
            'remove_featured_image' => __('Remove featured image', 'katyura-backend'),
            'use_featured_image'    => __('Use as featured image', 'katyura-backend'),
            'insert_into_item'      => __('Insert into collection', 'katyura-backend'),
            'uploaded_to_this_item' => __('Uploaded to this collection', 'katyura-backend'),
            'items_list'            => __('Collections list', 'katyura-backend'),
            'items_list_navigation' => __('Collections list navigation', 'katyura-backend'),
            'filter_items_list'     => __('Filter collections list', 'katyura-backend'),
        );
        
        $args = array(
            'label'                 => __('Collection', 'katyura-backend'),
            'description'           => __('Luxury Fashion Collections', 'katyura-backend'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'taxonomies'            => array('collection_category', 'collection_tag'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-star-filled',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
            'rest_base'             => 'collections',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
        );
        
        register_post_type(self::POST_TYPE, $args);
    }
    
    /**
     * Add meta boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'katyura_collection_details',
            __('Collection Details', 'katyura-backend'),
            array($this, 'render_collection_details_metabox'),
            self::POST_TYPE,
            'normal',
            'high'
        );
        
        add_meta_box(
            'katyura_collection_gallery',
            __('Collection Gallery', 'katyura-backend'),
            array($this, 'render_gallery_metabox'),
            self::POST_TYPE,
            'normal',
            'default'
        );
    }
    
    /**
     * Render Collection Details meta box
     */
    public function render_collection_details_metabox($post) {
        wp_nonce_field('katyura_collection_details_nonce', 'katyura_collection_details_nonce_field');
        
        // Get current values
        $price = get_post_meta($post->ID, '_katyura_price', true);
        $original_price = get_post_meta($post->ID, '_katyura_original_price', true);
        $discount = get_post_meta($post->ID, '_katyura_discount', true);
        $limited_edition = get_post_meta($post->ID, '_katyura_limited_edition', true);
        $available_sizes = get_post_meta($post->ID, '_katyura_available_sizes', true);
        $fabric = get_post_meta($post->ID, '_katyura_fabric', true);
        $care_instructions = get_post_meta($post->ID, '_katyura_care_instructions', true);
        
        ?>
        <div class="katyura-metabox-content">
            <table class="form-table">
                <tr>
                    <th><label for="katyura_price"><?php _e('Price (₹)', 'katyura-backend'); ?></label></th>
                    <td>
                        <input type="number" id="katyura_price" name="katyura_price" 
                               value="<?php echo esc_attr($price); ?>" 
                               class="regular-text" min="0" step="1000" />
                        <p class="description"><?php _e('Current selling price', 'katyura-backend'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_original_price"><?php _e('Original Price (₹)', 'katyura-backend'); ?></label></th>
                    <td>
                        <input type="number" id="katyura_original_price" name="katyura_original_price" 
                               value="<?php echo esc_attr($original_price); ?>" 
                               class="regular-text" min="0" step="1000" />
                        <p class="description"><?php _e('Original price (for showing discounts)', 'katyura-backend'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_discount"><?php _e('Discount (%)', 'katyura-backend'); ?></label></th>
                    <td>
                        <input type="number" id="katyura_discount" name="katyura_discount" 
                               value="<?php echo esc_attr($discount); ?>" 
                               class="small-text" min="0" max="100" />
                        <p class="description"><?php _e('Discount percentage', 'katyura-backend'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_limited_edition"><?php _e('Limited Edition', 'katyura-backend'); ?></label></th>
                    <td>
                        <input type="checkbox" id="katyura_limited_edition" name="katyura_limited_edition" 
                               value="1" <?php checked($limited_edition, '1'); ?> />
                        <label for="katyura_limited_edition"><?php _e('This is a limited edition piece', 'katyura-backend'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_available_sizes"><?php _e('Available Sizes', 'katyura-backend'); ?></label></th>
                    <td>
                        <input type="text" id="katyura_available_sizes" name="katyura_available_sizes" 
                               value="<?php echo esc_attr($available_sizes); ?>" 
                               class="regular-text" placeholder="XS, S, M, L, XL, XXL" />
                        <p class="description"><?php _e('Comma-separated list of available sizes', 'katyura-backend'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_fabric"><?php _e('Fabric & Materials', 'katyura-backend'); ?></label></th>
                    <td>
                        <textarea id="katyura_fabric" name="katyura_fabric" 
                                  rows="3" class="large-text"><?php echo esc_textarea($fabric); ?></textarea>
                        <p class="description"><?php _e('Fabric type, materials, embellishments', 'katyura-backend'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th><label for="katyura_care_instructions"><?php _e('Care Instructions', 'katyura-backend'); ?></label></th>
                    <td>
                        <textarea id="katyura_care_instructions" name="katyura_care_instructions" 
                                  rows="3" class="large-text"><?php echo esc_textarea($care_instructions); ?></textarea>
                        <p class="description"><?php _e('How to care for this piece', 'katyura-backend'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }
    
    /**
     * Render Gallery meta box
     */
    public function render_gallery_metabox($post) {
        wp_nonce_field('katyura_gallery_nonce', 'katyura_gallery_nonce_field');
        
        $gallery_images = get_post_meta($post->ID, '_katyura_gallery_images', true);
        $gallery_images = $gallery_images ? $gallery_images : array();
        
        ?>
        <div class="katyura-gallery-metabox">
            <div id="katyura-gallery-container">
                <?php if (!empty($gallery_images)) : ?>
                    <?php foreach ($gallery_images as $image_id) : ?>
                        <div class="katyura-gallery-image">
                            <?php echo wp_get_attachment_image($image_id, 'thumbnail'); ?>
                            <button type="button" class="katyura-remove-image" data-image-id="<?php echo $image_id; ?>">×</button>
                            <input type="hidden" name="katyura_gallery_images[]" value="<?php echo $image_id; ?>">
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <p>
                <button type="button" id="katyura-add-gallery-images" class="button">
                    <?php _e('Add Gallery Images', 'katyura-backend'); ?>
                </button>
            </p>
            
            <p class="description">
                <?php _e('Add multiple images to showcase different angles and details of this collection piece.', 'katyura-backend'); ?>
            </p>
        </div>
        
        <style>
            #katyura-gallery-container {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 15px;
            }
            .katyura-gallery-image {
                position: relative;
                display: inline-block;
            }
            .katyura-gallery-image img {
                display: block;
                border: 1px solid #ddd;
            }
            .katyura-remove-image {
                position: absolute;
                top: -8px;
                right: -8px;
                width: 24px;
                height: 24px;
                background: #dc3232;
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                font-size: 18px;
                line-height: 1;
            }
        </style>
        <?php
    }
    
    /**
     * Save meta box data
     */
    public function save_meta_boxes($post_id) {
        // Check nonce
        if (!isset($_POST['katyura_collection_details_nonce_field']) || 
            !wp_verify_nonce($_POST['katyura_collection_details_nonce_field'], 'katyura_collection_details_nonce')) {
            return;
        }
        
        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Save fields
        $fields = array(
            'katyura_price',
            'katyura_original_price',
            'katyura_discount',
            'katyura_available_sizes',
            'katyura_fabric',
            'katyura_care_instructions'
        );
        
        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }
        
        // Save checkbox
        $limited_edition = isset($_POST['katyura_limited_edition']) ? '1' : '0';
        update_post_meta($post_id, '_katyura_limited_edition', $limited_edition);
        
        // Save gallery images
        if (isset($_POST['katyura_gallery_images'])) {
            $gallery_images = array_map('intval', $_POST['katyura_gallery_images']);
            update_post_meta($post_id, '_katyura_gallery_images', $gallery_images);
        } else {
            delete_post_meta($post_id, '_katyura_gallery_images');
        }
    }
    
    /**
     * Add custom columns to admin list
     */
    public function custom_columns($columns) {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            
            if ($key === 'title') {
                $new_columns['featured_image'] = __('Image', 'katyura-backend');
                $new_columns['price'] = __('Price', 'katyura-backend');
                $new_columns['limited_edition'] = __('Limited Edition', 'katyura-backend');
            }
        }
        
        return $new_columns;
    }
    
    /**
     * Display custom column content
     */
    public function custom_column_content($column, $post_id) {
        switch ($column) {
            case 'featured_image':
                echo get_the_post_thumbnail($post_id, array(60, 60));
                break;
                
            case 'price':
                $price = get_post_meta($post_id, '_katyura_price', true);
                if ($price) {
                    echo '₹' . number_format($price);
                } else {
                    echo '—';
                }
                break;
                
            case 'limited_edition':
                $limited = get_post_meta($post_id, '_katyura_limited_edition', true);
                if ($limited === '1') {
                    echo '<span class="dashicons dashicons-star-filled" style="color: #c9a96e;"></span>';
                } else {
                    echo '—';
                }
                break;
        }
    }
}
