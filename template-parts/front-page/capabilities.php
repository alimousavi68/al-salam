<?php
/**
 * Capabilities & Services Section Template Part (Front Page)
 *
 * Displays AL-SALAM's 4 core manufacturing & service pillars linking directly
 * to each dedicated capability page.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

if (get_theme_mod('_alsalam_cap_sec_enable', '1') !== '1') {
    return;
}

$capabilities = alsalam_get_capability_pages();
if (empty($capabilities)) {
    return;
}

$badge    = get_theme_mod('_alsalam_cap_sec_badge', 'Manufacturing & Services');
$title    = get_theme_mod('_alsalam_cap_sec_title', 'Integrated <span class="text-teal-500">Pharmaceutical</span> Capabilities');
$subtitle = get_theme_mod('_alsalam_cap_sec_sub', 'Four specialized platforms uniting sterile parenteral production, high-containment oncology, biosimilars, and secondary contract packaging.');
$btn_text = get_theme_mod('_alsalam_cap_sec_btn_text', 'All Services');
$all_url  = alsalam_get_capabilities_overview_url();
?>
<section id="capabilities" class="py-12 sm:py-16 lg:py-20 px-4 max-w-7xl mx-auto">
    <header class="flex flex-col md:flex-row justify-between items-center md:items-end gap-6 mb-10 sm:mb-12 text-center md:text-start gsap-fade-up">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-xs font-bold tracking-wider text-primary-dark uppercase font-sans mb-3">
                <?php echo esc_html(pll__($badge)); ?>
            </span>
            <h2 class="text-slate-900 text-3xl sm:text-4xl font-extrabold tracking-tight font-heading leading-tight">
                <?php echo wp_kses_post(pll__($title)); ?>
            </h2>
            <p class="text-slate-500 text-sm sm:text-base mt-3 leading-relaxed font-sans">
                <?php echo esc_html(pll__($subtitle)); ?>
            </p>
        </div>

        <a href="<?php echo esc_url($all_url); ?>"
           class="inline-flex items-center justify-center gap-2.5 bg-[#071D2C] hover:bg-primary text-white text-sm font-semibold px-7 py-3.5 rounded-full shadow-lg transition-all duration-300 shrink-0 group">
            <span><?php echo esc_html(pll__($btn_text)); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transition-transform duration-300 ltr:group-hover:translate-x-1 rtl:group-hover:-translate-x-1 rtl:-scale-x-100">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($capabilities as $cap) :
            $icon_key = get_post_meta($cap->ID, '_alsalam_cap_icon_key', true) ?: 'shield-check';
            $summary  = get_post_meta($cap->ID, '_alsalam_cap_short_summary', true) ?: get_post_meta($cap->ID, '_alsalam_hero_subtitle', true);
            $kpis     = get_post_meta($cap->ID, '_alsalam_cap_kpis', true);
            $kpis     = is_array($kpis) ? array_slice($kpis, 0, 2) : [];
        ?>
        <a href="<?php echo esc_url(get_permalink($cap->ID)); ?>"
           class="cap-stagger-item group bg-white rounded-[28px] p-6 sm:p-7 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1.5 flex flex-col justify-between text-start">
            <div>
                <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-5 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                    <?php echo alsalam_render_facility_icon($icon_key, 'w-7 h-7'); ?>
                </div>

                <h3 class="text-lg sm:text-xl font-bold text-[#071D2C] font-heading mb-2.5 leading-snug group-hover:text-primary transition-colors">
                    <?php echo esc_html(get_the_title($cap->ID)); ?>
                </h3>

                <?php if ($summary) : ?>
                    <p class="text-slate-500 text-xs sm:text-sm leading-relaxed mb-5 line-clamp-3">
                        <?php echo esc_html($summary); ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($kpis)) : ?>
                    <div class="flex flex-wrap gap-2 mb-5">
                        <?php foreach ($kpis as $kpi) :
                            if (empty($kpi['value'])) continue;
                        ?>
                            <span class="inline-flex items-center rounded-full bg-[#F4F7FE] border border-slate-200/70 px-3 py-1 text-[11px] font-bold text-[#071D2C]">
                                <?php echo esc_html($kpi['value']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-primary-dark group-hover:text-primary transition-colors">
                <span><?php echo esc_html(pll__('Explore Capabilities')); ?></span>
                <span class="w-8 h-8 rounded-full bg-[#F4F7FE] group-hover:bg-primary group-hover:text-white flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 rtl:-scale-x-100">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
