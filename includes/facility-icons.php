<?php
/**
 * Safe SVG Icon Registry & Capability Helpers
 *
 * Provides allowlisted SVG icons (preventing raw SVG XSS) and helper queries
 * for Services / Capabilities pages.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

/**
 * Return curated icon definitions keyed by safe slug.
 * Uses local Solar Bold SVG assets in assets/images/icons/ (solid rounded style
 * aligned with the theme's original icon set, zero runtime CDN dependency).
 *
 * @return array<string, array{label: string, file: string}>
 */
function alsalam_get_facility_icons() {
    return [
        'shield-check' => [
            'label' => __('Shield & Containment', 'alsalam'),
            'file'  => 'shield-check.svg',
        ],
        'beaker' => [
            'label' => __('Biologics & Lab Science', 'alsalam'),
            'file'  => 'beaker.svg',
        ],
        'capsule' => [
            'label' => __('Oral Solid Dosage (Tablets & Capsules)', 'alsalam'),
            'file'  => 'capsule.svg',
        ],
        'droplet' => [
            'label' => __('Purified Water & IV Fluids', 'alsalam'),
            'file'  => 'droplet.svg',
        ],
        'snowflake' => [
            'label' => __('Cold Room & HVAC Systems', 'alsalam'),
            'file'  => 'snowflake.svg',
        ],
        'package' => [
            'label' => __('Packaging & Warehousing', 'alsalam'),
            'file'  => 'package.svg',
        ],
        'tag' => [
            'label' => __('Labeling & Traceability', 'alsalam'),
            'file'  => 'tag.svg',
        ],
        'search' => [
            'label' => __('Inspection & Quality Control', 'alsalam'),
            'file'  => 'search.svg',
        ],
        'building' => [
            'label' => __('Facility & Cleanroom Infrastructure', 'alsalam'),
            'file'  => 'building.svg',
        ],
        'cog' => [
            'label' => __('Robotic & Automated Lines', 'alsalam'),
            'file'  => 'cog.svg',
        ],
        'globe' => [
            'label' => __('Global & Regional Markets', 'alsalam'),
            'file'  => 'globe.svg',
        ],
        'syringe' => [
            'label' => __('Aseptic Filling & Syringes', 'alsalam'),
            'file'  => 'syringe.svg',
        ],
        'map-point' => [
            'label' => __('Location Pin', 'alsalam'),
            'file'  => 'map-point.svg',
        ],
        'phone' => [
            'label' => __('Phone', 'alsalam'),
            'file'  => 'phone.svg',
        ],
        'email' => [
            'label' => __('Email Envelope', 'alsalam'),
            'file'  => 'email.svg',
        ],
        'clock' => [
            'label' => __('Operating Hours', 'alsalam'),
            'file'  => 'clock.svg',
        ],
        'eye' => [
            'label' => __('Vision', 'alsalam'),
            'file'  => 'eye.svg',
        ],
        'rocket' => [
            'label' => __('Mission', 'alsalam'),
            'file'  => 'rocket.svg',
        ],
        'verified-check' => [
            'label' => __('Certified & Standards', 'alsalam'),
            'file'  => 'verified-check.svg',
        ],
        'check-circle' => [
            'label' => __('Check Circle', 'alsalam'),
            'file'  => 'check-circle.svg',
        ],
        'academic-cap' => [
            'label' => __('Training & Development', 'alsalam'),
            'file'  => 'academic-cap.svg',
        ],
        'heart' => [
            'label' => __('Healthcare Impact', 'alsalam'),
            'file'  => 'heart.svg',
        ],
        'refresh' => [
            'label' => __('Continuous Process / Automation', 'alsalam'),
            'file'  => 'refresh.svg',
        ],
        'medical-kit' => [
            'label' => __('Medical & Pharma Kit', 'alsalam'),
            'file'  => 'medical-kit.svg',
        ],
        'plain' => [
            'label' => __('Send Message', 'alsalam'),
            'file'  => 'plain.svg',
        ],
    ];
}

/**
 * Render an allowlisted local SVG icon safely with Tailwind sizing & currentColor fill.
 *
 * @param string $key   Icon slug from alsalam_get_facility_icons().
 * @param string $class Tailwind CSS classes for the <svg> element.
 * @return string
 */
