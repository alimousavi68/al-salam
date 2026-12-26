<?php
/**
 * Security, rate limiting, and sanitization functions
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

/**
 * Verify nonce and referer
 */
function alsalam_verify_nonce($action, $nonce_name) {
    if (!isset($_REQUEST[$nonce_name]) || !wp_verify_nonce($_REQUEST[$nonce_name], $action)) {
        $req_lang = sanitize_key(wp_unslash($_REQUEST['lang'] ?? ''));
        $msg      = function_exists('alsalam_translate')
            ? alsalam_translate('Security check failed.', $req_lang)
            : __('Security check failed.', 'alsalam');
        wp_send_json_error(array('message' => esc_html($msg)));
    }
}

/**
 * Production Security Hardening Filters
 */
// Disable XML-RPC endpoint to reduce brute-force/pingback surface
add_filter('xmlrpc_enabled', '__return_false');

// Remove WordPress version generator tag from HTML head
remove_action('wp_head', 'wp_generator');

// Prevent unauthenticated username enumeration via REST API `/wp-json/wp/v2/users`
add_filter('rest_endpoints', function($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// Prevent author archive enumeration (`/?author=1`) for visitors
add_action('template_redirect', function() {
    if (!is_admin() && is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});
