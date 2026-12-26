<?php
/**
 * Gallery Category Archive Template (`gallery_cat` taxonomy)
 *
 * Prevents category filter links on `page-gallery.php` from falling back
 * to the blog `archive.php` template.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

$current_term = get_queried_object();
$term_id      = ($current_term instanceof WP_Term) ? $current_term->term_id : 0;
$term_name    = ($current_term instanceof WP_Term) ? $current_term->name : pll__('Gallery');
$term_desc    = ($current_term instanceof WP_Term && !empty($current_term->description))
    ? $current_term->description
    : pll__('Take a look inside our sterile cleanroom operations, high-tech BFS processing systems, and microbiological laboratories.');

$gallery_url  = alsalam_page_url('gallery');
$gallery_cats = get_terms([
    'taxonomy'   => 'gallery_cat',
    'hide_empty' => true,
]);
?>

<main id="main-content" class="flex-grow">

  <?php
  get_template_part('template-parts/global/subpage-hero', null, [
      'breadcrumbs' => [
          ['label' => pll__('Home'), 'url' => home_url('/')],
          ['label' => pll__('Gallery'), 'url' => $gallery_url],
          ['label' => $term_name, 'url' => null],
      ],
      'title'    => esc_html($term_name),
      'subtitle' => esc_html($term_desc),
  ]);
  ?>

  <section class="py-20 lg:py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

      <!-- Filtering Pills Bar -->
      <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
        <a href="<?php echo esc_url($gallery_url); ?>" class="px-6 py-2.5 rounded-full text-sm font-semibold tracking-wide border border-slate-200 text-slate-600 hover:border-slate-900 hover:text-slate-900 transition-all duration-300 bg-white">
          <?php echo esc_html(pll__('All Photos')); ?>
        </a>
        <?php if (!empty($gallery_cats) && !is_wp_error($gallery_cats)):
            foreach ($gallery_cats as $cat):
                $is_active = ($cat->term_id === $term_id);
        ?>
          <a href="<?php echo esc_url(get_term_link($cat)); ?>"
             class="px-6 py-2.5 rounded-full text-sm font-semibold tracking-wide border transition-all duration-300 <?php echo $is_active ? 'bg-slate-900 text-white border-slate-900 shadow-lg' : 'border-slate-200 text-slate-600 hover:border-slate-900 hover:text-slate-900 bg-white'; ?>">
            <?php echo esc_html(pll__($cat->name)); ?>
          </a>
        <?php
            endforeach;
        endif;
        ?>
      </div>

      <?php if (have_posts()): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php while (have_posts()): the_post();
              $g_cats = get_the_terms(get_the_ID(), 'gallery_cat');
              $g_cat_name = !empty($g_cats) && !is_wp_error($g_cats) ? $g_cats[0]->name : pll__('Facility');
          ?>
            <a href="<?php the_permalink(); ?>"
               class="group relative bg-slate-50 rounded-[30px] overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 border border-slate-100 flex flex-col h-[380px]">
              <div class="relative w-full flex-grow overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent z-10 opacity-70 group-hover:opacity-85 transition-opacity duration-300"></div>
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover transition-transform duration-750 ease-out group-hover:scale-105']); ?>
                <?php else: ?>
                  <?php $g_tax_fallback = alsalam_img('gallery/p1.webp'); ?>
                  <img src="<?php echo esc_url($g_tax_fallback); ?>" <?php echo alsalam_img_dim_attrs($g_tax_fallback); ?> loading="lazy" decoding="async" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover transition-transform duration-750 ease-out group-hover:scale-105" />
                <?php endif; ?>

                <div class="absolute inset-0 flex items-center justify-center z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                  <div class="w-14 h-14 rounded-full bg-primary/95 flex items-center justify-center text-white shadow-xl scale-90 group-hover:scale-100 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 rtl:-scale-x-100">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                  </div>
                </div>
              </div>

              <div class="absolute bottom-0 start-0 end-0 p-6 z-20">
                <span class="inline-block rounded-full bg-primary/20 border border-white/10 px-3 py-1 text-[10px] font-bold tracking-wider text-primary-light uppercase mb-2">
                  <?php echo esc_html($g_cat_name); ?>
                </span>
                <h2 class="text-white text-lg font-bold font-heading leading-tight group-hover:text-primary-light transition-colors duration-200">
                  <?php the_title(); ?>
                </h2>
              </div>
            </a>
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
      <?php else: ?>
        <div class="bg-slate-50 rounded-[28px] p-12 text-center border border-slate-100 max-w-xl mx-auto">
          <p class="text-slate-600 font-medium mb-6"><?php echo esc_html(pll__('No gallery items published in this category yet.')); ?></p>
          <a href="<?php echo esc_url($gallery_url); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors">
            <?php echo esc_html(pll__('All Photos')); ?>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>