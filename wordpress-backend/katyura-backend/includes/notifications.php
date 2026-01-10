<?php
/**
 * Email & Notification System
 * 
 * Handles all email notifications for KATYURA ELITE
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Notifications Class
 */
class Katyura_Notifications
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
        // Hook into appointment triggers
        add_action('katyura_new_appointment', array($this, 'notify_new_appointment'));
        add_action('katyura_appointment_status_changed', array($this, 'notify_status_changed'), 10, 3);

        // Custom email headers
        add_filter('wp_mail_from', array($this, 'custom_mail_from'));
        add_filter('wp_mail_from_name', array($this, 'custom_mail_from_name'));
        add_filter('wp_mail_content_type', array($this, 'set_html_content_type'));
    }

    /**
     * Notify when new appointment is created
     * 
     * Trigger: New appointment request
     * Recipients: Admin, Customer
     */
    public function notify_new_appointment($appointment_id)
    {
        $appointment = get_post($appointment_id);

        if (!$appointment) {
            return;
        }

        // Get appointment details
        $customer_name = get_post_meta($appointment_id, '_katyura_customer_name', true);
        $customer_email = get_post_meta($appointment_id, '_katyura_customer_email', true);
        $customer_phone = get_post_meta($appointment_id, '_katyura_customer_phone', true);
        $appointment_type = get_post_meta($appointment_id, '_katyura_appointment_type', true);
        $preferred_date = get_post_meta($appointment_id, '_katyura_preferred_date', true);
        $preferred_time = get_post_meta($appointment_id, '_katyura_preferred_time', true);
        $message = get_post_meta($appointment_id, '_katyura_message', true);

        // Send email to ADMIN
        $this->send_admin_new_appointment_email($appointment_id, array(
            'customer_name' => $customer_name,
            'customer_email' => $customer_email,
            'customer_phone' => $customer_phone,
            'type' => $appointment_type,
            'date' => $preferred_date,
            'time' => $preferred_time,
            'message' => $message,
        ));

        // Send confirmation email to CUSTOMER
        $this->send_customer_appointment_received_email($customer_email, array(
            'customer_name' => $customer_name,
            'type' => $appointment_type,
            'date' => $preferred_date,
            'time' => $preferred_time,
        ));
    }

    /**
     * Notify when appointment status changes
     * 
     * Triggers: Appointment approved, Appointment completed
     * Recipient: Customer
     */
    public function notify_status_changed($appointment_id, $old_status, $new_status)
    {
        $customer_email = get_post_meta($appointment_id, '_katyura_customer_email', true);
        $customer_name = get_post_meta($appointment_id, '_katyura_customer_name', true);
        $appointment_type = get_post_meta($appointment_id, '_katyura_appointment_type', true);
        $preferred_date = get_post_meta($appointment_id, '_katyura_preferred_date', true);
        $preferred_time = get_post_meta($appointment_id, '_katyura_preferred_time', true);

        $data = array(
            'customer_name' => $customer_name,
            'type' => $appointment_type,
            'date' => $preferred_date,
            'time' => $preferred_time,
        );

        // Handle different status changes
        switch ($new_status) {
            case 'approved':
                $this->send_customer_appointment_approved_email($customer_email, $data);
                break;

            case 'completed':
                $this->send_customer_appointment_completed_email($customer_email, $data);
                break;

            case 'cancelled':
                $this->send_customer_appointment_cancelled_email($customer_email, $data);
                break;
        }
    }

    /**
     * Send new appointment notification to admin
     */
    private function send_admin_new_appointment_email($appointment_id, $data)
    {
        $admin_email = get_option('admin_email');
        $subject = '🌟 New Appointment Request - KATYURA ELITE';

        $message = $this->get_admin_new_appointment_template($appointment_id, $data);

        wp_mail($admin_email, $subject, $message);
    }

    /**
     * Send appointment received confirmation to customer
     */
    private function send_customer_appointment_received_email($customer_email, $data)
    {
        $subject = 'Your Bespoke Appointment Request - KATYURA ELITE';

        $message = $this->get_customer_appointment_received_template($data);

        wp_mail($customer_email, $subject, $message);
    }

    /**
     * Send appointment approved email to customer
     */
    private function send_customer_appointment_approved_email($customer_email, $data)
    {
        $subject = '✨ Your Appointment is Confirmed - KATYURA ELITE';

        $message = $this->get_customer_appointment_approved_template($data);

        wp_mail($customer_email, $subject, $message);
    }

    /**
     * Send appointment completed email to customer
     */
    private function send_customer_appointment_completed_email($customer_email, $data)
    {
        $subject = 'Thank You for Choosing KATYURA ELITE';

        $message = $this->get_customer_appointment_completed_template($data);

        wp_mail($customer_email, $subject, $message);
    }

    /**
     * Send appointment cancelled email to customer
     */
    private function send_customer_appointment_cancelled_email($customer_email, $data)
    {
        $subject = 'Appointment Update - KATYURA ELITE';

        $message = $this->get_customer_appointment_cancelled_template($data);

        wp_mail($customer_email, $subject, $message);
    }

    /**
     * Admin New Appointment Email Template
     */
    private function get_admin_new_appointment_template($appointment_id, $data)
    {
        $admin_url = admin_url('post.php?post=' . $appointment_id . '&action=edit');
        $type_labels = $this->get_appointment_type_labels();

        ob_start();
        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f4f4f4;
                }

                .email-container {
                    max-width: 600px;
                    margin: 20px auto;
                    background: #ffffff;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                }

                .header {
                    background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                }

                .header h1 {
                    margin: 0;
                    font-size: 24px;
                    font-weight: 600;
                }

                .content {
                    padding: 30px;
                }

                .appointment-details {
                    background: #f9f9f9;
                    border-left: 4px solid #c9a96e;
                    padding: 20px;
                    margin: 20px 0;
                }

                .detail-row {
                    margin: 10px 0;
                }

                .detail-label {
                    font-weight: 600;
                    color: #c9a96e;
                }

                .button {
                    display: inline-block;
                    padding: 12px 30px;
                    background: #c9a96e;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    margin: 20px 0;
                }

                .footer {
                    background: #f4f4f4;
                    padding: 20px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <div class="header">
                    <h1>🌟 New Appointment Request</h1>
                    <p style="margin: 5px 0 0 0;">KATYURA ELITE</p>
                </div>

                <div class="content">
                    <p>Hello Admin,</p>
                    <p>You have received a new bespoke appointment request.</p>

                    <div class="appointment-details">
                        <div class="detail-row">
                            <span class="detail-label">Customer:</span>
                            <?php echo esc_html($data['customer_name']); ?>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Email:</span> <a
                                href="mailto:<?php echo esc_attr($data['customer_email']); ?>">
                                <?php echo esc_html($data['customer_email']); ?>
                            </a>
                        </div>
                        <?php if ($data['customer_phone']): ?>
                            <div class="detail-row">
                                <span class="detail-label">Phone:</span>
                                <?php echo esc_html($data['customer_phone']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="detail-row">
                            <span class="detail-label">Type:</span>
                            <?php echo esc_html($type_labels[$data['type']] ?? $data['type']); ?>
                        </div>
                        <?php if ($data['date']): ?>
                            <div class="detail-row">
                                <span class="detail-label">Preferred Date:</span>
                                <?php echo esc_html(date('F j, Y', strtotime($data['date']))); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($data['time']): ?>
                            <div class="detail-row">
                                <span class="detail-label">Preferred Time:</span>
                                <?php echo esc_html(date('g:i A', strtotime($data['time']))); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($data['message']): ?>
                            <div class="detail-row">
                                <span class="detail-label">Message:</span><br>
                                <?php echo nl2br(esc_html($data['message'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo esc_url($admin_url); ?>" class="button">Review Appointment</a>

                    <p style="margin-top: 30px; font-size: 14px; color: #666;">
                        Please review and approve this appointment request in your WordPress dashboard.
                    </p>
                </div>

                <div class="footer">
                    <p>KATYURA ELITE - Luxury Crafted for the Exceptional Woman</p>
                    <p>&copy;
                        <?php echo date('Y'); ?> KATYURA ELITE. All rights reserved.
                    </p>
                </div>
            </div>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Customer Appointment Received Email Template
     */
    private function get_customer_appointment_received_template($data)
    {
        $type_labels = $this->get_appointment_type_labels();

        ob_start();
        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body {
                    font-family: 'Cormorant Garamond', Georgia, serif;
                    line-height: 1.8;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f6f1;
                }

                .email-container {
                    max-width: 600px;
                    margin: 30px auto;
                    background: #ffffff;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 20px rgba(201, 169, 110, 0.2);
                }

                .header {
                    background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%);
                    color: white;
                    padding: 50px 30px;
                    text-align: center;
                }

                .header h1 {
                    margin: 0;
                    font-size: 32px;
                    font-weight: 400;
                    letter-spacing: 2px;
                }

                .header p {
                    margin: 10px 0 0 0;
                    font-size: 14px;
                    letter-spacing: 1px;
                    opacity: 0.9;
                }

                .content {
                    padding: 40px 30px;
                }

                .greeting {
                    font-size: 20px;
                    color: #c9a96e;
                    margin-bottom: 20px;
                }

                .message-text {
                    font-size: 16px;
                    line-height: 1.8;
                    color: #555;
                }

                .appointment-summary {
                    background: linear-gradient(135deg, #faf8f5 0%, #f9f6f1 100%);
                    border: 2px solid #c9a96e;
                    border-radius: 8px;
                    padding: 25px;
                    margin: 30px 0;
                }

                .summary-title {
                    font-size: 18px;
                    color: #c9a96e;
                    font-weight: 600;
                    margin-bottom: 15px;
                    border-bottom: 1px solid #c9a96e;
                    padding-bottom: 10px;
                }

                .summary-item {
                    margin: 12px 0;
                    font-size: 15px;
                }

                .summary-label {
                    color: #8B7355;
                    font-weight: 600;
                }

                .divider {
                    height: 1px;
                    background: linear-gradient(to right, transparent, #c9a96e, transparent);
                    margin: 30px 0;
                }

                .footer {
                    background: #f4f1ed;
                    padding: 30px;
                    text-align: center;
                    font-size: 13px;
                    color: #8B7355;
                }

                .signature {
                    font-style: italic;
                    color: #c9a96e;
                    margin-top: 30px;
                    font-size: 16px;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <div class="header">
                    <h1>KATYURA ELITE</h1>
                    <p>WHERE CELESTIAL ELEGANCE MEETS LIMITLESS LUXURY</p>
                </div>

                <div class="content">
                    <p class="greeting">Dear
                        <?php echo esc_html($data['customer_name']); ?>,
                    </p>

                    <p class="message-text">
                        Thank you for choosing KATYURA ELITE for your bespoke fashion journey.
                        We have received your appointment request and are honored to be part of your vision.
                    </p>

                    <div class="appointment-summary">
                        <div class="summary-title">Appointment Request Details</div>
                        <div class="summary-item">
                            <span class="summary-label">Service:</span>
                            <?php echo esc_html($type_labels[$data['type']] ?? $data['type']); ?>
                        </div>
                        <?php if ($data['date']): ?>
                            <div class="summary-item">
                                <span class="summary-label">Preferred Date:</span>
                                <?php echo esc_html(date('l, F j, Y', strtotime($data['date']))); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($data['time']): ?>
                            <div class="summary-item">
                                <span class="summary-label">Preferred Time:</span>
                                <?php echo esc_html(date('g:i A', strtotime($data['time']))); ?>
                            </div>
                        <?php endif; ?>
                        <div class="summary-item">
                            <span class="summary-label">Status:</span> <span style="color: #f0ad4e;">Pending Review</span>
                        </div>
                    </div>

                    <p class="message-text">
                        Our team will review your request and confirm your appointment within 24-48 hours.
                        We look forward to creating something extraordinary for you.
                    </p>

                    <div class="divider"></div>

                    <p class="message-text" style="font-size: 14px; color: #888;">
                        Should you have any questions, please feel free to reach out to us at any time.
                    </p>

                    <p class="signature">
                        With warm regards,<br>
                        <strong>The KATYURA ELITE Team</strong>
                    </p>
                </div>

                <div class="footer">
                    <p style="margin: 0 0 10px 0; font-size: 16px; color: #c9a96e; font-weight: 600;">KATYURA ELITE</p>
                    <p style="margin: 5px 0;">Luxury Crafted for the Exceptional Woman</p>
                    <p style="margin: 15px 0 5px 0;">&copy;
                        <?php echo date('Y'); ?> KATYURA ELITE. All rights reserved.
                    </p>
                </div>
            </div>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Customer Appointment Approved Email Template
     */
    private function get_customer_appointment_approved_template($data)
    {
        $type_labels = $this->get_appointment_type_labels();

        ob_start();
        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: 'Cormorant Garamond', Georgia, serif;
                    line-height: 1.8;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f6f1;
                }

                .email-container {
                    max-width: 600px;
                    margin: 30px auto;
                    background: #ffffff;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 20px rgba(201, 169, 110, 0.3);
                }

                .header {
                    background: linear-gradient(135deg, #5cb85c 0%, #449d44 100%);
                    color: white;
                    padding: 50px 30px;
                    text-align: center;
                }

                .header h1 {
                    margin: 0;
                    font-size: 28px;
                    font-weight: 400;
                    letter-spacing: 2px;
                }

                .checkmark {
                    font-size: 48px;
                    margin-bottom: 10px;
                }

                .content {
                    padding: 40px 30px;
                }

                .greeting {
                    font-size: 20px;
                    color: #5cb85c;
                    margin-bottom: 20px;
                }

                .highlight-box {
                    background: linear-gradient(135deg, #f0f8f0 0%, #e8f5e8 100%);
                    border-left: 4px solid #5cb85c;
                    padding: 25px;
                    margin: 25px 0;
                    border-radius: 0 8px 8px 0;
                }

                .appointment-date {
                    font-size: 24px;
                    color: #5cb85c;
                    font-weight: 600;
                    text-align: center;
                    margin: 20px 0;
                }

                .footer {
                    background: #f4f1ed;
                    padding: 30px;
                    text-align: center;
                    font-size: 13px;
                    color: #8B7355;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <div class="header">
                    <div class="checkmark">✓</div>
                    <h1>Your Appointment is Confirmed!</h1>
                </div>

                <div class="content">
                    <p class="greeting">Dear
                        <?php echo esc_html($data['customer_name']); ?>,
                    </p>

                    <p style="font-size: 16px; line-height: 1.8;">
                        Wonderful news! We are delighted to confirm your appointment with KATYURA ELITE.
                    </p>

                    <div class="highlight-box">
                        <p style="margin: 0 0 15px 0; font-size: 16px; color: #5cb85c; font-weight: 600;">
                            <?php echo esc_html($type_labels[$data['type']] ?? $data['type']); ?>
                        </p>
                        <?php if ($data['date'] && $data['time']): ?>
                            <p class="appointment-date">
                                <?php echo esc_html(date('l, F j, Y', strtotime($data['date']))); ?><br>
                                <?php echo esc_html(date('g:i A', strtotime($data['time']))); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <p style="font-size: 16px; line-height: 1.8;">
                        We look forward to welcoming you and bringing your vision to life with our bespoke craftsmanship.
                    </p>

                    <p style="font-size: 14px; color: #888; margin-top: 30px;">
                        Please arrive a few minutes early. If you need to reschedule, kindly let us know at your earliest
                        convenience.
                    </p>

                    <p style="margin-top: 30px; font-style: italic; color: #c9a96e;">
                        With anticipation,<br>
                        <strong>The KATYURA ELITE Team</strong>
                    </p>
                </div>

                <div class="footer">
                    <p style="color: #c9a96e; font-weight: 600;">KATYURA ELITE</p>
                    <p>&copy;
                        <?php echo date('Y'); ?> KATYURA ELITE. All rights reserved.
                    </p>
                </div>
            </div>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Customer Appointment Completed Email Template
     */
    private function get_customer_appointment_completed_template($data)
    {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: 'Cormorant Garamond', Georgia, serif;
                    line-height: 1.8;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f6f1;
                }

                .email-container {
                    max-width: 600px;
                    margin: 30px auto;
                    background: #ffffff;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 4px 20px rgba(201, 169, 110, 0.2);
                }

                .header {
                    background: linear-gradient(135deg, #c9a96e 0%, #8B7355 100%);
                    color: white;
                    padding: 50px 30px;
                    text-align: center;
                }

                .content {
                    padding: 40px 30px;
                }

                .footer {
                    background: #f4f1ed;
                    padding: 30px;
                    text-align: center;
                    font-size: 13px;
                    color: #8B7355;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <div class="header">
                    <h1 style="margin: 0; font-size: 28px;">Thank You</h1>
                    <p style="margin: 10px 0 0 0; font-size: 16px; opacity: 0.9;">For Choosing KATYURA ELITE</p>
                </div>

                <div class="content">
                    <p style="font-size: 20px; color: #c9a96e;">Dear
                        <?php echo esc_html($data['customer_name']); ?>,
                    </p>

                    <p style="font-size: 16px; line-height: 1.8;">
                        Thank you for allowing us the privilege of serving you. It was an absolute pleasure to work with you
                        and bring your vision to life.
                    </p>

                    <p style="font-size: 16px; line-height: 1.8;">
                        At KATYURA ELITE, every creation is a testament to our commitment to excellence and your unique story.
                        We hope you cherish your bespoke piece as much as we enjoyed crafting it for you.
                    </p>

                    <p style="font-size: 16px; line-height: 1.8;">
                        Should you require any further assistance or wish to explore our latest collections,
                        we are always here for you.
                    </p>

                    <div
                        style="background: linear-gradient(135deg, #faf8f5 0%, #f9f6f1 100%); padding: 25px; margin: 30px 0; border-radius: 8px; text-align: center;">
                        <p style="font-size: 18px; color: #c9a96e; margin: 0;">
                            "Luxury is in each detail"
                        </p>
                    </div>

                    <p style="margin-top: 40px; font-style: italic; color: #c9a96e; font-size: 16px;">
                        With gratitude and warm wishes,<br>
                        <strong>The KATYURA ELITE Team</strong>
                    </p>
                </div>

                <div class="footer">
                    <p style="color: #c9a96e; font-weight: 600; font-size: 16px; margin-bottom: 10px;">KATYURA ELITE</p>
                    <p>Celestial Elegance Meets Limitless Luxury</p>
                    <p style="margin-top: 15px;">&copy;
                        <?php echo date('Y'); ?> KATYURA ELITE. All rights reserved.
                    </p>
                </div>
            </div>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Customer Appointment Cancelled Email Template
     */
    private function get_customer_appointment_cancelled_template($data)
    {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    font-family: 'Cormorant Garamond', Georgia, serif;
                    line-height: 1.8;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f6f1;
                }

                .email-container {
                    max-width: 600px;
                    margin: 30px auto;
                    background: #ffffff;
                    border-radius: 12px;
                    overflow: hidden;
                }

                .header {
                    background: #888;
                    color: white;
                    padding: 40px 30px;
                    text-align: center;
                }

                .content {
                    padding: 40px 30px;
                }

                .footer {
                    background: #f4f1ed;
                    padding: 30px;
                    text-align: center;
                    font-size: 13px;
                    color: #8B7355;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <div class="header">
                    <h1 style="margin: 0; font-size: 24px;">Appointment Update</h1>
                </div>

                <div class="content">
                    <p style="font-size: 18px; color: #888;">Dear
                        <?php echo esc_html($data['customer_name']); ?>,
                    </p>

                    <p style="font-size: 16px;">
                        We regret to inform you that your appointment has been cancelled.
                        We sincerely apologize for any inconvenience this may cause.
                    </p>

                    <p style="font-size: 16px;">
                        If you would like to reschedule or discuss alternative options,
                        please do not hesitate to reach out to us. We remain committed to serving you.
                    </p>

                    <p style="margin-top: 30px; font-style: italic; color: #888;">
                        Best regards,<br>
                        <strong>The KATYURA ELITE Team</strong>
                    </p>
                </div>

                <div class="footer">
                    <p style="color: #c9a96e; font-weight: 600;">KATYURA ELITE</p>
                    <p>&copy;
                        <?php echo date('Y'); ?> KATYURA ELITE. All rights reserved.
                    </p>
                </div>
            </div>
        </body>

        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Get appointment type labels
     */
    private function get_appointment_type_labels()
    {
        return array(
            'bespoke' => 'Bespoke Design Consultation',
            'consultation' => 'Style Consultation',
            'fitting' => 'Fitting Session',
            'collection_viewing' => 'Collection Viewing',
        );
    }

    /**
     * Custom email from address
     */
    public function custom_mail_from($email)
    {
        $custom_email = get_option('katyura_email_from');
        return $custom_email ? $custom_email : $email;
    }

    /**
     * Custom email from name
     */
    public function custom_mail_from_name($name)
    {
        return 'KATYURA ELITE';
    }

    /**
     * Set HTML content type for emails
     */
    public function set_html_content_type()
    {
        return 'text/html';
    }
}
