<?php
/**
 * Template Name: Company Gallery
 * Dedicated Gallery Page - AL-SALAM
 * Premium modern aesthetics, interactive category filtering for facility photos.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

$meta = function($key, $default = '') {
    $val = get_post_meta(get_the_ID(), $key, true);
    return $val === '' ? $default : $val;
};

$show_hero = $meta('_alsalam_show_hero') !== '0';
$hero_title = $meta('_alsalam_hero_title') ?: 'Company <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">Gallery</span>';
$hero_subtitle = $meta('_alsalam_hero_subtitle', 'Take a look inside our sterile cleanroom operations, high-tech BFS processing systems, and microbiological laboratories.');

// Fetch active non-empty gallery categories
$gallery_cats = get_terms([
    'taxonomy'   => 'gallery_cat',
    'hide_empty' => true,
]);
?>

<!-- Main Content Layout -->
<main id="main-content" class="flex-grow">
  
  <?php if ($show_hero): ?>
  <!-- SUBPAGE HERO / BANNER -->
  <section class="relative bg-[#041424] min-h-[400px] flex flex-col justify-end pb-16 overflow-hidden">
    <!-- Layer 1 -->
    <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/95 via-[#05293b]/80 to-[#0a3d3f]/55 backdrop-blur-[2px]"></div>
    <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

    <!-- Layer 2 -->
    <?php $gl_deco_tr = alsalam_img('top-right-bg.png'); $gl_deco_bl = alsalam_img('bottom-left.png'); ?>
    <img src="<?php echo esc_url($gl_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($gl_deco_tr); ?> decoding="async" alt="" class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" role="presentation">
    <img src="<?php echo esc_url($gl_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($gl_deco_bl); ?> decoding="async" alt="" class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" role="presentation">

    <!-- Hero Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-36">
      <!-- Breadcrumbs -->
      <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
        <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <span class="text-white/85" aria-current="page"><?php echo esc_html(pll__('Gallery')); ?></span>
      </nav>
      
      <!-- Title -->
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight font-heading leading-tight mb-4">
        <?php echo wp_kses_post(pll__($hero_title)); ?>
      </h1>
      
      <!-- Subtitle -->
      <p class="max-w-2xl mx-auto text-base sm:text-lg text-white/70 font-normal leading-relaxed">
        <?php echo esc_html(pll__($hero_subtitle)); ?>
      </p>
    </div>
  </section>
  <?php endif; ?>

  <!-- SECTION: GALLERY FILTER & GRID -->
  <section class="py-20 lg:py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      
      <!-- Filtering Pills Bar -->
      <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
        <a href="<?php echo esc_url(get_permalink()); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold tracking-wide border transition-all duration-300 bg-slate-900 text-white border-slate-900 shadow-lg">
          <?php echo esc_html(pll__('All Photos')); ?>
        </a>
        <?php if (!empty($gallery_cats) && !is_wp_error($gallery_cats)): ?>
          <?php foreach ($gallery_cats as $cat): ?>
            <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold tracking-wide border border-slate-200 text-slate-600 hover:border-slate-900 hover:text-slate-900 transition-all duration-300 bg-white">
              <?php echo esc_html(pll__($cat->name)); ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php
      $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
      $args = [
          'post_type'      => 'alsalam_gallery',
          'posts_per_page' => 9,
          'paged'          => $paged
      ];
      $gallery_query = new WP_Query($args);

      if ($gallery_query->have_posts()):
      ?>
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php while ($gallery_query->have_posts()): $gallery_query->the_post(); ?>
            <!-- Card Linking to single view -->
            <a 
              href="<?php the_permalink(); ?>"
              class="group relative bg-slate-50 rounded-[30px] overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col h-[380px]"
            >
              <!-- Image Container -->
              <div class="relative w-full flex-grow overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent z-10 opacity-70 group-hover:opacity-85 transition-opacity duration-300"></div>
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover transition-transform duration-750 ease-out group-hover:scale-105']); ?>
                <?php else: ?>
                  <?php $g_fallback = alsalam_get_post_image_url(get_the_ID(), 'large', 'gallery/p1.webp'); ?>
                  <img src="<?php echo esc_url($g_fallback); ?>" <?php echo alsalam_img_dim_attrs($g_fallback); ?> alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-750 ease-out group-hover:scale-105" />
                <?php endif; ?>
                
                <?php
                $g_media = alsalam_get_gallery_media_items(get_the_ID());
                if ($g_media['photo_count'] > 1 || $g_media['video_count'] > 0):
                ?>
                  <div class="absolute top-4 end-4 z-20 flex items-center gap-1.5">
                    <?php if ($g_media['photo_count'] > 1): ?>
                      <span class="inline-flex items-center gap-1 rounded-full bg-[#041424]/75 backdrop-blur-md border border-white/15 px-2.5 py-1 text-[11px] font-bold text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-teal-300" aria-hidden="true"><path d="M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z"/></svg>
                        <span><?php echo esc_html(alsalam_number($g_media['photo_count'])); ?></span>
                      </span>
                    <?php endif; ?>
                    <?php if ($g_media['video_count'] > 0): ?>
                      <span class="inline-flex items-center gap-1 rounded-full bg-teal-600/90 backdrop-blur-md border border-white/20 px-2.5 py-1 text-[11px] font-bold text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                        <span><?php echo esc_html(alsalam_number($g_media['video_count'])); ?></span>
                      </span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>

                <!-- Arrow Indicator overlay -->
                <div class="absolute inset-0 flex items-center justify-center z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                  <div class="w-14 h-14 rounded-full bg-primary/95 flex items-center justify-center text-white shadow-xl scale-90 group-hover:scale-100 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 rtl:-scale-x-100">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Information Panel -->
              <div class="absolute bottom-0 start-0 end-0 p-6 z-20">
                <?php
                $g_cats = get_the_terms(get_the_ID(), 'gallery_cat');
                $g_cat_name = !empty($g_cats) && !is_wp_error($g_cats) ? $g_cats[0]->name : 'Facility';
                ?>
                <span class="inline-block rounded-full bg-primary/20 border border-white/10 px-3 py-1 text-[10px] font-bold tracking-wider text-primary-light uppercase mb-2">
                  <?php echo esc_html(pll__($g_cat_name)); ?>
                </span>
                <h2 class="text-white text-lg font-bold font-heading leading-tight group-hover:text-primary-light transition-colors duration-200">
                  <?php the_title(); ?>
                </h2>
              </div>
            </a>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <!-- Pagination -->
        <?php if ($gallery_query->max_num_pages > 1): ?>
        <div class="flex items-center justify-center gap-2 mt-16">
          <?php
          echo paginate_links([
              'total'     => $gallery_query->max_num_pages,
              'current'   => $paged,
              'mid_size'  => 2,
              'prev_text' => '‹',
              'next_text' => '›',
          ]);
          ?>
        </div>
        <?php endif; ?>
      <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white rounded-[30px] border border-slate-100 shadow-sm p-10 sm:p-14 text-center max-w-2xl mx-auto">
          <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-8 h-8" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-xl sm:text-2xl font-bold font-heading text-[#071D2C] mb-3">
            <?php echo esc_html(pll__('No gallery items have been published yet.')); ?>
          </h2>
          <p class="text-sm text-slate-500 leading-relaxed mb-7">
            <?php echo esc_html(pll__('Visual documentation of our cleanrooms and sterile facilities will appear here once published.')); ?>
          </p>
          <a href="<?php echo esc_url(alsalam_page_url('about')); ?>" class="inline-flex items-center gap-2 bg-[#071D2C] hover:bg-primary text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors">
            <span><?php echo esc_html(pll__('About Us')); ?></span>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>
