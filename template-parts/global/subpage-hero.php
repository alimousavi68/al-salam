<?php
/**
 * Reusable Subpage Hero Banner
 *
 * @package alsalam
 * @var array $args {
 *     @type array  $breadcrumbs Array of ['label' => string, 'url' => string|null].
 *     @type string $eyebrow     Optional small label above H1.
 *     @type string $title       Hero H1 HTML (sanitized with wp_kses_post).
 *     @type string $subtitle    Hero subtitle text/HTML.
 *     @type array  $kpis        Optional up to 3 KPI cards [['value' => '', 'label' => '']].
 *     @type array  $pills       Optional array of badge strings.
 * }
 */

defined('ABSPATH') || exit;

$breadcrumbs = $args['breadcrumbs'] ?? [];
$eyebrow     = $args['eyebrow'] ?? '';
$title       = $args['title'] ?? get_the_title();
$subtitle    = $args['subtitle'] ?? '';
$kpis        = $args['kpis'] ?? [];
$pills       = $args['pills'] ?? [];

$show_breadcrumb = get_theme_mod('_alsalam_inner_breadcrumb', '1') === '1';
$inner_bg        = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_inner_header_bg', ''), '');
?>
<section class="relative bg-[#041424] min-h-[400px] flex flex-col justify-end pb-14 sm:pb-16 overflow-hidden">
  <?php if (!empty($inner_bg)) : ?>
    <img src="<?php echo esc_url($inner_bg); ?>" decoding="async" alt="" class="absolute inset-0 w-full h-full object-cover opacity-15 pointer-events-none z-0" aria-hidden="true">
  <?php endif; ?>

  <!-- Gradient & Glassmorphism Overlay -->
  <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/95 via-[#05293b]/85 to-[#0a3d3f]/60 backdrop-blur-[2px]"></div>
  <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

  <!-- Decorative Patterns -->
  <?php $hero_deco_tr = alsalam_img('top-right-bg.png'); $hero_deco_bl = alsalam_img('bottom-left.png'); ?>
  <img src="<?php echo esc_url($hero_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($hero_deco_tr); ?> decoding="async" alt="" class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">
  <img src="<?php echo esc_url($hero_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($hero_deco_bl); ?> decoding="async" alt="" class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3] rtl:-scale-x-100" role="presentation">

  <!-- Hero Content -->
  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-32 sm:pt-36 lg:pt-40">
    <?php if ($show_breadcrumb && !empty($breadcrumbs)) : ?>
      <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex flex-wrap items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/55 tracking-wider uppercase font-sans">
        <?php
        $total_crumbs = count($breadcrumbs);
        foreach ($breadcrumbs as $idx => $crumb) :
            $is_last = ($idx === $total_crumbs - 1);
            if (!$is_last && !empty($crumb['url'])) :
        ?>
          <a href="<?php echo esc_url($crumb['url']); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html($crumb['label']); ?></a>
          <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <?php else : ?>
          <span class="text-white/85" aria-current="page"><?php echo esc_html($crumb['label']); ?></span>
        <?php
            endif;
        endforeach;
        ?>
      </nav>
    <?php endif; ?>

    <?php if (!empty($eyebrow)) : ?>
      <div class="mb-3">
        <span class="inline-block rounded-full bg-white/10 border border-white/15 px-4 py-1 text-[11px] font-bold tracking-widest text-primary-light uppercase font-sans">
          <?php echo esc_html($eyebrow); ?>
        </span>
      </div>
    <?php endif; ?>

    <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-black text-white tracking-tight font-heading leading-tight mb-4">
      <?php echo wp_kses_post($title); ?>
    </h1>

    <?php if (!empty($subtitle)) : ?>
      <p class="max-w-3xl mx-auto text-base sm:text-lg text-white/75 font-normal leading-relaxed">
        <?php echo wp_kses_post($subtitle); ?>
      </p>
    <?php endif; ?>

    <?php if (!empty($pills)) : ?>
      <div class="flex flex-wrap justify-center gap-2 mt-5">
        <?php foreach ($pills as $pill) : ?>
          <span class="inline-block rounded-full bg-primary/30 border border-white/20 px-3.5 py-1 text-[11px] font-bold tracking-wider text-primary-light uppercase">
            <?php echo esc_html($pill); ?>
          </span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($kpis) && is_array($kpis)) : ?>
      <div class="max-w-4xl mx-auto mt-8 sm:mt-10 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-5">
        <?php foreach ($kpis as $kpi) :
            if (empty($kpi['value']) && empty($kpi['label'])) continue;
        ?>
          <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 px-5 py-4 text-center shadow-lg">
            <div class="text-xl sm:text-2xl font-extrabold text-white font-heading tracking-tight break-words">
              <?php echo esc_html($kpi['value'] ?? ''); ?>
            </div>
            <div class="text-xs font-medium text-primary-light/90 mt-1">
              <?php echo esc_html($kpi['label'] ?? ''); ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
