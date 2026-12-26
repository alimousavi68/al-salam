<?php
/**
 * Enqueue scripts and styles
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

function alsalam_scripts() {
    $is_front      = function_exists('alsalam_is_front_page_context') ? alsalam_is_front_page_context() : is_front_page();
    $needs_swiper  = $is_front || is_singular('alsalam_gallery');
    $needs_gsap    = $is_front;

    // Dequeue Gutenberg block CSS on custom Tailwind templates that do not render block content
    if ($is_front || is_home() || is_archive() || is_search() || is_404() || (is_page() && get_page_template_slug() !== '')) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('classic-theme-styles');
    }

    // Local Fonts (Cairo, Tajawal, Inter, Outfit)
    $fonts_css = ALSALAM_DIR . '/assets/css/fonts.css';
    if (file_exists($fonts_css)) {
        wp_enqueue_style('alsalam-fonts', ALSALAM_URI . '/assets/css/fonts.css', array(), filemtime($fonts_css));
    }

    // Swiper CSS (Only on pages with Swiper carousels)
    if ($needs_swiper) {
        wp_enqueue_style('alsalam-swiper-css', ALSALAM_URI . '/assets/css/swiper-bundle.min.css', array(), '11.0.0');
    }

    // Tailwind CSS (Local Build)
    wp_enqueue_style('alsalam-tailwind', ALSALAM_URI . '/assets/css/tailwind.css', array(), filemtime(ALSALAM_DIR . '/assets/css/tailwind.css'));
    
    // Main Style
    wp_enqueue_style('alsalam-style', get_stylesheet_uri(), array('alsalam-tailwind'), ALSALAM_VERSION);

    // Custom CSS
    if (file_exists(ALSALAM_DIR . '/assets/css/custom.css')) {
        wp_enqueue_style('alsalam-custom', ALSALAM_URI . '/assets/css/custom.css', array('alsalam-tailwind'), filemtime(ALSALAM_DIR . '/assets/css/custom.css'));
    }

    // Deferred Scripts Strategy (WP 6.3+)
    $defer_args = array('in_footer' => true, 'strategy' => 'defer');

    if ($needs_gsap) {
        wp_enqueue_script('alsalam-gsap', ALSALAM_URI . '/assets/js/gsap.min.js', array(), '3.12.2', $defer_args);
        wp_enqueue_script('alsalam-scrolltrigger', ALSALAM_URI . '/assets/js/ScrollTrigger.min.js', array('alsalam-gsap'), '3.12.2', $defer_args);
    }

    if ($needs_swiper) {
        wp_enqueue_script('alsalam-swiper-js', ALSALAM_URI . '/assets/js/swiper-bundle.min.js', array(), '11.0.0', $defer_args);
    }

    // Main App JS (vanilla JS — zero frontend jQuery overhead)
    $app_deps = $needs_swiper ? array('alsalam-swiper-js') : array();
    if (file_exists(ALSALAM_DIR . '/assets/js/app.js')) {
        wp_enqueue_script('alsalam-app', ALSALAM_URI . '/assets/js/app.js', $app_deps, filemtime(ALSALAM_DIR . '/assets/js/app.js'), $defer_args);
        wp_localize_script('alsalam-app', 'alsalam_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('alsalam_nonce')
        ));
    }

    // Animations JS (Front page scroll reveals & parallax)
    if ($needs_gsap && file_exists(ALSALAM_DIR . '/assets/js/animations.js')) {
        wp_enqueue_script('alsalam-animations', ALSALAM_URI . '/assets/js/animations.js', array('alsalam-gsap', 'alsalam-scrolltrigger'), filemtime(ALSALAM_DIR . '/assets/js/animations.js'), $defer_args);
    }
}
add_action('wp_enqueue_scripts', 'alsalam_scripts', 20);

/**
 * Preload critical above-the-fold fonts and Hero LCP image based on active language.
 */
function alsalam_head_resource_hints() {
    if (is_admin()) {
        return;
    }

    $is_rtl = is_rtl() || (function_exists('pll_current_language') && in_array(pll_current_language(), array('ar', 'fa'), true));
    if ($is_rtl) {
        $preload_fonts = array(
            ALSALAM_URI . '/assets/fonts/cairo/SLXVc1nY6HkvangtZmpQdkhzfH5lkSscQyyS8p4_RHH1.woff2',
            ALSALAM_URI . '/assets/fonts/tajawal/Iura6YBj_oCad4k1nzSBC5xLhLFw4Q.woff2',
        );
    } else {
        $preload_fonts = array(
            ALSALAM_URI . '/assets/fonts/inter/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIa1ZL7W0Q5nw.woff2',
            ALSALAM_URI . '/assets/fonts/outfit/QGYvz_MVcBeNP4NJtEtqUYLknw.woff2',
        );
    }

    foreach ($preload_fonts as $font_url) {
        echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url($font_url) . '" crossorigin>' . "\n";
    }

    $is_front = function_exists('alsalam_is_front_page_context') ? alsalam_is_front_page_context() : is_front_page();
    if ($is_front) {
        $hero_lcp = (get_theme_mod('_alsalam_hero_bg_type', 'video') === 'video')
            ? alsalam_img('hero-poster.webp')
            : alsalam_fix_asset_url(get_theme_mod('_alsalam_hero_bg_image', alsalam_img('about-bg.jpg')));
        if (!empty($hero_lcp)) {
            echo '<link rel="preload" as="image" href="' . esc_url($hero_lcp) . '" fetchpriority="high">' . "\n";
        }
    }
}
add_action('wp_head', 'alsalam_head_resource_hints', 2);