function alsalam_render_facility_icon($key, $class = 'w-6 h-6') {
    static $cache = [];

    $icons = alsalam_get_facility_icons();
    if (!isset($icons[$key])) {
        $key = 'shield-check';
    }

    if (!isset($cache[$key])) {
        $file_path = ALSALAM_DIR . '/assets/images/icons/' . $icons[$key]['file'];
        $inner = '';
        if (is_readable($file_path)) {
            $raw = (string) file_get_contents($file_path);
            if (preg_match('/<svg[^>]*>(.*?)<\/svg>/is', $raw, $m)) {
                $inner = trim($m[1]);
            }
        }
        $cache[$key] = $inner;
    }

    if ($cache[$key] === '') {
        return '';
    }

    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '" aria-hidden="true">' . $cache[$key] . '</svg>';
}

/**
 * Return allowed inquiry presets for capabilities CTA links and Inquiry page prefill.
 *
 * @return array<string, string>
 */
function alsalam_get_inquiry_type_options() {
    return [
        'Distribution'             => __('Hospital / Clinic Distribution', 'alsalam'),
        'Contract Manufacturing'   => __('Contract Aseptic BFS Manufacturing', 'alsalam'),
        'Anticancer Manufacturing' => __('Anticancer Oral Solid Manufacturing', 'alsalam'),
        'Biosimilar Manufacturing' => __('Biosimilar & Biologics Manufacturing', 'alsalam'),
        'Secondary Packaging'      => __('Pharmaceutical Secondary Contract Packaging', 'alsalam'),
        'API Sourcing'             => __('Chemical / API Sterile Sourcing', 'alsalam'),
        'Regulatory'               => __('Regulatory Compliance / Dossiers', 'alsalam'),
        'General Commercial'       => __('General Commercial Partnerships', 'alsalam'),
    ];
}

/**
 * Inquiry preset slugs that correspond to service/manufacturing partnerships rather than single SKUs.
 *
 * @return string[]
 */
function alsalam_get_service_inquiry_types() {
    return ['Anticancer Manufacturing', 'Biosimilar Manufacturing', 'Secondary Packaging', 'Regulatory'];
}

/**
 * Return standardized specialization/department options shared between Join Us form & Inbox validator.
 *
 * @return array<string, string>
 */
function alsalam_get_joinus_department_options() {
    return [
        'Sterile Production / BFS'               => 'Sterile Production & BFS Operations',
        'Oncology & High-Containment (OEB-5)'    => 'Oncology & High-Containment (OEB-5)',
        'Biologics & Biosimilar Aseptic Lines'   => 'Biologics & Biosimilar Aseptic Lines',
        'Secondary Packaging & QA/QC'            => 'Secondary Packaging & QA/QC',
        'Quality Assurance & QC'                 => 'Quality Assurance & Microbiological QC',
        'HVAC & Cleanroom Engineering'           => 'HVAC & Utility Engineering',
        'Regulatory & Pharmacovigilance'         => 'Regulatory Affairs & Dossiers',
        'Supply Chain & Logistics'               => 'Pharmaceutical Supply Chain & Logistics',
        'Commercial & Medical Rep'               => 'Commercial Sales & Medical Representative',
    ];
}

/**
 * Query published capability/service pages for the active language.
 *
 * @param int $exclude_id Optional page ID to exclude.
 * @return WP_Post[]
 */
function alsalam_get_capability_pages($exclude_id = 0) {
    $args = [
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-capability.php',
    ];

    if ($exclude_id > 0) {
        $args['post__not_in'] = [absint($exclude_id)];
    }

    if (function_exists('pll_current_language')) {
        $lang = pll_current_language();
        if (!empty($lang)) {
            $args['lang'] = $lang;
        }
    }

    return get_posts($args);
}

/**
 * Get the active-language URL of the Services Overview page (page-capabilities.php).
 *
 * @return string
 */
function alsalam_get_capabilities_overview_url() {
    $args = [
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-capabilities.php',
    ];

    if (function_exists('pll_current_language')) {
        $lang = pll_current_language();
        if (!empty($lang)) {
            $args['lang'] = $lang;
        }
    }

    $pages = get_posts($args);
    if (!empty($pages)) {
        return get_permalink($pages[0]->ID);
    }

    return alsalam_page_url('services');
}
