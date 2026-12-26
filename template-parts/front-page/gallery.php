<?php
/**
 * Gallery Section Template Part
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

if (get_theme_mod('_alsalam_gallery_enable', '1') !== '1') return;

$gallery_badge    = get_theme_mod('_alsalam_gallery_badge', 'AL-SALAM');
$gallery_title    = get_theme_mod('_alsalam_gallery_title', 'Company Gallery');
$gallery_btn_text = get_theme_mod('_alsalam_gallery_btn_text', 'View All');
$gallery_btn_raw  = get_theme_mod('_alsalam_gallery_btn_link', '/gallery/');
$gallery_btn_url  = !empty($gallery_btn_raw) ? alsalam_localize_url($gallery_btn_raw) : alsalam_page_url('gallery');
if (strpos($gallery_btn_url, 'gallery-item') !== false) {
    $gallery_btn_url = alsalam_page_url('gallery');
}

$args = [
    'post_type'      => 'alsalam_gallery',
    'posts_per_page' => 10,
    'post_status'    => 'publish'
];
$gallery_query = new WP_Query($args);
?>

<section class="relative w-full px-4 mb-6 sm:mb-24 z-10" id="gallery-section">
  <div class="bg-[#0a1120] rounded-[1.5rem] sm:rounded-[2.5rem] relative overflow-hidden w-full max-w-[90rem] min-h-[460px] sm:min-h-[600px] lg:h-[720px] mx-auto py-8 sm:py-16 px-4 sm:px-12 lg:px-20 shadow-2xl">

    <svg class="absolute inset-0 w-full h-full opacity-5 pointer-events-none stroke-teal-500/30" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
      <defs>
        <pattern id="gallery-grid" width="40" height="40" patternUnits="userSpaceOnUse">
          <path d="M 40 0 L 0 0 0 40" fill="none" stroke-width="0.5" />
          <circle cx="40" cy="40" r="1" fill="currentColor" />
        </pattern>
      </defs>
      <rect width="100%" height="100%" fill="url(#gallery-grid)" />
    </svg>

    <div class="flex flex-col sm:flex-row justify-between items-center sm:items-end mb-8 sm:mb-16 gap-4 relative z-10 gsap-fade-up text-center sm:text-start">
      <div class="space-y-2 w-full text-center sm:text-start">
        <span class="text-teal-500 text-xl md:text-2xl font-bold tracking-wider block font-heading uppercase"><?php echo esc_html(pll__($gallery_badge)); ?></span>
        <h2 class="text-white text-3xl md:text-5xl font-extrabold tracking-tight font-heading"><?php echo wp_kses_post(pll__($gallery_title)); ?></h2>
      </div>
      <a href="<?php echo esc_url($gallery_btn_url); ?>" class="hidden sm:flex bg-teal-500 hover:bg-teal-600 active:scale-95 text-white font-semibold px-7 py-3 rounded-full items-center gap-2.5 transition-all duration-300 shadow-lg shadow-teal-500/20 group shrink-0">
        <span><?php echo esc_html(pll__($gallery_btn_text)); ?></span>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transform transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 rtl:-scale-x-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </a>
    </div>

    <div class="relative w-full pb-8 gsap-fade-up">
      <?php if ($gallery_query->have_posts()): ?>
      <button type="button" class="gallery-nav-btn gallery-prev hidden sm:flex" id="gallery-prev" aria-label="<?php echo esc_attr(pll__('Previous slide')); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transform rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
      </button>

      <button type="button" class="gallery-nav-btn gallery-next hidden sm:flex" id="gallery-next" aria-label="<?php echo esc_attr(pll__('Next slide')); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transform rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Mobile: horizontal scroll, sm+: accordion -->
      <div id="gallery-accordion" class="flex w-full h-[260px] sm:h-[340px] lg:h-[420px] gap-[10px] sm:gap-[20px] overflow-x-auto sm:overflow-hidden scroll-smooth snap-x snap-mandatory sm:snap-none"
           style="scrollbar-width: none; -ms-overflow-style: none;">

        <?php 
            while ($gallery_query->have_posts()): $gallery_query->the_post();
                $media_type = get_post_meta(get_the_ID(), '_alsalam_gallery_media_type', true) ?: 'image';
                $isPlay = ($media_type === 'video');
                $g_cats = get_the_terms(get_the_ID(), 'gallery_cat');
                $g_cat_name = !empty($g_cats) && !is_wp_error($g_cats) ? $g_cats[0]->name : 'Facility';
                $g_cat_name = pll__($g_cat_name);
                $image_url = alsalam_get_post_image_url(get_the_ID(), 'large', 'gallery/p1.webp');
        ?>
        <a href="<?php the_permalink(); ?>" class="gallery-item block group">
          <img src="<?php echo esc_url($image_url); ?>" <?php echo alsalam_img_dim_attrs($image_url); ?> alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async" />
          <div class="gallery-play-wrapper" aria-hidden="true">
            <div class="gallery-play-btn group-hover:scale-110 group-hover:bg-teal-500/50 transition-all duration-300">
              <?php if ($isPlay): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="26" height="26">
                  <path d="M8 5v14l11-7z"/>
                </svg>
              <?php else: ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="26" height="26">
                  <path d="M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z"/>
                </svg>
              <?php endif; ?>
            </div>
          </div>
          <div class="gallery-slide-overlay">
            <div class="gallery-slide-info">
              <span class="text-teal-400 text-xs font-semibold uppercase tracking-wider"><?php echo esc_html($g_cat_name); ?></span>
              <h3 class="text-white text-lg sm:text-xl font-bold mt-1 group-hover:text-teal-300 transition-colors duration-300"><?php the_title(); ?></h3>
            </div>
          </div>
        </a>
        <?php 
            endwhile;
            wp_reset_postdata();
        ?>

      </div>
      <?php else : ?>
      <div class="rounded-[24px] border border-white/15 bg-white/5 backdrop-blur-sm p-8 sm:p-12 text-center">
        <p class="text-white text-base sm:text-lg font-heading font-semibold mb-2"><?php echo esc_html(pll__('No gallery items have been published yet.')); ?></p>
        <p class="text-white/70 text-sm"><?php echo esc_html(pll__('Visual documentation of our cleanrooms and sterile facilities will appear here once published.')); ?></p>
      </div>
      <?php endif; ?>

      <!-- Mobile-only button displayed directly below slider -->
      <div class="flex justify-center mt-6 sm:hidden relative z-10">
        <a href="<?php echo esc_url($gallery_btn_url); ?>" class="bg-teal-500 hover:bg-teal-600 active:scale-95 text-white font-semibold px-7 py-3 rounded-full flex items-center gap-2.5 transition-all duration-300 shadow-lg shadow-teal-500/20 group">
          <span><?php echo esc_html(pll__($gallery_btn_text)); ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transform transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 rtl:-scale-x-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </a>
      </div>
    </div>

  </div>
</section>
