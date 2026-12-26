<?php 
/**
 * Template Name: About Page
 * 
 * Dedicated About Us Page - AL-SALAM
 * Crafted with premium modern aesthetics, glassmorphism overlays, and hover micro-animations.
 */

get_header();

$about_defaults = alsalam_get_about_defaults();
$meta = function($key, $translate = true) use ($about_defaults) {
    $val = get_post_meta(get_the_ID(), $key, true);
    if ($val === '' && isset($about_defaults[$key])) {
        $val = $about_defaults[$key];
        return $translate ? pll__($val) : $val;
    }
    return $val;
};

$show_hero = $meta('_alsalam_show_hero', false) !== '0';
?>

  <!-- Main Content Layout -->
  <main id="main-content" class="flex-grow overflow-x-clip">
    
    <?php if ($show_hero) : ?>
    <!-- SUBPAGE HERO / BANNER -->
    <section class="relative bg-[#041424] min-h-[400px] flex flex-col justify-end pb-16 overflow-hidden">
      
      <!-- Layer 1: Teal/Slate gradient overlay with glassmorphism matching homepage hero -->
      <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/95 via-[#05293b]/80 to-[#0a3d3f]/55 backdrop-blur-[2px]"></div>
      <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

      <!-- Layer 2: Decoration PNG Images matching homepage hero -->
      <?php $ab_deco_tr = alsalam_img('top-right-bg.png'); $ab_deco_bl = alsalam_img('bottom-left.png'); ?>
      <img 
        src="<?php echo esc_url($ab_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($ab_deco_tr); ?> decoding="async"
        alt="" 
        class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
        role="presentation"
      >
      <img 
        src="<?php echo esc_url($ab_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($ab_deco_bl); ?> decoding="async"
        alt="" 
        class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
        role="presentation"
      >

      <!-- Hero Banner Content -->
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-40">
        <!-- Breadcrumbs -->
        <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
          <a href="<?php echo home_url('/'); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
          <span class="text-white/30 font-light" aria-hidden="true">/</span>
          <span class="text-white/85" aria-current="page"><?php echo get_the_title(); ?></span>
        </nav>
        
        <!-- Title -->
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight font-heading leading-tight mb-4">
          <?php echo wp_kses_post($meta('_alsalam_hero_title')); ?>
        </h1>
        
        <!-- Subtitle -->
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-white/70 font-normal leading-relaxed">
          <?php echo wp_kses_post($meta('_alsalam_hero_subtitle')); ?>
        </p>
      </div>
    </section>
    <?php endif; ?>

    <!-- SECTION 1: CORPORATE PROFILE -->
    <section class="py-20 lg:py-24 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
          
          <!-- Visual Overlay Images -->
          <div class="lg:col-span-5 relative w-full max-w-lg mx-auto lg:max-w-none flex justify-center">
            <div class="relative group w-full max-w-[310px] h-[330px] sm:max-w-[420px] sm:h-[430px]">
              
              <!-- Subtle Blur Blob background -->
              <div class="absolute -inset-4 rounded-[3rem] bg-gradient-to-tr from-primary/10 to-transparent blur-2xl opacity-75 transition duration-500 group-hover:scale-105"></div>
              
              <!-- Overlapping Small Icon Frame sticking out top-start -->
              <?php
              $ab_icon_url = alsalam_img('image-icon.png');
              $ab_bg_url   = alsalam_img('about-bg.jpg');
              ?>
              <img 
                src="<?php echo esc_url($ab_icon_url); ?>" 
                <?php echo alsalam_img_dim_attrs($ab_icon_url); ?>
                loading="lazy" decoding="async"
                alt="" aria-hidden="true"
                class="absolute -top-6 -start-3 sm:-top-11 sm:-start-11 w-[110px] h-[125px] sm:w-[160px] sm:h-[180px] z-20 pointer-events-none transform transition-transform duration-500 group-hover:scale-105"
              />
              
              <!-- Main Rounded Frame -->
              <div class="relative w-full h-full overflow-hidden rounded-[36px] sm:rounded-[45px] shadow-2xl border border-slate-100 bg-slate-100 z-10">
                <!-- Overlay gradient -->
                <div class="absolute inset-0 bg-gradient-to-br from-primary/40 via-primary/5 to-transparent pointer-events-none z-10 mix-blend-normal"></div>
                <img 
                  src="<?php echo esc_url($ab_bg_url); ?>" 
                  <?php echo alsalam_img_dim_attrs($ab_bg_url); ?>
                  alt="<?php echo esc_attr(pll__('AL-SALAM Corporate Building')); ?>" 
                  loading="lazy" decoding="async"
                  class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                />
              </div>

              <!-- Overlapping Pill Indicator -->
              <div class="absolute bottom-4 -end-2 sm:bottom-6 sm:-end-7 bg-[#071D2C] text-white px-4 py-3 sm:px-6 sm:py-4 rounded-3xl shadow-2xl z-20 border border-white/10 flex items-center gap-3 transition-transform duration-300 group-hover:translate-x-1">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white shrink-0">
                  <?php echo alsalam_render_facility_icon('verified-check', 'w-5 h-5'); ?>
                </div>
                <div>
                  <p class="text-[11px] font-bold text-white/50 uppercase tracking-wider"><?php echo esc_html(pll__('Standards')); ?></p>
                  <p class="text-sm font-bold font-heading text-primary-light"><?php echo esc_html(pll__('EU-GMP Certified')); ?></p>
                </div>
              </div>

            </div>
          </div>

          <!-- Description Text -->
          <div class="lg:col-span-7 flex flex-col text-start">
            <div class="self-start mb-4">
              <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-sm font-semibold tracking-wide text-slate-800 font-sans">
                <?php echo wp_kses_post($meta('_alsalam_about_corp_profile_badge')); ?>
              </span>
            </div>
            
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#071D2C] tracking-tight mb-6 leading-tight font-heading">
              <?php echo wp_kses_post($meta('_alsalam_about_corp_profile_title')); ?>
            </h2>
            
            <p class="text-[#3A3A3A] text-[16px] sm:text-[17px] leading-relaxed mb-6 font-normal">
              <?php echo wp_kses_post($meta('_alsalam_about_corp_profile_desc1')); ?>
            </p>
            
            <p class="text-[#3A3A3A] text-[16px] sm:text-[17px] leading-relaxed mb-8 font-normal">
              <?php echo wp_kses_post($meta('_alsalam_about_corp_profile_desc2')); ?>
            </p>

            <!-- Grid Highlight Points -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                  <?php echo alsalam_render_facility_icon('globe', 'w-6 h-6'); ?>
                </div>
                <div>
                  <h3 class="font-bold font-heading text-[#071D2C] text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_standards_title')); ?></h3>
                  <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_standards_desc')); ?></p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                  <?php echo alsalam_render_facility_icon('refresh', 'w-6 h-6'); ?>
                </div>
                <div>
                  <h3 class="font-bold font-heading text-[#071D2C] text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_aseptic_title')); ?></h3>
                  <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_aseptic_desc')); ?></p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: VISION, MISSION, & VALUES -->
    <section class="py-20 lg:py-24 bg-[#EAF3F5] relative overflow-hidden">
      <!-- Background Decorative Blur -->
      <div class="absolute top-1/2 start-1/2 -translate-x-1/2 -translate-y-1/2 w-[280px] h-[280px] sm:w-[500px] sm:h-[500px] bg-primary/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <header class="flex flex-col items-center text-center mb-16">
          <h2 class="text-slate-900 text-3xl sm:text-4xl font-extrabold tracking-tight font-heading">
            <?php echo wp_kses_post($meta('_alsalam_about_purpose_title')); ?>
          </h2>
          <div class="w-16 h-1 bg-primary mt-4 rounded-full"></div>
        </header>

        <!-- Cards Grid (2+1 balanced on tablet, 3 cols on desktop) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
          
          <!-- Vision Card -->
          <div class="bg-white rounded-[30px] p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group border border-slate-100 flex flex-col justify-between">
            <div>
              <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-8 transition-transform duration-300 group-hover:scale-110">
                <?php echo alsalam_render_facility_icon('eye', 'w-7 h-7'); ?>
              </div>
              <h3 class="text-xl font-bold font-heading text-text-primary mb-4"><?php echo wp_kses_post($meta('_alsalam_about_vision_title')); ?></h3>
              <p class="text-text-secondary text-sm leading-relaxed mb-6">
                <?php echo wp_kses_post($meta('_alsalam_about_vision_desc')); ?>
              </p>
            </div>
            <div class="text-xs font-bold text-primary tracking-wider uppercase"><?php echo wp_kses_post($meta('_alsalam_about_vision_badge')); ?></div>
          </div>

          <!-- Mission Card (Featured Dark Styling for High Contrast) -->
          <div class="bg-background-dark rounded-[30px] p-8 shadow-2xl hover:shadow-black/30 transition-all duration-300 transform hover:-translate-y-2 group border border-white/5 flex flex-col justify-between relative overflow-hidden md:order-first md:col-span-2 lg:order-none lg:col-span-1">
            <div class="absolute top-0 end-0 w-32 h-32 bg-primary/20 blur-[50px] pointer-events-none rounded-full"></div>
            <div class="relative z-10">
              <div class="w-14 h-14 rounded-2xl bg-white/10 text-primary-light flex items-center justify-center mb-8 transition-transform duration-300 group-hover:scale-110">
                <?php echo alsalam_render_facility_icon('rocket', 'w-7 h-7'); ?>
              </div>
              <h3 class="text-xl font-bold font-heading text-white mb-4"><?php echo wp_kses_post($meta('_alsalam_about_mission_title')); ?></h3>
              <p class="text-white/80 text-sm leading-relaxed mb-6">
                <?php echo wp_kses_post($meta('_alsalam_about_mission_desc')); ?>
              </p>
            </div>
            <div class="text-xs font-bold text-primary-light tracking-wider uppercase relative z-10"><?php echo wp_kses_post($meta('_alsalam_about_mission_badge')); ?></div>
          </div>

          <!-- Values Card -->
          <div class="bg-white rounded-[30px] p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group border border-slate-100 flex flex-col justify-between">
            <div>
              <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-8 transition-transform duration-300 group-hover:scale-110">
                <?php echo alsalam_render_facility_icon('verified-check', 'w-7 h-7'); ?>
              </div>
              <h3 class="text-xl font-bold font-heading text-text-primary mb-4"><?php echo wp_kses_post($meta('_alsalam_about_values_title')); ?></h3>
              <ul class="text-text-secondary text-sm space-y-3">
                <li class="flex items-center gap-2">
                  <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                  <span><?php echo wp_kses_post($meta('_alsalam_about_values_val1')); ?></span>
                </li>
                <li class="flex items-center gap-2">
                  <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                  <span><?php echo wp_kses_post($meta('_alsalam_about_values_val2')); ?></span>
                </li>
                <li class="flex items-center gap-2">
                  <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>
                  <span><?php echo wp_kses_post($meta('_alsalam_about_values_val3')); ?></span>
                </li>
              </ul>
            </div>
            <div class="text-xs font-bold text-primary tracking-wider uppercase mt-6"><?php echo wp_kses_post($meta('_alsalam_about_values_badge')); ?></div>
          </div>

        </div>
      </div>
    </section>

    <!-- SECTION 3: KEY INFRASTRUCTURE METRICS -->
    <section class="py-20 lg:py-24 overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <header class="flex flex-col items-center text-center mb-16">
          <div class="self-center mb-3">
            <span class="inline-block rounded-full bg-primary/10 px-4 py-1 text-xs font-bold tracking-wider text-primary uppercase font-sans">
              <?php echo wp_kses_post($meta('_alsalam_about_cap_badge')); ?>
            </span>
          </div>
          <h2 class="text-slate-900 text-3xl sm:text-4xl font-extrabold tracking-tight font-heading">
            <?php echo wp_kses_post($meta('_alsalam_about_cap_title')); ?>
          </h2>
          <p class="text-text-secondary text-sm max-w-xl mt-4">
            <?php echo wp_kses_post($meta('_alsalam_about_cap_desc')); ?>
          </p>
        </header>

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          
          <!-- Metric 1 -->
          <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 text-center group">
            <div class="text-4xl lg:text-5xl font-black text-primary font-heading mb-2 group-hover:scale-105 transition-transform duration-300"><?php echo wp_kses_post($meta('_alsalam_about_metric1_val')); ?></div>
            <h3 class="font-bold text-text-primary text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_metric1_title')); ?></h3>
            <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_metric1_desc')); ?></p>
          </div>

          <!-- Metric 2 -->
          <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 text-center group">
            <div class="text-4xl lg:text-5xl font-black text-[#014581] font-heading mb-2 group-hover:scale-105 transition-transform duration-300"><?php echo wp_kses_post($meta('_alsalam_about_metric2_val')); ?></div>
            <h3 class="font-bold text-text-primary text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_metric2_title')); ?></h3>
            <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_metric2_desc')); ?></p>
          </div>

          <!-- Metric 3 -->
          <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 text-center group">
            <div class="text-4xl lg:text-5xl font-black text-teal-600 font-heading mb-2 group-hover:scale-105 transition-transform duration-300"><?php echo wp_kses_post($meta('_alsalam_about_metric3_val')); ?></div>
            <h3 class="font-bold text-text-primary text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_metric3_title')); ?></h3>
            <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_metric3_desc')); ?></p>
          </div>

          <!-- Metric 4 -->
          <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 text-center group">
            <div class="text-4xl lg:text-5xl font-black text-[#007A3D] font-heading mb-2 group-hover:scale-105 transition-transform duration-300"><?php echo wp_kses_post($meta('_alsalam_about_metric4_val')); ?></div>
            <h3 class="font-bold text-text-primary text-base mb-1"><?php echo wp_kses_post($meta('_alsalam_about_metric4_title')); ?></h3>
            <p class="text-xs text-text-secondary"><?php echo wp_kses_post($meta('_alsalam_about_metric4_desc')); ?></p>
          </div>

        </div>

        <!-- Call to Action Banner inside page -->
        <div class="mt-20 bg-gradient-to-r from-[#014581] to-primary rounded-[30px] p-8 sm:p-12 text-white relative overflow-hidden shadow-xl flex flex-col md:flex-row justify-between items-center gap-8 group">
          <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(35,155,168,0.35),transparent_50%)] pointer-events-none"></div>
          <div class="relative z-10 max-w-xl text-center md:text-start">
            <h2 class="text-2xl sm:text-3xl font-bold font-heading mb-3 text-white"><?php echo wp_kses_post($meta('_alsalam_about_cta_title')); ?></h2>
            <p class="text-white/80 text-sm leading-relaxed">
              <?php echo wp_kses_post($meta('_alsalam_about_cta_desc')); ?>
            </p>
          </div>
          <a href="<?php echo esc_url(alsalam_page_url('inquiry')); ?>" class="relative z-10 bg-white hover:bg-slate-100 text-[#071D2C] font-semibold text-sm px-8 py-4 rounded-full shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 shrink-0">
            <?php echo wp_kses_post($meta('_alsalam_submit_inquiry_btn')); ?>
          </a>
        </div>

      </div>
    </section>

  </main>

<?php get_footer(); ?>
