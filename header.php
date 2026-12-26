<?php
/**
 * The header for our theme
 *
 * @package alsalam
 */
defined('ABSPATH') || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!has_site_icon()) : ?>
    <link rel="icon" href="<?php echo esc_url(alsalam_img('logo (2).png', false)); ?>" type="image/png">
    <?php endif; ?>
    <?php wp_head(); ?>
    <?php
    $c_primary      = sanitize_hex_color(get_theme_mod('_alsalam_color_primary', '#239BA8')) ?: '#239BA8';
    $c_primary_dark = sanitize_hex_color(get_theme_mod('_alsalam_color_primary_dark', '#12A19A')) ?: '#12A19A';
    $c_bg_dark      = sanitize_hex_color(get_theme_mod('_alsalam_color_bg_dark', '#041424')) ?: '#041424';
    $c_bg_light     = sanitize_hex_color(get_theme_mod('_alsalam_color_bg_light', '#F4F7FE')) ?: '#F4F7FE';
    ?>
    <style>
        :root {
            --color-primary: <?php echo esc_attr($c_primary); ?>;
            --color-primary-rgb: <?php echo esc_attr(alsalam_hex_to_rgb_channels($c_primary, '35 155 168')); ?>;
            --color-primary-dark: <?php echo esc_attr($c_primary_dark); ?>;
            --color-primary-dark-rgb: <?php echo esc_attr(alsalam_hex_to_rgb_channels($c_primary_dark, '18 161 154')); ?>;
            --color-bg-dark: <?php echo esc_attr($c_bg_dark); ?>;
            --color-bg-dark-rgb: <?php echo esc_attr(alsalam_hex_to_rgb_channels($c_bg_dark, '4 20 36')); ?>;
            --color-bg-light: <?php echo esc_attr($c_bg_light); ?>;
            --color-bg-light-rgb: <?php echo esc_attr(alsalam_hex_to_rgb_channels($c_bg_light, '244 247 254')); ?>;
            --font-heading-en: '<?php echo esc_attr(get_theme_mod('_alsalam_font_heading_en', 'Outfit')); ?>', sans-serif;
            --font-heading-ar: '<?php echo esc_attr(get_theme_mod('_alsalam_font_heading_ar', 'Cairo')); ?>', sans-serif;
            --font-body-en: '<?php echo esc_attr(get_theme_mod('_alsalam_font_body_en', 'Inter')); ?>', sans-serif;
            --font-body-ar: '<?php echo esc_attr(get_theme_mod('_alsalam_font_body_ar', 'Tajawal')); ?>', sans-serif;
            <?php $is_rtl = is_rtl() || (function_exists('pll_current_language') && in_array(pll_current_language(), ['ar', 'fa'], true)); ?>
            --font-sans: <?php echo $is_rtl ? 'var(--font-body-ar)' : 'var(--font-body-en)'; ?>;
            --font-heading: <?php echo $is_rtl ? 'var(--font-heading-ar)' : 'var(--font-heading-en)'; ?>;
        }
    </style>
