<?php
/**
 * Product Category Archive Template (`product_cat` taxonomy)
 *
 * Prevents category pill links on `page-products.php` from falling back
 * to the blog `archive.php` template.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

$current_term = get_queried_object();
$term_id      = ($current_term instanceof WP_Term) ? $current_term->term_id : 0;
$term_name    = ($current_term instanceof WP_Term) ? $current_term->name : pll__('Products');
$term_desc    = ($current_term instanceof WP_Term && !empty($current_term->description))
    ? $current_term->description
    : pll__('Explore our pharmaceutical formulations and therapeutic solutions manufactured under international quality standards.');

$products_url = alsalam_page_url('products');
$product_cats = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => true,
]);
?>

<main id="main-content" class="flex-grow">

  <?php
  get_template_part('template-parts/global/subpage-hero', null, [
      'breadcrumbs' => [
          ['label' => pll__('Home'), 'url' => home_url('/')],
          ['label' => pll__('Our Products'), 'url' => $products_url],
          ['label' => $term_name, 'url' => null],
      ],
      'title'    => esc_html($term_name),
      'subtitle' => esc_html($term_desc),
  ]);
  ?>

  <section class="py-20 lg:py-24 bg-[#F4F7FE]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Category Filter Pills Bar -->
      <div class="flex flex-wrap justify-center items-center gap-3 mb-16">
        <a href="<?php echo esc_url($products_url); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 bg-white text-slate-700 hover:bg-slate-50 border border-slate-200">
          <?php echo esc_html(pll__('All Products')); ?>
        </a>
        <?php if (!empty($product_cats) && !is_wp_error($product_cats)) :
            foreach ($product_cats as $cat) :
                $is_active = ($cat->term_id === $term_id);
        ?>
          <a href="<?php echo esc_url(get_term_link($cat)); ?>"
             class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 <?php echo $is_active ? 'bg-primary text-white shadow-md shadow-primary/20' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200'; ?>">
            <?php echo esc_html(pll__($cat->name)); ?>
          </a>
        <?php
            endforeach;
        endif;
        ?>
      </div>

      <?php if (have_posts()) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="products-grid">
          <?php while (have_posts()) : the_post();
              $tag1 = get_post_meta(get_the_ID(), '_alsalam_product_tag1', true) ?: 'BFS Bottle';
              $tag2 = get_post_meta(get_the_ID(), '_alsalam_product_tag2', true) ?: '500ml';
              $tag3 = get_post_meta(get_the_ID(), '_alsalam_product_tag3', true) ?: 'GMP Certified';
          ?>
            <div class="bg-white p-6 border border-slate-100 rounded-[2rem] flex flex-col justify-between items-center text-center shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
              <div class="w-full flex flex-col items-center">
                <div class="w-40 h-[137px] rounded-t-[100px] rounded-b-[20px] bg-slate-100/50 flex items-center justify-center mb-6 overflow-hidden relative">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium', ['class' => 'absolute inset-0 w-full h-full object-cover transform hover:scale-105 transition-transform duration-500']); ?>
                  <?php else : ?>
                    <?php $p_fallback = alsalam_img('product.png'); ?>
                    <img src="<?php echo esc_url($p_fallback); ?>" <?php echo alsalam_img_dim_attrs($p_fallback); ?> class="absolute inset-0 w-full h-full object-cover transform hover:scale-105 transition-transform duration-500" alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async" />
                  <?php endif; ?>
                </div>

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

              <a href="<?php the_permalink(); ?>" class="w-full h-[40px] bg-[#31858A] hover:bg-[#286f73] text-white ps-5 pe-0 rounded-full flex items-center justify-between transition-all duration-300 font-semibold group shadow-md shadow-teal-700/10">
                <span class="text-sm"><?php echo esc_html(pll__('View Details')); ?></span>
                <div class="w-[40px] h-[40px] rounded-full bg-white/10 flex items-center justify-center group-hover:translate-x-1 transition-transform duration-300">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-white rtl:-scale-x-100">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </div>
              </a>
            </div>
          <?php endwhile; ?>
        </div>

        <div class="flex items-center justify-center gap-2 mt-16">
          <?php
          the_posts_pagination([
              'mid_size'  => 2,
              'prev_text' => '‹',
              'next_text' => '›',
          ]);
          ?>
        </div>
      <?php else : ?>
        <div class="bg-white rounded-[28px] p-12 text-center border border-slate-100 max-w-xl mx-auto">
          <p class="text-slate-600 font-medium mb-6"><?php echo esc_html(pll__('No products published in this category yet.')); ?></p>
          <a href="<?php echo esc_url($products_url); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors">
            <?php echo esc_html(pll__('View All Products')); ?>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php
get_footer();
