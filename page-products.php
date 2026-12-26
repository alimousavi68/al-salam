<?php
/**
 * Template Name: Products Portfolio
 * Dedicated Products Portfolio Page - AL-SALAM
 * Displays our sterile pharmaceutical portfolio in a structured grid with category filters and pagination.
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
$hero_title = $meta('_alsalam_hero_title') ?: 'Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">Products</span>';
$hero_subtitle = $meta('_alsalam_hero_subtitle', 'Explore our comprehensive portfolio of European GMP certified sterile infusion solutions, parenteral electrolytes, and specialized APIs.');

// Fetch active non-empty product categories for current language
$product_cats = get_terms([
    'taxonomy'   => 'product_cat',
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
    <?php $pr_deco_tr = alsalam_img('top-right-bg.png'); $pr_deco_bl = alsalam_img('bottom-left.png'); ?>
    <img src="<?php echo esc_url($pr_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($pr_deco_tr); ?> decoding="async" alt="" class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" role="presentation">
    <img src="<?php echo esc_url($pr_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($pr_deco_bl); ?> decoding="async" alt="" class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" role="presentation">

    <!-- Hero Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-36">
      <!-- Breadcrumbs -->
      <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
        <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <span class="text-white/85" aria-current="page"><?php echo esc_html(pll__('Our Products')); ?></span>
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

  <!-- SECTION: PRODUCTS PORTFOLIO -->
  <section class="py-20 lg:py-24 bg-[#F4F7FE]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Category Filter Pills Bar -->
      <div class="flex flex-wrap justify-center items-center gap-3 mb-16">
        <a href="<?php echo esc_url(get_permalink()); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 bg-primary text-white shadow-md shadow-primary/20">
          <?php echo esc_html(pll__('All Products')); ?>
        </a>
        <?php if (!empty($product_cats) && !is_wp_error($product_cats)): ?>
          <?php foreach ($product_cats as $cat): ?>
            <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 bg-white text-slate-700 hover:bg-slate-50 border border-slate-200">
              <?php echo esc_html(pll__($cat->name)); ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php
      $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
      $args = [
          'post_type'      => 'alsalam_product',
          'posts_per_page' => 12,
          'paged'          => $paged
      ];
      $products_query = new WP_Query($args);

      if ($products_query->have_posts()):
      ?>
        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="products-grid">
          <?php while ($products_query->have_posts()): $products_query->the_post(); ?>
            <?php
            $tag1 = get_post_meta(get_the_ID(), '_alsalam_product_tag1', true) ?: 'BFS Bottle';
            $tag2 = get_post_meta(get_the_ID(), '_alsalam_product_tag2', true) ?: '500ml';
            $tag3 = get_post_meta(get_the_ID(), '_alsalam_product_tag3', true) ?: 'GMP Certified';
            ?>
            <!-- Product Card -->
            <div class="bg-white p-6 border border-slate-100 rounded-[2rem] flex flex-col justify-between items-center text-center shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
              <div class="w-full flex flex-col items-center">
                <!-- Frame for Product Image -->
                <div class="w-40 h-[137px] rounded-t-[100px] rounded-b-[20px] bg-slate-100/50 flex items-center justify-center mb-6 overflow-hidden relative">
                  <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('medium', ['class' => 'absolute inset-0 w-full h-full object-cover transform hover:scale-105 transition-transform duration-500']); ?>
                  <?php else: ?>
                    <?php $p_fallback = alsalam_get_post_image_url(get_the_ID(), 'medium', 'product.png'); ?>
                    <img src="<?php echo esc_url($p_fallback); ?>" <?php echo alsalam_img_dim_attrs($p_fallback); ?> class="absolute inset-0 w-full h-full object-cover transform hover:scale-105 transition-transform duration-500" alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async" />
                  <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <h2 class="text-xl font-bold text-slate-850 mb-2 font-heading tracking-tight leading-tight">
                  <a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors"><?php the_title(); ?></a>
                </h2>
                <?php
                $p_summary = trim((string) get_the_excerpt());
                if ($p_summary === '') {
                    $p_summary = wp_strip_all_tags(get_the_content());
                }
                ?>
                <p class="text-slate-500 text-xs px-2 leading-relaxed mb-6">
                  <?php echo esc_html(wp_trim_words($p_summary, 14, '...')); ?>
                </p>
                
                <!-- Features / Tags Layout -->
                <div class="w-full flex flex-col gap-2.5 mb-6">
                  <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-full border border-slate-100/80 justify-center">
                    <span class="text-xs font-semibold text-slate-600"><?php echo esc_html(pll__($tag1)); ?></span>
                  </div>
                  
                  <div class="grid grid-cols-2 gap-2.5">
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-slate-50 rounded-full border border-slate-100/80 justify-center">
                      <span class="text-xs font-semibold text-slate-600"><?php echo esc_html(pll__($tag2)); ?></span>
                    </div>
                    <div class="flex items-center gap-2 px-2.5 py-2 bg-slate-50 rounded-full border border-slate-100/80 justify-center">
                      <span class="text-xs font-semibold text-slate-600"><?php echo esc_html(pll__($tag3)); ?></span>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Action Button -->
              <a href="<?php the_permalink(); ?>" class="w-full h-[40px] bg-[#31858A] hover:bg-[#286f73] text-white ps-5 pe-0 rounded-full flex items-center justify-between transition-all duration-300 font-semibold group shadow-md shadow-teal-700/10">
                <span class="text-sm"><?php echo esc_html(pll__('View Details')); ?></span>
                <div class="w-[40px] h-[40px] rounded-full bg-white/10 flex items-center justify-center group-hover:translate-x-1 transition-transform duration-300">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-white rtl:-scale-x-100">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </div>
              </a>
            </div>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <!-- Pagination -->
        <?php if ($products_query->max_num_pages > 1): ?>
        <div class="flex items-center justify-center gap-2 mt-16">
          <?php
          echo paginate_links([
              'total'     => $products_query->max_num_pages,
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
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
          </div>
          <h2 class="text-xl sm:text-2xl font-bold font-heading text-[#071D2C] mb-3">
            <?php echo esc_html(pll__('No products have been published yet.')); ?>
          </h2>
          <p class="text-sm text-slate-500 leading-relaxed mb-7">
            <?php echo esc_html(pll__('Our sterile pharmaceutical product catalog is being updated. Contact our team for current product availability.')); ?>
          </p>
          <a href="<?php echo esc_url(alsalam_page_url('inquiry')); ?>" class="inline-flex items-center gap-2 bg-[#071D2C] hover:bg-primary text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors">
            <span><?php echo esc_html(pll__('Submit Inquiry')); ?></span>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>
