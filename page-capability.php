<?php
/**
 * Template Name: Capability / Service Page
 *
 * Reusable structured template for Manufacturing Divisions & Contract Services
 * (Parenteral & IV, Anticancer Manufacturing, Biosimilar Manufacturing,
 * Secondary Packaging, and future platforms).
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) : the_post();
    $post_id   = get_the_ID();
    $show_hero = get_post_meta($post_id, '_alsalam_show_hero', true) !== '0';

    $eyebrow        = get_post_meta($post_id, '_alsalam_cap_eyebrow', true) ?: 'AL-SALAM PHARMACEUTICAL COMPANY';
    $hero_title     = get_post_meta($post_id, '_alsalam_hero_title', true) ?: get_the_title();
    $hero_subtitle  = get_post_meta($post_id, '_alsalam_hero_subtitle', true) ?: get_the_excerpt();
    $kpis           = get_post_meta($post_id, '_alsalam_cap_kpis', true);
    $sections       = get_post_meta($post_id, '_alsalam_cap_sections', true);
    $specs_title    = get_post_meta($post_id, '_alsalam_cap_specs_title', true) ?: pll__('Facility at a Glance');
    $specs          = get_post_meta($post_id, '_alsalam_cap_specs', true);
    $specs_footnote = get_post_meta($post_id, '_alsalam_cap_specs_footnote', true);
    $partners_title = get_post_meta($post_id, '_alsalam_cap_partners_title', true) ?: pll__('Technology & Engineering Partners');
    $partners       = get_post_meta($post_id, '_alsalam_cap_partners', true);
    $linked_cat_id  = absint(get_post_meta($post_id, '_alsalam_cap_product_cat', true));
    $linked_title   = get_post_meta($post_id, '_alsalam_cap_related_products_title', true) ?: pll__('Related Products & Formulations');
    $cta_title      = get_post_meta($post_id, '_alsalam_cap_cta_title', true) ?: pll__('Partner With AL-SALAM');
    $cta_desc       = get_post_meta($post_id, '_alsalam_cap_cta_desc', true) ?: pll__('Connect with our commercial and technical teams to discuss manufacturing capabilities, quality documentation, or supply partnerships.');
    $cta_btn_text   = get_post_meta($post_id, '_alsalam_cap_cta_btn_text', true) ?: pll__('Request Inquiry');
    $inquiry_preset = get_post_meta($post_id, '_alsalam_cap_inquiry_preset', true) ?: 'General Commercial';

    $kpis     = is_array($kpis) ? $kpis : [];
    $sections = is_array($sections) ? $sections : [];
    $specs    = is_array($specs) ? $specs : [];
    $partners = is_array($partners) ? $partners : [];

    $services_url = alsalam_get_capabilities_overview_url();
    $inquiry_url  = add_query_arg('inquiry_type', $inquiry_preset, alsalam_page_url('inquiry'));

    // Build jump navigation items
    $jump_items = [];
    foreach ($sections as $idx => $sec) {
        if (!empty($sec['nav_label']) && !empty($sec['title'])) {
            $jump_items[] = [
                'id'    => 'cap-section-' . ($idx + 1),
                'label' => $sec['nav_label'],
            ];
        }
    }
    if (!empty($specs)) {
        $jump_items[] = [
            'id'    => 'cap-specs',
            'label' => pll__('Specifications'),
        ];
    }
    $jump_items[] = [
        'id'    => 'cap-inquire',
        'label' => pll__('Partner With Us'),
    ];
?>

<main id="main-content" class="flex-grow">

  <?php if ($show_hero) :
      get_template_part('template-parts/global/subpage-hero', null, [
          'breadcrumbs' => [
              ['label' => pll__('Home'), 'url' => home_url('/')],
              ['label' => pll__('Services'), 'url' => $services_url],
              ['label' => get_the_title(), 'url' => null],
          ],
          'eyebrow'  => $eyebrow,
          'title'    => $hero_title,
          'subtitle' => $hero_subtitle,
          'kpis'     => $kpis,
      ]);
  endif; ?>

  <?php if (count($jump_items) >= 2) : ?>
  <!-- Sticky Section Jump Bar -->
  <nav aria-label="<?php echo esc_attr(pll__('Page sections')); ?>" class="cap-jump-bar sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center gap-2 sm:gap-3 py-3 overflow-x-auto no-scrollbar">
        <?php foreach ($jump_items as $j_idx => $j_item) : ?>
          <a href="#<?php echo esc_attr($j_item['id']); ?>"
             data-cap-jump="<?php echo esc_attr($j_item['id']); ?>"
             class="cap-jump-link shrink-0 px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 <?php echo $j_idx === 0 ? 'is-active bg-[#071D2C] text-white hover:bg-primary' : 'bg-[#F4F7FE] text-slate-700 hover:bg-primary hover:text-white'; ?>">
            <?php echo esc_html($j_item['label']); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </nav>
  <?php endif; ?>

  <?php
  // Render Structured Content Sections
  foreach ($sections as $idx => $sec) :
      $sec_id    = 'cap-section-' . ($idx + 1);
      $variant   = $sec['style_variant'] ?? 'editorial';
      $icon_key  = $sec['icon_key'] ?? 'shield-check';
      $sec_title = $sec['title'] ?? '';
      $paras_raw = trim($sec['paragraphs'] ?? '');
      $bullets_raw = trim($sec['bullets'] ?? '');
      $note      = trim($sec['note'] ?? '');

      $paragraphs = $paras_raw !== '' ? array_filter(array_map('trim', preg_split('/\r\n\r\n|\n\n/', $paras_raw))) : [];
      $bullet_lines = $bullets_raw !== '' ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $bullets_raw))) : [];

      // Alternating light section background
      $bg_class = ($idx % 2 === 0) ? 'bg-white' : 'bg-[#F4F7FE]';

      if ($variant === 'dark_spotlight') :
  ?>
  <section id="<?php echo esc_attr($sec_id); ?>" class="py-12 sm:py-16 lg:py-20 <?php echo esc_attr($bg_class); ?> scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-[#041424] rounded-[30px] relative overflow-hidden p-7 sm:p-12 lg:p-16 text-white shadow-2xl">
        <div class="hidden sm:block absolute top-0 end-0 -translate-y-1/3 translate-x-1/4 w-72 h-72 bg-[#239BA8] opacity-30 blur-[80px] rounded-full pointer-events-none" aria-hidden="true"></div>
        <div class="hidden sm:block absolute bottom-0 start-0 translate-y-1/3 -translate-x-1/4 w-72 h-72 bg-[#12A19A] opacity-25 blur-[80px] rounded-full pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 max-w-4xl">
          <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-white/10 border border-white/15 text-primary-light mb-6">
            <?php echo alsalam_render_facility_icon($icon_key, 'w-7 h-7'); ?>
          </div>

          <?php if ($sec_title) : ?>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white font-heading tracking-tight mb-6 leading-tight">
              <?php echo esc_html($sec_title); ?>
            </h2>
          <?php endif; ?>

          <?php foreach ($paragraphs as $para) : ?>
            <p class="text-white/85 text-base sm:text-[17px] leading-relaxed mb-4">
              <?php echo wp_kses_post($para); ?>
            </p>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($bullet_lines)) : ?>
          <ul class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-8" role="list">
            <?php foreach ($bullet_lines as $b_line) :
                $parts = explode(':', $b_line, 2);
                $has_label = count($parts) === 2 && mb_strlen(trim($parts[0])) <= 65;
            ?>
              <li class="rounded-2xl bg-white/10 border border-white/15 p-5 flex items-start gap-3">
                <span class="w-6 h-6 rounded-full bg-primary/30 text-primary-light flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </span>
                <div class="text-sm leading-relaxed text-white/85">
                  <?php if ($has_label) : ?>
                    <strong class="block text-white font-bold mb-1"><?php echo wp_kses_post(trim($parts[0])); ?></strong>
                    <span><?php echo wp_kses_post(trim($parts[1])); ?></span>
                  <?php else : ?>
                    <span><?php echo wp_kses_post($b_line); ?></span>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if ($note) : ?>
          <p class="relative z-10 mt-6 pt-5 border-t border-white/10 text-xs sm:text-sm text-white/65 leading-relaxed">
            <?php echo esc_html($note); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php elseif ($variant === 'cards_grid') :
      $b_count = count($bullet_lines);
      $grid_cols = ($b_count === 2 || $b_count === 4) ? 'sm:grid-cols-2' : 'sm:grid-cols-2 lg:grid-cols-3';
  ?>
  <section id="<?php echo esc_attr($sec_id); ?>" class="py-14 sm:py-16 lg:py-20 <?php echo esc_attr($bg_class); ?> scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl mb-10 text-start">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-primary/10 text-primary mb-4">
          <?php echo alsalam_render_facility_icon($icon_key, 'w-6 h-6'); ?>
        </div>
        <?php if ($sec_title) : ?>
          <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#071D2C] font-heading tracking-tight mb-4 leading-tight">
            <?php echo esc_html($sec_title); ?>
          </h2>
        <?php endif; ?>
        <?php foreach ($paragraphs as $para) : ?>
          <p class="text-[#3A3A3A] text-base sm:text-[17px] leading-relaxed mb-3">
            <?php echo wp_kses_post($para); ?>
          </p>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($bullet_lines)) : ?>
        <ul class="grid grid-cols-1 <?php echo esc_attr($grid_cols); ?> gap-5" role="list">
          <?php foreach ($bullet_lines as $b_line) :
              $parts = explode(':', $b_line, 2);
              $has_label = count($parts) === 2 && mb_strlen(trim($parts[0])) <= 65;
          ?>
            <li class="rounded-[24px] p-6 border border-slate-200/70 <?php echo ($bg_class === 'bg-white') ? 'bg-[#F4F7FE]' : 'bg-white'; ?> shadow-sm hover:shadow-md transition-shadow duration-200 flex items-start gap-4 text-start">
              <span class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                <?php echo alsalam_render_facility_icon('check-circle', 'w-5 h-5'); ?>
              </span>
              <div class="text-sm sm:text-[15px] leading-relaxed text-[#3A3A3A]">
                <?php if ($has_label) : ?>
                  <h3 class="font-bold font-heading text-[#071D2C] text-base mb-1"><?php echo wp_kses_post(trim($parts[0])); ?></h3>
                  <p><?php echo wp_kses_post(trim($parts[1])); ?></p>
                <?php else : ?>
                  <p><?php echo wp_kses_post($b_line); ?></p>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if ($note) : ?>
        <p class="mt-6 text-xs sm:text-sm text-slate-500 border-s-4 border-primary/50 ps-4 py-1 leading-relaxed">
          <?php echo esc_html($note); ?>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <?php elseif ($variant === 'split_bullets') : ?>
  <section id="<?php echo esc_attr($sec_id); ?>" class="py-14 sm:py-16 lg:py-20 <?php echo esc_attr($bg_class); ?> scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        <div class="lg:col-span-5 text-start">
          <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-primary/10 text-primary mb-4">
            <?php echo alsalam_render_facility_icon($icon_key, 'w-6 h-6'); ?>
          </div>
          <?php if ($sec_title) : ?>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#071D2C] font-heading tracking-tight mb-4 leading-tight">
              <?php echo esc_html($sec_title); ?>
            </h2>
          <?php endif; ?>
          <?php foreach ($paragraphs as $para) : ?>
            <p class="text-[#3A3A3A] text-base leading-relaxed mb-4">
              <?php echo wp_kses_post($para); ?>
            </p>
          <?php endforeach; ?>
          <?php if ($note) : ?>
            <p class="mt-4 text-xs sm:text-sm text-slate-500 border-s-4 border-primary/50 ps-4 py-1 leading-relaxed">
              <?php echo esc_html($note); ?>
            </p>
          <?php endif; ?>
        </div>

        <div class="lg:col-span-7">
          <?php if (!empty($bullet_lines)) : ?>
            <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-4" role="list">
              <?php foreach ($bullet_lines as $b_line) :
                  $parts = explode(':', $b_line, 2);
                  $has_label = count($parts) === 2 && mb_strlen(trim($parts[0])) <= 65;
              ?>
                <li class="rounded-[22px] p-5 sm:p-6 border border-slate-200/70 <?php echo ($bg_class === 'bg-white') ? 'bg-[#F4F7FE]' : 'bg-white'; ?> shadow-sm flex items-start gap-4 text-start">
                  <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                  </span>
                  <div class="text-sm sm:text-[15px] leading-relaxed text-[#3A3A3A]">
                    <?php if ($has_label) : ?>
                      <strong class="block font-bold font-heading text-[#071D2C] text-base mb-0.5"><?php echo wp_kses_post(trim($parts[0])); ?></strong>
                      <span><?php echo wp_kses_post(trim($parts[1])); ?></span>
                    <?php else : ?>
                      <span><?php echo wp_kses_post($b_line); ?></span>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <?php else : // editorial ?>
  <section id="<?php echo esc_attr($sec_id); ?>" class="py-14 sm:py-16 lg:py-20 <?php echo esc_attr($bg_class); ?> scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-start">
      <div class="max-w-4xl">
        <div class="flex items-center gap-4 mb-5">
          <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
            <?php echo alsalam_render_facility_icon($icon_key, 'w-6 h-6'); ?>
          </div>
          <?php if ($sec_title) : ?>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#071D2C] font-heading tracking-tight leading-tight">
              <?php echo esc_html($sec_title); ?>
            </h2>
          <?php endif; ?>
        </div>

        <div class="space-y-4 text-[#3A3A3A] text-base sm:text-[17px] leading-relaxed">
          <?php foreach ($paragraphs as $para) : ?>
            <p><?php echo wp_kses_post($para); ?></p>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($bullet_lines)) : ?>
          <ul class="mt-6 space-y-3" role="list">
            <?php foreach ($bullet_lines as $b_line) :
                $parts = explode(':', $b_line, 2);
                $has_label = count($parts) === 2 && mb_strlen(trim($parts[0])) <= 65;
            ?>
              <li class="flex items-start gap-3 text-[#3A3A3A] text-sm sm:text-base leading-relaxed">
                <span class="w-2 h-2 rounded-full bg-primary mt-2.5 shrink-0" aria-hidden="true"></span>
                <div>
                  <?php if ($has_label) : ?>
                    <strong class="text-[#071D2C] font-bold"><?php echo wp_kses_post(trim($parts[0])); ?>:</strong>
                    <span><?php echo wp_kses_post(trim($parts[1])); ?></span>
                  <?php else : ?>
                    <span><?php echo wp_kses_post($b_line); ?></span>
                  <?php endif; ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if ($note) : ?>
          <p class="mt-6 text-xs sm:text-sm text-slate-500 border-s-4 border-primary/50 ps-4 py-1 leading-relaxed">
            <?php echo esc_html($note); ?>
          </p>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php
      endif;
  endforeach;
  ?>

  <?php if (!empty($specs) || !empty($partners)) : ?>
  <!-- SPECIFICATIONS MATRIX & TECHNOLOGY PARTNERS -->
  <section id="cap-specs" class="py-16 lg:py-24 bg-[#EAF3F5] scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

      <?php if (!empty($specs)) : ?>
      <div>
        <header class="text-center mb-10">
          <span class="inline-block rounded-full bg-white px-4 py-1.5 text-xs font-bold tracking-wider text-primary uppercase font-sans mb-3 shadow-sm">
            <?php echo esc_html(pll__('Technical Summary')); ?>
          </span>
          <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#071D2C] font-heading tracking-tight">
            <?php echo esc_html($specs_title); ?>
          </h2>
        </header>

        <div class="max-w-5xl mx-auto bg-white rounded-[28px] border border-slate-200/80 shadow-lg overflow-hidden">
          <dl class="divide-y divide-slate-100">
            <?php foreach ($specs as $s_idx => $spec) :
                if (empty($spec['label']) && empty($spec['value'])) continue;
            ?>
              <div class="grid grid-cols-1 sm:grid-cols-12 gap-1.5 sm:gap-6 px-6 py-4 sm:py-5 text-start <?php echo ($s_idx % 2 === 1) ? 'bg-[#F4F7FE]/60' : 'bg-white'; ?>">
                <dt class="sm:col-span-4 font-bold font-heading text-[#071D2C] text-sm sm:text-[15px]">
                  <?php echo esc_html($spec['label'] ?? ''); ?>
                </dt>
                <dd class="sm:col-span-8 text-[#3A3A3A] text-sm sm:text-[15px] leading-relaxed break-words">
                  <?php echo esc_html($spec['value'] ?? ''); ?>
                </dd>
              </div>
            <?php endforeach; ?>
          </dl>
        </div>

        <?php if (!empty($specs_footnote)) : ?>
          <p class="max-w-5xl mx-auto mt-4 text-xs text-slate-500 text-center leading-relaxed">
            <?php echo esc_html($specs_footnote); ?>
          </p>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <?php if (!empty($partners)) : ?>
      <div>
        <header class="text-center mb-10">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-[#071D2C] font-heading tracking-tight">
            <?php echo esc_html($partners_title); ?>
          </h2>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
          <?php foreach ($partners as $partner) :
              if (empty($partner['name'])) continue;
          ?>
            <div class="bg-white rounded-[24px] p-6 border border-slate-100 shadow-sm text-start flex flex-col justify-between">
              <div>
                <?php if (!empty($partner['origin'])) : ?>
                  <span class="inline-block rounded-full bg-[#E5F0F6] px-3 py-1 text-[11px] font-bold text-primary-dark uppercase tracking-wider mb-3">
                    <?php echo esc_html($partner['origin']); ?>
                  </span>
                <?php endif; ?>
                <h3 class="text-xl font-extrabold text-[#071D2C] font-heading mb-2">
                  <?php echo esc_html($partner['name']); ?>
                </h3>
                <?php if (!empty($partner['role'])) : ?>
                  <p class="text-sm text-[#3A3A3A] leading-relaxed">
                    <?php echo esc_html($partner['role']); ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </section>
  <?php endif; ?>

  <?php
  // Linked Products Catalog Bridge (only renders when category has published products)
  if ($linked_cat_id > 0) :
      $linked_query = new WP_Query([
          'post_type'      => 'alsalam_product',
          'post_status'    => 'publish',
          'posts_per_page' => 8,
          'tax_query'      => [[
              'taxonomy' => 'product_cat',
              'field'    => 'term_id',
              'terms'    => $linked_cat_id,
          ]],
      ]);
      if ($linked_query->have_posts()) :
  ?>
  <section class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-10 text-center sm:text-start">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#071D2C] font-heading">
          <?php echo esc_html($linked_title); ?>
        </h2>
        <a href="<?php echo esc_url(get_term_link($linked_cat_id, 'product_cat') ?: alsalam_page_url('products')); ?>"
           class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-primary-dark transition-colors">
          <span><?php echo esc_html(pll__('All Products')); ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:-scale-x-100">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
          </svg>
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php while ($linked_query->have_posts()) : $linked_query->the_post();
            $t1 = get_post_meta(get_the_ID(), '_alsalam_product_tag1', true) ?: 'Sterile Pack';
            $t2 = get_post_meta(get_the_ID(), '_alsalam_product_tag2', true) ?: '500ml';
        ?>
          <a href="<?php the_permalink(); ?>" class="bg-[#F4F7FE] rounded-[24px] p-5 border border-slate-100 hover:shadow-lg transition-all duration-200 flex flex-col justify-between text-start group">
            <div>
              <div class="h-40 rounded-2xl bg-white overflow-hidden mb-4 flex items-center justify-center">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300']); ?>
                <?php else : ?>
                  <img src="<?php echo esc_url(alsalam_img('product.png')); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover" loading="lazy" />
                <?php endif; ?>
              </div>
              <span class="text-[11px] font-bold text-primary uppercase tracking-wider"><?php echo esc_html(pll__($t1)); ?> · <?php echo esc_html(pll__($t2)); ?></span>
              <h3 class="text-base font-bold text-[#071D2C] font-heading mt-1 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
            </div>
            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-primary-dark">
              <?php echo esc_html(pll__('View Details')); ?>
            </span>
          </a>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
  <?php
      endif;
  endif;
  ?>

  <!-- CTA & OTHER CAPABILITIES -->
  <section id="cap-inquire" class="py-16 lg:py-20 bg-white scroll-mt-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

      <!-- Partnership CTA Banner -->
      <div class="bg-gradient-to-r from-[#014581] to-primary rounded-[30px] p-8 sm:p-12 text-white relative overflow-hidden shadow-xl flex flex-col md:flex-row justify-between items-center gap-8">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(35,155,168,0.35),transparent_50%)] pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl text-center md:text-start">
          <h2 class="text-2xl sm:text-3xl font-bold font-heading mb-3 text-white"><?php echo esc_html($cta_title); ?></h2>
          <p class="text-white/85 text-sm sm:text-base leading-relaxed"><?php echo esc_html($cta_desc); ?></p>
        </div>
        <a href="<?php echo esc_url($inquiry_url); ?>"
           class="relative z-10 bg-white hover:bg-slate-100 text-[#071D2C] font-semibold text-sm px-8 py-4 rounded-full shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 shrink-0 inline-flex items-center gap-2">
          <span><?php echo esc_html($cta_btn_text); ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:-scale-x-100">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
          </svg>
        </a>
      </div>

      <?php
      $other_caps = alsalam_get_capability_pages($post_id);
      if (!empty($other_caps)) :
      ?>
      <div>
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 text-center sm:text-start">
          <h2 class="text-2xl font-extrabold text-[#071D2C] font-heading">
            <?php echo esc_html(pll__('Explore Other Manufacturing & Service Pillars')); ?>
          </h2>
          <a href="<?php echo esc_url($services_url); ?>" class="text-sm font-bold text-primary hover:text-primary-dark transition-colors">
            <?php echo esc_html(pll__('View All Services')); ?>
          </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($other_caps as $other) :
              $o_icon    = get_post_meta($other->ID, '_alsalam_cap_icon_key', true) ?: 'shield-check';
              $o_summary = get_post_meta($other->ID, '_alsalam_cap_short_summary', true) ?: get_post_meta($other->ID, '_alsalam_hero_subtitle', true);
          ?>
            <a href="<?php echo esc_url(get_permalink($other->ID)); ?>"
               class="group bg-[#F4F7FE] hover:bg-white rounded-[24px] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between text-start">
              <div>
                <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
                  <?php echo alsalam_render_facility_icon($o_icon, 'w-6 h-6'); ?>
                </div>
                <h3 class="text-lg font-bold text-[#071D2C] font-heading mb-2 group-hover:text-primary transition-colors">
                  <?php echo esc_html(get_the_title($other->ID)); ?>
                </h3>
                <?php if ($o_summary) : ?>
                  <p class="text-xs sm:text-sm text-[#3A3A3A] leading-relaxed line-clamp-3">
                    <?php echo esc_html($o_summary); ?>
                  </p>
                <?php endif; ?>
              </div>
              <span class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-primary-dark uppercase tracking-wider">
                <span><?php echo esc_html(pll__('Explore Capabilities')); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 rtl:-scale-x-100">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php
endwhile;
get_footer();
