<?php
/**
 * REST API Endpoints
 * 
 * Custom REST API endpoints for KATYURA ELITE frontend integration
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura REST API Class
 */
class Katyura_REST_API
{

    /**
     * The single instance of the class
     */
    protected static $_instance = null;

    /**
     * API namespace
     */
    const NAMESPACE = 'katyura/v1';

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
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    /**
     * Register all custom REST routes
     */
    public function register_routes()
    {
        // Collections endpoints
        register_rest_route(self::NAMESPACE , '/collections', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_collections'),
            'permission_callback' => '__return_true',
            'args' => $this->get_collection_args(),
        ));

        register_rest_route(self::NAMESPACE , '/collections/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_collection'),
            'permission_callback' => '__return_true',
            'args' => array(
                'id' => array(
                    'required' => true,
                    'validate_callback' => function ($param) {
                        return is_numeric($param);
                    }
                ),
            ),
        ));

        register_rest_route(self::NAMESPACE , '/collections/featured', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_featured_collections'),
            'permission_callback' => '__return_true',
        ));

        // Appointment endpoints
        register_rest_route(self::NAMESPACE , '/appointment/create', array(
            'methods' => 'POST',
            'callback' => array($this, 'create_appointment'),
            'permission_callback' => '__return_true',
            'args' => $this->get_appointment_args(),
        ));

        register_rest_route(self::NAMESPACE , '/appointments', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_appointments'),
            'permission_callback' => array($this, 'check_auth'),
        ));

        // User dashboard endpoint
        register_rest_route(self::NAMESPACE , '/user/dashboard', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_user_dashboard'),
            'permission_callback' => array($this, 'check_auth'),
        ));

        // Categories endpoint
        register_rest_route(self::NAMESPACE , '/categories', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_categories'),
            'permission_callback' => '__return_true',
        ));

        // Search endpoint
        register_rest_route(self::NAMESPACE , '/search', array(
            'methods' => 'GET',
            'callback' => array($this, 'search_collections'),
            'permission_callback' => '__return_true',
            'args' => array(
                'query' => array(
                    'required' => true,
                    'type' => 'string',
                ),
            ),
        ));
    }

    /**
     * Get Collections
     * 
     * GET /wp-json/katyura/v1/collections
     * 
     * Returns formatted collection list with all metadata
     */
    public function get_collections($request)
    {
        $params = $request->get_params();

        // Build query args
        $args = array(
            'post_type' => 'katyura_collection',
            'post_status' => 'publish',
            'posts_per_page' => isset($params['per_page']) ? intval($params['per_page']) : 10,
            'paged' => isset($params['page']) ? intval($params['page']) : 1,
            'orderby' => isset($params['orderby']) ? $params['orderby'] : 'date',
            'order' => isset($params['order']) ? $params['order'] : 'DESC',
        );

        // Filter by category
        if (isset($params['category'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'collection_category',
                    'field' => 'slug',
                    'terms' => $params['category'],
                ),
            );
        }

        // Filter by tag
        if (isset($params['tag'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'collection_tag',
                    'field' => 'slug',
                    'terms' => $params['tag'],
                ),
            );
        }

        // Filter by price range
        if (isset($params['min_price']) || isset($params['max_price'])) {
            $meta_query = array('relation' => 'AND');

            if (isset($params['min_price'])) {
                $meta_query[] = array(
                    'key' => '_katyura_price',
                    'value' => intval($params['min_price']),
                    'type' => 'NUMERIC',
                    'compare' => '>=',
                );
            }

            if (isset($params['max_price'])) {
                $meta_query[] = array(
                    'key' => '_katyura_price',
                    'value' => intval($params['max_price']),
                    'type' => 'NUMERIC',
                    'compare' => '<=',
                );
            }

            $args['meta_query'] = $meta_query;
        }

        // Execute query
        $query = new WP_Query($args);

        $collections = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $collections[] = $this->format_collection(get_post());
            }
            wp_reset_postdata();
        }

        // Build response
        $response = array(
            'success' => true,
            'collections' => $collections,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
            'current_page' => $args['paged'],
        );

        return new WP_REST_Response($response, 200);
    }

    /**
     * Get Single Collection
     * 
     * GET /wp-json/katyura/v1/collections/{id}
     */
    public function get_collection($request)
    {
        $id = $request['id'];
        $post = get_post($id);

        if (!$post || $post->post_type !== 'katyura_collection') {
            return new WP_Error('not_found', __('Collection not found', 'katyura-backend'), array('status' => 404));
        }

        if ($post->post_status !== 'publish') {
            return new WP_Error('not_published', __('Collection not available', 'katyura-backend'), array('status' => 403));
        }

        $collection = $this->format_collection($post);

        return new WP_REST_Response(array(
            'success' => true,
            'collection' => $collection,
        ), 200);
    }

    /**
     * Get Featured Collections
     * 
     * GET /wp-json/katyura/v1/collections/featured
     */
    public function get_featured_collections($request)
    {
        $args = array(
            'post_type' => 'katyura_collection',
            'post_status' => 'publish',
            'posts_per_page' => 6,
            'meta_key' => '_katyura_limited_edition',
            'meta_value' => '1',
            'orderby' => 'date',
            'order' => 'DESC',
        );

        $query = new WP_Query($args);

        $collections = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $collections[] = $this->format_collection(get_post());
            }
            wp_reset_postdata();
        }

        return new WP_REST_Response(array(
            'success' => true,
            'collections' => $collections,
        ), 200);
    }

    /**
     * Create Appointment
     * 
     * POST /wp-json/katyura/v1/appointment/create
     */
    public function create_appointment($request)
    {
        $params = $request->get_params();

        // Create appointment post
        $appointment_data = array(
            'post_title' => sanitize_text_field($params['name']) . ' - ' . sanitize_text_field($params['type']),
            'post_content' => sanitize_textarea_field($params['message']),
            'post_type' => 'katyura_appointment',
            'post_status' => 'publish',
        );

        $appointment_id = wp_insert_post($appointment_data);

        if (is_wp_error($appointment_id)) {
            return new WP_Error('creation_failed', __('Failed to create appointment', 'katyura-backend'), array('status' => 500));
        }

        // Save meta fields
        update_post_meta($appointment_id, '_katyura_customer_name', sanitize_text_field($params['name']));
        update_post_meta($appointment_id, '_katyura_customer_email', sanitize_email($params['email']));
        update_post_meta($appointment_id, '_katyura_customer_phone', sanitize_text_field($params['phone']));
        update_post_meta($appointment_id, '_katyura_appointment_type', sanitize_text_field($params['type']));
        update_post_meta($appointment_id, '_katyura_preferred_date', sanitize_text_field($params['date']));
        update_post_meta($appointment_id, '_katyura_preferred_time', sanitize_text_field($params['time']));
        update_post_meta($appointment_id, '_katyura_message', sanitize_textarea_field($params['message']));
        update_post_meta($appointment_id, '_katyura_appointment_status', 'pending');

        // Trigger new appointment notification
        do_action('katyura_new_appointment', $appointment_id);

        return new WP_REST_Response(array(
            'success' => true,
            'message' => __('Appointment request submitted successfully', 'katyura-backend'),
            'appointment_id' => $appointment_id,
        ), 201);
    }

    /**
     * Get Appointments (for logged-in users)
     * 
     * GET /wp-json/katyura/v1/appointments
     */
    public function get_appointments($request)
    {
        $user_id = get_current_user_id();
        $user = get_userdata($user_id);

        $args = array(
            'post_type' => 'katyura_appointment',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'date',
            'order' => 'DESC',
        );

        // If customer, filter by email
        if (in_array('katyura_customer', (array) $user->roles)) {
            $args['meta_query'] = array(
                array(
                    'key' => '_katyura_customer_email',
                    'value' => $user->user_email,
                ),
            );
        }

        $query = new WP_Query($args);

        $appointments = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $appointments[] = $this->format_appointment(get_post());
            }
            wp_reset_postdata();
        }

        return new WP_REST_Response(array(
            'success' => true,
            'appointments' => $appointments,
        ), 200);
    }

    /**
     * Get User Dashboard Data
     * 
     * GET /wp-json/katyura/v1/user/dashboard
     */
    public function get_user_dashboard($request)
    {
        $user_id = get_current_user_id();
        $user = get_userdata($user_id);

        // Get user appointments
        $args = array(
            'post_type' => 'katyura_appointment',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => '_katyura_customer_email',
                    'value' => $user->user_email,
                ),
            ),
            'orderby' => 'date',
            'order' => 'DESC',
        );

        $query = new WP_Query($args);

        $upcoming = array();
        $past = array();

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $appointment = $this->format_appointment(get_post());

                $status = get_post_meta(get_the_ID(), '_katyura_appointment_status', true);

                if ($status === 'completed' || $status === 'cancelled') {
                    $past[] = $appointment;
                } else {
                    $upcoming[] = $appointment;
                }
            }
            wp_reset_postdata();
        }

        // Get user profile data
        $profile = array(
            'id' => $user->ID,
            'name' => $user->display_name,
            'email' => $user->user_email,
            'phone' => get_user_meta($user_id, 'katyura_phone', true),
            'address' => get_user_meta($user_id, 'katyura_address', true),
            'preferred_style' => get_user_meta($user_id, 'katyura_preferred_style', true),
            'size_preferences' => get_user_meta($user_id, 'katyura_size_preferences', true),
        );

        return new WP_REST_Response(array(
            'success' => true,
            'profile' => $profile,
            'upcoming_appointments' => $upcoming,
            'past_appointments' => $past,
            'total_appointments' => count($upcoming) + count($past),
        ), 200);
    }

    /**
     * Get Categories
     * 
     * GET /wp-json/katyura/v1/categories
     */
    public function get_categories($request)
    {
        $categories = get_terms(array(
            'taxonomy' => 'collection_category',
            'hide_empty' => false,
        ));

        $formatted_categories = array();

        foreach ($categories as $category) {
            $formatted_categories[] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'count' => $category->count,
            );
        }

        return new WP_REST_Response(array(
            'success' => true,
            'categories' => $formatted_categories,
        ), 200);
    }

    /**
     * Search Collections
     * 
     * GET /wp-json/katyura/v1/search?query=bridal
     */
    public function search_collections($request)
    {
        $query = $request['query'];

        $args = array(
            'post_type' => 'katyura_collection',
            'post_status' => 'publish',
            's' => $query,
            'posts_per_page' => 20,
        );

        $search_query = new WP_Query($args);

        $collections = array();

        if ($search_query->have_posts()) {
            while ($search_query->have_posts()) {
                $search_query->the_post();
                $collections[] = $this->format_collection(get_post());
            }
            wp_reset_postdata();
        }

        return new WP_REST_Response(array(
            'success' => true,
            'query' => $query,
            'results' => $collections,
            'total_found' => $search_query->found_posts,
        ), 200);
    }

    /**
     * Format collection data for API response
     */
    private function format_collection($post)
    {
        $post_id = $post->ID;

        // Get featured image
        $featured_image = get_the_post_thumbnail_url($post_id, 'large');
        $featured_image_thumb = get_the_post_thumbnail_url($post_id, 'medium');

        // Get gallery images
        $gallery_images = get_post_meta($post_id, '_katyura_gallery_images', true);
        $gallery_urls = array();

        if ($gallery_images && is_array($gallery_images)) {
            foreach ($gallery_images as $image_id) {
                $gallery_urls[] = array(
                    'full' => wp_get_attachment_image_url($image_id, 'full'),
                    'large' => wp_get_attachment_image_url($image_id, 'large'),
                    'thumb' => wp_get_attachment_image_url($image_id, 'thumbnail'),
                );
            }
        }

        // Get categories
        $categories = wp_get_post_terms($post_id, 'collection_category');
        $category_data = array();
        foreach ($categories as $cat) {
            $category_data[] = array(
                'id' => $cat->term_id,
                'name' => $cat->name,
                'slug' => $cat->slug,
            );
        }

        // Get tags
        $tags = wp_get_post_terms($post_id, 'collection_tag');
        $tag_data = array();
        foreach ($tags as $tag) {
            $tag_data[] = array(
                'id' => $tag->term_id,
                'name' => $tag->name,
                'slug' => $tag->slug,
            );
        }

        // Get meta data
        $price = get_post_meta($post_id, '_katyura_price', true);
        $original_price = get_post_meta($post_id, '_katyura_original_price', true);
        $discount = get_post_meta($post_id, '_katyura_discount', true);

        return array(
            'id' => $post_id,
            'title' => get_the_title($post),
            'description' => apply_filters('the_content', $post->post_content),
            'excerpt' => get_the_excerpt($post),
            'slug' => $post->post_name,
            'featured_image' => $featured_image,
            'featured_image_thumb' => $featured_image_thumb,
            'gallery_images' => $gallery_urls,
            'price' => $price ? intval($price) : null,
            'original_price' => $original_price ? intval($original_price) : null,
            'discount' => $discount ? intval($discount) : null,
            'limited_edition' => get_post_meta($post_id, '_katyura_limited_edition', true) === '1',
            'available_sizes' => get_post_meta($post_id, '_katyura_available_sizes', true),
            'fabric' => get_post_meta($post_id, '_katyura_fabric', true),
            'care_instructions' => get_post_meta($post_id, '_katyura_care_instructions', true),
            'categories' => $category_data,
            'tags' => $tag_data,
            'date_created' => get_the_date('c', $post),
            'date_modified' => get_the_modified_date('c', $post),
        );
    }

    /**
     * Format appointment data for API response
     */
    private function format_appointment($post)
    {
        $post_id = $post->ID;

        return array(
            'id' => $post_id,
            'customer_name' => get_post_meta($post_id, '_katyura_customer_name', true),
            'customer_email' => get_post_meta($post_id, '_katyura_customer_email', true),
            'customer_phone' => get_post_meta($post_id, '_katyura_customer_phone', true),
            'type' => get_post_meta($post_id, '_katyura_appointment_type', true),
            'preferred_date' => get_post_meta($post_id, '_katyura_preferred_date', true),
            'preferred_time' => get_post_meta($post_id, '_katyura_preferred_time', true),
            'message' => get_post_meta($post_id, '_katyura_message', true),
            'status' => get_post_meta($post_id, '_katyura_appointment_status', true),
            'date_created' => get_the_date('c', $post),
        );
    }

    /**
     * Check user authentication
     */
    public function check_auth($request)
    {
        return is_user_logged_in();
    }

    /**
     * Get collection query arguments
     */
    private function get_collection_args()
    {
        return array(
            'category' => array(
                'type' => 'string',
                'description' => 'Filter by category slug',
            ),
            'tag' => array(
                'type' => 'string',
                'description' => 'Filter by tag slug',
            ),
            'min_price' => array(
                'type' => 'integer',
                'description' => 'Minimum price',
            ),
            'max_price' => array(
                'type' => 'integer',
                'description' => 'Maximum price',
            ),
            'per_page' => array(
                'type' => 'integer',
                'default' => 10,
                'description' => 'Items per page',
            ),
            'page' => array(
                'type' => 'integer',
                'default' => 1,
                'description' => 'Current page',
            ),
            'orderby' => array(
                'type' => 'string',
                'default' => 'date',
                'description' => 'Order by field',
            ),
            'order' => array(
                'type' => 'string',
                'default' => 'DESC',
                'description' => 'Order direction (ASC/DESC)',
            ),
        );
    }

    /**
     * Get appointment creation arguments
     */
    private function get_appointment_args()
    {
        return array(
            'name' => array(
                'required' => true,
                'type' => 'string',
                'validate_callback' => function ($param) {
                    return !empty($param);
                },
            ),
            'email' => array(
                'required' => true,
                'type' => 'string',
                'validate_callback' => 'is_email',
            ),
            'phone' => array(
                'type' => 'string',
            ),
            'type' => array(
                'required' => true,
                'type' => 'string',
                'enum' => array('bespoke', 'consultation', 'fitting', 'collection_viewing'),
            ),
            'date' => array(
                'type' => 'string',
            ),
            'time' => array(
                'type' => 'string',
            ),
            'message' => array(
                'type' => 'string',
            ),
        );
    }
}
