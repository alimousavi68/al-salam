<?php
/**
 * Helper functions
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

// Polyfills for Polylang functions to prevent fatal errors when Polylang is inactive
if (!function_exists('pll__')) {
    function pll__($string) {
        return __($string, 'alsalam');
    }
}
if (!function_exists('pll_e')) {
    function pll_e($string) {
        echo esc_html(__($string, 'alsalam'));
    }
}

/**
 * Translate a string via Polylang using an explicit language slug when available
 * (useful in admin-ajax.php requests where current language cookie/query may be absent).
 *
 * @param string $string Source English string.
 * @param string $lang   Optional language slug (e.g. 'en', 'ar', 'fa').
 * @return string
 */
if (!function_exists('alsalam_translate')) {
    function alsalam_translate($string, $lang = '') {
        if ($lang !== '' && function_exists('pll_translate_string')) {
            return pll_translate_string((string) $string, sanitize_key($lang));
        }
        return function_exists('pll__') ? pll__((string) $string) : __((string) $string, 'alsalam');
    }
}
/**
 * Determine whether the current request resolves to the front page (including Polylang translations).
 */
if (!function_exists('alsalam_is_front_page_context')) {
    function alsalam_is_front_page_context() {
        if (is_front_page() || is_page_template('front-page.php')) {
            return true;
        }
        if (is_page()) {
            $front_id   = (int) get_option('page_on_front');
            $current_id = (int) get_queried_object_id();
            if ($front_id && $current_id) {
                if ($front_id === $current_id) {
                    return true;
                }
                if (function_exists('pll_get_post_translations')) {
                    $translations = pll_get_post_translations($front_id);
                    if (is_array($translations) && in_array($current_id, array_map('intval', $translations), true)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
}

/**
 * Prefer a sibling WebP file in theme assets/images when available on the public frontend.
 */
if (!function_exists('alsalam_prefer_webp')) {
    function alsalam_prefer_webp($url, $allow_webp = true) {
        if (!$allow_webp || empty($url) || is_admin()) {
            return $url;
        }
        static $cache = [];
        if (isset($cache[$url])) {
            return $cache[$url];
        }

        $images_uri  = trailingslashit(ALSALAM_URI) . 'assets/images/';
        $images_dir  = trailingslashit(ALSALAM_DIR) . 'assets/images/';
        $images_path = (string) parse_url($images_uri, PHP_URL_PATH);
        $url_path    = (string) parse_url($url, PHP_URL_PATH);

        if ($images_path !== '' && strpos($url_path, $images_path) === 0) {
            $rel = rawurldecode(substr($url_path, strlen($images_path)));
            if (preg_match('/^(.+)\.(jpe?g|png)$/i', $rel, $m)) {
                $base = $m[1];
                if (stripos($base, 'logo') === false && file_exists($images_dir . $base . '.webp')) {
                    $encoded_webp = implode('/', array_map('rawurlencode', explode('/', $base . '.webp')));
                    $cache[$url] = $images_uri . $encoded_webp;
                    return $cache[$url];
                }
            }
        }

        $cache[$url] = $url;
        return $url;
    }
}

/**
 * Return cached HTML width and height attributes for a local raster image URL (reduces CLS).
 */
if (!function_exists('alsalam_img_dim_attrs')) {
    function alsalam_img_dim_attrs($url) {
        if (empty($url)) {
            return '';
        }
        static $dims_cache = [];
        if (isset($dims_cache[$url])) {
            return $dims_cache[$url];
        }

        $theme_dir    = trailingslashit(ALSALAM_DIR);
        $theme_path   = (string) parse_url(trailingslashit(ALSALAM_URI), PHP_URL_PATH);
        $content_path = (string) parse_url(content_url('/'), PHP_URL_PATH);
        $url_path     = rawurldecode((string) parse_url($url, PHP_URL_PATH));
        $disk_path    = '';

        if ($theme_path !== '' && strpos($url_path, rawurldecode($theme_path)) === 0) {
            $rel = ltrim(substr($url_path, strlen(rawurldecode($theme_path))), '/');
            $disk_path = $theme_dir . $rel;
        } elseif ($content_path !== '' && strpos($url_path, rawurldecode($content_path)) === 0) {
            $rel = ltrim(substr($url_path, strlen(rawurldecode($content_path))), '/');
            $disk_path = trailingslashit(WP_CONTENT_DIR) . $rel;
        }

        if ($disk_path && file_exists($disk_path) && !preg_match('/\.svg$/i', $disk_path)) {
            $size = @getimagesize($disk_path);
            if (is_array($size) && !empty($size[0]) && !empty($size[1])) {
                $dims_cache[$url] = 'width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
                return $dims_cache[$url];
            }
        }

        $dims_cache[$url] = '';
        return '';
    }
}

/**
 * Get image URI from assets
 */
function alsalam_img($filename, $allow_webp = true) {
    $url = ALSALAM_URI . '/assets/images/' . ltrim($filename, '/');
    return alsalam_prefer_webp($url, $allow_webp);
}

/**
 * Convert a same-site absolute URL into a clean root-relative path.
 * Preserves external URLs, anchors (#), mailto:, and tel: links unchanged.
 *
 * @param string $url Raw URL or path.
 * @return string
 */
if (!function_exists('alsalam_to_relative_url')) {
    function alsalam_to_relative_url($url) {
        $url = trim((string) $url);
        if ($url === '' || $url[0] === '#') {
            return $url;
        }
        if (preg_match('/^(mailto|tel):/i', $url)) {
            return $url;
        }
        if (strpos($url, '//') === 0) {
            $url = 'https:' . $url;
        }
        if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            $home_host = strtolower((string) parse_url(home_url('/'), PHP_URL_HOST));
            $site_host = strtolower((string) parse_url(site_url('/'), PHP_URL_HOST));
            $known_hosts = array_filter(array_unique([$home_host, $site_host, 'alsalam.test', 'alsalampharma.com', 'www.alsalampharma.com', 'localhost', '127.0.0.1']));
            if ($host !== '' && in_array($host, $known_hosts, true)) {
                $path = (string) parse_url($url, PHP_URL_PATH);
                $query = (string) parse_url($url, PHP_URL_QUERY);
                $fragment = (string) parse_url($url, PHP_URL_FRAGMENT);
                $rel = ($path !== '') ? $path : '/';
                if ($query !== '') {
                    $rel .= '?' . $query;
                }
                if ($fragment !== '') {
                    $rel .= '#' . $fragment;
                }
                return '/' . ltrim($rel, '/');
            }
            return $url;
        }
        return '/' . ltrim($url, '/');
    }
}

/**
 * Customizer sanitize callback storing internal URLs as root-relative paths
 * while keeping valid external URLs, anchors, mailto:, and tel: links intact.
 *
 * @param string $url Raw setting value.
 * @return string
 */
if (!function_exists('alsalam_sanitize_relative_url')) {
    function alsalam_sanitize_relative_url($url) {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if ($url[0] === '#') {
            return sanitize_text_field($url);
        }
        if (preg_match('/^(mailto|tel):/i', $url)) {
            return esc_url_raw($url);
        }
        if (preg_match('/^(javascript|data|vbscript):/i', $url)) {
            return '';
        }
        $rel = alsalam_to_relative_url($url);
        if (strpos($rel, 'http://') === 0 || strpos($rel, 'https://') === 0) {
            return esc_url_raw($rel);
        }
        // Sanitize relative path while preserving valid UTF-8, spaces, parens, query & fragment
        $parts = parse_url($rel);
        $path  = isset($parts['path']) ? $parts['path'] : '/';
        $clean = '/' . ltrim(str_replace(["\r", "\n", "\0", '"', "'", '<', '>'], '', $path), '/');
        if (!empty($parts['query'])) {
            $clean .= '?' . str_replace(["\r", "\n", "\0", '"', "'", '<', '>'], '', $parts['query']);
        }
        if (!empty($parts['fragment'])) {
            $clean .= '#' . str_replace(["\r", "\n", "\0", '"', "'", '<', '>'], '', $parts['fragment']);
        }
        return $clean;
    }
}

/**
 * Fix asset URL to prevent localhost/old domain 404s/connection refused errors
 * when loading image paths from theme mods or DB settings on production server.
 */
if (!function_exists('alsalam_fix_asset_url')) {
    function alsalam_fix_asset_url($url, $allow_webp = true) {
        if (empty($url)) return '';

        // Relative path or bare filename (e.g. "medal-star.svg" or "/wp-content/themes/.../HomePageVideo.mp4")
        if (strpos($url, 'http://') === false && strpos($url, 'https://') === false) {
            $decoded_path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
            if ($decoded_path !== '' && preg_match('#/assets/(images|video|css|js)/(.+)$#', $decoded_path, $m)) {
                $rel_asset = 'assets/' . $m[1] . '/' . ltrim($m[2], '/');
                if (file_exists(ALSALAM_DIR . '/' . $rel_asset)) {
                    $encoded_parts = array_map('rawurlencode', explode('/', $rel_asset));
                    $rebuilt = trailingslashit(ALSALAM_URI) . implode('/', $encoded_parts);
                    return ($m[1] === 'images') ? alsalam_prefer_webp($rebuilt, $allow_webp) : $rebuilt;
                }
            }
            $filename = rawurldecode(basename($decoded_path !== '' ? $decoded_path : $url));
            if ($filename !== '' && strpos($url, '/') === false && file_exists(ALSALAM_DIR . '/assets/images/' . $filename)) {
                return alsalam_img($filename, $allow_webp);
            }
            return site_url('/' . ltrim($url, '/'));
        }

        // Normalize theme assets referenced from legacy/staging hosts or moved theme directories
        $parsed_path = (string) parse_url($url, PHP_URL_PATH);
        if ($parsed_path !== '' && preg_match('#/assets/(images|video|css|js)/(.+)$#', rawurldecode($parsed_path), $m)) {
            $rel_asset = 'assets/' . $m[1] . '/' . ltrim($m[2], '/');
            if (file_exists(ALSALAM_DIR . '/' . $rel_asset)) {
                $encoded_parts = array_map('rawurlencode', explode('/', $rel_asset));
                $rebuilt = trailingslashit(ALSALAM_URI) . implode('/', $encoded_parts);
                return ($m[1] === 'images') ? alsalam_prefer_webp($rebuilt, $allow_webp) : $rebuilt;
            }
        }

        // Rewrite localhost / legacy theme directory paths cleanly onto active site_url
        if (strpos($url, 'localhost') !== false || strpos($url, '127.0.0.1') !== false || strpos($url, '/alsalam_original_theme/') !== false) {
            $filename = basename($parsed_path);
            if (!empty($filename) && file_exists(ALSALAM_DIR . '/assets/images/' . rawurldecode($filename))) {
                return alsalam_img(rawurldecode($filename), $allow_webp);
            }
            return site_url($parsed_path);
        }

        return alsalam_prefer_webp($url, $allow_webp);
    }
}

/**
 * Resolve a theme or media URL and fall back safely if a local theme asset is missing on disk.
 *
 * @param string $url               Raw stored asset URL or filename.
 * @param string $fallback_filename Filename relative to assets/images/ (optional).
 * @param bool   $allow_webp        Whether sibling WebP substitution is allowed.
 * @return string
 */
if (!function_exists('alsalam_resolve_theme_asset')) {
    function alsalam_resolve_theme_asset($url, $fallback_filename = '', $allow_webp = true) {
        $fallback_url = ($fallback_filename !== '') ? alsalam_img($fallback_filename, $allow_webp) : '';
        $resolved     = !empty($url) ? alsalam_fix_asset_url($url, $allow_webp) : $fallback_url;

        if ($resolved === '') {
            return '';
        }

        $theme_uri = trailingslashit(get_template_directory_uri());
        if (strpos($resolved, $theme_uri) === 0) {
            $rel       = ltrim(substr($resolved, strlen($theme_uri)), '/');
            $disk_path = trailingslashit(get_template_directory()) . rawurldecode($rel);
            if (!file_exists($disk_path)) {
                return $fallback_url;
            }
        }

        return $resolved;
    }
}

/**
 * Retrieve a post's featured image URL or a resolved domain-appropriate fallback asset.
 *
 * @param int|null $post_id           Post ID (0 for current loop post).
 * @param string   $size              WordPress image size.
 * @param string   $fallback_filename Fallback filename in assets/images/.
 * @return string
 */
if (!function_exists('alsalam_get_post_image_url')) {
    function alsalam_get_post_image_url($post_id = 0, $size = 'large', $fallback_filename = '') {
        $pid = $post_id ? (int) $post_id : (int) get_the_ID();
        if ($pid && has_post_thumbnail($pid)) {
            $thumb_url = get_the_post_thumbnail_url($pid, $size);
            if (!empty($thumb_url)) {
                return $thumb_url;
            }
        }
        return ($fallback_filename !== '') ? alsalam_img($fallback_filename) : '';
    }
}

/**
 * Resolve Hero modal video URL cleanly, rejecting unconfigured placeholders like "your-video-id".
 *
 * @return string Verified video/embed URL or empty string when not configured.
 */
if (!function_exists('alsalam_get_hero_video_url')) {
    function alsalam_get_hero_video_url() {
        $modal_url = trim((string) get_theme_mod('_alsalam_hero_video_modal_url', ''));
        if ($modal_url !== '' && stripos($modal_url, 'your-video-id') === false && esc_url_raw($modal_url) !== '') {
            return $modal_url;
        }

        $bg_type  = get_theme_mod('_alsalam_hero_bg_type', 'video');
        $bg_video = trim((string) get_theme_mod('_alsalam_hero_bg_video', ''));
        if ($bg_type === 'video' && $bg_video !== '') {
            return alsalam_fix_asset_url($bg_video, false);
        }

        return '';
    }
}

/**
 * Parse a direct video file URL (MP4/WebM/MOV/OGG/M4V) or YouTube/Vimeo URL into structured media data.
 *
 * @param string $url Raw video or embed URL.
 * @return array<string, string>|null Normalized media descriptor or null if invalid/placeholder.
 */
if (!function_exists('alsalam_parse_video_media')) {
    function alsalam_parse_video_media($url) {
        $url = trim((string) $url);
        if ($url === '' || stripos($url, 'your-video-id') !== false) {
            return null;
        }
        $clean_url = esc_url_raw($url);
        if ($clean_url === '') {
            return null;
        }

        // YouTube (watch, youtu.be, shorts, embed)
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $clean_url, $match)) {
            $id = $match[1];
            return [
                'type'        => 'embed',
                'provider'    => 'youtube',
                'src'         => $clean_url,
                'embed_url'   => 'https://www.youtube.com/embed/' . $id . '?autoplay=1&rel=0',
                'preview_url' => 'https://www.youtube.com/embed/' . $id . '?rel=0',
                'poster'      => 'https://img.youtube.com/vi/' . $id . '/hqdefault.jpg',
                'mime'        => '',
            ];
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/i', $clean_url, $match)) {
            $id = $match[1];
            return [
                'type'        => 'embed',
                'provider'    => 'vimeo',
                'src'         => $clean_url,
                'embed_url'   => 'https://player.vimeo.com/video/' . $id . '?autoplay=1',
                'preview_url' => 'https://player.vimeo.com/video/' . $id,
                'poster'      => '',
                'mime'        => '',
            ];
        }

        // Direct video file
        $path = (string) parse_url($clean_url, PHP_URL_PATH);
        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime_map = [
            'mp4'  => 'video/mp4',
            'm4v'  => 'video/mp4',
            'webm' => 'video/webm',
            'ogv'  => 'video/ogg',
            'ogg'  => 'video/ogg',
            'mov'  => 'video/quicktime',
        ];
        if (!isset($mime_map[$ext])) {
            return null;
        }

        return [
            'type'        => 'video',
            'provider'    => 'file',
            'src'         => alsalam_fix_asset_url($clean_url, false),
            'embed_url'   => '',
            'preview_url' => '',
            'poster'      => '',
            'mime'        => $mime_map[$ext],
        ];
    }
}

/**
 * Return normalized photo & video media items for a single alsalam_gallery post.
 *
 * @param int $post_id Gallery post ID.
 * @return array{items: array<int, array<string, string>>, photo_count: int, video_count: int}
 */
if (!function_exists('alsalam_get_gallery_media_items')) {
    function alsalam_get_gallery_media_items($post_id) {
        $post_id = (int) $post_id;
        $title   = wp_specialchars_decode(get_the_title($post_id), ENT_QUOTES);

        $photo_ids = [];
        $thumb_id  = (int) get_post_thumbnail_id($post_id);
        if ($thumb_id) {
            $photo_ids[] = $thumb_id;
        }
        $extra_raw = get_post_meta($post_id, '_alsalam_gallery_images', true);
        if (!empty($extra_raw)) {
            foreach (explode(',', (string) $extra_raw) as $eid) {
                $eid = absint($eid);
                if ($eid && !in_array($eid, $photo_ids, true)) {
                    $photo_ids[] = $eid;
                }
            }
        }

        $items          = [];
        $featured_large = '';
        $featured_thumb = '';
        $photo_count    = 0;

        foreach ($photo_ids as $pid) {
            $full_src  = wp_get_attachment_image_url($pid, 'full');
            $large_src = wp_get_attachment_image_url($pid, 'large') ?: $full_src;
            $thumb_src = wp_get_attachment_image_url($pid, 'medium') ?: $large_src;
            if (!$full_src) {
                continue;
            }
            if ($featured_large === '') {
                $featured_large = $large_src;
                $featured_thumb = $thumb_src;
            }
            $raw_caption = wp_get_attachment_caption($pid) ?: get_post_meta($pid, '_wp_attachment_image_alt', true) ?: $title;
            $caption     = wp_specialchars_decode($raw_caption, ENT_QUOTES);
            $items[]     = [
                'type'      => 'image',
                'full'      => $full_src,
                'large'     => $large_src,
                'thumb'     => $thumb_src,
                'poster'    => '',
                'embed_url' => '',
                'mime'      => '',
                'alt'       => $caption,
            ];
            $photo_count++;
        }

        $raw_videos  = get_post_meta($post_id, '_alsalam_gallery_videos', true);
        $video_count = 0;
        if (is_array($raw_videos)) {
            foreach ($raw_videos as $entry) {
                if (!is_array($entry) || empty($entry['url'])) {
                    continue;
                }
                $parsed = alsalam_parse_video_media((string) $entry['url']);
                if (!$parsed) {
                    continue;
                }
                $v_title = !empty($entry['title'])
                    ? wp_specialchars_decode((string) $entry['title'], ENT_QUOTES)
                    : $title;
                $poster  = $parsed['poster'] !== '' ? $parsed['poster'] : $featured_large;
                $thumb   = $parsed['poster'] !== '' ? $parsed['poster'] : ($featured_thumb ?: alsalam_img('gallery/p1.webp'));
                $items[] = [
                    'type'      => $parsed['type'],
                    'full'      => $parsed['src'],
                    'large'     => $parsed['src'],
                    'thumb'     => $thumb,
                    'poster'    => $poster,
                    'embed_url' => $parsed['embed_url'],
                    'mime'      => $parsed['mime'],
                    'alt'       => $v_title,
                ];
                $video_count++;
            }
        }

        if (empty($items)) {
            $fallback = alsalam_img('gallery/p1.webp');
            $items[]  = [
                'type'      => 'image',
                'full'      => $fallback,
                'large'     => $fallback,
                'thumb'     => $fallback,
                'poster'    => '',
                'embed_url' => '',
                'mime'      => '',
                'alt'       => $title,
            ];
            $photo_count = 1;
        }

        return [
            'items'       => $items,
            'photo_count' => $photo_count,
            'video_count' => $video_count,
        ];
    }
}

/**
 * Return single-source default Contact details derived dynamically where possible.
 *
 * @return array<string, mixed>
 */
if (!function_exists('alsalam_get_default_contact_info')) {
    function alsalam_get_default_contact_info() {
        $admin_email = sanitize_email((string) get_option('admin_email'));
        $host        = (string) parse_url(home_url('/'), PHP_URL_HOST);
        $site_email  = ($admin_email && is_email($admin_email))
            ? $admin_email
            : ($host ? 'info@' . preg_replace('/^www\./i', '', $host) : '');

        return [
            'facility_title' => 'Our Facility',
            'facility_desc'  => 'AL-SALAM Pharmaceutical Plant, Industrial Zone, Baghdad, Iraq.',
            'phone_title'    => 'Call Us Direct',
            'phone_desc'     => 'Our customer support and clinical representatives are available.',
            'phones'         => [],
            'email_title'    => 'Email Channels',
            'email_desc'     => 'Drop us a message and our specialists will respond within 24 hours.',
            'emails'         => $site_email !== '' ? [$site_email] : [],
            'hours_title'    => 'Shift Schedules',
            'hours_desc'     => 'Our offices are active during corporate weekdays.',
            'hours_val'      => 'Sun - Thu: 8:00 AM - 4:00 PM',
            'hours_closed'   => 'Closed on Friday & Saturday',
            'form_badge'     => 'Message Us',
            'form_title'     => 'Send a Direct Message',
            'form_desc'      => 'Please complete the form below. Our corporate relations team will route your inquiry to the appropriate medical or commercial specialist.',
            'map_badge'      => 'Interactive Center',
            'map_title'      => 'Clinical Logistics',
            'map_desc'       => 'Direct shipping corridors connecting to critical hospital supply lines.',
            'map_coords'     => 'Co-ordinates',
            'map_coords_val' => '33.3152° N, 44.3661° E',
            'map_url'        => 'https://maps.google.com',
            'map_embed_url'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d106675.05929845001!2d44.35246736460627!3d33.312959828859944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15578028a15f0553%3A0xf581628d022b7a8d!2sBaghdad%2C%20Iraq!5e0!3m2!1sen!2sus!4v1718471289123!5m2!1sen!2sus',
            'map_pin_title'  => 'AL-SALAM Plant',
            'map_pin_sub'    => 'Baghdad, Iraq',
            'map_gmp'        => 'GMP Zone',
            'map_classa'     => 'Class A Certified',
        ];
    }
}

/**
 * Return standardized defaults for About Us page template & metaboxes.
 *
 * @return array<string, string>
 */
if (!function_exists('alsalam_get_about_defaults')) {
    function alsalam_get_about_defaults() {
        return [
            '_alsalam_hero_title'                => 'About <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">AL-SALAM</span>',
            '_alsalam_hero_subtitle'             => 'Pioneering parenteral solution manufacturing with uncompromising clinical excellence and European GMP standards.',
            '_alsalam_about_corp_profile_badge'  => 'Corporate Profile',
            '_alsalam_about_corp_profile_title'  => 'Pioneering Parenteral Solution Manufacturing',
            '_alsalam_about_corp_profile_desc1'  => 'AL-SALAM Pharmaceutical Industry stands as a beacon of clinical excellence and manufacturing innovation in Iraq. Specialized in formulation and production of critical sterile parenteral fluids, our facility was engineered from the ground up to conform with the absolute latest European GMP guidelines and global pharmacopeial benchmarks.',
            '_alsalam_about_corp_profile_desc2'  => 'By combining high-level automated production processes with strict sterile cleanroom environments, AL-SALAM supplies critical hospital networks and public healthcare channels with reliable, high-purity, life-saving intravenous therapeutic systems. We commit to a process where safety margins and chemical sterility are non-negotiable.',
            '_alsalam_about_standards_title'     => 'Global Standards Alignment',
            '_alsalam_about_standards_desc'      => 'Fully compliant with the latest United States and European Pharmacopeias (USP/EP).',
            '_alsalam_about_aseptic_title'       => 'Aseptic Automation',
            '_alsalam_about_aseptic_desc'        => 'Continuous Blow-Fill-Seal (BFS) integration minimizing human contamination risks.',
            '_alsalam_about_purpose_title'       => 'Our <span class="text-teal-500">Purpose</span> & Commitments',
            '_alsalam_about_vision_title'        => 'Our Vision',
            '_alsalam_about_vision_desc'         => 'To position AL-SALAM as the absolute benchmark for sterile pharmaceutical operations within the regional healthcare ecosystem, setting new standards of clinical confidence and safety margins.',
            '_alsalam_about_vision_badge'        => 'Lead through Quality',
            '_alsalam_about_mission_title'       => 'Our Mission',
            '_alsalam_about_mission_desc'        => 'To manufacture life-saving parenteral therapies under strict GMP protocols, guaranteeing that each vial and infusion meets the highest safety indexes to protect the health of critical patients.',
            '_alsalam_about_mission_badge'       => 'Protect & Restore Health',
            '_alsalam_about_values_title'        => 'Our Values',
            '_alsalam_about_values_val1'         => '<strong>Uncompromising Sterility</strong>: Cleanrooms Class A/B.',
            '_alsalam_about_values_val2'         => '<strong>Total Integrity</strong>: Continuous compliance testing.',
            '_alsalam_about_values_val3'         => '<strong>Technological Focus</strong>: Fully automated aseptic processing.',
            '_alsalam_about_values_badge'        => 'Safety is Our Culture',
            '_alsalam_about_cap_badge'           => 'Capabilities',
            '_alsalam_about_cap_title'           => 'Our Advanced Facility Standards',
            '_alsalam_about_cap_desc'            => 'AL-SALAM operations rely on dynamic architectural cleanrooms and premium sterile systems to ensure zero safety compromises.',
            '_alsalam_about_metric1_val'         => 'Class A/B',
            '_alsalam_about_metric1_title'       => 'Cleanroom Environment',
            '_alsalam_about_metric1_desc'        => 'Highly controlled, filtered air space to completely eliminate product contamination.',
            '_alsalam_about_metric2_val'         => '100%',
            '_alsalam_about_metric2_title'       => 'Aseptic Processing',
            '_alsalam_about_metric2_desc'        => 'Fully closed sterile lines using computerized safety checks and validation.',
            '_alsalam_about_metric3_val'         => 'HVAC',
            '_alsalam_about_metric3_title'       => 'Climate Engineering',
            '_alsalam_about_metric3_desc'        => 'Intelligent temperature, humidity, and differential pressure regulation systems.',
            '_alsalam_about_metric4_val'         => 'EU-GMP',
            '_alsalam_about_metric4_title'       => 'Regulatory Standard',
            '_alsalam_about_metric4_desc'        => 'Engineered to strictly conform to European good manufacturing practice standards.',
            '_alsalam_about_cta_title'           => 'Have a business inquiry?',
            '_alsalam_about_cta_desc'            => 'We look forward to collaborating with global distributors, state healthcare networks, and pharmaceutical agencies. Let\'s discuss clinical details.',
            '_alsalam_submit_inquiry_btn'        => 'Submit Inquiry',
        ];
    }
}

/**
 * Return active Polylang theme_mod suffix ('' for default language, '_ar', '_fa', etc.).
 *
 * @return string
 */
if (!function_exists('alsalam_get_lang_suffix')) {
    function alsalam_get_lang_suffix() {
        $default_lang = function_exists('pll_default_language') ? pll_default_language() : 'en';
        $current_lang = function_exists('pll_current_language') ? pll_current_language() : (is_rtl() ? 'ar' : $default_lang);
        if (empty($current_lang) || $current_lang === $default_lang) {
            return '';
        }
        return '_' . sanitize_key($current_lang);
    }
}

/**
 * Convert Western Arabic numerals (0-9) to Persian numerals (۰-۹) for Persian
 * or Eastern Arabic-Indic numerals (٠-٩) for Arabic. Otherwise return unchanged.
 *
 * Usage: echo alsalam_number(42);      // outputs ٤٢ in Arabic or ۴۲ in Persian
 *        echo alsalam_number('500ml'); // outputs ٥٠٠ml in Arabic or ۵۰۰ml in Persian
 *
 * @param  string|int $value The number or string containing numbers.
 * @return string
 */
if (!function_exists('alsalam_number')) {
    function alsalam_number($value) {
        $lang = '';
        if (function_exists('pll_current_language')) {
            $lang = (string) pll_current_language();
        } elseif (is_rtl()) {
            $lang = 'ar';
        }

        if ($lang !== 'ar' && $lang !== 'fa') {
            return (string) $value;
        }

        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $digits  = ($lang === 'fa')
            ? ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹']
            : ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        return str_replace($western, $digits, (string) $value);
    }
}

/**
 * Format and localize a date string — uses Arabic numerals in AR context.
 *
 * @param  string $format  PHP date format string (default 'Y/m/d').
 * @param  int    $post_id Optional post ID; defaults to current post in loop.
 * @return string
 */
if (!function_exists('alsalam_date')) {
    function alsalam_date($format = 'Y/m/d', $post_id = null) {
        if ($post_id) {
            $date = get_the_date($format, $post_id);
        } else {
            $date = get_the_date($format);
        }
        return alsalam_number($date);
    }
}

/**
 * Get language-aware page URL for internal links
 */
if (!function_exists('alsalam_page_url')) {
    function alsalam_page_url($slug) {
        $clean_slug = trim($slug, '/');
        
        // 1. Try get_page_by_path
        $page = get_page_by_path($clean_slug); 
        
        // 2. Fallback: Search by page template (e.g. page-inquiry.php -> inquiry)
        if (!$page) {
            $pages = get_pages([
                'meta_key'   => '_wp_page_template',
                'meta_value' => 'page-' . $clean_slug . '.php',
            ]);
            if (!empty($pages)) {
                $page = $pages[0];
            }
        }
        
        // 3. If Polylang is active, translate post ID to active language
        if ($page && function_exists('pll_get_post')) {
            $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
            $trans_id = pll_get_post($page->ID, $current_lang);
            if ($trans_id) {
                return get_permalink($trans_id);
            }
        }

        if ($page) {
            return get_permalink($page->ID);
        }

        if (function_exists('pll_home_url')) {
            return rtrim(pll_home_url(), '/') . '/' . $clean_slug . '/';
        }
        return home_url('/' . $clean_slug . '/');
    }
}

/**
 * Get language-aware CTA URL for the header button
 */
if (!function_exists('alsalam_get_cta_url')) {
    function alsalam_get_cta_url() {
        $cta_link = get_theme_mod('_alsalam_header_cta_link');
        
        // If empty, default '#', or contains 'inquiry', use language-aware page URL
        if (empty($cta_link) || $cta_link === '#' || strpos($cta_link, 'inquiry') !== false || $cta_link === '/inquiry/' || $cta_link === '/inquiry') {
            return alsalam_page_url('inquiry');
        }
        
        return alsalam_localize_url($cta_link);
    }
}

/**
 * Convert a HEX color string into space-separated RGB channels for Tailwind opacity variables.
 *
 * @param string $hex      Hex color (e.g. '#239BA8' or '#fff').
 * @param string $fallback Default RGB channels if invalid.
 * @return string Space-separated channels, e.g. '35 155 168'.
 */
if (!function_exists('alsalam_hex_to_rgb_channels')) {
    function alsalam_hex_to_rgb_channels($hex, $fallback = '35 155 168') {
        $hex = ltrim(trim((string) $hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            return $fallback;
        }
        return hexdec(substr($hex, 0, 2)) . ' ' . hexdec(substr($hex, 2, 2)) . ' ' . hexdec(substr($hex, 4, 2));
    }
}

/**
 * Resolve an internal Customizer URL to the active Polylang language page if available.
 */
if (!function_exists('alsalam_localize_url')) {
    function alsalam_localize_url($url) {
        if (empty($url) || $url[0] === '#') {
            return $url;
        }
        $full_url = (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0)
            ? $url
            : home_url('/' . ltrim($url, '/'));

        if (function_exists('pll_get_post') && function_exists('pll_current_language')) {
            $post_id = url_to_postid($full_url);
            if ($post_id > 0) {
                $trans_id = pll_get_post($post_id, pll_current_language());
                if ($trans_id) {
                    return get_permalink($trans_id);
                }
            }
        }
        return $full_url;
    }
}

/**
 * Sanitize inline SVG markup safely for theme icons.
 */
if (!function_exists('alsalam_sanitize_inline_svg')) {
    function alsalam_sanitize_inline_svg($svg) {
        $allowed = [
            'svg' => [
                'xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true,
                'fill' => true, 'stroke' => true, 'stroke-width' => true,
                'stroke-linecap' => true, 'stroke-linejoin' => true, 'class' => true,
                'aria-hidden' => true, 'role' => true,
            ],
            'g'        => ['fill' => true, 'stroke' => true, 'class' => true, 'transform' => true],
            'path'     => ['d' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'class' => true],
            'rect'     => ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true],
            'circle'   => ['cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true],
            'line'     => ['x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true],
            'polyline' => ['points' => true, 'fill' => true, 'stroke' => true],
            'polygon'  => ['points' => true, 'fill' => true, 'stroke' => true],
        ];
        return wp_kses((string) $svg, $allowed);
    }
}

/**
 * Sanitize Repeater JSON setting while preserving inline SVG icons and safe HTML.
 */
if (!function_exists('alsalam_sanitize_repeater_json')) {
    function alsalam_sanitize_repeater_json($input) {
        $decoded = json_decode((string) $input, true);
        if (!is_array($decoded)) {
            return '[]';
        }
        $clean = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) continue;
            $row = [];
            foreach ($item as $key => $val) {
                $k = sanitize_key((string) $key);
                $v = (string) $val;
                if ($k === 'icon' && stripos(trim($v), '<svg') === 0) {
                    $row[$k] = alsalam_sanitize_inline_svg($v);
                } elseif (in_array($k, ['icon', 'avatar', 'image', 'video'], true)) {
                    $row[$k] = alsalam_sanitize_relative_url($v);
                } elseif (in_array($k, ['url', 'link', 'btn_link'], true)) {
                    $row[$k] = alsalam_sanitize_relative_url($v);
                } elseif ($k === 'rating') {
                    $num = floatval($v);
                    $num = max(1.0, min(5.0, $num > 0 ? $num : 5.0));
                    $row[$k] = number_format($num, 1, '.', '');
                } else {
                    // Restore literal '&' so Polylang pll__() source keys match verbatim while keeping KSES tag filtering
                    $row[$k] = str_replace('&amp;', '&', wp_kses_post($v));
                }
            }
            $clean[] = $row;
        }
        return wp_json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}



