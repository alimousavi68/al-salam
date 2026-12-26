<?php
/**
 * Theme setup and configuration
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

if (!function_exists('alsalam_setup')) :
    function alsalam_setup() {
        add_theme_support('automatic-feed-links');
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('align-wide');
        add_theme_support('responsive-embeds');
        add_theme_support('custom-logo', array(
            'height'      => 100,
            'width'       => 400,
            'flex-height' => true,
            'flex-width'  => true,
        ));

        register_nav_menus(array(
            'primary' => esc_html__('Primary Menu', 'alsalam'),
            'footer'  => esc_html__('Footer Policy Menu', 'alsalam'),
            'footer_quick_access' => esc_html__('Footer Quick Access', 'alsalam'),
            'footer_services' => esc_html__('Footer Services', 'alsalam'),
            'footer_resources' => esc_html__('Footer Resources', 'alsalam')
        ));

        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));

        add_theme_support('widgets-block-editor', false);
    }
endif;
add_action('after_setup_theme', 'alsalam_setup');

/**
 * Force front-page.php template for Polylang front page translations
 */
function alsalam_front_page_template_redirect($template) {
    if (function_exists('alsalam_is_front_page_context') && alsalam_is_front_page_context()) {
        $front_page_template = get_template_directory() . '/front-page.php';
        if (file_exists($front_page_template)) {
            return $front_page_template;
        }
    }
    return $template;
}
add_filter('template_include', 'alsalam_front_page_template_redirect', 99);

/**
 * Remove unnecessary WordPress core head links & frontend emoji scripts
 * to reduce HTTP requests and keep HTML <head> lightweight for SEO/PageSpeed.
 */
function alsalam_cleanup_wp_head() {
    if (is_admin()) {
        return;
    }
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('emoji_svg_url', '__return_false');

    // XML-RPC is disabled in security.php; shortlink/wlwmanifest/REST link clutter <head>
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'alsalam_cleanup_wp_head');