</head>
<body <?php body_class('bg-background-page text-text-primary min-h-screen flex flex-col font-sans selection:bg-primary selection:text-white'); ?>>
<?php wp_body_open(); ?>
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:start-4 focus:z-[200] focus:bg-[#041424] focus:text-white focus:px-4 focus:py-2 focus:rounded-full focus:shadow-lg focus:text-sm focus:font-semibold"><?php echo esc_html(pll__('Skip to main content')); ?></a>

<header id="main-header" class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 xl:px-8 min-[1400px]:px-16 absolute top-6 sm:top-8 lg:top-[64px] start-0 end-0 z-20 h-[60px] sm:h-20 flex items-center">
  <div class="flex items-center justify-between gap-3 w-full h-full rounded-[20px] sm:rounded-[30px] bg-white/10 backdrop-blur-lg border border-white/20 px-4 sm:px-5 min-[1400px]:px-6 py-2 transition-all duration-200 hover:bg-white/15">
    
    <!-- Left/Start Side: Logo & Navigation Group -->
    <div class="flex items-center gap-3 xl:gap-4 min-[1400px]:gap-[26px] min-w-0">
      <!-- Logo -->
      <?php $header_logo_url = alsalam_fix_asset_url(get_theme_mod('_alsalam_header_logo', alsalam_img('logo (2).png', false)), false); ?>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 group focus:outline-none shrink-0" aria-label="<?php echo esc_attr(pll__(get_bloginfo('name'))); ?>">
        <img src="<?php echo esc_url($header_logo_url); ?>" 
             alt="<?php echo esc_attr(pll__(get_bloginfo('name'))); ?>" 
             <?php echo alsalam_img_dim_attrs($header_logo_url); ?>
             decoding="sync" fetchpriority="high"
             style="width: clamp(100px, 28vw, <?php echo esc_attr(get_theme_mod('_alsalam_header_logo_width', 150)); ?>px);"
             class="h-auto object-contain transition-all duration-200 group-hover:scale-105">
      </a>
      
      <!-- Vertical Separator Line (Desktop xl+) -->
      <div class="hidden xl:block w-px h-6 bg-white/20 shrink-0"></div>

      <!-- Navigation Links (Desktop xl+) -->
      <nav class="hidden xl:flex items-center shrink-0" aria-label="<?php echo esc_attr(pll__('Main Navigation')); ?>">
        <?php
        $menu_location = 'primary';
        if (function_exists('pll_current_language')) {
            $lang = pll_current_language();
            $lang_location = 'primary___' . $lang;
            $locations = get_nav_menu_locations();
            if (!empty($locations[$lang_location])) {
                $menu_location = $lang_location;
            }
        }
        wp_nav_menu(array(
            'theme_location' => $menu_location,
            'container'      => false,
            'menu_class'     => 'flex items-center xl:gap-x-3.5 min-[1400px]:gap-x-[22px]',
            'fallback_cb'    => false,
            'walker'         => new Alsalam_Nav_Walker(),
        ));
        ?>
      </nav>
    </div>

    <!-- Right Side: Desktop/Tablet controls + Mobile/Tablet Hamburger -->
    <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
      
      <!-- ─── Language Switcher: DESKTOP ONLY (md+) ─── -->
      <?php if (get_theme_mod('_alsalam_header_lang_switcher', '1') === '1' && function_exists('pll_the_languages')) : 
          $languages = pll_the_languages(array('raw' => 1));
          $current_lang_label = 'EN';
          foreach ($languages as $lang) {
              if ($lang['current_lang']) {
                  $current_lang_label = strtoupper($lang['slug']);
                  break;
              }
          }
      ?>
      <div class="relative hidden md:inline-block text-start group shrink-0" id="language-switcher-container">
        <button id="lang-switcher-btn" type="button"
          class="inline-flex items-center justify-center gap-2 px-3.5 min-[1400px]:px-4 py-2.5 rounded-full border border-white/20 hover:border-white/40 hover:bg-white/10 text-sm font-semibold text-white/95 hover:text-white whitespace-nowrap shrink-0 transition-all duration-200 focus:outline-none"
          aria-haspopup="true" aria-expanded="false">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0 opacity-80" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-.778.099-1.533.284-2.253" />
          </svg>
          <span id="current-lang-label"><?php echo esc_html($current_lang_label); ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3 shrink-0 opacity-60 transition-transform duration-200" id="lang-chevron">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </button>
        <div id="lang-dropdown-menu" class="lang-dropdown-menu absolute right-0 ltr:right-0 rtl:left-0 mt-2 w-32 rounded-2xl bg-[#041424]/90 backdrop-blur-xl border border-white/10 shadow-2xl py-1.5 z-30 origin-top-right hidden group-hover:block">
          <?php foreach ($languages as $lang) :
            $is_current = $lang['current_lang'];
            $btn_classes = $is_current
              ? 'w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-white hover:bg-white/10 transition-colors duration-150'
              : 'w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-white/75 hover:text-white hover:bg-white/10 transition-colors duration-150';
          ?>
          <a href="<?php echo esc_url($lang['url']); ?>" class="<?php echo esc_attr($btn_classes); ?>" data-lang-btn="<?php echo esc_attr($lang['slug']); ?>">
            <span><?php echo esc_html(strtoupper($lang['slug'])); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-primary-light shrink-0 <?php echo $is_current ? '' : 'hidden'; ?>" id="check-<?php echo esc_attr($lang['slug']); ?>">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Desktop CTA Button -->
      <a href="<?php echo esc_url(alsalam_get_cta_url()); ?>" 
         class="hidden md:inline-flex items-center gap-2 bg-primary hover:bg-primary-dark active:bg-primary text-white text-sm font-semibold px-5 xl:px-4 min-[1400px]:px-6 py-2.5 rounded-full shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary-light focus:ring-offset-2 focus:ring-offset-slate-900 whitespace-nowrap shrink-0 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 shrink-0">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span><?php echo esc_html(pll__(get_theme_mod('_alsalam_header_cta_text', 'Request Inquiry'))); ?></span>
      </a>

      <?php if (get_theme_mod('_alsalam_header_lang_switcher', '1') === '1' && function_exists('pll_the_languages')) : ?>
      <!-- ─── Mobile Language Button: MOBILE ONLY (< md) ─── -->
      <button id="mobile-lang-toggle" type="button"
        class="md:hidden flex items-center justify-center w-10 h-10 rounded-full border border-white/25 bg-white/10 text-white hover:bg-white/20 hover:border-white/40 focus:outline-none transition-all duration-200"
        aria-label="<?php echo esc_attr(pll__('Select language')); ?>" aria-expanded="false" aria-controls="mobile-lang-panel">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-.778.099-1.533.284-2.253" />
        </svg>
      </button>
      <?php endif; ?>

      <!-- ─── Hamburger: MOBILE & TABLET (< xl) ─── styled as rounded pill button -->
      <button id="mobile-menu-toggle" type="button"
        class="xl:hidden flex items-center justify-center w-10 h-10 rounded-full border border-white/25 bg-white/10 text-white hover:bg-white/20 hover:border-white/40 shrink-0 focus:outline-none transition-all duration-200"
        aria-label="<?php echo esc_attr(pll__('Toggle menu')); ?>" aria-expanded="false" aria-controls="mobile-menu">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" />
        </svg>
      </button>

    </div><!-- /Right Side -->

  </div><!-- /Header Inner -->

  <!-- ═══════════════════════════════════════════
       Fullscreen Mobile Navigation Drawer
  ═══════════════════════════════════════════ -->
  <div id="mobile-menu"
    class="hidden fixed inset-0 bg-[#041424] z-[100] flex-col justify-between transition-all duration-300 opacity-0 scale-95 pointer-events-none">
    
  <!-- ═══════════════════════════
       Inner flex wrapper — always flex-col, fills full screen
       (outer div only controls display:block vs display:none via JS hidden class)
  ═══════════════════════════ -->
  <div class="flex flex-col h-full p-7 sm:p-9">

    <!-- ── Top: Logo + Close ── -->
    <div class="flex items-center justify-between w-full shrink-0">
      <img src="<?php echo esc_url($header_logo_url); ?>"
           alt="<?php echo esc_attr(pll__(get_bloginfo('name'))); ?>"
           <?php echo alsalam_img_dim_attrs($header_logo_url); ?>
           loading="lazy" decoding="async"
           style="width:<?php echo esc_attr(get_theme_mod('_alsalam_header_logo_width', 150));?>px;"
           class="h-auto object-contain">
      <button id="mobile-menu-close" type="button"
        class="flex items-center justify-center w-10 h-10 rounded-full border border-white/20 bg-white/5 text-white hover:text-primary-light hover:border-primary-light focus:outline-none transition-all duration-200"
        aria-label="<?php echo esc_attr(pll__('Close menu')); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- ── Center: Nav Links — scrollable with accordion submenus ── -->
    <nav class="flex-1 flex flex-col justify-start py-6 overflow-y-auto no-scrollbar" aria-label="<?php echo esc_attr(pll__('Mobile Navigation')); ?>">
      <?php
      wp_nav_menu(array(
          'theme_location' => $menu_location,
          'container'      => false,
          'menu_class'     => 'flex flex-col items-stretch gap-1 w-full my-auto',
          'fallback_cb'    => false,
          'walker'         => new Alsalam_Mobile_Nav_Walker(),
      ));
      ?>
    </nav>

    <!-- ── Separator ── -->
    <div class="w-full h-px bg-white/10 mb-5 shrink-0"></div>

    <!-- ── Bottom: Language + CTA ── -->
    <div class="flex flex-col gap-3 w-full shrink-0">

      <?php if (get_theme_mod('_alsalam_header_lang_switcher', '1') === '1' && function_exists('pll_the_languages')) :
          $languages_mob = pll_the_languages(array('raw' => 1));
      ?>
      <div class="flex items-center justify-center gap-3">
        <span class="flex items-center gap-1.5 text-white/40 text-xs font-medium">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-.778.099-1.533.284-2.253" />
          </svg>
          <?php echo esc_html(pll__('Language')); ?>
        </span>
        <div class="flex flex-wrap items-center gap-2">
          <?php foreach ($languages_mob as $lang_item) :
            $is_active = $lang_item['current_lang'];
          ?>
          <a href="<?php echo esc_url($lang_item['url']); ?>"
             class="px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200 <?php echo $is_active ? 'bg-primary text-white shadow-md shadow-primary/30' : 'border border-white/20 text-white/65 hover:text-white hover:border-white/40 hover:bg-white/10'; ?>"
             data-lang-btn="<?php echo esc_attr($lang_item['slug']); ?>">
            <?php echo esc_html(strtoupper($lang_item['slug'])); ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <a href="<?php echo esc_url(alsalam_get_cta_url()); ?>"
         class="flex w-full items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white text-base font-semibold px-6 py-3.5 rounded-full shadow-lg shadow-primary/20 transition-all duration-200 min-h-[50px]">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 shrink-0">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span><?php echo esc_html(pll__(get_theme_mod('_alsalam_header_cta_text', 'Request Inquiry'))); ?></span>
      </a>

    </div><!-- /Bottom -->

  </div><!-- /Inner flex wrapper -->

</div><!-- /Mobile Menu -->

<?php if (get_theme_mod('_alsalam_header_lang_switcher', '1') === '1' && function_exists('pll_the_languages')) :
    $languages_panel = pll_the_languages(array('raw' => 1));
?>
<!-- ═══════════════════════════════════════════
     Mobile Language Panel — Full-Screen Glassmorphism
═══════════════════════════════════════════ -->
<div id="mobile-lang-panel"
  class="hidden fixed inset-0 z-[110] flex-col justify-center items-center transition-all duration-300 opacity-0 scale-95 pointer-events-none"
  style="background: rgba(4, 20, 36, 0.92); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);">

  <!-- Close Button -->
  <button id="mobile-lang-panel-close" type="button"
    class="absolute top-6 end-6 flex items-center justify-center w-10 h-10 rounded-full border border-white/20 bg-white/5 text-white hover:text-primary-light hover:border-primary-light focus:outline-none transition-all duration-200"
    aria-label="<?php echo esc_attr(pll__('Close language selector')); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
    </svg>
  </button>

  <!-- Panel Content -->
  <div class="flex flex-col items-center gap-8 px-8">

    <!-- Globe Icon + Title -->
    <div class="flex flex-col items-center gap-3">
      <div class="w-16 h-16 rounded-full border border-white/20 bg-white/8 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-primary-light" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-.778.099-1.533.284-2.253" />
        </svg>
      </div>
      <span class="text-white/50 text-sm font-medium tracking-widest uppercase"><?php echo esc_html(pll__('Select Language')); ?></span>
    </div>

    <!-- Language Options -->
    <div class="flex flex-col gap-3 w-full max-w-[260px]">
      <?php foreach ($languages_panel as $lang_panel) :
        $is_active = $lang_panel['current_lang'];
      ?>
      <a href="<?php echo esc_url($lang_panel['url']); ?>"
         class="lang-panel-btn flex items-center justify-between px-6 py-4 rounded-2xl font-semibold text-base transition-all duration-200 <?php echo $is_active ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'border border-white/15 text-white/70 hover:text-white hover:border-white/35 hover:bg-white/8'; ?>"
         data-lang-btn="<?php echo esc_attr($lang_panel['slug']); ?>">
        <span><?php echo esc_html($lang_panel['name']); ?></span>
        <span class="flex items-center gap-2 shrink-0">
          <span class="text-xs font-bold opacity-60"><?php echo esc_html(strtoupper($lang_panel['slug'])); ?></span>
          <?php if ($is_active) : ?>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 shrink-0 text-white" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          <?php endif; ?>
        </span>
      </a>
      <?php endforeach; ?>
    </div>

  </div>
</div><!-- /Mobile Language Panel -->
<?php endif; ?>

</header>
