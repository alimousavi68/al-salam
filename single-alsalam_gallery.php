<?php
/**
 * Single Gallery Item View for alsalam_gallery CPT
 * Displays featured photo, multi-image album, and videos (MP4/WebM/YouTube/Vimeo)
 * as a synced carousel with thumbnail strip and fullscreen media lightbox.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) : the_post();
    $current_id   = get_the_ID();
    $g_cats       = get_the_terms($current_id, 'gallery_cat');
    $g_cat_name   = !empty($g_cats) && !is_wp_error($g_cats) ? $g_cats[0]->name : pll__('Facility');
    $location     = get_post_meta($current_id, '_alsalam_gallery_location', true);
    $photographer = get_post_meta($current_id, '_alsalam_gallery_photographer', true);
    $gallery_url  = alsalam_page_url('gallery');

    $media_data  = alsalam_get_gallery_media_items($current_id);
    $media_items = $media_data['items'];
    $media_count = count($media_items);
    $lang_code   = function_exists('pll_current_language') ? (string) pll_current_language() : 'en';
?>

<!-- Main Content Layout -->
<main id="main-content" class="flex-grow">

  <!-- SUBPAGE HERO / BANNER -->
  <section class="relative bg-[#041424] min-h-[400px] flex flex-col justify-end pb-16 overflow-hidden">
    <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/95 via-[#05293b]/80 to-[#0a3d3f]/55 backdrop-blur-[2px]"></div>
    <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

    <?php $sgl_deco_tr = alsalam_img('top-right-bg.png'); $sgl_deco_bl = alsalam_img('bottom-left.png'); ?>
    <img src="<?php echo esc_url($sgl_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($sgl_deco_tr); ?> decoding="async" alt="" class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">
    <img src="<?php echo esc_url($sgl_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($sgl_deco_bl); ?> decoding="async" alt="" class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-36">
      <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
        <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <a href="<?php echo esc_url($gallery_url); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Gallery')); ?></a>
        <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <span class="text-white/85" aria-current="page"><?php the_title(); ?></span>
      </nav>

      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight font-heading leading-tight mb-4">
        <?php the_title(); ?>
      </h1>

      <div class="flex flex-wrap items-center justify-center gap-2">
        <span class="inline-block rounded-full bg-primary/30 border border-white/20 px-3.5 py-1 text-[10px] font-bold tracking-wider text-primary-light uppercase">
          <?php echo esc_html(pll__($g_cat_name)); ?>
        </span>
        <?php if ($media_data['photo_count'] > 1): ?>
          <span class="inline-flex items-center gap-1 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[10px] font-bold text-white/90">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3 text-teal-300" aria-hidden="true"><path d="M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z"/></svg>
            <?php echo esc_html(alsalam_number($media_data['photo_count'])); ?>
          </span>
        <?php endif; ?>
        <?php if ($media_data['video_count'] > 0): ?>
          <span class="inline-flex items-center gap-1 rounded-full bg-teal-500/30 border border-teal-300/30 px-3 py-1 text-[10px] font-bold text-white">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            <?php echo esc_html(alsalam_number($media_data['video_count'])); ?>
          </span>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- SECTION: MEDIA CAROUSEL / THUMBNAILS & LIGHTBOX -->
  <section class="py-16 lg:py-24 bg-white relative overflow-hidden">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">

      <?php if ($media_count === 1):
          $only = $media_items[0];
      ?>
        <?php if ($only['type'] === 'image'): ?>
          <div class="relative rounded-[30px] sm:rounded-[35px] overflow-hidden shadow-2xl mb-10 border border-slate-100/50 group cursor-zoom-in"
               data-lightbox-trigger data-index="0" role="button" tabindex="0" aria-label="<?php echo esc_attr(pll__('Open full size image')); ?>">
            <img src="<?php echo esc_url($only['large']); ?>" alt="<?php echo esc_attr($only['alt']); ?>" class="w-full max-h-[620px] object-cover transition-transform duration-500 group-hover:scale-[1.02]" />
            <div class="absolute bottom-5 end-5 z-20 flex items-center gap-2 bg-[#041424]/75 backdrop-blur-md text-white text-xs font-semibold px-4 py-2.5 rounded-full border border-white/15 shadow-lg transition-all duration-300 group-hover:bg-primary">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
              </svg>
              <span><?php echo esc_html(pll__('Expand Image')); ?></span>
            </div>
          </div>
        <?php elseif ($only['type'] === 'video'): ?>
          <div class="relative rounded-[30px] sm:rounded-[35px] overflow-hidden shadow-2xl mb-10 border border-slate-100 bg-[#041424] aspect-[16/9]">
            <video controls playsinline preload="metadata" <?php if ($only['poster'] !== '') echo 'poster="' . esc_url($only['poster']) . '"'; ?> class="w-full h-full object-contain bg-[#041424]">
              <source src="<?php echo esc_url($only['full']); ?>" type="<?php echo esc_attr($only['mime']); ?>" />
            </video>
            <button type="button" data-lightbox-trigger data-index="0"
                    class="absolute top-4 end-4 z-20 flex items-center gap-1.5 bg-[#041424]/75 hover:bg-primary backdrop-blur-md text-white text-xs font-semibold px-3.5 py-2 rounded-full border border-white/20 shadow-lg transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
              <span><?php echo esc_html(pll__('Expand')); ?></span>
            </button>
          </div>
        <?php else: ?>
          <div class="relative rounded-[30px] sm:rounded-[35px] overflow-hidden shadow-2xl mb-10 border border-slate-100 bg-[#041424] aspect-[16/9] group" data-embed-card data-embed-src="<?php echo esc_url($only['embed_url']); ?>">
            <?php if ($only['poster'] !== ''): ?>
              <img src="<?php echo esc_url($only['poster']); ?>" alt="<?php echo esc_attr($only['alt']); ?>" class="w-full h-full object-cover opacity-85" />
            <?php endif; ?>
            <button type="button" data-embed-play aria-label="<?php echo esc_attr(pll__('Play Video')); ?>"
                    class="absolute inset-0 flex items-center justify-center bg-[#041424]/35 hover:bg-[#041424]/20 transition-colors cursor-pointer">
              <span class="w-20 h-20 rounded-full bg-teal-500/95 hover:bg-teal-400 text-white flex items-center justify-center shadow-2xl transition-transform group-hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-9 h-9 ms-1"><path d="M8 5v14l11-7z"/></svg>
              </span>
            </button>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <!-- Multi-Media Carousel (Photos + Videos + Embeds) + Synced Thumbnail Strip -->
        <div class="mb-10 space-y-4">
          <div class="relative rounded-[30px] sm:rounded-[35px] overflow-hidden shadow-2xl border border-slate-100 bg-[#041424]">
            <div class="swiper single-gallery-swiper w-full aspect-[16/10]">
              <div class="swiper-wrapper">
                <?php foreach ($media_items as $idx => $item): ?>
                  <div class="swiper-slide relative w-full h-full bg-[#041424]" data-slide-type="<?php echo esc_attr($item['type']); ?>">
                    <?php if ($item['type'] === 'image'): ?>
                      <div class="relative w-full h-full group cursor-zoom-in" data-lightbox-trigger data-index="<?php echo esc_attr($idx); ?>" role="button" tabindex="0" aria-label="<?php echo esc_attr(pll__('Open full size image')); ?>">
                        <img src="<?php echo esc_url($item['large']); ?>" alt="<?php echo esc_attr($item['alt']); ?>" class="w-full h-full object-cover" loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>" />
                        <div class="absolute bottom-5 end-5 z-20 flex items-center gap-2 bg-[#041424]/75 backdrop-blur-md text-white text-xs font-semibold px-4 py-2 rounded-full border border-white/15 shadow-lg transition-all duration-300 group-hover:bg-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                          </svg>
                          <span dir="ltr"><?php echo esc_html(alsalam_number(($idx + 1) . ' / ' . $media_count)); ?></span>
                        </div>
                      </div>
                    <?php elseif ($item['type'] === 'video'): ?>
                      <div class="relative w-full h-full flex items-center justify-center bg-[#041424]">
                        <video controls playsinline preload="metadata" <?php if ($item['poster'] !== '') echo 'poster="' . esc_url($item['poster']) . '"'; ?> class="swiper-no-swiping w-full h-full object-contain bg-[#041424]">
                          <source src="<?php echo esc_url($item['full']); ?>" type="<?php echo esc_attr($item['mime']); ?>" />
                        </video>
                        <span class="absolute top-4 start-4 z-20 pointer-events-none inline-flex items-center gap-1.5 rounded-full bg-teal-600/90 backdrop-blur-md border border-white/20 px-3 py-1 text-[11px] font-bold text-white shadow-md">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path d="M8 5v14l11-7z"/></svg>
                          <span><?php echo esc_html(pll__('Video')); ?></span>
                        </span>
                        <button type="button" data-lightbox-trigger data-index="<?php echo esc_attr($idx); ?>"
                                class="absolute top-4 end-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#041424]/75 hover:bg-primary backdrop-blur-md border border-white/20 px-3.5 py-1.5 text-xs font-semibold text-white shadow-lg transition-colors cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
                          <span><?php echo esc_html(pll__('Expand')); ?></span>
                        </button>
                      </div>
                    <?php else: ?>
                      <div class="relative w-full h-full bg-[#041424] group" data-embed-card data-embed-src="<?php echo esc_url($item['embed_url']); ?>">
                        <?php if ($item['poster'] !== ''): ?>
                          <img src="<?php echo esc_url($item['poster']); ?>" alt="<?php echo esc_attr($item['alt']); ?>" class="w-full h-full object-cover opacity-80" loading="lazy" />
                        <?php endif; ?>
                        <button type="button" data-embed-play aria-label="<?php echo esc_attr(pll__('Play Video')); ?>"
                                class="absolute inset-0 flex items-center justify-center bg-[#041424]/35 hover:bg-[#041424]/20 transition-colors cursor-pointer">
                          <span class="w-20 h-20 rounded-full bg-teal-500/95 hover:bg-teal-400 text-white flex items-center justify-center shadow-2xl transition-transform group-hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-9 h-9 ms-1"><path d="M8 5v14l11-7z"/></svg>
                          </span>
                        </button>
                        <span class="absolute top-4 start-4 z-20 pointer-events-none inline-flex items-center gap-1.5 rounded-full bg-teal-600/90 backdrop-blur-md border border-white/20 px-3 py-1 text-[11px] font-bold text-white shadow-md">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path d="M8 5v14l11-7z"/></svg>
                          <span><?php echo esc_html(pll__('Video')); ?></span>
                        </span>
                        <button type="button" data-lightbox-trigger data-index="<?php echo esc_attr($idx); ?>"
                                class="absolute top-4 end-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#041424]/75 hover:bg-primary backdrop-blur-md border border-white/20 px-3.5 py-1.5 text-xs font-semibold text-white shadow-lg transition-colors cursor-pointer">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
                          <span><?php echo esc_html(pll__('Expand')); ?></span>
                        </button>
                      </div>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>

              <button type="button" class="single-gallery-prev absolute start-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white/90 hover:bg-primary text-[#071D2C] hover:text-white flex items-center justify-center shadow-lg transition-all cursor-pointer" aria-label="<?php echo esc_attr(pll__('Previous slide')); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button type="button" class="single-gallery-next absolute end-4 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white/90 hover:bg-primary text-[#071D2C] hover:text-white flex items-center justify-center shadow-lg transition-all cursor-pointer" aria-label="<?php echo esc_attr(pll__('Next slide')); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Normal-flow pagination row (OUTSIDE slider so dots never overlap video controls or wrap in RTL) -->
          <div class="flex items-center justify-center">
            <div class="single-gallery-pagination swiper-pagination !static !w-auto flex items-center justify-center gap-2"></div>
          </div>

          <!-- Synced Thumbnail Strip (Clicking navigates carousel; active item highlighted) -->
          <div class="flex flex-wrap justify-center gap-3" id="single-gallery-thumbs">
            <?php foreach ($media_items as $idx => $item):
                $is_video = ($item['type'] !== 'image');
            ?>
              <button type="button" data-thumb-index="<?php echo esc_attr($idx); ?>"
                      aria-label="<?php echo esc_attr($item['alt']); ?>"
                      aria-pressed="<?php echo $idx === 0 ? 'true' : 'false'; ?>"
                      class="single-gallery-thumb group relative w-[calc((100%-1.5rem)/3)] sm:w-[calc((100%-3rem)/5)] md:w-[calc((100%-3.75rem)/6)] aspect-[16/10] sm:aspect-square rounded-2xl overflow-hidden border-2 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary <?php echo $idx === 0 ? 'border-primary ring-2 ring-primary/30' : 'border-slate-100 opacity-75 hover:opacity-100 hover:border-primary/50'; ?>">
                <img src="<?php echo esc_url($item['thumb']); ?>" alt="<?php echo esc_attr($item['alt']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" />
                <?php if ($is_video): ?>
                  <span class="absolute inset-0 bg-[#041424]/40 flex items-center justify-center pointer-events-none">
                    <span class="w-9 h-9 rounded-full bg-teal-500/95 text-white flex items-center justify-center shadow-lg">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 ms-0.5"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                  </span>
                <?php endif; ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($location || $photographer): ?>
      <div class="flex flex-wrap items-center gap-6 mb-8 text-sm text-slate-500 bg-slate-50 p-4 rounded-2xl border border-slate-100">
        <?php if ($location): ?>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
          <span class="font-medium text-slate-700"><?php echo esc_html(pll__('Location:')); ?></span> <?php echo esc_html(pll__($location)); ?>
        </div>
        <?php endif; ?>
        <?php if ($photographer): ?>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
          <span class="font-medium text-slate-700"><?php echo esc_html(pll__('Photographer:')); ?></span> <?php echo esc_html(pll__($photographer)); ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <!-- Description Content -->
      <div class="prose max-w-none space-y-6 text-[#3A3A3A] text-[16px] leading-relaxed mb-12">
        <?php the_content(); ?>
      </div>

      <div class="pt-4 border-t border-slate-100">
        <a href="<?php echo esc_url($gallery_url); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-dark transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
          <span><?php echo esc_html(pll__('Back to Gallery')); ?></span>
        </a>
      </div>

    </div>
  </section>

</main>

<!-- Fullscreen Gallery Lightbox Modal (Images + Videos + Embeds) -->
<div id="alsalam-lightbox" class="fixed inset-0 z-[150] hidden items-center justify-center bg-[#041424]/95 backdrop-blur-md p-4 sm:p-8" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr(pll__('Media Lightbox')); ?>">
  <button type="button" id="lb-close" class="absolute top-5 end-5 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-all cursor-pointer" aria-label="<?php echo esc_attr(pll__('Close')); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
    </svg>
  </button>

  <?php if ($media_count > 1): ?>
  <button type="button" id="lb-prev" class="absolute start-3 sm:start-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/10 hover:bg-primary text-white flex items-center justify-center transition-all cursor-pointer" aria-label="<?php echo esc_attr(pll__('Previous media')); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </button>
  <button type="button" id="lb-next" class="absolute end-3 sm:end-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/10 hover:bg-primary text-white flex items-center justify-center transition-all cursor-pointer" aria-label="<?php echo esc_attr(pll__('Next media')); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </button>
  <?php endif; ?>

  <div class="relative max-w-5xl w-full flex flex-col items-center">
    <img id="lb-img" src="" alt="" class="hidden max-w-full max-h-[80vh] w-auto h-auto rounded-2xl shadow-2xl object-contain select-none" />
    <video id="lb-video" controls playsinline class="hidden max-w-full max-h-[80vh] w-full rounded-2xl shadow-2xl bg-black"></video>
    <div id="lb-iframe-wrap" class="hidden w-full aspect-[16/9] max-h-[80vh] rounded-2xl overflow-hidden shadow-2xl bg-black">
      <iframe id="lb-iframe" src="about:blank" class="w-full h-full border-0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="<?php echo esc_attr(pll__('Video')); ?>"></iframe>
    </div>
    <div class="mt-4 flex items-center justify-between gap-4 text-white/85 text-sm px-2 max-w-3xl w-full">
      <p id="lb-caption" class="font-medium truncate"></p>
      <span id="lb-counter" dir="ltr" class="text-xs font-bold bg-white/10 px-3 py-1 rounded-full shrink-0"></span>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var items = <?php echo wp_json_encode($media_items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    var lang = <?php echo wp_json_encode($lang_code); ?>;
    if (!items || !items.length) return;

    function localizeDigits(str) {
        if (lang === 'fa') {
            var fa = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
            return String(str).replace(/\d/g, function(d) { return fa[d]; });
        }
        if (lang === 'ar') {
            var ar = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
            return String(str).replace(/\d/g, function(d) { return ar[d]; });
        }
        return String(str);
    }

    function pauseInlineMedia() {
        document.querySelectorAll('.single-gallery-swiper video, main video').forEach(function(v) {
            if (!v.paused) v.pause();
        });
        document.querySelectorAll('[data-embed-card] iframe[data-active-embed="1"]').forEach(function(ifr) {
            ifr.parentNode.removeChild(ifr);
        });
        document.querySelectorAll('[data-embed-play]').forEach(function(btn) {
            btn.classList.remove('hidden');
        });
    }

    // Click-to-load inline YouTube/Vimeo embeds
    document.querySelectorAll('[data-embed-play]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var card = btn.closest('[data-embed-card]');
            if (!card) return;
            var src = card.getAttribute('data-embed-src');
            if (!src) return;
            pauseInlineMedia();
            var iframe = document.createElement('iframe');
            iframe.src = src;
            iframe.className = 'swiper-no-swiping absolute inset-0 w-full h-full border-0 z-10';
            iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
            iframe.setAttribute('allowfullscreen', 'allowfullscreen');
            iframe.setAttribute('data-active-embed', '1');
            card.appendChild(iframe);
            btn.classList.add('hidden');
        });
    });

    var gallerySwiper = null;
    var thumbButtons = document.querySelectorAll('.single-gallery-thumb');

    function setActiveThumb(activeIdx) {
        thumbButtons.forEach(function(btn) {
            var idx = parseInt(btn.getAttribute('data-thumb-index') || '0', 10);
            if (idx === activeIdx) {
                btn.classList.add('border-primary', 'ring-2', 'ring-primary/30');
                btn.classList.remove('border-slate-100', 'opacity-75');
                btn.setAttribute('aria-pressed', 'true');
            } else {
                btn.classList.remove('border-primary', 'ring-2', 'ring-primary/30');
                btn.classList.add('border-slate-100', 'opacity-75');
                btn.setAttribute('aria-pressed', 'false');
            }
        });
    }

    if (items.length > 1 && typeof Swiper !== 'undefined' && document.querySelector('.single-gallery-swiper')) {
        gallerySwiper = new Swiper('.single-gallery-swiper', {
            slidesPerView: 1,
            spaceBetween: 0,
            rewind: true,
            noSwipingClass: 'swiper-no-swiping',
            navigation: {
                nextEl: '.single-gallery-next',
                prevEl: '.single-gallery-prev',
            },
            pagination: {
                el: '.single-gallery-pagination',
                clickable: true,
            },
            on: {
                slideChange: function() {
                    pauseInlineMedia();
                    setActiveThumb(this.activeIndex);
                }
            }
        });

        thumbButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var idx = parseInt(this.getAttribute('data-thumb-index') || '0', 10);
                if (gallerySwiper) gallerySwiper.slideTo(idx);
            });
        });
    }

    // Lightbox supporting images, HTML5 videos, and embeds
    var lightbox = document.getElementById('alsalam-lightbox');
    var lbImg = document.getElementById('lb-img');
    var lbVideo = document.getElementById('lb-video');
    var lbIframeWrap = document.getElementById('lb-iframe-wrap');
    var lbIframe = document.getElementById('lb-iframe');
    var lbCaption = document.getElementById('lb-caption');
    var lbCounter = document.getElementById('lb-counter');
    var currentIndex = 0;

    function resetLightboxMedia() {
        lbImg.classList.add('hidden');
        lbImg.src = '';
        lbVideo.pause();
        lbVideo.classList.add('hidden');
        lbVideo.removeAttribute('src');
        lbVideo.load();
        lbIframeWrap.classList.add('hidden');
        lbIframe.src = 'about:blank';
    }

    function showSlide(idx) {
        currentIndex = (idx + items.length) % items.length;
        var item = items[currentIndex];
        resetLightboxMedia();

        if (item.type === 'video') {
            lbVideo.src = item.full;
            if (item.poster) lbVideo.poster = item.poster;
            lbVideo.classList.remove('hidden');
            lbVideo.play().catch(function(){});
        } else if (item.type === 'embed') {
            lbIframe.src = item.embed_url;
            lbIframeWrap.classList.remove('hidden');
        } else {
            lbImg.src = item.full;
            lbImg.alt = item.alt || '';
            lbImg.classList.remove('hidden');
        }

        lbCaption.textContent = item.alt || '';
        lbCounter.textContent = localizeDigits((currentIndex + 1) + ' / ' + items.length);

        if (gallerySwiper && gallerySwiper.activeIndex !== currentIndex) {
            gallerySwiper.slideTo(currentIndex, 0);
        }
    }

    function openLightbox(idx) {
        pauseInlineMedia();
        showSlide(idx || 0);
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        resetLightboxMedia();
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-lightbox-trigger]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.stopPropagation();
            var idx = parseInt(this.getAttribute('data-index') || '0', 10);
            openLightbox(idx);
        });
        el.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                var idx = parseInt(this.getAttribute('data-index') || '0', 10);
                openLightbox(idx);
            }
        });
    });

    var closeBtn = document.getElementById('lb-close');
    var prevBtn = document.getElementById('lb-prev');
    var nextBtn = document.getElementById('lb-next');

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    if (prevBtn) prevBtn.addEventListener('click', function() { showSlide(currentIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function() { showSlide(currentIndex + 1); });

    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function(e) {
        if (lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (items.length > 1) {
            var isRtl = document.documentElement.dir === 'rtl';
            if (e.key === 'ArrowRight') showSlide(isRtl ? currentIndex - 1 : currentIndex + 1);
            if (e.key === 'ArrowLeft') showSlide(isRtl ? currentIndex + 1 : currentIndex - 1);
        }
    });
});
</script>

<?php
endwhile;
get_footer();
