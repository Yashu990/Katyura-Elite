<?php
/**
 * Plugin Name: KATYURA ELITE Backend
 * Plugin URI: https://katyuraelite.com
 * Description: Complete backend system for KATYURA ELITE luxury fashion platform. Manages collections, appointments, users, and provides REST APIs.
 * Version: 1.0.0
 * Author: Yogesh Katyura
 * Author URI: https://katyuraelite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: katyura-backend
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('KATYURA_VERSION', '1.0.0');
define('KATYURA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('KATYURA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('KATYURA_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main KATYURA ELITE Backend Class
 * 
 * @class Katyura_Backend
 * @version 1.0.0
 */
final class Katyura_Backend
{

    /**
     * The single instance of the class
     * @var Katyura_Backend
     */
    protected static $_instance = null;

    /**
     * Main Katyura_Backend Instance
     * 
     * Ensures only one instance of Katyura_Backend is loaded or can be loaded.
     * 
     * @static
     * @return Katyura_Backend - Main instance
     */
    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Katyura_Backend Constructor
     */
    public function __construct()
    {
        $this->includes();
        $this->init_hooks();

        do_action('katyura_backend_loaded');
    }

    /**
     * Include required core files
     */
    private function includes()
    {
        // Custom Post Types
        require_once KATYURA_PLUGIN_DIR . 'includes/cpt-collections.php';
        require_once KATYURA_PLUGIN_DIR . 'includes/cpt-appointments.php';

        // Taxonomies
        require_once KATYURA_PLUGIN_DIR . 'includes/taxonomies.php';

        // REST API
        require_once KATYURA_PLUGIN_DIR . 'includes/rest-api.php';

        // Admin Panels
        require_once KATYURA_PLUGIN_DIR . 'includes/admin-panels.php';

        // Notifications
        require_once KATYURA_PLUGIN_DIR . 'includes/notifications.php';

        // Permissions & Security
        require_once KATYURA_PLUGIN_DIR . 'includes/permissions.php';
        require_once KATYURA_PLUGIN_DIR . 'includes/security.php';
    }

    /**
     * Hook into actions and filters
     */
    private function init_hooks()
    {
        // Activation & Deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        // Initialize plugin
        add_action('init', array($this, 'init'), 0);

        // Load plugin textdomain
        add_action('init', array($this, 'load_textdomain'));

        // Enqueue admin scripts and styles
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
    }

    /**
     * Init Katyura Backend when WordPress initializes
     */
    public function init()
    {
        // Initialize Custom Post Types
        Katyura_CPT_Collections::instance();
        Katyura_CPT_Appointments::instance();

        // Initialize Taxonomies
        Katyura_Taxonomies::instance();

        // Initialize REST API
        Katyura_REST_API::instance();

        // Initialize Admin Panels
        Katyura_Admin_Panels::instance();

        // Initialize Notifications
        Katyura_Notifications::instance();

        // Initialize Permissions
        Katyura_Permissions::instance();

        // Initialize Security
        Katyura_Security::instance();

        do_action('katyura_backend_init');
    }

    /**
     * Load plugin textdomain for translations
     */
    public function load_textdomain()
    {
        load_plugin_textdomain('katyura-backend', false, dirname(KATYURA_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function admin_scripts($hook)
    {
        // Enqueue admin CSS
        wp_enqueue_style(
            'katyura-admin-css',
            KATYURA_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            KATYURA_VERSION
        );

        // Enqueue admin JS
        wp_enqueue_script(
            'katyura-admin-js',
            KATYURA_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            KATYURA_VERSION,
            true
        );

        // Localize script for AJAX
        wp_localize_script('katyura-admin-js', 'katyuraAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('katyura_admin_nonce'),
            'restUrl' => rest_url('katyura/v1/'),
            'restNonce' => wp_create_nonce('wp_rest')
        ));
    }

    /**
     * Plugin activation
     */
    public function activate()
    {
        // Create custom database tables if needed (for future use)
        $this->create_tables();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Set default options
        $this->set_default_options();

        // Log activation
        error_log('KATYURA ELITE Backend Plugin Activated');
    }

    /**
     * Plugin deactivation
     */
    public function deactivate()
    {
        // Flush rewrite rules
        flush_rewrite_rules();

        // Log deactivation
        error_log('KATYURA ELITE Backend Plugin Deactivated');
    }

    /**
     * Create custom database tables
     */
    private function create_tables()
    {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Future: Create custom tables for advanced features
        // For now, we use WordPress CPTs

        // Example table for future AI features
        /*
        $table_name = $wpdb->prefix . 'katyura_ai_recommendations';

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            collection_id bigint(20) NOT NULL,
            recommendation_score float NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        */
    }

    /**
     * Set default plugin options
     */
    private function set_default_options()
    {
        // Set default email templates
        if (!get_option('katyura_email_templates')) {
            update_option('katyura_email_templates', array(
                'appointment_pending' => 'Your bespoke appointment request has been received.',
                'appointment_approved' => 'Your appointment has been approved!',
                'appointment_completed' => 'Thank you for choosing KATYURA ELITE.'
            ));
        }

        // Set default notification settings
        if (!get_option('katyura_notifications_enabled')) {
            update_option('katyura_notifications_enabled', true);
        }
    }

    /**
     * Get plugin version
     */
    public function version()
    {
        return KATYURA_VERSION;
    }
}

/**
 * Main instance of Katyura_Backend
 * 
 * Returns the main instance of KB to prevent the need to use globals.
 * 
 * @return Katyura_Backend
 */
function Katyura_Backend()
{
    return Katyura_Backend::instance();
}

// Initialize plugin
Katyura_Backend();
