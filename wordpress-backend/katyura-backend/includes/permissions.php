<?php
/**
 * User Permissions & Roles
 * 
 * Manages custom user roles and capabilities for KATYURA ELITE
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Permissions Class
 */
class Katyura_Permissions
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
        // Register custom roles on plugin activation
        register_activation_hook(KATYURA_PLUGIN_DIR . 'katyura-backend.php', array($this, 'add_custom_roles'));

        // Remove custom roles on plugin deactivation
        register_deactivation_hook(KATYURA_PLUGIN_DIR . 'katyura-backend.php', array($this, 'remove_custom_roles'));

        // Modify user capabilities
        add_action('init', array($this, 'modify_capabilities'));

        // Restrict admin access
        add_action('admin_init', array($this, 'restrict_admin_access'));

        // Filter posts by user
        add_action('pre_get_posts', array($this, 'filter_appointments_by_user'));

        // Custom login/register hooks
        add_action('user_register', array($this, 'assign_default_role'));

        // Add custom profile fields
        add_action('show_user_profile', array($this, 'custom_user_profile_fields'));
        add_action('edit_user_profile', array($this, 'custom_user_profile_fields'));
        add_action('personal_options_update', array($this, 'save_custom_profile_fields'));
        add_action('edit_user_profile_update', array($this, 'save_custom_profile_fields'));
    }

    /**
     * Add custom user roles
     * Called on plugin activation
     */
    public function add_custom_roles()
    {
        // Add Customer Role
        add_role(
            'katyura_customer',
            __('KATYURA Customer', 'katyura-backend'),
            array(
                'read' => true,  // Read access to WordPress
                'edit_posts' => false, // Cannot create posts
                'delete_posts' => false, // Cannot delete posts

                // Custom capabilities for customers
                'view_own_appointments' => true,  // View their own appointments
                'create_appointment' => true,  // Create appointment requests
                'edit_own_profile' => true,  // Edit their profile
                'view_collections' => true,  // View collections
            )
        );

        // Add Katyura Admin Role (more specific than WP Administrator)
        add_role(
            'katyura_admin',
            __('KATYURA Administrator', 'katyura-backend'),
            array(
                'read' => true,
                'edit_posts' => true,
                'delete_posts' => true,
                'publish_posts' => true,
                'upload_files' => true,

                // Collections Management
                'edit_collections' => true,
                'edit_others_collections' => true,
                'publish_collections' => true,
                'read_private_collections' => true,
                'delete_collections' => true,
                'delete_private_collections' => true,
                'delete_published_collections' => true,
                'delete_others_collections' => true,
                'edit_private_collections' => true,
                'edit_published_collections' => true,

                // Appointments Management
                'edit_appointments' => true,
                'edit_others_appointments' => true,
                'publish_appointments' => true,
                'read_private_appointments' => true,
                'delete_appointments' => true,
                'approve_appointments' => true,
                'manage_all_appointments' => true,

                // Notifications
                'send_notifications' => true,

                // User Management
                'list_users' => true,
                'edit_users' => true,
                'create_users' => true,
                'delete_users' => false, // Safety: cannot delete users
            )
        );

        // Add capabilities to default WordPress Administrator
        $admin_role = get_role('administrator');
        if ($admin_role) {
            // Collections
            $admin_role->add_cap('edit_collections');
            $admin_role->add_cap('edit_others_collections');
            $admin_role->add_cap('publish_collections');
            $admin_role->add_cap('read_private_collections');
            $admin_role->add_cap('delete_collections');

            // Appointments
            $admin_role->add_cap('edit_appointments');
            $admin_role->add_cap('edit_others_appointments');
            $admin_role->add_cap('publish_appointments');
            $admin_role->add_cap('read_private_appointments');
            $admin_role->add_cap('delete_appointments');
            $admin_role->add_cap('approve_appointments');
            $admin_role->add_cap('manage_all_appointments');
            $admin_role->add_cap('send_notifications');
        }

        error_log('KATYURA: Custom user roles added successfully');
    }

    /**
     * Remove custom user roles
     * Called on plugin deactivation
     */
    public function remove_custom_roles()
    {
        // Remove custom roles
        remove_role('katyura_customer');
        remove_role('katyura_admin');

        // Remove custom capabilities from administrator
        $admin_role = get_role('administrator');
        if ($admin_role) {
            $admin_role->remove_cap('edit_collections');
            $admin_role->remove_cap('edit_others_collections');
            $admin_role->remove_cap('publish_collections');
            $admin_role->remove_cap('read_private_collections');
            $admin_role->remove_cap('delete_collections');
            $admin_role->remove_cap('edit_appointments');
            $admin_role->remove_cap('edit_others_appointments');
            $admin_role->remove_cap('publish_appointments');
            $admin_role->remove_cap('read_private_appointments');
            $admin_role->remove_cap('delete_appointments');
            $admin_role->remove_cap('approve_appointments');
            $admin_role->remove_cap('manage_all_appointments');
            $admin_role->remove_cap('send_notifications');
        }

        error_log('KATYURA: Custom user roles removed');
    }

    /**
     * Modify user capabilities dynamically
     */
    public function modify_capabilities()
    {
        // Get current user
        $user = wp_get_current_user();

        if (!$user->ID) {
            return;
        }

        // Additional capability modifications can be added here
    }

    /**
     * Restrict admin dashboard access for customers
     */
    public function restrict_admin_access()
    {
        // Get current user
        $user = wp_get_current_user();

        if (!$user->ID) {
            return;
        }

        // If user is a customer and trying to access admin dashboard
        if (in_array('katyura_customer', (array) $user->roles)) {
            // Allow AJAX requests
            if (defined('DOING_AJAX') && DOING_AJAX) {
                return;
            }

            // Redirect to frontend
            if (!current_user_can('edit_posts')) {
                wp_redirect(home_url('/account.html')); // Redirect to customer dashboard
                exit;
            }
        }
    }

    /**
     * Filter appointments to show only user's own appointments for customers
     */
    public function filter_appointments_by_user($query)
    {
        // Only in admin area
        if (!is_admin()) {
            return;
        }

        // Only for appointments post type
        if (!isset($query->query['post_type']) || $query->query['post_type'] !== 'katyura_appointment') {
            return;
        }

        // Get current user
        $user = wp_get_current_user();

        // If user is a customer, show only their own appointments
        if (in_array('katyura_customer', (array) $user->roles)) {
            // Get appointments where customer email matches user email
            $query->set('meta_query', array(
                array(
                    'key' => '_katyura_customer_email',
                    'value' => $user->user_email,
                    'compare' => '='
                )
            ));
        }

        // Admins can see all appointments (no filter)
    }

    /**
     * Assign default role to new users
     */
    public function assign_default_role($user_id)
    {
        $user = get_userdata($user_id);

        // If no roles assigned, set as customer
        if (empty($user->roles)) {
            $user->set_role('katyura_customer');
        }
    }

    /**
     * Add custom fields to user profile
     */
    public function custom_user_profile_fields($user)
    {
        // Only show for customers and katyura admins
        if (
            !in_array('katyura_customer', (array) $user->roles) &&
            !in_array('katyura_admin', (array) $user->roles)
        ) {
            return;
        }

        // Get current values
        $phone = get_user_meta($user->ID, 'katyura_phone', true);
        $address = get_user_meta($user->ID, 'katyura_address', true);
        $preferred_style = get_user_meta($user->ID, 'katyura_preferred_style', true);
        $size_preferences = get_user_meta($user->ID, 'katyura_size_preferences', true);

        ?>
        <h2>
            <?php _e('KATYURA ELITE Profile', 'katyura-backend'); ?>
        </h2>
        <table class="form-table">
            <tr>
                <th><label for="katyura_phone">
                        <?php _e('Phone Number', 'katyura-backend'); ?>
                    </label></th>
                <td>
                    <input type="tel" name="katyura_phone" id="katyura_phone" value="<?php echo esc_attr($phone); ?>"
                        class="regular-text" />
                    <p class="description">
                        <?php _e('Your contact number for appointments', 'katyura-backend'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><label for="katyura_address">
                        <?php _e('Address', 'katyura-backend'); ?>
                    </label></th>
                <td>
                    <textarea name="katyura_address" id="katyura_address" rows="3"
                        class="large-text"><?php echo esc_textarea($address); ?></textarea>
                    <p class="description">
                        <?php _e('Your address for bespoke deliveries', 'katyura-backend'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><label for="katyura_preferred_style">
                        <?php _e('Preferred Style', 'katyura-backend'); ?>
                    </label></th>
                <td>
                    <select name="katyura_preferred_style" id="katyura_preferred_style" class="regular-text">
                        <option value="">
                            <?php _e('Select your style preference', 'katyura-backend'); ?>
                        </option>
                        <option value="classic" <?php selected($preferred_style, 'classic'); ?>>
                            <?php _e('Classic Elegance', 'katyura-backend'); ?>
                        </option>
                        <option value="modern" <?php selected($preferred_style, 'modern'); ?>>
                            <?php _e('Modern & Contemporary', 'katyura-backend'); ?>
                        </option>
                        <option value="traditional" <?php selected($preferred_style, 'traditional'); ?>>
                            <?php _e('Traditional', 'katyura-backend'); ?>
                        </option>
                        <option value="fusion" <?php selected($preferred_style, 'fusion'); ?>>
                            <?php _e('Fusion & Eclectic', 'katyura-backend'); ?>
                        </option>
                    </select>
                    <p class="description">
                        <?php _e('Help us recommend collections that match your taste', 'katyura-backend'); ?>
                    </p>
                </td>
            </tr>

            <tr>
                <th><label for="katyura_size_preferences">
                        <?php _e('Size Preferences', 'katyura-backend'); ?>
                    </label></th>
                <td>
                    <input type="text" name="katyura_size_preferences" id="katyura_size_preferences"
                        value="<?php echo esc_attr($size_preferences); ?>" class="regular-text" placeholder="e.g., M, L" />
                    <p class="description">
                        <?php _e('Your typical sizes (e.g., S, M, L, XL)', 'katyura-backend'); ?>
                    </p>
                </td>
            </tr>
        </table>
        <?php
    }

    /**
     * Save custom profile fields
     */
    public function save_custom_profile_fields($user_id)
    {
        // Check permissions
        if (!current_user_can('edit_user', $user_id)) {
            return false;
        }

        // Save phone
        if (isset($_POST['katyura_phone'])) {
            update_user_meta($user_id, 'katyura_phone', sanitize_text_field($_POST['katyura_phone']));
        }

        // Save address
        if (isset($_POST['katyura_address'])) {
            update_user_meta($user_id, 'katyura_address', sanitize_textarea_field($_POST['katyura_address']));
        }

        // Save preferred style
        if (isset($_POST['katyura_preferred_style'])) {
            update_user_meta($user_id, 'katyura_preferred_style', sanitize_text_field($_POST['katyura_preferred_style']));
        }

        // Save size preferences
        if (isset($_POST['katyura_size_preferences'])) {
            update_user_meta($user_id, 'katyura_size_preferences', sanitize_text_field($_POST['katyura_size_preferences']));
        }
    }

    /**
     * Check if user can view appointment
     */
    public static function can_view_appointment($post_id, $user_id = null)
    {
        // Get user ID
        if (!$user_id) {
            $user_id = get_current_user_id();
        }

        if (!$user_id) {
            return false;
        }

        $user = get_userdata($user_id);

        // Admins can view all
        if (
            in_array('administrator', (array) $user->roles) ||
            in_array('katyura_admin', (array) $user->roles)
        ) {
            return true;
        }

        // Customers can view only their own
        if (in_array('katyura_customer', (array) $user->roles)) {
            $appointment_email = get_post_meta($post_id, '_katyura_customer_email', true);
            return ($appointment_email === $user->user_email);
        }

        return false;
    }

    /**
     * Check if user can approve appointment
     */
    public static function can_approve_appointment($user_id = null)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }

        return current_user_can('approve_appointments');
    }

    /**
     * Check if user can manage collections
     */
    public static function can_manage_collections($user_id = null)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }

        return current_user_can('edit_collections');
    }

    /**
     * Check if user can send notifications
     */
    public static function can_send_notifications($user_id = null)
    {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }

        return current_user_can('send_notifications');
    }
}
