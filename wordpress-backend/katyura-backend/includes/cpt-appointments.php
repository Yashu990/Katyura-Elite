<?php
/**
 * Appointments Custom Post Type
 * 
 * Manages bespoke appointment requests and bookings
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Appointments CPT Class
 */
class Katyura_CPT_Appointments
{

    /**
     * The single instance of the class
     */
    protected static $_instance = null;

    /**
     * Post type slug
     */
    const POST_TYPE = 'katyura_appointment';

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
        add_action('init', array($this, 'register_post_type'));
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', array($this, 'custom_columns'));
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', array($this, 'custom_column_content'), 10, 2);
        add_action('transition_post_status', array($this, 'status_transition'), 10, 3);
    }

    /**
     * Register Appointments Custom Post Type
     */
    public function register_post_type()
    {
        $labels = array(
            'name' => _x('Appointments', 'Post Type General Name', 'katyura-backend'),
            'singular_name' => _x('Appointment', 'Post Type Singular Name', 'katyura-backend'),
            'menu_name' => __('Appointments', 'katyura-backend'),
            'name_admin_bar' => __('Appointment', 'katyura-backend'),
            'all_items' => __('All Appointments', 'katyura-backend'),
            'add_new_item' => __('Add New Appointment', 'katyura-backend'),
            'add_new' => __('Add New', 'katyura-backend'),
            'new_item' => __('New Appointment', 'katyura-backend'),
            'edit_item' => __('Edit Appointment', 'katyura-backend'),
            'update_item' => __('Update Appointment', 'katyura-backend'),
            'view_item' => __('View Appointment', 'katyura-backend'),
            'view_items' => __('View Appointments', 'katyura-backend'),
            'search_items' => __('Search Appointment', 'katyura-backend'),
            'not_found' => __('No appointments found', 'katyura-backend'),
            'not_found_in_trash' => __('No appointments found in Trash', 'katyura-backend'),
        );

        $args = array(
            'label' => __('Appointment', 'katyura-backend'),
            'description' => __('Bespoke Appointment Requests', 'katyura-backend'),
            'labels' => $labels,
            'supports' => array('title', 'editor'),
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
            'rest_base' => 'appointments',
        );

        register_post_type(self::POST_TYPE, $args);
    }

    /**
     * Add meta boxes
     */
    public function add_meta_boxes()
    {
        add_meta_box(
            'katyura_appointment_details',
            __('Appointment Details', 'katyura-backend'),
            array($this, 'render_appointment_details_metabox'),
            self::POST_TYPE,
            'normal',
            'high'
        );

        add_meta_box(
            'katyura_appointment_status',
            __('Appointment Status', 'katyura-backend'),
            array($this, 'render_status_metabox'),
            self::POST_TYPE,
            'side',
            'high'
        );

        add_meta_box(
            'katyura_appointment_notes',
            __('Internal Notes', 'katyura-backend'),
            array($this, 'render_notes_metabox'),
            self::POST_TYPE,
            'normal',
            'default'
        );
    }

    /**
     * Render Appointment Details meta box
     */
    public function render_appointment_details_metabox($post)
    {
        wp_nonce_field('katyura_appointment_details_nonce', 'katyura_appointment_details_nonce_field');

        // Get current values
        $customer_name = get_post_meta($post->ID, '_katyura_customer_name', true);
        $customer_email = get_post_meta($post->ID, '_katyura_customer_email', true);
        $customer_phone = get_post_meta($post->ID, '_katyura_customer_phone', true);
        $preferred_date = get_post_meta($post->ID, '_katyura_preferred_date', true);
        $preferred_time = get_post_meta($post->ID, '_katyura_preferred_time', true);
        $appointment_type = get_post_meta($post->ID, '_katyura_appointment_type', true);
        $message = get_post_meta($post->ID, '_katyura_message', true);

        ?>
        <div class="katyura-metabox-content">
            <table class="form-table">
                <tr>
                    <th><label for="katyura_customer_name">
                            <?php _e('Customer Name *', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <input type="text" id="katyura_customer_name" name="katyura_customer_name"
                            value="<?php echo esc_attr($customer_name); ?>" class="regular-text" required />
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_customer_email">
                            <?php _e('Email *', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <input type="email" id="katyura_customer_email" name="katyura_customer_email"
                            value="<?php echo esc_attr($customer_email); ?>" class="regular-text" required />
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_customer_phone">
                            <?php _e('Phone', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <input type="tel" id="katyura_customer_phone" name="katyura_customer_phone"
                            value="<?php echo esc_attr($customer_phone); ?>" class="regular-text" />
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_appointment_type">
                            <?php _e('Appointment Type', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <select id="katyura_appointment_type" name="katyura_appointment_type" class="regular-text">
                            <option value="bespoke" <?php selected($appointment_type, 'bespoke'); ?>>
                                <?php _e('Bespoke Design', 'katyura-backend'); ?>
                            </option>
                            <option value="consultation" <?php selected($appointment_type, 'consultation'); ?>>
                                <?php _e('Style Consultation', 'katyura-backend'); ?>
                            </option>
                            <option value="fitting" <?php selected($appointment_type, 'fitting'); ?>>
                                <?php _e('Fitting Session', 'katyura-backend'); ?>
                            </option>
                            <option value="collection_viewing" <?php selected($appointment_type, 'collection_viewing'); ?>>
                                <?php _e('Collection Viewing', 'katyura-backend'); ?>
                            </option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_preferred_date">
                            <?php _e('Preferred Date', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <input type="date" id="katyura_preferred_date" name="katyura_preferred_date"
                            value="<?php echo esc_attr($preferred_date); ?>" class="regular-text" />
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_preferred_time">
                            <?php _e('Preferred Time', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <input type="time" id="katyura_preferred_time" name="katyura_preferred_time"
                            value="<?php echo esc_attr($preferred_time); ?>" class="regular-text" />
                    </td>
                </tr>

                <tr>
                    <th><label for="katyura_message">
                            <?php _e('Customer Message', 'katyura-backend'); ?>
                        </label></th>
                    <td>
                        <textarea id="katyura_message" name="katyura_message" rows="5"
                            class="large-text"><?php echo esc_textarea($message); ?></textarea>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }

    /**
     * Render Status meta box
     */
    public function render_status_metabox($post)
    {
        wp_nonce_field('katyura_appointment_status_nonce', 'katyura_appointment_status_nonce_field');

        $status = get_post_meta($post->ID, '_katyura_appointment_status', true);
        $status = $status ? $status : 'pending';

        $created_date = get_the_date('F j, Y g:i a', $post->ID);
        $modified_date = get_the_modified_date('F j, Y g:i a', $post->ID);

        ?>
        <div class="katyura-status-metabox">
            <div class="misc-pub-section">
                <strong>
                    <?php _e('Status:', 'katyura-backend'); ?>
                </strong>
                <select name="katyura_appointment_status" id="katyura_appointment_status"
                    style="width: 100%; margin-top: 10px;">
                    <option value="pending" <?php selected($status, 'pending'); ?>>
                        <?php _e('⏳ Pending', 'katyura-backend'); ?>
                    </option>
                    <option value="approved" <?php selected($status, 'approved'); ?>>
                        <?php _e('✓ Approved', 'katyura-backend'); ?>
                    </option>
                    <option value="completed" <?php selected($status, 'completed'); ?>>
                        <?php _e('✓ Completed', 'katyura-backend'); ?>
                    </option>
                    <option value="cancelled" <?php selected($status, 'cancelled'); ?>>
                        <?php _e('✗ Cancelled', 'katyura-backend'); ?>
                    </option>
                </select>
            </div>

            <div class="misc-pub-section">
                <strong>
                    <?php _e('Requested:', 'katyura-backend'); ?>
                </strong><br>
                <?php echo $created_date; ?>
            </div>

            <?php if ($created_date !== $modified_date): ?>
                <div class="misc-pub-section">
                    <strong>
                        <?php _e('Last Updated:', 'katyura-backend'); ?>
                    </strong><br>
                    <?php echo $modified_date; ?>
                </div>
            <?php endif; ?>
        </div>

        <style>
            .katyura-status-metabox .misc-pub-section {
                padding: 10px 0;
                border-bottom: 1px solid #f0f0f1;
            }

            .katyura-status-metabox .misc-pub-section:last-child {
                border-bottom: none;
            }
        </style>
        <?php
    }

    /**
     * Render Notes meta box
     */
    public function render_notes_metabox($post)
    {
        wp_nonce_field('katyura_appointment_notes_nonce', 'katyura_appointment_notes_nonce_field');

        $notes = get_post_meta($post->ID, '_katyura_internal_notes', true);

        ?>
        <div class="katyura-notes-metabox">
            <textarea id="katyura_internal_notes" name="katyura_internal_notes" rows="6" class="large-text"
                placeholder="<?php _e('Add internal notes (not visible to customer)...', 'katyura-backend'); ?>"><?php echo esc_textarea($notes); ?></textarea>

            <p class="description">
                <?php _e('These notes are private and will not be shown to the customer.', 'katyura-backend'); ?>
            </p>
        </div>
        <?php
    }

    /**
     * Save meta box data
     */
    public function save_meta_boxes($post_id)
    {
        // Check nonces
        if (
            !isset($_POST['katyura_appointment_details_nonce_field']) ||
            !wp_verify_nonce($_POST['katyura_appointment_details_nonce_field'], 'katyura_appointment_details_nonce')
        ) {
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

        // Save appointment details
        $fields = array(
            'katyura_customer_name',
            'katyura_customer_email',
            'katyura_customer_phone',
            'katyura_appointment_type',
            'katyura_preferred_date',
            'katyura_preferred_time',
            'katyura_message',
            'katyura_internal_notes'
        );

        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            }
        }

        // Save status
        if (isset($_POST['katyura_appointment_status'])) {
            $old_status = get_post_meta($post_id, '_katyura_appointment_status', true);
            $new_status = sanitize_text_field($_POST['katyura_appointment_status']);

            update_post_meta($post_id, '_katyura_appointment_status', $new_status);

            // Trigger notification if status changed
            if ($old_status !== $new_status) {
                do_action('katyura_appointment_status_changed', $post_id, $old_status, $new_status);
            }
        }
    }

    /**
     * Handle post status transitions
     */
    public function status_transition($new_status, $old_status, $post)
    {
        if ($post->post_type !== self::POST_TYPE) {
            return;
        }

        // Trigger notification when appointment is published
        if ($new_status === 'publish' && $old_status !== 'publish') {
            do_action('katyura_new_appointment', $post->ID);
        }
    }

    /**
     * Add custom columns
     */
    public function custom_columns($columns)
    {
        $new_columns = array();

        foreach ($columns as $key => $value) {
            if ($key === 'title') {
                $new_columns['customer'] = __('Customer', 'katyura-backend');
                $new_columns['appointment_date'] = __('Appointment Date', 'katyura-backend');
                $new_columns['type'] = __('Type', 'katyura-backend');
                $new_columns['status'] = __('Status', 'katyura-backend');
            }
            $new_columns[$key] = $value;
        }

        return $new_columns;
    }

    /**
     * Display custom column content
     */
    public function custom_column_content($column, $post_id)
    {
        switch ($column) {
            case 'customer':
                $name = get_post_meta($post_id, '_katyura_customer_name', true);
                $email = get_post_meta($post_id, '_katyura_customer_email', true);
                $phone = get_post_meta($post_id, '_katyura_customer_phone', true);

                echo '<strong>' . esc_html($name) . '</strong><br>';
                if ($email)
                    echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a><br>';
                if ($phone)
                    echo esc_html($phone);
                break;

            case 'appointment_date':
                $date = get_post_meta($post_id, '_katyura_preferred_date', true);
                $time = get_post_meta($post_id, '_katyura_preferred_time', true);

                if ($date) {
                    echo date('M j, Y', strtotime($date));
                    if ($time) {
                        echo '<br>' . date('g:i A', strtotime($time));
                    }
                } else {
                    echo '—';
                }
                break;

            case 'type':
                $type = get_post_meta($post_id, '_katyura_appointment_type', true);
                $types = array(
                    'bespoke' => __('Bespoke', 'katyura-backend'),
                    'consultation' => __('Consultation', 'katyura-backend'),
                    'fitting' => __('Fitting', 'katyura-backend'),
                    'collection_viewing' => __('Viewing', 'katyura-backend'),
                );
                echo isset($types[$type]) ? $types[$type] : '—';
                break;

            case 'status':
                $status = get_post_meta($post_id, '_katyura_appointment_status', true);
                $status = $status ? $status : 'pending';

                $status_labels = array(
                    'pending' => '<span style="color: #f0ad4e;">⏳ Pending</span>',
                    'approved' => '<span style="color: #5cb85c;">✓ Approved</span>',
                    'completed' => '<span style="color: #337ab7;">✓ Completed</span>',
                    'cancelled' => '<span style="color: #d9534f;">✗ Cancelled</span>',
                );

                echo isset($status_labels[$status]) ? $status_labels[$status] : '—';
                break;
        }
    }
}
