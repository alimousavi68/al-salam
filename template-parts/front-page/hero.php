<?php
/**
 * Hero Section Template Part
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

$current_lang    = function_exists('pll_current_language') ? pll_current_language() : (is_rtl() ? 'ar' : 'en');
$suffix          = alsalam_get_lang_suffix();
$heroSlides_json = ($suffix ? get_theme_mod('_alsalam_hero_slides' . $suffix) : '') ?: get_theme_mod('_alsalam_hero_slides');
$heroSlides      = json_decode($heroSlides_json, true);
if (!is_array($heroSlides) || empty($heroSlides)) {
    // Fallback if empty
    if ($current_lang === 'fa') {
        $heroSlides = array(
            array(
                'badge1' => 'السلام',
                'badge2' => 'صنایع دارویی',
                'title'  => 'تولید داروهای استریل',
                'sub'    => 'تولید مبتنی بر استانداردهای GMP اروپا',
                'desc'   => 'عرضه محلول‌های تزریقی و سرم‌های استریل مطابق با چارچوب‌های نظارتی بین‌المللی.'
            )
        );
    } else {
        $heroSlides = array(
            array(
                'badge1' => 'AL-SALAM',
                'badge2' => ($current_lang === 'ar' ? 'الشركة' : 'COMPANY'),
                'title'  => ($current_lang === 'ar' ? 'صناعة دوائية معقمة' : 'Sterile Pharmaceutical'),
                'sub'    => ($current_lang === 'ar' ? 'تصنيع وفق معايير التصنيع الجيد GMP الأوروبية' : 'Manufacturing Built on European GMP Standards'),
                'desc'   => ($current_lang === 'ar' ? 'تقديم محاليل وريدية علاجية عالية النقاء تتوافق مع الأطر التنظيمية العالمية.' : 'Setting the gold standard in Iraq for parenteral solutions.')
            )
        );
    }
}
?>
<!-- Hero Section -->
<section id="home" class="relative bg-background-page pt-3 pb-3 sm:pt-4 sm:pb-6 lg:pt-4 lg:pb-8">
  <div class="max-w-[1440px] mx-auto px-2 sm:px-4 lg:px-8">
    
    <!-- Hero Wrapper: Large rounded card -->
    <div id="hero-wrapper" class="hero-container relative overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] lg:rounded-[3rem] min-h-[620px] sm:min-h-[700px] lg:min-h-[800px] flex flex-col justify-between shadow-2xl" style="min-height: 97dvh;">

      <!-- Background Layers -->
      <?php if (get_theme_mod('_alsalam_hero_bg_type', 'video') === 'video') :
          $hero_poster_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_hero_bg_image', ''), 'hero-poster.webp');
      ?>
      <video autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url($hero_poster_url); ?>" class="absolute inset-0 w-full h-full object-cover z-0 select-none pointer-events-none">
        <source src="<?php echo esc_url(alsalam_fix_asset_url(get_theme_mod('_alsalam_hero_bg_video', ALSALAM_URI . '/assets/video/HomePageVideo.mp4'), false)); ?>" type="video/mp4">
      </video>
      <?php else : ?>
      <?php $hero_bg_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_hero_bg_image', ''), 'about-bg.jpg'); ?>
      <img src="<?php echo esc_url($hero_bg_url); ?>" <?php echo alsalam_img_dim_attrs($hero_bg_url); ?> decoding="sync" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover z-0 select-none pointer-events-none" alt="" />
      <?php endif; ?>

      <!-- Teal/Slate overlay with glassmorphism -->
      <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/90 via-[#05293b]/70 to-[#0a3d3f]/45 backdrop-blur-[2px]"></div>
      <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

      <!-- Fixed Absolute Decoration Images on Overlay -->
      <?php if ($deco_tr = get_theme_mod('_alsalam_hero_deco_tr', alsalam_img('top-right-bg.png'))) :
          $deco_tr_url = alsalam_resolve_theme_asset($deco_tr, 'top-right-bg.png');
      ?>
      <img src="<?php echo esc_url($deco_tr_url); ?>" <?php echo alsalam_img_dim_attrs($deco_tr_url); ?> decoding="async" alt="" class="hero-deco-top absolute top-0 end-0 w-auto h-auto max-w-[60%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">
      <?php endif; ?>
      
      <?php if ($deco_bl = get_theme_mod('_alsalam_hero_deco_bl', alsalam_img('bottom-left.png'))) :
          $deco_bl_url = alsalam_resolve_theme_asset($deco_bl, 'bottom-left.png');
      ?>
      <img src="<?php echo esc_url($deco_bl_url); ?>" <?php echo alsalam_img_dim_attrs($deco_bl_url); ?> decoding="async" alt="" class="hero-deco-bottom absolute bottom-0 start-0 w-auto h-auto max-w-[60%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">
      <?php endif; ?>

      <!-- Content -->
      <div class="relative z-10 flex flex-col flex-grow justify-between">
        
        <!-- HERO BODY -->
        <div class="flex-grow flex items-center px-5 sm:px-12 md:px-20 lg:ps-32 lg:pe-24 pt-24 sm:pt-32 lg:pt-36 pb-6 sm:pb-14 lg:pb-20 w-full">
          <div class="w-full flex flex-col justify-center">

            <div class="relative w-full max-w-3xl min-h-[220px] sm:min-h-[280px] md:min-h-[350px] flex flex-col justify-center text-start">

              <div id="hero-slider" class="relative w-full">
                <?php foreach ($heroSlides as $index => $slide): ?>
                  <article class="hero-slide duration-700 ease-out transition-all transform <?php echo $index === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 hidden'; ?>" data-slide-index="<?php echo esc_attr($index); ?>">
                    <header class="inline-flex items-center gap-2 border border-white/20 rounded-full p-1 pe-4 bg-white/5 backdrop-blur-sm self-start mb-6 font-sans text-sm font-medium leading-[18px]">
                      <span class="bg-[#041424] text-primary-light px-3 py-0.5 rounded-full text-xs font-bold"><?php echo esc_html(pll__($slide['badge1'] ?? 'AL-SALAM')); ?></span>
                      <span class="text-white/90"><?php echo esc_html(pll__($slide['badge2'] ?? '')); ?></span>
                    </header>
                    
                    <h2 class="hero-title tracking-tight mb-4">
                      <?php echo esc_html(pll__($slide['title'] ?? '')); ?>
                    </h2>
                    <h3 class="hero-subtitle mb-5 leading-normal">
                      <?php echo esc_html(pll__($slide['sub'] ?? '')); ?>
                    </h3>
                    <p class="hero-desc mb-8 max-w-xl">
                      <?php echo esc_html(pll__($slide['desc'] ?? '')); ?>
                    </p>
                  </article>
                <?php endforeach; ?>
              </div>

              <!-- CTA Buttons Group -->
              <?php
              $hero_btn1_url = alsalam_localize_url(get_theme_mod('_alsalam_hero_btn1_link', '/about/'));
              $hero_btn2_url = alsalam_localize_url(get_theme_mod('_alsalam_hero_btn2_link', '/services/'));
              ?>
              <div class="flex flex-wrap items-center gap-4 mt-2">
                <a href="<?php echo esc_url($hero_btn1_url); ?>" style="color: #041424;" class="inline-flex items-center justify-center bg-white hover:bg-slate-100 active:bg-slate-200 min-h-[44px] px-6 py-2.5 rounded-full shadow-md font-sans font-medium text-base leading-5 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-white">
                  <?php echo esc_html(pll__(get_theme_mod('_alsalam_hero_btn1_text', 'About Us'))); ?>
                </a>
                
                <a href="<?php echo esc_url($hero_btn2_url); ?>" class="inline-flex items-center gap-2.5 group focus:outline-none focus:ring-2 focus:ring-primary-light rounded-full">
                  <span class="inline-flex items-center justify-center border border-white/30 text-white min-h-[44px] px-5 py-2.5 rounded-full font-sans font-medium text-base leading-5 group-hover:bg-white/10 group-hover:border-white transition-all duration-200">
                    <?php echo esc_html(pll__(get_theme_mod('_alsalam_hero_btn2_text', 'Our Services'))); ?>
                  </span>
                  <span class="flex items-center justify-center w-10 h-10 rounded-full border border-white/30 text-white bg-transparent group-hover:border-primary-light group-hover:bg-primary/10 group-hover:text-primary-light transition-all duration-200 transform group-hover:scale-105 group-hover:-translate-y-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                    </svg>
                  </span>
                </a>
              </div>

            </div>

          </div>
        </div>

      </div>

      <!-- Controls -->
      <?php $hero_slide_count = count($heroSlides); if ($hero_slide_count > 1) : ?>
      <div class="hidden lg:flex absolute start-2 sm:start-3 top-1/2 -translate-y-1/2 flex flex-col items-center gap-4 z-20">
        <button id="slide-prev" 
                type="button" 
                class="flex items-center justify-center w-12 h-12 rounded-full border border-white/20 bg-black/10 backdrop-blur-sm text-white hover:border-primary-light hover:text-primary-light hover:bg-primary/10 active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-light transition-all duration-200"
                aria-label="<?php echo esc_attr(pll__('Previous Slide')); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
          </svg>
        </button>

        <div class="flex flex-col gap-2 py-1">
          <?php for ($dot_i = 0; $dot_i < $hero_slide_count; $dot_i++) : ?>
          <span class="slide-indicator-dot w-2 h-2 rounded-full transition-all duration-200 <?php echo $dot_i === 0 ? 'bg-white' : 'bg-white/40'; ?> cursor-pointer" data-dot-index="<?php echo esc_attr($dot_i); ?>"></span>
          <?php endfor; ?>
        </div>

        <button id="slide-next" 
                type="button" 
                class="flex items-center justify-center w-12 h-12 rounded-full border border-white/20 bg-black/10 backdrop-blur-sm text-white hover:border-primary-light hover:text-primary-light hover:bg-primary/10 active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-light transition-all duration-200"
                aria-label="<?php echo esc_attr(pll__('Next Slide')); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
          </svg>
        </button>
      </div>
      <?php endif; ?>

      <!-- Play Video Button -->
      <?php if (get_theme_mod('_alsalam_hero_video_modal_enable', '1') === '1') : ?>
      <div class="absolute bottom-8 end-8 sm:bottom-12 sm:end-12 z-30">
        <button id="play-video-btn" 
                type="button" 
                class="group relative flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-white/10 backdrop-blur-md border border-white/20 shadow-lg shadow-black/10 hover:bg-white/20 hover:border-white/30 hover:scale-105 active:scale-95 focus:outline-none transition-all duration-300"
                aria-label="<?php echo esc_attr(pll__('Play company video')); ?>">
          <span class="absolute inset-0 rounded-full bg-primary/20 animate-ping opacity-75 group-hover:bg-primary-light/30 transition-all duration-300" aria-hidden="true"></span>
          <img src="<?php echo esc_url(alsalam_img('play (2).svg')); ?>" width="24" height="24" decoding="async" alt="" aria-hidden="true" class="w-5 h-5 sm:w-6 sm:h-6 select-none pointer-events-none transition-transform duration-300 group-hover:scale-110">
        </button>
      </div>
      <?php endif; ?>

    </div>

  </div>
</section>

<!-- Video Modal -->
<?php if (get_theme_mod('_alsalam_hero_video_modal_enable', '1') === '1') : 
    $video_url = alsalam_get_hero_video_url();
?>
<div id="video-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-md transition-opacity duration-200 p-4">
  <div class="relative w-full max-w-4xl bg-neutral-dark rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
    <button id="close-modal" 
            class="absolute top-4 end-4 flex items-center justify-center w-10 h-10 rounded-full bg-black/60 text-white hover:text-primary-light hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-primary-light transition-all duration-200 z-10"
            aria-label="<?php echo esc_attr(pll__('Close Video Modal')); ?>">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
    <div class="aspect-video w-full bg-[#041424] flex flex-col items-center justify-center text-center">
      <?php 
      $embed_url = $video_url;
      $is_iframe = false;
      if ($video_url !== '') {
          if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $video_url, $match)) {
              $embed_url = 'https://www.youtube.com/embed/' . $match[1] . '?autoplay=1';
              $is_iframe = true;
          } elseif (strpos($video_url, 'vimeo.com') !== false) {
              if (preg_match('/vimeo\.com\/([0-9]+)/', $video_url, $match)) {
                  $embed_url = 'https://player.vimeo.com/video/' . $match[1] . '?autoplay=1';
                  $is_iframe = true;
              }
          } elseif (strpos($video_url, 'youtube.com/embed') !== false) {
              $is_iframe = true;
          }
      }
      ?>
      
      <?php if ($video_url === '') : ?>
      <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center text-white/85">
        <p class="text-base sm:text-lg font-heading font-semibold text-white mb-2"><?php echo esc_html(pll__('Company Presentation Video')); ?></p>
        <p class="text-sm text-white/70 max-w-md"><?php echo esc_html(pll__('Corporate presentation video will be available soon.')); ?></p>
      </div>
      <?php elseif ($is_iframe) : ?>
      <iframe src="about:blank" data-embed-src="<?php echo esc_url($embed_url); ?>" title="<?php echo esc_attr(pll__('Company Presentation Video')); ?>" class="w-full h-full" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
      <?php else : ?>
      <!-- Video Element for direct MP4 (lazy loaded on open) -->
      <video data-video-src="<?php echo esc_url($video_url); ?>" preload="none" controls class="w-full h-full object-cover"></video>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>
