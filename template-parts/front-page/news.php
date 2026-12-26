<?php
/**
 * News Section Template Part
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

if (get_theme_mod('_alsalam_news_enable', '1') !== '1') return;

// Detect current language
$current_lang = function_exists('pll_current_language') ? pll_current_language() : '';

// Helper to resolve a category slug for the active Polylang language
$resolve_lang_cat_id = function($slug) use ($current_lang) {
    if (empty($slug)) return 0;
    $term = get_category_by_slug($slug);
    if (!$term) return 0;
    if ($current_lang && function_exists('pll_get_term')) {
        $tr_id = pll_get_term($term->term_id, $current_lang);
        if ($tr_id) return (int) $tr_id;
    }
    return (int) $term->term_id;
};

$tab1_slug = get_theme_mod('_alsalam_news_tab1_cat', '');
$tab2_slug = get_theme_mod('_alsalam_news_tab2_cat', 'educational');

$tab1_term_id = ($tab1_slug && $tab1_slug !== 'latest') ? $resolve_lang_cat_id($tab1_slug) : 0;
$edu_term_id  = $resolve_lang_cat_id($tab2_slug ?: 'educational');

if (!$edu_term_id && $current_lang) {
    $terms = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
    foreach ($terms as $term) {
        if (strpos(strtolower($term->slug), 'educational') !== false) {
            if (function_exists('pll_get_term_language')) {
                if (pll_get_term_language($term->term_id) === $current_lang) {
                    $edu_term_id = (int) $term->term_id;
                    break;
                }
            } else {
                $edu_term_id = (int) $term->term_id;
                break;
            }
        }
    }
}

// Retrieve Tab 1 Posts (customized category if selected, otherwise latest excluding Tab 2)
$latest_args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if ($tab1_term_id) {
    $latest_args['cat'] = $tab1_term_id;
} elseif ($edu_term_id) {
    $latest_args['category__not_in'] = array($edu_term_id);
}

$latest_query = new WP_Query($latest_args);

// Retrieve Tab 2 Posts
$educational_args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

if ($edu_term_id) {
    $educational_args['cat'] = $edu_term_id;
}

$educational_query = new WP_Query($educational_args);

$news_btn_text = get_theme_mod('_alsalam_news_btn_text', 'Read More');

// Fallback: If both queries return empty for any reason, fetch recent posts of current language
if (!$latest_query->have_posts() && !$educational_query->have_posts()) {
    $fallback_args = array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 6,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    $latest_query = new WP_Query($fallback_args);
}

// Combine posts into a structured array for Swiper
$swiper_slides = array();

if ($latest_query->have_posts()) {
    while ($latest_query->have_posts()) {
        $latest_query->the_post();
        $swiper_slides[] = array(
            'title'    => get_the_title(),
            'date'     => alsalam_date('Y/m/d'),
            'image'    => alsalam_get_post_image_url(get_the_ID(), 'large', 'news1.jpg'),
            'desc'     => get_the_excerpt(),
            'category' => 'latest',
            'link'     => get_permalink()
        );
    }
    wp_reset_postdata();
}

if ($educational_query->have_posts()) {
    while ($educational_query->have_posts()) {
        $educational_query->the_post();
        $swiper_slides[] = array(
            'title'    => get_the_title(),
            'date'     => alsalam_date('Y/m/d'),
            'image'    => alsalam_get_post_image_url(get_the_ID(), 'large', 'news2.jpg'),
            'desc'     => get_the_excerpt(),
            'category' => 'educational',
            'link'     => get_permalink()
        );
    }
    wp_reset_postdata();
}
?>
<section class="relative w-full pb-8 sm:pb-24 overflow-hidden bg-transparent z-0">
  <div class="absolute top-0 start-0 w-full h-[220px] sm:h-[300px] lg:h-[385px] bg-[#E5EFF2] -z-10"></div>

  <?php $news_bg_tl = alsalam_img('news-bg-pattern-top-left.png'); $news_bg_br = alsalam_img('news-bg-pattern-bootom-right.png'); ?>
  <img src="<?php echo esc_url($news_bg_tl); ?>" <?php echo alsalam_img_dim_attrs($news_bg_tl); ?> class="absolute top-0 left-0 -z-10 max-h-[300px] md:max-h-[400px] object-contain opacity-95 pointer-events-none" alt="" aria-hidden="true" loading="lazy" decoding="async" />
  <img src="<?php echo esc_url($news_bg_br); ?>" <?php echo alsalam_img_dim_attrs($news_bg_br); ?> class="absolute bottom-0 right-0 -z-10 max-h-[300px] md:max-h-[400px] object-contain opacity-95 pointer-events-none" alt="" aria-hidden="true" loading="lazy" decoding="async" />

  <div class="max-w-7xl mx-auto px-4 pt-8 pb-4 flex flex-col md:flex-row justify-between items-center gap-6 relative z-10 gsap-fade-up">
    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight font-heading">
      <?php echo wp_kses_post(pll__(get_theme_mod('_alsalam_news_title', 'News & Events'))); ?>
    </h2>

    <div class="flex items-center bg-white rounded-full p-1 shadow-sm border border-slate-100 shrink-0" id="news-tab-wrapper">
      <button type="button" onclick="switchNewsTab('latest')" id="tab-latest" aria-pressed="true" class="px-4 sm:px-6 py-2 bg-teal-500 text-white font-medium rounded-full cursor-pointer shadow-md transition-all duration-300 whitespace-nowrap text-sm sm:text-base">
        <?php echo esc_html(pll__(get_theme_mod('_alsalam_news_tab1_label', 'Latest'))); ?>
      </button>
      <button type="button" onclick="switchNewsTab('educational')" id="tab-educational" aria-pressed="false" class="px-4 sm:px-6 py-2 text-teal-600 font-medium rounded-full cursor-pointer transition-all duration-300 hover:text-teal-700 whitespace-nowrap text-sm sm:text-base">
        <?php echo esc_html(pll__(get_theme_mod('_alsalam_news_tab2_label', 'Educational'))); ?>
      </button>
    </div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-14 lg:px-16 py-3 news-swiper-container gsap-fade-up">
    <?php if (!empty($swiper_slides)) : ?>
    <!-- Desktop/Tablet absolute nav buttons (hidden on mobile < 640px) -->
    <button type="button" class="news-prev news-nav-btn hidden sm:flex absolute start-1 sm:start-2 lg:start-4 top-[42%] -translate-y-1/2 focus:outline-none" aria-label="<?php echo esc_attr(pll__('Previous slide')); ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transform rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
    <button type="button" class="news-next news-nav-btn hidden sm:flex absolute end-1 sm:end-2 lg:end-4 top-[42%] -translate-y-1/2 focus:outline-none" aria-label="<?php echo esc_attr(pll__('Next slide')); ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transform rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
      </svg>
    </button>

    <div class="swiper news-swiper w-full max-w-[360px] sm:max-w-[660px] lg:max-w-[1092px] mx-auto">
      <div class="swiper-wrapper items-stretch">
        
        <?php foreach ($swiper_slides as $item): ?>
        <div class="swiper-slide" data-category="<?php echo esc_attr($item['category']); ?>">
          <article class="bg-white rounded-[30px] p-5 sm:p-6 flex flex-col relative transition-shadow duration-500 w-full h-[505px] sm:h-[530px] lg:h-[565px] max-w-[344px] mx-auto border border-slate-100 shadow-none sm:shadow-[0_8px_32px_rgba(0,0,0,0.08)] overflow-hidden">
            <div class="relative w-full h-[230px] sm:h-[250px] lg:h-[300px] shrink-0 rounded-[30px] ltr:rounded-br-none rtl:rounded-bl-none overflow-hidden mb-5 lg:mb-6">
              <img src="<?php echo esc_url($item['image']); ?>" <?php echo alsalam_img_dim_attrs($item['image']); ?> class="w-full h-full object-cover" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy" decoding="async" />
              
              <div class="absolute bottom-0 end-0 bg-white py-2.5 ps-5 pe-4 rounded-[30px] ltr:rounded-br-none rtl:rounded-bl-none flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-xs font-bold text-slate-800"><?php echo esc_html($item['date']); ?></span>
              </div>
            </div>

            <div class="flex flex-col flex-1 min-h-0">
              <h3 class="text-xl font-bold text-slate-900 mb-2 leading-tight tracking-tight font-heading line-clamp-2" title="<?php echo esc_attr(pll__($item['title'])); ?>">
                <?php echo esc_html(pll__($item['title'])); ?>
              </h3>
              <p class="text-sm text-slate-500 mb-4 line-clamp-2 leading-relaxed">
                <?php echo esc_html(pll__($item['desc'])); ?>
              </p>
            </div>

            <a href="<?php echo esc_url($item['link']); ?>" class="flex items-center justify-between w-full shrink-0 bg-teal-500 text-white px-5 py-3 rounded-full mt-auto hover:bg-teal-600 transition-colors duration-300 font-semibold group shadow-md shadow-teal-500/10">
              <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium text-sm"><?php echo esc_html(pll__($news_btn_text)); ?></span>
              </div>
              
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transform transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 rtl:-scale-x-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
              </svg>
            </a>
          </article>
        </div>
        <?php endforeach; ?>

      </div>
    </div>

    <!-- Pagination & Mobile Nav Row — OUTSIDE .news-swiper so dots never overlap cards -->
    <div class="flex items-center justify-center gap-4 sm:gap-0 mt-2 relative z-10 news-mobile-nav-row">
      <button type="button" class="news-prev news-nav-btn flex sm:hidden shrink-0" aria-label="<?php echo esc_attr(pll__('Previous slide')); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <div class="swiper-pagination !static !w-auto flex items-center justify-center flex-wrap"></div>
      <button type="button" class="news-next news-nav-btn flex sm:hidden shrink-0" aria-label="<?php echo esc_attr(pll__('Next slide')); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>
    <?php else : ?>
    <div class="bg-white rounded-[30px] border border-slate-100 shadow-sm p-10 text-center max-w-2xl mx-auto">
      <p class="text-base font-heading font-bold text-slate-900 mb-2"><?php echo esc_html(pll__('No news or articles have been published yet.')); ?></p>
      <p class="text-sm text-slate-500"><?php echo esc_html(pll__('Stay tuned for upcoming regulatory announcements and facility updates.')); ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>
