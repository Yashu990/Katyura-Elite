<?php
/**
 * Custom Taxonomies
 * 
 * Manages collection categories and tags
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Taxonomies Class
 */
class Katyura_Taxonomies
{

    /**
     * The single instance of the class
     */
    protected static $_instance = null;

    /**
     * Main Instance
     */
    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        add_action('init', array($this, 'register_taxonomies'));
    }

    /**
     * Register all custom taxonomies
     */
    public function register_taxonomies()
    {
        $this->register_collection_category();
        $this->register_collection_tag();
    }

    /**
     * Register Collection Category taxonomy
     */
    private function register_collection_category()
    {
        $labels = array(
            'name' => _x('Collection Categories', 'Taxonomy General Name', 'katyura-backend'),
            'singular_name' => _x('Collection Category', 'Taxonomy Singular Name', 'katyura-backend'),
            'menu_name' => __('Categories', 'katyura-backend'),
            'all_items' => __('All Categories', 'katyura-backend'),
            'parent_item' => __('Parent Category', 'katyura-backend'),
            'parent_item_colon' => __('Parent Category:', 'katyura-backend'),
            'new_item_name' => __('New Category Name', 'katyura-backend'),
            'add_new_item' => __('Add New Category', 'katyura-backend'),
            'edit_item' => __('Edit Category', 'katyura-backend'),
            'update_item' => __('Update Category', 'katyura-backend'),
            'view_item' => __('View Category', 'katyura-backend'),
            'separate_items_with_commas' => __('Separate categories with commas', 'katyura-backend'),
            'add_or_remove_items' => __('Add or remove categories', 'katyura-backend'),
            'choose_from_most_used' => __('Choose from the most used', 'katyura-backend'),
            'popular_items' => __('Popular Categories', 'katyura-backend'),
            'search_items' => __('Search Categories', 'katyura-backend'),
            'not_found' => __('Not Found', 'katyura-backend'),
            'no_terms' => __('No categories', 'katyura-backend'),
            'items_list' => __('Categories list', 'katyura-backend'),
            'items_list_navigation' => __('Categories list navigation', 'katyura-backend'),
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
            'rest_base' => 'collection-categories',
            'rewrite' => array('slug' => 'collection-category'),
        );

        register_taxonomy('collection_category', array('katyura_collection'), $args);

        // Register default terms
        $this->register_default_categories();
    }

    /**
     * Register default collection categories
     */
    private function register_default_categories()
    {
        $default_categories = array(
            array(
                'name' => 'Evening Collection',
                'slug' => 'evening',
                'description' => 'Timeless sophistication for unforgettable nights'
            ),
            array(
                'name' => 'Bridal Collection',
                'slug' => 'bridal',
                'description' => 'Your dream wedding, perfectly designed'
            ),
            array(
                'name' => 'Resort Collection',
                'slug' => 'resort',
                'description' => 'Effortless elegance for luxury escapes'
            ),
            array(
                'name' => 'Festive Collection',
                'slug' => 'festive',
                'description' => 'Celebrate in style with our festive pieces'
            ),
            array(
                'name' => 'Luxury Collection',
                'slug' => 'luxury',
                'description' => 'Exclusive pieces for the discerning woman'
            ),
            array(
                'name' => 'Party Wear',
                'slug' => 'party-wear',
                'description' => 'Make an entrance at every celebration'
            ),
            array(
                'name' => 'Astra Noir',
                'slug' => 'astra-noir',
                'description' => 'Celestial elegance, limitless luxury'
            ),
        );

        foreach ($default_categories as $cat) {
            if (!term_exists($cat['slug'], 'collection_category')) {
                wp_insert_term(
                    $cat['name'],
                    'collection_category',
                    array(
                        'slug' => $cat['slug'],
                        'description' => $cat['description']
                    )
                );
            }
        }
    }

    /**
     * Register Collection Tag taxonomy
     */
    private function register_collection_tag()
    {
        $labels = array(
            'name' => _x('Collection Tags', 'Taxonomy General Name', 'katyura-backend'),
            'singular_name' => _x('Collection Tag', 'Taxonomy Singular Name', 'katyura-backend'),
            'menu_name' => __('Tags', 'katyura-backend'),
            'all_items' => __('All Tags', 'katyura-backend'),
            'new_item_name' => __('New Tag Name', 'katyura-backend'),
            'add_new_item' => __('Add New Tag', 'katyura-backend'),
            'edit_item' => __('Edit Tag', 'katyura-backend'),
            'update_item' => __('Update Tag', 'katyura-backend'),
            'view_item' => __('View Tag', 'katyura-backend'),
            'separate_items_with_commas' => __('Separate tags with commas', 'katyura-backend'),
            'add_or_remove_items' => __('Add or remove tags', 'katyura-backend'),
            'choose_from_most_used' => __('Choose from the most used', 'katyura-backend'),
            'popular_items' => __('Popular Tags', 'katyura-backend'),
            'search_items' => __('Search Tags', 'katyura-backend'),
            'not_found' => __('Not Found', 'katyura-backend'),
            'no_terms' => __('No tags', 'katyura-backend'),
            'items_list' => __('Tags list', 'katyura-backend'),
            'items_list_navigation' => __('Tags list navigation', 'katyura-backend'),
        );

        $args = array(
            'labels' => $labels,
            'hierarchical' => false,
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_nav_menus' => true,
            'show_tagcloud' => true,
            'show_in_rest' => true,
            'rest_base' => 'collection-tags',
            'rewrite' => array('slug' => 'collection-tag'),
        );

        register_taxonomy('collection_tag', array('katyura_collection'), $args);

        // Register default tags
        $this->register_default_tags();
    }

    /**
     * Register default collection tags
     */
    private function register_default_tags()
    {
        $default_tags = array(
            'Limited Edition',
            'New Arrival',
            'Bestseller',
            'Handcrafted',
            'Embroidered',
            'Silk',
            'Velvet',
            'Hand-embellished',
            'Designer',
            'Exclusive',
            'Couture',
            'Vintage-inspired',
            'Modern',
            'Classic',
            'Glamorous',
            'Elegant',
            'Sophisticated',
            'Luxurious'
        );

        foreach ($default_tags as $tag) {
            if (!term_exists($tag, 'collection_tag')) {
                wp_insert_term($tag, 'collection_tag');
            }
        }
    }
}
