<?php
/**
 * Security & Validation
 * 
 * Centralized security features for KATYURA ELITE
 * 
 * @package Katyura_Backend
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Katyura Security Class
 */
class Katyura_Security
{

    /**
     * The single instance of the class
     */
    protected static $_instance = null;

    /**
     * Rate limit tracking
     */
    private $rate_limits = array();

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
        // Enforce HTTPS in production
        add_action('init', array($this, 'enforce_https'));

        // Add rate limiting to REST API
        add_filter('rest_pre_dispatch', array($this, 'rest_rate_limit'), 10, 3);

        // Add security headers
        add_action('send_headers', array($this, 'add_security_headers'));

        // Sanitize all POST requests
        add_action('init', array($this, 'sanitize_global_requests'));

        // Block suspicious requests
        add_action('init', array($this, 'block_suspicious_requests'));
    }

    /**
     * Enforce HTTPS on production sites
     */
    public function enforce_https()
    {
        // Only enforce on production (not localhost)
        if (!is_ssl() && !$this->is_localhost()) {
            // Log the attempt
            error_log('KATYURA Security: Non-HTTPS request detected from ' . $_SERVER['REMOTE_ADDR']);

            // Check if we should redirect
            if (get_option('katyura_force_https', true)) {
                $redirect_url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                wp_redirect($redirect_url, 301);
                exit;
            }
        }
    }

    /**
     * Check if running on localhost
     */
    private function is_localhost()
    {
        $localhost_ips = array('127.0.0.1', '::1', 'localhost');
        return in_array($_SERVER['REMOTE_ADDR'], $localhost_ips) ||
            strpos($_SERVER['HTTP_HOST'], 'localhost') !== false;
    }

    /**
     * Add security headers
     */
    public function add_security_headers()
    {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');

        // XSS Protection
        header('X-XSS-Protection: 1; mode=block');

        // Prevent MIME sniffing
        header('X-Content-Type-Options: nosniff');

        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Content Security Policy (basic)
        if (!is_admin()) {
            header("Content-Security-Policy: frame-ancestors 'self'");
        }
    }

    /**
     * REST API Rate Limiting
     * 
     * Basic rate limiting: 100 requests per IP per hour
     */
    public function rest_rate_limit($result, $server, $request)
    {
        // Get endpoint
        $route = $request->get_route();

        // Only limit our custom endpoints
        if (strpos($route, '/katyura/v1/') === false) {
            return $result;
        }

        // Get client IP
        $ip = $this->get_client_ip();

        // Rate limit settings
        $max_requests = 100; // Maximum requests
        $time_window = 3600; // Time window in seconds (1 hour)

        // Check rate limit
        if ($this->is_rate_limited($ip, $route, $max_requests, $time_window)) {
            return new WP_Error(
                'rate_limit_exceeded',
                __('Too many requests. Please try again later.', 'katyura-backend'),
                array('status' => 429)
            );
        }

        // Track this request
        $this->track_request($ip, $route);

        return $result;
    }

    /**
     * Check if IP is rate limited
     */
    private function is_rate_limited($ip, $route, $max_requests, $time_window)
    {
        $key = 'katyura_rate_limit_' . md5($ip . $route);
        $requests = get_transient($key);

        if ($requests === false) {
            return false; // No previous requests
        }

        // Clean old requests
        $current_time = time();
        $requests = array_filter($requests, function ($timestamp) use ($current_time, $time_window) {
            return ($current_time - $timestamp) < $time_window;
        });

        // Check if limit exceeded
        return count($requests) >= $max_requests;
    }

    /**
     * Track request for rate limiting
     */
    private function track_request($ip, $route)
    {
        $key = 'katyura_rate_limit_' . md5($ip . $route);
        $requests = get_transient($key);

        if ($requests === false) {
            $requests = array();
        }

        // Add current request
        $requests[] = time();

        // Clean old requests (older than 1 hour)
        $current_time = time();
        $requests = array_filter($requests, function ($timestamp) use ($current_time) {
            return ($current_time - $timestamp) < 3600;
        });

        // Save updated requests
        set_transient($key, $requests, 3600);
    }

    /**
     * Get client IP address
     */
    private function get_client_ip()
    {
        $ip_keys = array(
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        );

        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER)) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP)) {
                        return $ip;
                    }
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Sanitize global requests
     */
    public function sanitize_global_requests()
    {
        // Already handled by WordPress and our individual sanitization
        // This is a placeholder for future global sanitization needs
    }

    /**
     * Block suspicious requests
     */
    public function block_suspicious_requests()
    {
        $request_uri = $_SERVER['REQUEST_URI'] ?? '';

        // Block common attack patterns
        $blocked_patterns = array(
            'eval(',
            'base64_decode(',
            'gzinflate(',
            'system(',
            'exec(',
            'shell_exec(',
            '../',
            '..\\',
            '<script',
            'javascript:',
            'onload=',
        );

        foreach ($blocked_patterns as $pattern) {
            if (stripos($request_uri, $pattern) !== false) {
                error_log('KATYURA Security: Blocked suspicious request from ' . $this->get_client_ip() . ': ' . $request_uri);
                wp_die(__('Forbidden', 'katyura-backend'), __('Security Error', 'katyura-backend'), array('response' => 403));
            }
        }
    }

    /**
     * Validate nonce (helper function)
     */
    public static function verify_nonce($nonce, $action)
    {
        if (!wp_verify_nonce($nonce, $action)) {
            return new WP_Error('invalid_nonce', __('Security check failed', 'katyura-backend'));
        }
        return true;
    }

    /**
     * Sanitize appointment data
     */
    public static function sanitize_appointment_data($data)
    {
        return array(
            'name' => sanitize_text_field($data['name'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'phone' => sanitize_text_field($data['phone'] ?? ''),
            'type' => sanitize_text_field($data['type'] ?? ''),
            'date' => sanitize_text_field($data['date'] ?? ''),
            'time' => sanitize_text_field($data['time'] ?? ''),
            'message' => sanitize_textarea_field($data['message'] ?? ''),
        );
    }

    /**
     * Sanitize collection data
     */
    public static function sanitize_collection_data($data)
    {
        return array(
            'title' => sanitize_text_field($data['title'] ?? ''),
            'description' => wp_kses_post($data['description'] ?? ''),
            'price' => intval($data['price'] ?? 0),
            'discount' => intval($data['discount'] ?? 0),
            'sizes' => sanitize_text_field($data['sizes'] ?? ''),
            'fabric' => sanitize_textarea_field($data['fabric'] ?? ''),
        );
    }

    /**
     * Validate email
     */
    public static function validate_email($email)
    {
        if (!is_email($email)) {
            return new WP_Error('invalid_email', __('Invalid email address', 'katyura-backend'));
        }
        return true;
    }

    /**
     * Validate date
     */
    public static function validate_date($date)
    {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return new WP_Error('invalid_date', __('Invalid date format', 'katyura-backend'));
        }
        return true;
    }

    /**
     * Validate appointment type
     */
    public static function validate_appointment_type($type)
    {
        $valid_types = array('bespoke', 'consultation', 'fitting', 'collection_viewing');
        if (!in_array($type, $valid_types)) {
            return new WP_Error('invalid_type', __('Invalid appointment type', 'katyura-backend'));
        }
        return true;
    }

    /**
     * Check if user can perform action
     */
    public static function can_user_perform_action($action)
    {
        $capabilities = array(
            'edit_collection' => 'edit_collections',
            'delete_collection' => 'delete_collections',
            'approve_appointment' => 'approve_appointments',
            'send_notification' => 'send_notifications',
        );

        if (!isset($capabilities[$action])) {
            return false;
        }

        return current_user_can($capabilities[$action]);
    }

    /**
     * Log security event
     */
    public static function log_security_event($event, $details = '')
    {
        $log_message = sprintf(
            '[KATYURA Security] %s | IP: %s | User: %s | Details: %s',
            $event,
            $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            get_current_user_id() ?: 'Guest',
            $details
        );

        error_log($log_message);

        // Could also save to custom table for security dashboard
    }
}

/**
 * Helper function to get security instance
 */
function katyura_security()
{
    return Katyura_Security::instance();
}
