<?php
/**
 * Template Name: Services & Capabilities Overview
 *
 * Landing page presenting AL-SALAM's integrated manufacturing divisions
 * and contract services (`page-capability.php` child/platform pages).
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) : the_post();
    $post_id   = get_the_ID();
    $show_hero = get_post_meta($post_id, '_alsalam_show_hero', true) !== '0';

    $hero_title    = get_post_meta($post_id, '_alsalam_hero_title', true) ?: get_the_title();
    $hero_subtitle = get_post_meta($post_id, '_alsalam_hero_subtitle', true) ?: '';
    $intro_badge   = get_post_meta($post_id, '_alsalam_caps_intro_badge', true) ?: pll__('Manufacturing & Services');
    $intro_title   = get_post_meta($post_id, '_alsalam_caps_intro_title', true) ?: pll__('Specialized Pharmaceutical Platforms');
    $intro_desc    = get_post_meta($post_id, '_alsalam_caps_intro_desc', true) ?: pll__('Explore our sterile parenteral lines, high-containment anticancer manufacturing, biosimilar infrastructure, and contract secondary packaging services.');
    $cta_title     = get_post_meta($post_id, '_alsalam_caps_cta_title', true) ?: pll__('Looking for a Pharmaceutical Manufacturing Partner?');
    $cta_desc      = get_post_meta($post_id, '_alsalam_caps_cta_desc', true) ?: pll__('Connect with our commercial and technical teams to discuss product supply, formulation, or contract packaging requirements.');
    $cta_btn_text  = get_post_meta($post_id, '_alsalam_caps_cta_btn_text', true) ?: pll__('Request Commercial Inquiry');

    $capabilities = alsalam_get_capability_pages();
?>

<main id="main-content" class="flex-grow">

  <?php if ($show_hero) :
      get_template_part('template-parts/global/subpage-hero', null, [
          'breadcrumbs' => [
              ['label' => pll__('Home'), 'url' => home_url('/')],
              ['label' => get_the_title(), 'url' => null],
          ],
          'title'    => $hero_title,
          'subtitle' => $hero_subtitle,
      ]);
  endif; ?>

  <section class="py-16 lg:py-24 bg-[#F4F7FE]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <header class="text-center max-w-3xl mx-auto mb-14">
        <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-xs font-bold tracking-wider text-primary-dark uppercase font-sans mb-3">
          <?php echo esc_html($intro_badge); ?>
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#071D2C] font-heading tracking-tight mb-4 leading-tight">
          <?php echo wp_kses_post($intro_title); ?>
        </h2>
        <p class="text-[#3A3A3A] text-base leading-relaxed">
          <?php echo esc_html($intro_desc); ?>
        </p>
      </header>

      <?php if (!empty($capabilities)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
          <?php foreach ($capabilities as $cap) :
              $icon_key = get_post_meta($cap->ID, '_alsalam_cap_icon_key', true) ?: 'shield-check';
              $summary  = get_post_meta($cap->ID, '_alsalam_cap_short_summary', true) ?: get_post_meta($cap->ID, '_alsalam_hero_subtitle', true);
              $kpis     = get_post_meta($cap->ID, '_alsalam_cap_kpis', true);
              $preset   = get_post_meta($cap->ID, '_alsalam_cap_inquiry_preset', true) ?: 'General Commercial';
              $kpis     = is_array($kpis) ? array_slice($kpis, 0, 3) : [];
          ?>
            <article class="bg-white rounded-[30px] p-7 sm:p-9 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between text-start group">
              <div>
                <div class="flex items-center justify-between gap-4 mb-6">
                  <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <?php echo alsalam_render_facility_icon($icon_key, 'w-7 h-7'); ?>
                  </div>
                  <?php if (!empty($kpis[0]['label'])) : ?>
                    <span class="inline-flex items-center rounded-full bg-[#E5F0F6] px-3.5 py-1 text-[11px] font-bold tracking-wide text-primary-dark">
                      <?php echo esc_html($kpis[0]['label']); ?>
                    </span>
                  <?php endif; ?>
                </div>

                <h3 class="text-2xl font-extrabold text-[#071D2C] font-heading mb-3 group-hover:text-primary transition-colors">
                  <a href="<?php echo esc_url(get_permalink($cap->ID)); ?>">
                    <?php echo esc_html(get_the_title($cap->ID)); ?>
                  </a>
                </h3>

                <?php if ($summary) : ?>
                  <p class="text-[#3A3A3A] text-sm sm:text-base leading-relaxed mb-6">
                    <?php echo esc_html($summary); ?>
                  </p>
                <?php endif; ?>

                <?php if (!empty($kpis)) : ?>
                  <div class="grid grid-cols-1 lg:grid-cols-3 gap-2.5 sm:gap-3 mb-7">
                    <?php foreach ($kpis as $kpi) :
                        if (empty($kpi['value']) && empty($kpi['label'])) continue;
                    ?>
                      <div class="rounded-2xl bg-[#F4F7FE] px-3.5 py-3 border border-slate-100 min-w-0">
                        <div class="text-sm font-extrabold text-[#071D2C] font-heading break-words"><?php echo esc_html($kpi['value'] ?? ''); ?></div>
                        <div class="text-[11px] text-slate-500 mt-0.5 break-words"><?php echo esc_html($kpi['label'] ?? ''); ?></div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-3 pt-5 border-t border-slate-100">
                <a href="<?php echo esc_url(get_permalink($cap->ID)); ?>"
                   class="inline-flex items-center gap-2 bg-[#071D2C] hover:bg-primary text-white text-sm font-semibold px-6 py-3 rounded-full transition-colors duration-200">
                  <span><?php echo esc_html(pll__('Explore Capabilities')); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:-scale-x-100">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                  </svg>
                </a>

                <a href="<?php echo esc_url(add_query_arg('inquiry_type', $preset, alsalam_page_url('inquiry'))); ?>"
                   class="text-xs sm:text-sm font-bold text-primary-dark hover:text-primary transition-colors">
                  <?php echo esc_html(pll__('Request Inquiry')); ?>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Bottom Partnership CTA -->
      <div class="mt-16 bg-gradient-to-r from-[#014581] to-primary rounded-[30px] p-8 sm:p-12 text-white relative overflow-hidden shadow-xl flex flex-col md:flex-row justify-between items-center gap-8">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(35,155,168,0.35),transparent_50%)] pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl text-center md:text-start">
          <h2 class="text-2xl sm:text-3xl font-bold font-heading mb-3 text-white"><?php echo esc_html($cta_title); ?></h2>
          <p class="text-white/85 text-sm sm:text-base leading-relaxed"><?php echo esc_html($cta_desc); ?></p>
        </div>
        <a href="<?php echo esc_url(alsalam_page_url('inquiry')); ?>"
           class="relative z-10 bg-white hover:bg-slate-100 text-[#071D2C] font-semibold text-sm px-8 py-4 rounded-full shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 shrink-0">
          <?php echo esc_html($cta_btn_text); ?>
        </a>
      </div>

    </div>
  </section>

</main>

<?php
endwhile;
get_footer();
