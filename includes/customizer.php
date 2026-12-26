<?php
/**
 * Theme Customizer
 * Polished UX/UI controls: media pickers with real previews (no exposed URL inputs),
 * relative-URL link pickers, sliders with units, toggles, and flexible repeaters.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

function alsalam_customize_controls_enqueue() {
    $css_path = get_template_directory() . '/includes/customizer/customizer-admin.css';
    $js_path  = get_template_directory() . '/includes/customizer/customizer-admin.js';
    wp_enqueue_media();
    wp_enqueue_style(
        'alsalam-customizer-css',
        get_template_directory_uri() . '/includes/customizer/customizer-admin.css',
        [],
        file_exists($css_path) ? filemtime($css_path) : '2.0.0'
    );
    wp_enqueue_script(
        'alsalam-customizer-js',
        get_template_directory_uri() . '/includes/customizer/customizer-admin.js',
        ['jquery', 'customize-controls', 'jquery-ui-sortable'],
        file_exists($js_path) ? filemtime($js_path) : '2.0.0',
        true
    );

    $home_host = (string) parse_url(home_url('/'), PHP_URL_HOST);
    $site_host = (string) parse_url(site_url('/'), PHP_URL_HOST);
    wp_localize_script('alsalam-customizer-js', 'alsalamCustomizer', [
        'knownHosts' => array_values(array_filter(array_unique([$home_host, $site_host, 'alsalam.test', 'alsalampharma.com', 'www.alsalampharma.com', 'localhost', '127.0.0.1']))),
        'i18n'       => [
            'selectImage'   => __('Select Image', 'alsalam'),
            'changeImage'   => __('Change Image', 'alsalam'),
            'useImage'      => __('Use this image', 'alsalam'),
            'selectVideo'   => __('Select Video', 'alsalam'),
            'useVideo'      => __('Use this video', 'alsalam'),
            'remove'        => __('Remove', 'alsalam'),
            'noImage'       => __('No image selected', 'alsalam'),
            'customSvg'     => __('Custom SVG', 'alsalam'),
            'inlineSvg'     => __('Inline SVG icon', 'alsalam'),
            'confirmRemove' => __('Are you sure you want to remove this item?', 'alsalam'),
            'linkEmpty'     => __('Empty', 'alsalam'),
            'linkRelative'  => __('Relative', 'alsalam'),
            'linkExternal'  => __('External', 'alsalam'),
            'linkAnchor'    => __('Anchor', 'alsalam'),
            'linkDirect'    => __('Direct', 'alsalam'),
        ],
    ]);
}
add_action('customize_controls_enqueue_scripts', 'alsalam_customize_controls_enqueue');

function alsalam_customize_register($wp_customize) {
    require_once get_template_directory() . '/includes/customizer/class-alsalam-customizer-controls.php';

    $non_default_langs = [];
    if (function_exists('PLL') && !empty(PLL()->model)) {
        $default_slug = function_exists('pll_default_language') ? pll_default_language() : 'en';
        foreach (PLL()->model->get_languages_list() as $pll_lang) {
            if ($pll_lang->slug !== $default_slug) {
                $non_default_langs[$pll_lang->slug] = strtoupper($pll_lang->slug) . ' — ' . $pll_lang->name;
            }
        }
    }

    // Active callbacks for cleaner progressive disclosure
    $hero_is_video = function($control) {
        return $control->manager->get_setting('_alsalam_hero_bg_type')->value() === 'video';
    };
    $hero_modal_on = function($control) {
        return (bool) $control->manager->get_setting('_alsalam_hero_video_modal_enable')->value();
    };

    // ==========================================
    // PANELS
    // ==========================================
    $wp_customize->add_panel('panel_global',   ['title' => __('1. Global Settings', 'alsalam'), 'priority' => 130]);
    $wp_customize->add_panel('panel_header',   ['title' => __('2. Header & Navigation', 'alsalam'), 'priority' => 131]);
    $wp_customize->add_panel('panel_homepage', ['title' => __('3. Homepage Sections', 'alsalam'), 'priority' => 132]);
    $wp_customize->add_panel('panel_footer',   ['title' => __('4. Footer Settings', 'alsalam'), 'priority' => 133]);
    $wp_customize->add_panel('panel_inner',    ['title' => __('5. Inner Pages & Archive', 'alsalam'), 'priority' => 134]);

    // ==========================================
    // PANEL 1: GLOBAL SETTINGS
    // ==========================================
    // 1.1 Colors
    $wp_customize->add_section('sec_global_colors', [
        'title'       => __('Brand Colors', 'alsalam'),
        'description' => __('Core color tokens applied across buttons, highlights, headers, and page surfaces.', 'alsalam'),
        'panel'       => 'panel_global',
    ]);

    $wp_customize->add_setting('_alsalam_color_primary', ['default' => '#239BA8', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, '_alsalam_color_primary', [
        'label'       => __('Primary Brand Color', 'alsalam'),
        'description' => __('Used for primary buttons, badges, and key accents.', 'alsalam'),
        'section'     => 'sec_global_colors',
    ]));

    $wp_customize->add_setting('_alsalam_color_primary_dark', ['default' => '#12A19A', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, '_alsalam_color_primary_dark', [
        'label'       => __('Primary Hover / Accent', 'alsalam'),
        'description' => __('Hover states and secondary teal accents.', 'alsalam'),
        'section'     => 'sec_global_colors',
    ]));

    $wp_customize->add_setting('_alsalam_color_bg_dark', ['default' => '#041424', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, '_alsalam_color_bg_dark', [
        'label'       => __('Dark Surface Background', 'alsalam'),
        'description' => __('Used for hero overlays, dark cards, and infrastructure showcase.', 'alsalam'),
        'section'     => 'sec_global_colors',
    ]));

    $wp_customize->add_setting('_alsalam_color_bg_light', ['default' => '#F4F7FE', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, '_alsalam_color_bg_light', [
        'label'       => __('Light Page Background', 'alsalam'),
        'description' => __('Default canvas color behind content sections.', 'alsalam'),
        'section'     => 'sec_global_colors',
    ]));

    // 1.2 Typography
    $wp_customize->add_section('sec_global_typo', [
        'title'       => __('Typography', 'alsalam'),
        'description' => __('All fonts are loaded locally with zero external CDN requests.', 'alsalam'),
        'panel'       => 'panel_global',
    ]);

    $wp_customize->add_setting('_alsalam_font_heading_en', ['default' => 'Outfit', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_font_heading_en', [
        'label' => __('Heading Font (EN)', 'alsalam'), 'section' => 'sec_global_typo', 'type' => 'select',
        'choices' => ['Outfit' => 'Outfit', 'Inter' => 'Inter'],
    ]);

    $wp_customize->add_setting('_alsalam_font_heading_ar', ['default' => 'Cairo', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_font_heading_ar', [
        'label' => __('Heading Font (RTL: AR / FA)', 'alsalam'), 'section' => 'sec_global_typo', 'type' => 'select',
        'choices' => ['Cairo' => 'Cairo', 'Tajawal' => 'Tajawal'],
    ]);

    $wp_customize->add_setting('_alsalam_font_body_en', ['default' => 'Inter', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_font_body_en', [
        'label' => __('Body Font (EN)', 'alsalam'), 'section' => 'sec_global_typo', 'type' => 'select',
        'choices' => ['Inter' => 'Inter', 'Outfit' => 'Outfit'],
    ]);

    $wp_customize->add_setting('_alsalam_font_body_ar', ['default' => 'Tajawal', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_font_body_ar', [
        'label' => __('Body Font (RTL: AR / FA)', 'alsalam'), 'section' => 'sec_global_typo', 'type' => 'select',
        'choices' => ['Tajawal' => 'Tajawal', 'Cairo' => 'Cairo'],
    ]);

    // 1.3 Social Media
    $wp_customize->add_section('sec_global_social', [
        'title'       => __('Social Media', 'alsalam'),
        'description' => __('Manage footer social icons and links. Reorder items by dragging the menu handle.', 'alsalam'),
        'panel'       => 'panel_global',
    ]);
    $wp_customize->add_setting('_alsalam_social_links', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_social_links', [
        'label'   => __('Social Profiles', 'alsalam'),
        'section' => 'sec_global_social',
        'fields'  => [
            'label' => ['type' => 'text', 'label' => __('Label (Accessibility)', 'alsalam'), 'placeholder' => 'e.g. LinkedIn, Telegram'],
            'icon'  => ['type' => 'image', 'label' => __('Icon', 'alsalam'), 'preview_bg' => 'dark', 'allow_svg' => true],
            'url'   => ['type' => 'link', 'label' => __('Profile Link / URL', 'alsalam'), 'placeholder' => 'https://... or tel:... or #'],
        ],
    ]));

    // ==========================================
    // PANEL 2: HEADER SETTINGS
    // ==========================================
    $wp_customize->add_section('sec_header_logo', ['title' => __('Logo & Style', 'alsalam'), 'panel' => 'panel_header']);

    $wp_customize->add_setting('_alsalam_header_logo', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/logo (2).png',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_header_logo', [
        'label'       => __('Header Logo', 'alsalam'),
        'description' => __('Displayed over the dark header background.', 'alsalam'),
        'section'     => 'sec_header_logo',
        'media_type'  => 'image',
        'preview_bg'  => 'dark',
    ]));

    $wp_customize->add_setting('_alsalam_header_logo_width', ['default' => 150, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Slider_Control($wp_customize, '_alsalam_header_logo_width', [
        'label'   => __('Logo Width', 'alsalam'),
        'section' => 'sec_header_logo',
        'choices' => ['min' => 50, 'max' => 300, 'step' => 5, 'unit' => 'px'],
    ]));

    $wp_customize->add_section('sec_header_action', ['title' => __('Action Elements', 'alsalam'), 'panel' => 'panel_header']);

    $wp_customize->add_setting('_alsalam_header_cta_text', ['default' => 'Request Inquiry', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_header_cta_text', [
        'label' => __('CTA Button Text', 'alsalam'), 'section' => 'sec_header_action', 'type' => 'text',
    ]);

    $wp_customize->add_setting('_alsalam_header_cta_link', ['default' => '/request-inquiry/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_header_cta_link', [
        'label'       => __('CTA Button Link', 'alsalam'),
        'description' => __('Stored as a root-relative path and auto-localized per language.', 'alsalam'),
        'section'     => 'sec_header_action',
    ]));

    $wp_customize->add_setting('_alsalam_header_lang_switcher', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_header_lang_switcher', [
        'label'       => __('Enable Language Switcher', 'alsalam'),
        'description' => __('Show EN / AR / FA selector in the header.', 'alsalam'),
        'section'     => 'sec_header_action',
    ]));

    // ==========================================
    // PANEL 3: HOMEPAGE SECTIONS
    // ==========================================
    // 3.1 Hero
    $wp_customize->add_section('sec_home_hero', ['title' => __('3.1 Hero Section', 'alsalam'), 'panel' => 'panel_homepage']);

    $wp_customize->add_setting('_alsalam_hero_bg_type', ['default' => 'video', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_hero_bg_type', [
        'label'       => __('Background Media Type', 'alsalam'),
        'description' => __('Choose looping background video (with poster fallback) or static image.', 'alsalam'),
        'section'     => 'sec_home_hero',
        'type'        => 'select',
        'choices'     => ['video' => __('Background Video (MP4)', 'alsalam'), 'image' => __('Static Background Image', 'alsalam')],
    ]);

    $wp_customize->add_setting('_alsalam_hero_bg_video', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/video/HomePageVideo.mp4',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_hero_bg_video', [
        'label'           => __('Background Video (MP4)', 'alsalam'),
        'description'     => __('Recommended: compressed muted MP4 under 4 MB for fast loading.', 'alsalam'),
        'section'         => 'sec_home_hero',
        'media_type'      => 'video',
        'preview_bg'      => 'dark',
        'active_callback' => $hero_is_video,
    ]));

    $wp_customize->add_setting('_alsalam_hero_bg_image', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/hero-poster.webp',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_hero_bg_image', [
        'label'       => __('Hero Poster / Background Image', 'alsalam'),
        'description' => __('Shown as video poster while loading, or as the full background in Image mode.', 'alsalam'),
        'section'     => 'sec_home_hero',
        'media_type'  => 'image',
        'preview_bg'  => 'dark',
    ]));

    $wp_customize->add_setting('_alsalam_hero_deco_tr', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/top-right-bg.png',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_hero_deco_tr', [
        'label'      => __('Decorative Overlay (Top End)', 'alsalam'),
        'section'    => 'sec_home_hero',
        'media_type' => 'image',
        'preview_bg' => 'dark',
    ]));

    $wp_customize->add_setting('_alsalam_hero_deco_bl', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/bottom-left.png',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_hero_deco_bl', [
        'label'      => __('Decorative Overlay (Bottom Start)', 'alsalam'),
        'section'    => 'sec_home_hero',
        'media_type' => 'image',
        'preview_bg' => 'dark',
    ]));

    $wp_customize->add_setting('_alsalam_hero_btn1_text', ['default' => 'About Us', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_hero_btn1_text', ['label' => __('Primary Button Text', 'alsalam'), 'section' => 'sec_home_hero', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_hero_btn1_link', ['default' => '/about/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_hero_btn1_link', [
        'label' => __('Primary Button Link', 'alsalam'), 'section' => 'sec_home_hero',
    ]));

    $wp_customize->add_setting('_alsalam_hero_btn2_text', ['default' => 'Our Services', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_hero_btn2_text', ['label' => __('Secondary Button Text', 'alsalam'), 'section' => 'sec_home_hero', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_hero_btn2_link', ['default' => '/services/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_hero_btn2_link', [
        'label' => __('Secondary Button Link', 'alsalam'), 'section' => 'sec_home_hero',
    ]));

    $wp_customize->add_setting('_alsalam_hero_video_modal_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_hero_video_modal_enable', [
        'label'       => __('Enable Video Modal Pulse Button', 'alsalam'),
        'description' => __('Displays the floating play button over the hero.', 'alsalam'),
        'section'     => 'sec_home_hero',
    ]));

    $wp_customize->add_setting('_alsalam_hero_video_modal_url', ['default' => '', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control('_alsalam_hero_video_modal_url', [
        'label'           => __('Modal Video URL (Optional)', 'alsalam'),
        'description'     => __('YouTube, Vimeo, or local MP4 path. Leave empty to play the background video.', 'alsalam'),
        'section'         => 'sec_home_hero',
        'type'            => 'text',
        'input_attrs'     => ['dir' => 'ltr', 'placeholder' => 'https://www.youtube.com/watch?v=...'],
        'active_callback' => $hero_modal_on,
    ]);

    // Hero Carousel Slides
    $hero_slide_fields = [
        'badge1' => ['type' => 'text', 'label' => __('Badge Part 1 (Dark)', 'alsalam'), 'placeholder' => 'AL-SALAM'],
        'badge2' => ['type' => 'text', 'label' => __('Badge Part 2 (Light)', 'alsalam'), 'placeholder' => 'PHARMACEUTICALS'],
        'title'  => ['type' => 'text', 'label' => __('Main Title (H2)', 'alsalam')],
        'sub'    => ['type' => 'text', 'label' => __('Subtitle (H3)', 'alsalam')],
        'desc'   => ['type' => 'textarea', 'label' => __('Description', 'alsalam')],
    ];
    $wp_customize->add_setting('_alsalam_hero_slides', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_hero_slides', [
        'label' => __('Content Slides (EN)', 'alsalam'), 'section' => 'sec_home_hero', 'fields' => $hero_slide_fields,
    ]));
    foreach ($non_default_langs as $lang_slug => $lang_label) {
        $setting_id = '_alsalam_hero_slides_' . sanitize_key($lang_slug);
        $wp_customize->add_setting($setting_id, ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
        $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, $setting_id, [
            'label' => sprintf(__('Content Slides (%s)', 'alsalam'), $lang_label), 'section' => 'sec_home_hero', 'fields' => $hero_slide_fields,
        ]));
    }

    // 3.2 About
    $wp_customize->add_section('sec_home_about', ['title' => __('3.2 About Section', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_about_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_about_enable', [
        'label' => __('Enable About Section', 'alsalam'), 'section' => 'sec_home_about',
    ]));

    $wp_customize->add_setting('_alsalam_about_img', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/about-bg.jpg',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_about_img', [
        'label' => __('Main Photo', 'alsalam'), 'section' => 'sec_home_about', 'media_type' => 'image', 'preview_bg' => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_about_deco', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/image-icon.png',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_about_deco', [
        'label' => __('Floating Decorative Badge', 'alsalam'), 'section' => 'sec_home_about', 'media_type' => 'image', 'preview_bg' => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_about_btn_text', ['default' => 'Learn More', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_about_btn_text', ['label' => __('Floating Button Text', 'alsalam'), 'section' => 'sec_home_about', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_about_btn_link', ['default' => '/about/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_about_btn_link', [
        'label' => __('Floating Button Link', 'alsalam'), 'section' => 'sec_home_about',
    ]));

    $wp_customize->add_setting('_alsalam_about_badge', ['default' => 'Corporate Profile', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_about_badge', ['label' => __('Section Badge', 'alsalam'), 'section' => 'sec_home_about', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_about_title', ['default' => 'About AL-SALAM', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_about_title', ['label' => __('Section Title', 'alsalam'), 'section' => 'sec_home_about', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_about_desc1', ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_about_desc1', ['label' => __('Paragraph 1', 'alsalam'), 'section' => 'sec_home_about', 'type' => 'textarea']);

    $wp_customize->add_setting('_alsalam_about_features', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_about_features', [
        'label'   => __('Highlight Features', 'alsalam'),
        'section' => 'sec_home_about',
        'limit'   => 2,
        'fields'  => [
            'icon'  => ['type' => 'image', 'label' => __('Icon', 'alsalam'), 'preview_bg' => 'dark'],
            'title' => ['type' => 'text', 'label' => __('Title', 'alsalam')],
        ],
    ]));

    $wp_customize->add_setting('_alsalam_about_desc2', ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_about_desc2', ['label' => __('Paragraph 2', 'alsalam'), 'section' => 'sec_home_about', 'type' => 'textarea']);

    // 3.2b Capabilities & Services
    $wp_customize->add_section('sec_home_capabilities', [
        'title'       => __('3.2b Capabilities & Services', 'alsalam'),
        'description' => __('Cards pull dynamically from published Service/Capability pages.', 'alsalam'),
        'panel'       => 'panel_homepage',
    ]);
    $wp_customize->add_setting('_alsalam_cap_sec_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_cap_sec_enable', ['label' => __('Enable Capabilities Section', 'alsalam'), 'section' => 'sec_home_capabilities']));

    $wp_customize->add_setting('_alsalam_cap_sec_badge', ['default' => 'Manufacturing & Services', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_cap_sec_badge', ['label' => __('Section Badge', 'alsalam'), 'section' => 'sec_home_capabilities', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_cap_sec_title', ['default' => 'Integrated <span class="text-teal-500">Pharmaceutical</span> Capabilities', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_cap_sec_title', [
        'label'       => __('Section Title', 'alsalam'),
        'description' => __('Wrap highlighted words with <span class="text-teal-500">…</span>.', 'alsalam'),
        'section'     => 'sec_home_capabilities',
        'type'        => 'text',
    ]);

    $wp_customize->add_setting('_alsalam_cap_sec_sub', ['default' => 'Four specialized platforms uniting sterile parenteral production, high-containment oncology, biosimilars, and secondary contract packaging.', 'sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_control('_alsalam_cap_sec_sub', ['label' => __('Section Subtitle', 'alsalam'), 'section' => 'sec_home_capabilities', 'type' => 'textarea']);

    $wp_customize->add_setting('_alsalam_cap_sec_btn_text', ['default' => 'All Services', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_cap_sec_btn_text', ['label' => __('Button Text', 'alsalam'), 'section' => 'sec_home_capabilities', 'type' => 'text']);

    // 3.3 Infrastructure
    $wp_customize->add_section('sec_home_infra', ['title' => __('3.3 Infrastructure', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_infra_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_infra_enable', ['label' => __('Enable Infrastructure Section', 'alsalam'), 'section' => 'sec_home_infra']));

    $wp_customize->add_setting('_alsalam_infra_title', ['default' => 'Advanced <span class="text-teal-500">Pharmaceutical</span> Infrastructure', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_infra_title', [
        'label'       => __('Title', 'alsalam'),
        'description' => __('Wrap highlighted words with <span class="text-teal-500">…</span>.', 'alsalam'),
        'section'     => 'sec_home_infra',
        'type'        => 'text',
    ]);

    $wp_customize->add_setting('_alsalam_infra_sub', ['default' => 'Built on Quality. Driven by Care', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_infra_sub', ['label' => __('Subtitle', 'alsalam'), 'section' => 'sec_home_infra', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_infra_mask', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/Mask group.svg',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_infra_mask', [
        'label'      => __('Background Pattern Overlay', 'alsalam'),
        'section'    => 'sec_home_infra',
        'media_type' => 'image',
        'preview_bg' => 'dark',
    ]));

    $default_infra_items = wp_json_encode([
        ['icon' => '/wp-content/themes/alsalam-theme/assets/images/Shield.svg', 'title' => 'Sterile Production', 'desc' => 'Manufactured under strict GMP guidelines with high sterility standards to ensure product purity.'],
        ['icon' => '/wp-content/themes/alsalam-theme/assets/images/Search copy.svg', 'title' => 'Quality Control', 'desc' => 'Rigorous testing and analytical inspection to ensure full compliance with global pharmacopeia standards.'],
        ['icon' => '/wp-content/themes/alsalam-theme/assets/images/Star.svg', 'title' => 'Facility & Utilities', 'desc' => 'State-of-the-art cleanroom facilities powered by intelligent climate control (HVAC) systems.'],
        ['icon' => '/wp-content/themes/alsalam-theme/assets/images/Graph.svg', 'title' => 'Storage & Packaging', 'desc' => 'Advanced packaging and validation protocols including thermal processing for maximum safety.'],
    ]);

    $infra_item_fields = [
        'icon'  => ['type' => 'image', 'label' => __('Icon', 'alsalam'), 'preview_bg' => 'dark'],
        'title' => ['type' => 'text', 'label' => __('Title', 'alsalam')],
        'desc'  => ['type' => 'textarea', 'label' => __('Description', 'alsalam')],
    ];
    $wp_customize->add_setting('_alsalam_infra_items', ['default' => $default_infra_items, 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_infra_items', [
        'label' => __('Infrastructure Items (EN)', 'alsalam'), 'section' => 'sec_home_infra', 'limit' => 4, 'fields' => $infra_item_fields,
    ]));
    foreach ($non_default_langs as $lang_slug => $lang_label) {
        $setting_id = '_alsalam_infra_items_' . sanitize_key($lang_slug);
        $wp_customize->add_setting($setting_id, ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
        $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, $setting_id, [
            'label' => sprintf(__('Infrastructure Items (%s)', 'alsalam'), $lang_label), 'section' => 'sec_home_infra', 'limit' => 4, 'fields' => $infra_item_fields,
        ]));
    }

    // 3.4 Products Carousel
    $wp_customize->add_section('sec_home_products', ['title' => __('3.4 Products Carousel', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_products_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_products_enable', ['label' => __('Enable Products Section', 'alsalam'), 'section' => 'sec_home_products']));

    $wp_customize->add_setting('_alsalam_products_title', ['default' => '<span class="text-teal-600 block"><span class="text-teal-600">Sterile</span> <span class="text-slate-900">Solutions</span></span> <span class="text-slate-900 block mt-1">Reliable</span>', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_products_title', ['label' => __('Section Title', 'alsalam'), 'section' => 'sec_home_products', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_products_sub', ['default' => 'Commercial sterile infusion portfolio — alongside expanding oncology and biologic platforms.', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_products_sub', ['label' => __('Subtitle', 'alsalam'), 'section' => 'sec_home_products', 'type' => 'textarea']);

    $wp_customize->add_setting('_alsalam_products_btn_text', ['default' => 'All Products', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_products_btn_text', ['label' => __('CTA Button Text', 'alsalam'), 'section' => 'sec_home_products', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_products_btn_link', ['default' => '/products/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_products_btn_link', [
        'label' => __('CTA Button Link', 'alsalam'), 'section' => 'sec_home_products',
    ]));

    $wp_customize->add_setting('_alsalam_products_count', ['default' => 10, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Slider_Control($wp_customize, '_alsalam_products_count', [
        'label'   => __('Max Products to Show', 'alsalam'),
        'section' => 'sec_home_products',
        'choices' => ['min' => 3, 'max' => 20, 'step' => 1, 'unit' => ''],
    ]));

    // 3.5 Gallery
    $wp_customize->add_section('sec_home_gallery', ['title' => __('3.5 Company Gallery', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_gallery_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_gallery_enable', ['label' => __('Enable Gallery Section', 'alsalam'), 'section' => 'sec_home_gallery']));

    $wp_customize->add_setting('_alsalam_gallery_badge', ['default' => wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_gallery_badge', ['label' => __('Badge', 'alsalam'), 'section' => 'sec_home_gallery', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_gallery_title', ['default' => 'Company Gallery', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_gallery_title', ['label' => __('Title', 'alsalam'), 'section' => 'sec_home_gallery', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_gallery_btn_text', ['default' => 'View All', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_gallery_btn_text', ['label' => __('Button Text', 'alsalam'), 'section' => 'sec_home_gallery', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_gallery_btn_link', ['default' => '/gallery/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_gallery_btn_link', [
        'label' => __('Button Link', 'alsalam'), 'section' => 'sec_home_gallery',
    ]));

    // 3.6 Why Choose Us
    $wp_customize->add_section('sec_home_why', ['title' => __('3.6 Why Choose Us', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_why_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_why_enable', ['label' => __('Enable Why Choose Us', 'alsalam'), 'section' => 'sec_home_why']));

    $wp_customize->add_setting('_alsalam_why_img', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/Why Choose Us.jpg',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_why_img', [
        'label' => __('Main Photo', 'alsalam'), 'section' => 'sec_home_why', 'media_type' => 'image', 'preview_bg' => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_why_badge', ['default' => 'Multi-Platform Pharma Expertise', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_why_badge', ['label' => __('Floating Badge Text', 'alsalam'), 'section' => 'sec_home_why', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_why_box_title', ['default' => 'Why Choose Us', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_why_box_title', ['label' => __('Box Title', 'alsalam'), 'section' => 'sec_home_why', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_why_box_sub', ['default' => 'Global GMP manufacturing excellence', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_why_box_sub', ['label' => __('Box Subtitle', 'alsalam'), 'section' => 'sec_home_why', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_why_icon', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/question_mark_sign_blue_01 copy 1 1.svg',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_why_icon', [
        'label' => __('Floating 3D Icon', 'alsalam'), 'section' => 'sec_home_why', 'media_type' => 'image', 'preview_bg' => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_why_title', ['default' => 'Engineering Precision. <span class="text-teal-500">Trusted Quality.</span>', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_why_title', ['label' => __('Section Title', 'alsalam'), 'section' => 'sec_home_why', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_why_desc', ['default' => 'Combining experienced pharmaceutical specialists, controlled cleanroom and isolator architecture, dedicated QA/QC laboratories, and coordinated scientific and technical support.', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_why_desc', ['label' => __('Description', 'alsalam'), 'section' => 'sec_home_why', 'type' => 'textarea']);

    $why_fields = [
        'icon'  => ['type' => 'image', 'label' => __('Icon', 'alsalam'), 'preview_bg' => 'checker'],
        'title' => ['type' => 'text', 'label' => __('Title', 'alsalam')],
        'desc'  => ['type' => 'textarea', 'label' => __('Description', 'alsalam')],
    ];
    $wp_customize->add_setting('_alsalam_why_features', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_why_features', [
        'label' => __('Reasons / Features (EN)', 'alsalam'), 'section' => 'sec_home_why', 'fields' => $why_fields,
    ]));
    foreach ($non_default_langs as $lang_slug => $lang_label) {
        $setting_id = '_alsalam_why_features_' . sanitize_key($lang_slug);
        $wp_customize->add_setting($setting_id, ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
        $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, $setting_id, [
            'label' => sprintf(__('Reasons / Features (%s)', 'alsalam'), $lang_label), 'section' => 'sec_home_why', 'fields' => $why_fields,
        ]));
    }

    // 3.7 News & Events
    $wp_customize->add_section('sec_home_news', ['title' => __('3.7 News & Events', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_news_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_news_enable', ['label' => __('Enable News Section', 'alsalam'), 'section' => 'sec_home_news']));

    $wp_customize->add_setting('_alsalam_news_title', ['default' => 'News & Events', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_news_title', ['label' => __('Title', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_news_tab1_label', ['default' => 'Latest', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_news_tab1_label', ['label' => __('Tab 1 Label', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_news_tab2_label', ['default' => 'Educational', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_news_tab2_label', ['label' => __('Tab 2 Label', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'text']);

    $cats = get_categories(['hide_empty' => false, 'lang' => '']);
    $cat_choices = ['' => __('-- Auto (Language Default) --', 'alsalam')];
    foreach ($cats as $cat) {
        $cat_lang = function_exists('pll_get_term_language') ? pll_get_term_language($cat->term_id) : '';
        $cat_choices[$cat->slug] = $cat->name . ($cat_lang ? ' [' . strtoupper($cat_lang) . ']' : '');
    }

    $wp_customize->add_setting('_alsalam_news_tab1_cat', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_news_tab1_cat', ['label' => __('Tab 1 Category', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'select', 'choices' => $cat_choices]);

    $wp_customize->add_setting('_alsalam_news_tab2_cat', ['default' => 'educational', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_news_tab2_cat', ['label' => __('Tab 2 Category', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'select', 'choices' => $cat_choices]);

    $wp_customize->add_setting('_alsalam_news_btn_text', ['default' => 'Read More', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_news_btn_text', ['label' => __('Read More Button Text', 'alsalam'), 'section' => 'sec_home_news', 'type' => 'text']);

    // 3.8 Testimonials
    $wp_customize->add_section('sec_home_testimonials', ['title' => __('3.8 Testimonials', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_testi_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_testi_enable', ['label' => __('Enable Testimonials', 'alsalam'), 'section' => 'sec_home_testimonials']));

    $wp_customize->add_setting('_alsalam_testi_title', ['default' => 'What Our Partners Say', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_testi_title', ['label' => __('Title', 'alsalam'), 'section' => 'sec_home_testimonials', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_testi_icon', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/chats-text.svg',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_testi_icon', [
        'label' => __('Title Icon', 'alsalam'), 'section' => 'sec_home_testimonials', 'media_type' => 'image', 'preview_bg' => 'dark',
    ]));

    $wp_customize->add_setting('_alsalam_testi_image', [
        'default'           => '/wp-content/themes/alsalam-theme/assets/images/testominals.webp',
        'sanitize_callback' => 'alsalam_sanitize_relative_url',
    ]);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_testi_image', [
        'label' => __('Side Background Photo', 'alsalam'), 'section' => 'sec_home_testimonials', 'media_type' => 'image', 'preview_bg' => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_testi_btn_text', ['default' => 'All Comments', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_testi_btn_text', ['label' => __('Floating Button Text', 'alsalam'), 'section' => 'sec_home_testimonials', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_testi_btn_link', ['default' => '/about/', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Link_Control($wp_customize, '_alsalam_testi_btn_link', [
        'label' => __('Floating Button Link', 'alsalam'), 'section' => 'sec_home_testimonials',
    ]));

    $testi_fields = [
        'avatar'  => ['type' => 'image', 'label' => __('Avatar Photo', 'alsalam'), 'preview_bg' => 'checker'],
        'name'    => ['type' => 'text', 'label' => __('Name', 'alsalam')],
        'role'    => ['type' => 'text', 'label' => __('Role / Title', 'alsalam')],
        'rating'  => ['type' => 'number', 'label' => __('Rating (1–5)', 'alsalam'), 'min' => 1, 'max' => 5, 'step' => 0.1, 'default' => '5.0'],
        'date'    => ['type' => 'date', 'label' => __('Date', 'alsalam'), 'placeholder' => '2024/02/12'],
        'comment' => ['type' => 'textarea', 'label' => __('Comment', 'alsalam')],
    ];
    $wp_customize->add_setting('_alsalam_testi_reviews', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_testi_reviews', [
        'label' => __('Testimonials (EN)', 'alsalam'), 'section' => 'sec_home_testimonials', 'limit' => 5, 'fields' => $testi_fields,
    ]));
    foreach ($non_default_langs as $lang_slug => $lang_label) {
        $setting_id = '_alsalam_testi_reviews_' . sanitize_key($lang_slug);
        $wp_customize->add_setting($setting_id, ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
        $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, $setting_id, [
            'label' => sprintf(__('Testimonials (%s)', 'alsalam'), $lang_label), 'section' => 'sec_home_testimonials', 'limit' => 5, 'fields' => $testi_fields,
        ]));
    }

    // 3.9 Features Marquee
    $wp_customize->add_section('sec_home_marquee', ['title' => __('3.9 Features Marquee', 'alsalam'), 'panel' => 'panel_homepage']);
    $wp_customize->add_setting('_alsalam_marquee_enable', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_marquee_enable', ['label' => __('Enable Marquee Strip', 'alsalam'), 'section' => 'sec_home_marquee']));

    $marquee_fields = [
        'icon'  => ['type' => 'image', 'label' => __('Icon', 'alsalam'), 'preview_bg' => 'dark'],
        'title' => ['type' => 'text', 'label' => __('Label Text', 'alsalam')],
    ];
    $wp_customize->add_setting('_alsalam_marquee_items', ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
    $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, '_alsalam_marquee_items', [
        'label' => __('Marquee Items (EN)', 'alsalam'), 'section' => 'sec_home_marquee', 'fields' => $marquee_fields,
    ]));
    foreach ($non_default_langs as $lang_slug => $lang_label) {
        $setting_id = '_alsalam_marquee_items_' . sanitize_key($lang_slug);
        $wp_customize->add_setting($setting_id, ['default' => '[]', 'sanitize_callback' => 'alsalam_sanitize_repeater_json']);
        $wp_customize->add_control(new Alsalam_Repeater_Control($wp_customize, $setting_id, [
            'label' => sprintf(__('Marquee Items (%s)', 'alsalam'), $lang_label), 'section' => 'sec_home_marquee', 'fields' => $marquee_fields,
        ]));
    }

    // ==========================================
    // PANEL 4: FOOTER SETTINGS
    // ==========================================
    $wp_customize->add_section('sec_footer_brand', ['title' => __('Brand & Newsletter', 'alsalam'), 'panel' => 'panel_footer']);
    $wp_customize->add_setting('_alsalam_footer_title', ['default' => '<span class="text-teal-500">Excellence</span> <br/> in Pharmaceutical Manufacturing', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_footer_title', [
        'label'       => __('Footer Heading HTML', 'alsalam'),
        'description' => __('Supports <span class="text-teal-500">…</span> and <br/>.', 'alsalam'),
        'section'     => 'sec_footer_brand',
        'type'        => 'textarea',
    ]);

    $wp_customize->add_setting('_alsalam_footer_newsletter', ['default' => 'Enter your email address', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_footer_newsletter', ['label' => __('Newsletter Input Placeholder', 'alsalam'), 'section' => 'sec_footer_brand', 'type' => 'text']);

    $wp_customize->add_section('sec_footer_bottom', ['title' => __('Bottom Bar & Menus', 'alsalam'), 'panel' => 'panel_footer']);
    $wp_customize->add_setting('_alsalam_footer_copyright', ['default' => 'Copyright © [year] AL-SALAM. All rights reserved.', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_footer_copyright', [
        'label'       => __('Copyright Text', 'alsalam'),
        'description' => __('Use [year] to insert the current year automatically.', 'alsalam'),
        'section'     => 'sec_footer_bottom',
        'type'        => 'text',
    ]);

    $menus = wp_get_nav_menus();
    $menu_choices = ['' => __('— Select Menu —', 'alsalam')];
    foreach ($menus as $menu) {
        $menu_choices[$menu->term_id] = $menu->name;
    }

    $footer_menu_slots = [
        '_alsalam_footer_quick_menu'     => __('Quick Access Menu', 'alsalam'),
        '_alsalam_footer_services_menu'  => __('Services Menu', 'alsalam'),
        '_alsalam_footer_resources_menu' => __('Resources Menu', 'alsalam'),
        '_alsalam_footer_policy_menu'    => __('Policies Menu', 'alsalam'),
    ];
    foreach ($footer_menu_slots as $slot_key => $slot_label) {
        $wp_customize->add_setting($slot_key, ['default' => '', 'sanitize_callback' => 'absint']);
        $wp_customize->add_control($slot_key, ['label' => $slot_label, 'section' => 'sec_footer_bottom', 'type' => 'select', 'choices' => $menu_choices]);
        foreach ($non_default_langs as $lang_slug => $lang_label) {
            $lang_slot_key = $slot_key . '_' . sanitize_key($lang_slug);
            $wp_customize->add_setting($lang_slot_key, ['default' => '', 'sanitize_callback' => 'absint']);
            $wp_customize->add_control($lang_slot_key, [
                'label' => $slot_label . ' (' . $lang_label . ')', 'section' => 'sec_footer_bottom', 'type' => 'select', 'choices' => $menu_choices,
            ]);
        }
    }

    $wp_customize->add_setting('_alsalam_footer_scroll_top', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_footer_scroll_top', [
        'label' => __('Enable Scroll-to-Top Button', 'alsalam'), 'section' => 'sec_footer_bottom',
    ]));

    // ==========================================
    // PANEL 5: INNER PAGES & ARCHIVE
    // ==========================================
    $wp_customize->add_section('sec_inner_settings', ['title' => __('General Inner Page Settings', 'alsalam'), 'panel' => 'panel_inner']);

    $wp_customize->add_setting('_alsalam_inner_breadcrumb', ['default' => '1', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new Alsalam_Toggle_Control($wp_customize, '_alsalam_inner_breadcrumb', [
        'label' => __('Enable Breadcrumb Navigation', 'alsalam'), 'section' => 'sec_inner_settings',
    ]));

    $wp_customize->add_setting('_alsalam_inner_header_bg', ['default' => '', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_inner_header_bg', [
        'label'       => __('Inner Page Header Background', 'alsalam'),
        'description' => __('Optional image overlay behind subpage hero titles. Leave empty to use the default dark gradient.', 'alsalam'),
        'section'     => 'sec_inner_settings',
        'media_type'  => 'image',
        'preview_bg'  => 'dark',
    ]));

    $wp_customize->add_section('sec_inner_404', ['title' => __('404 Error Page', 'alsalam'), 'panel' => 'panel_inner']);
    $wp_customize->add_setting('_alsalam_404_img', ['default' => '', 'sanitize_callback' => 'alsalam_sanitize_relative_url']);
    $wp_customize->add_control(new Alsalam_Media_Control($wp_customize, '_alsalam_404_img', [
        'label'       => __('404 Illustration', 'alsalam'),
        'description' => __('Optional image above the error message. Leave empty to show large “404” typography.', 'alsalam'),
        'section'     => 'sec_inner_404',
        'media_type'  => 'image',
        'preview_bg'  => 'checker',
    ]));

    $wp_customize->add_setting('_alsalam_404_title', ['default' => 'Page Not Found', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('_alsalam_404_title', ['label' => __('404 Title', 'alsalam'), 'section' => 'sec_inner_404', 'type' => 'text']);

    $wp_customize->add_setting('_alsalam_404_btn', ['default' => 'Back to Home', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('_alsalam_404_btn', ['label' => __('Back to Home Button Text', 'alsalam'), 'section' => 'sec_inner_404', 'type' => 'text']);
}
add_action('customize_register', 'alsalam_customize_register');
