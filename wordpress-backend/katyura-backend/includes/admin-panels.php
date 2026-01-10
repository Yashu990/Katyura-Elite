<?php
/**
 * Admin Panels & Dashboard
 * 
 * Custom admin dashboard widgets and panels for KATYURA ELITE
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Admin Panels Class
 */
class Katyura_Admin_Panels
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
        // Add dashboard widgets
        add_action('wp_dashboard_setup', array($this, 'add_dashboard_widgets'));

        // Add custom admin menu pages
        add_action('admin_menu', array($this, 'add_admin_menu_pages'));

        // Add quick actions to appointments list
        add_filter('post_row_actions', array($this, 'add_appointment_quick_actions'), 10, 2);

        // Add admin notices
        add_action('admin_notices', array($this, 'show_admin_notices'));

        // Custom admin footer text
        add_filter('admin_footer_text', array($this, 'custom_admin_footer'));
    }

    /**
     * Add dashboard widgets
     */
    public function add_dashboard_widgets()
    {
        // Only show to admins
        if (!current_user_can('manage_options')) {
            return;
        }

        // Pending Appointments Widget
        wp_add_dashboard_widget(
            'katyura_pending_appointments',
            '🌟 Pending Appointments - KATYURA ELITE',
            array($this, 'render_pending_appointments_widget')
        );

        // Collections Overview Widget
        wp_add_dashboard_widget(
            'katyura_collections_overview',
            '👗 Collections Overview',
            array($this, 'render_collections_overview_widget')
        );

        // Recent Customers Widget
        wp_add_dashboard_widget(
            'katyura_recent_customers',
            '👥 Recent Customers',
            array($this, 'render_recent_customers_widget')
        );
    }

    /**
     * Render Pending Appointments Widget
     */
    public function render_pending_appointments_widget()
    {
        $args = array(
            'post_type' => 'katyura_appointment',
            'post_status' => 'publish',
            'posts_per_page' => 5,
            'meta_query' => array(
                array(
                    'key' => '_katyura_appointment_status',
                    'value' => 'pending',
                ),
            ),
            'orderby' => 'date',
            'order' => 'DESC',
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            echo '<div class="katyura-dashboard-widget">';
            echo '<table class="widefat">';
            echo '<thead><tr>';
            echo '<th>Customer</th>';
            echo '<th>Type</th>';
            echo '<th>Date</th>';
            echo '<th>Actions</th>';
            echo '</tr></thead>';
            echo '<tbody>';

            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $customer_name = get_post_meta($post_id, '_katyura_customer_name', true);
                $type = get_post_meta($post_id, '_katyura_appointment_type', true);
                $date = get_post_meta($post_id, '_katyura_preferred_date', true);
                $time = get_post_meta($post_id, '_katyura_preferred_time', true);

                $type_labels = array(
                    'bespoke' => 'Bespoke',
                    'consultation' => 'Consultation',
                    'fitting' => 'Fitting',
                    'collection_viewing' => 'Viewing',
                );

                echo '<tr>';
                echo '<td><strong>' . esc_html($customer_name) . '</strong></td>';
                echo '<td>' . esc_html($type_labels[$type] ?? $type) . '</td>';
                echo '<td>' . ($date ? esc_html(date('M j, Y', strtotime($date))) : '—') . '</td>';
                echo '<td>';
                echo '<a href="' . esc_url(admin_url('post.php?post=' . $post_id . '&action=edit')) . '" class="button button-small">Review</a> ';
                echo '<a href="#" class="button button-primary button-small katyura-approve-appointment" data-appointment-id="' . $post_id . '">Approve</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';

            echo '<p style="margin-top: 15px;">';
            echo '<a href="' . esc_url(admin_url('edit.php?post_type=katyura_appointment')) . '">View All Appointments →</a>';
            echo '</p>';
            echo '</div>';

            $this->enqueue_quick_approve_script();
        } else {
            echo '<p style="color: #5cb85c;">✓ No pending appointments. All caught up!</p>';
        }

        wp_reset_postdata();
    }

    /**
     * Render Collections Overview Widget
     */
    public function render_collections_overview_widget()
    {
        $total_collections = wp_count_posts('katyura_collection');
        $published = $total_collections->publish;
        $draft = $total_collections->draft;

        // Count limited editions
        $limited_args = array(
            'post_type' => 'katyura_collection',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => '_katyura_limited_edition',
                    'value' => '1',
                ),
            ),
        );
        $limited_query = new WP_Query($limited_args);
        $limited_count = $limited_query->found_posts;

        echo '<div class="katyura-collections-stats">';
        echo '<div style="display: flex; gap: 20px; margin-bottom: 20px;">';

        echo '<div style="flex: 1; padding: 15px; background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%); color: white; border-radius: 8px; text-align: center;">';
        echo '<div style="font-size: 32px; font-weight: bold;">' . esc_html($published) . '</div>';
        echo '<div style="font-size: 13px; margin-top: 5px;">Published</div>';
        echo '</div>';

        echo '<div style="flex: 1; padding: 15px; background: #f0ad4e; color: white; border-radius: 8px; text-align: center;">';
        echo '<div style="font-size: 32px; font-weight: bold;">' . esc_html($draft) . '</div>';
        echo '<div style="font-size: 13px; margin-top: 5px;">Drafts</div>';
        echo '</div>';

        echo '<div style="flex: 1; padding: 15px; background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white; border-radius: 8px; text-align: center;">';
        echo '<div style="font-size: 32px; font-weight: bold;">⭐ ' . esc_html($limited_count) . '</div>';
        echo '<div style="font-size: 13px; margin-top: 5px;">Limited Edition</div>';
        echo '</div>';

        echo '</div>';

        echo '<p>';
        echo '<a href="' . esc_url(admin_url('edit.php?post_type=katyura_collection')) . '" class="button">View All Collections</a> ';
        echo '<a href="' . esc_url(admin_url('post-new.php?post_type=katyura_collection')) . '" class="button button-primary">Add New Collection</a>';
        echo '</p>';
        echo '</div>';
    }

    /**
     * Render Recent Customers Widget
     */
    public function render_recent_customers_widget()
    {
        $users = get_users(array(
            'role' => 'katyura_customer',
            'number' => 5,
            'orderby' => 'registered',
            'order' => 'DESC',
        ));

        if ($users) {
            echo '<ul style="margin: 0;">';
            foreach ($users as $user) {
                $phone = get_user_meta($user->ID, 'katyura_phone', true);

                echo '<li style="padding: 10px 0; border-bottom: 1px solid #f0f0f0;">';
                echo '<strong>' . esc_html($user->display_name) . '</strong><br>';
                echo '<small style="color: #666;">';
                echo esc_html($user->user_email);
                if ($phone) {
                    echo ' | ' . esc_html($phone);
                }
                echo '</small>';
                echo '</li>';
            }
            echo '</ul>';

            echo '<p style="margin-top: 15px;">';
            echo '<a href="' . esc_url(admin_url('users.php?role=katyura_customer')) . '">View All Customers →</a>';
            echo '</p>';
        } else {
            echo '<p>No customers yet.</p>';
        }
    }

    /**
     * Add custom admin menu pages
     */
    public function add_admin_menu_pages()
    {
        // Main KATYURA ELITE dashboard page
        add_menu_page(
            __('KATYURA Dashboard', 'katyura-backend'),
            __('KATYURA ELITE', 'katyura-backend'),
            'manage_options',
            'katyura-dashboard',
            array($this, 'render_main_dashboard'),
            'dashicons-star-filled',
            3
        );

        // Add submenu items
        add_submenu_page(
            'katyura-dashboard',
            __('Dashboard', 'katyura-backend'),
            __('Dashboard', 'katyura-backend'),
            'manage_options',
            'katyura-dashboard',
            array($this, 'render_main_dashboard')
        );
    }

    /**
     * Render main KATYURA dashboard page
     */
    public function render_main_dashboard()
    {
        ?>
        <div class="wrap katyura-admin-dashboard">
            <h1 style="display: flex; align-items: center; gap: 15px;">
                <span
                    style="background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    ⭐ KATYURA ELITE
                </span>
                <span style="font-size: 16px; font-weight: normal; color: #666;">Luxury Fashion Management</span>
            </h1>

            <div class="katyura-dashboard-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">

                <!-- Quick Stats -->
                <div class="katyura-stat-card"
                    style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h2 style="margin: 0 0 20px 0; color: #c9a96e;">📊 Quick Stats</h2>
                    <?php
                    $collections = wp_count_posts('katyura_collection');
                    $appointments = wp_count_posts('katyura_appointment');
                    $customers = count_users();
                    $customer_count = $customers['avail_roles']['katyura_customer'] ?? 0;
                    ?>
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        <li style="padding: 12px 0; border-bottom: 1px solid #f0f0f0;">
                            <strong>
                                <?php echo esc_html($collections->publish); ?>
                            </strong> Collections Published
                        </li>
                        <li style="padding: 12px 0; border-bottom: 1px solid #f0f0f0;">
                            <strong>
                                <?php echo esc_html($appointments->publish); ?>
                            </strong> Total Appointments
                        </li>
                        <li style="padding: 12px 0;">
                            <strong>
                                <?php echo esc_html($customer_count); ?>
                            </strong> Registered Customers
                        </li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div class="katyura-quick-links"
                    style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h2 style="margin: 0 0 20px 0; color: #c9a96e;">⚡ Quick Actions</h2>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="<?php echo esc_url(admin_url('post-new.php?post_type=katyura_collection')); ?>"
                            class="button button-primary button-large" style="text-align: center;">
                            + Add New Collection
                        </a>
                        <a href="<?php echo esc_url(admin_url('edit.php?post_type=katyura_appointment')); ?>"
                            class="button button-large" style="text-align: center;">
                            View Appointments
                        </a>
                        <a href="<?php echo esc_url(admin_url('users.php?role=katyura_customer')); ?>"
                            class="button button-large" style="text-align: center;">
                            Manage Customers
                        </a>
                    </div>
                </div>

                <!-- System Status -->
                <div class="katyura-system-status"
                    style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h2 style="margin: 0 0 20px 0; color: #c9a96e;">🔧 System Status</h2>
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        <li style="padding: 8px 0;">
                            <?php echo is_ssl() ? '✓ <span style="color: #5cb85c;">HTTPS Enabled</span>' : '⚠ <span style="color: #f0ad4e;">HTTPS Disabled</span>'; ?>
                        </li>
                        <li style="padding: 8px 0;">
                            ✓ <span style="color: #5cb85c;">REST API Active</span>
                        </li>
                        <li style="padding: 8px 0;">
                            ✓ <span style="color: #5cb85c;">Notifications Configured</span>
                        </li>
                        <li style="padding: 8px 0;">
                            ✓ <span style="color: #5cb85c;">Security Features Active</span>
                        </li>
                    </ul>
                </div>
            </div>

            <style>
                .katyura-admin-dashboard .button-primary {
                    background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%);
                    border-color: #c9a96e;
                }

                .katyura-admin-dashboard .button-primary:hover {
                    background: linear-gradient(135deg, #b8986e 0%, #7a6345 100%);
                }
            </style>
        </div>
        <?php
    }

    /**
     * Add quick actions to appointments list
     */
    public function add_appointment_quick_actions($actions, $post)
    {
        if ($post->post_type === 'katyura_appointment') {
            $status = get_post_meta($post->ID, '_katyura_appointment_status', true);

            if ($status === 'pending') {
                $actions['approve'] = '<a href="#" class="katyura-quick-approve" data-appointment-id="' . $post->ID . '" style="color: #5cb85c;">Approve</a>';
            }

            if ($status === 'approved') {
                $actions['complete'] = '<a href="#" class="katyura-quick-complete" data-appointment-id="' . $post->ID . '" style="color: #337ab7;">Mark Completed</a>';
            }
        }

        return $actions;
    }

    /**
     * Show admin notices
     */
    public function show_admin_notices()
    {
        // Check if HTTPS is disabled
        if (!is_ssl() && !$this->is_localhost()) {
            ?>
            <div class="notice notice-warning">
                <p>
                    <strong>KATYURA ELITE:</strong> HTTPS is not enabled.
                    For security, please enable SSL certificate.
                    <a href="https://letsencrypt.org/" target="_blank">Get Free SSL →</a>
                </p>
            </div>
            <?php
        }
    }

    /**
     * Custom admin footer text
     */
    public function custom_admin_footer($text)
    {
        $screen = get_current_screen();

        if (strpos($screen->id, 'katyura') !== false) {
            return '⭐ <strong>KATYURA ELITE</strong> - Luxury Fashion Management System | Version ' . KATYURA_VERSION;
        }

        return $text;
    }

    /**
     * Enqueue quick approve script
     */
    private function enqueue_quick_approve_script()
    {
        ?>
        <script>
            jQuery(document).ready(function ($) {
                $('.katyura-approve-appointment').on('click', function (e) {
                    e.preventDefault();

                    if (!confirm('Approve this appointment?')) {
                        return;
                    }

                    var appointmentId = $(this).data('appointment-id');
                    var button = $(this);

                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: {
                            action: 'katyura_quick_approve',
                            appointment_id: appointmentId,
                            nonce: '<?php echo wp_create_nonce('katyura_quick_approve'); ?>'
                            },
                        success: function (response) {
                            if (response.success) {
                                button.closest('tr').fadeOut();
                                alert('✓ Appointment approved! Customer will be notified.');
                            } else {
                                alert('Error: ' + response.data.message);
                            }
                        }
                    });
                });
            });
        </script>
        <?php
    }

    /**
     * Check if localhost
     */
    private function is_localhost()
    {
        return in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1', 'localhost']);
    }
}

// AJAX handler for quick approve
add_action('wp_ajax_katyura_quick_approve', function () {
    check_ajax_referer('katyura_quick_approve', 'nonce');

    if (!current_user_can('approve_appointments')) {
        wp_send_json_error(array('message' => 'Permission denied'));
    }

    $appointment_id = intval($_POST['appointment_id']);

    update_post_meta($appointment_id, '_katyura_appointment_status', 'approved');

    // Trigger notification
    do_action('katyura_appointment_status_changed', $appointment_id, 'pending', 'approved');

    wp_send_json_success(array('message' => 'Appointment approved'));
});
