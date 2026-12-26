<?php
/**
 * Why Choose Us Section Template Part
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;
?>
<?php if (get_theme_mod('_alsalam_why_enable', '1') !== '1') return; ?>
<section class="py-20 pt-28 lg:pt-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="relative w-full h-full lg:pe-8 group lg:mt-0">
                <div class="hidden sm:block absolute top-1/2 start-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-gradient-to-tr from-teal-100/50 to-transparent rounded-full blur-xl -z-10 pointer-events-none"></div>

                <div class="relative w-full h-[400px] sm:h-[480px] lg:h-full min-h-[350px] rounded-[2rem] overflow-hidden bg-background-page isolate">
                    <?php $why_img_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_why_img', ''), 'Why Choose Us.jpg'); ?>
                    <img src="<?php echo esc_url($why_img_url); ?>" 
                        <?php echo alsalam_img_dim_attrs($why_img_url); ?>
                        alt="<?php echo esc_attr(pll__('Why Choose Us')); ?>" 
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]" loading="lazy" decoding="async" />
                    
                    <div class="absolute -top-[2px] -start-[2px] w-[calc(55%+2px)] h-[calc(29%+2px)] rtl:w-[calc(44%+2px)] rtl:h-[29%] bg-background-page z-10 rounded-ee-[2.5rem] hidden lg:block"></div>
                    
                    <svg class="absolute top-0 start-[55%] rtl:start-[44%] w-8 h-8 z-10 text-background-page -ms-[1px] rtl:-scale-x-100 hidden lg:block" fill="currentColor" viewBox="0 0 100 100">
                        <path d="M0 0 L100 0 A100 100 0 0 0 0 100 Z" />
                    </svg>
                    
                    <svg class="absolute top-[29%] start-0 w-8 h-8 z-10 text-background-page -mt-[1px] rtl:-scale-x-100 hidden lg:block" fill="currentColor" viewBox="0 0 100 100">
                        <path d="M0 0 L100 0 A100 100 0 0 0 0 100 Z" />
                    </svg>
                </div>

                <!-- Title Card: RELATIVE on mobile (in-flow), ABSOLUTE on lg+ (floating) -->
                <?php
                $why_floating_badge = get_theme_mod('_alsalam_why_badge', 'Multi-Platform Pharma Expertise');
                $why_box_title      = get_theme_mod('_alsalam_why_box_title', 'Why Choose Us');
                $why_box_sub        = get_theme_mod('_alsalam_why_box_sub', 'Global GMP manufacturing excellence');
                $why_deco_icon      = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_why_icon', ''), 'question_mark_sign_blue_01 copy 1 1.svg');
                ?>
                <div class="why-header-card relative lg:absolute lg:-top-[10%] lg:-start-[6%] z-20 mt-5 mb-2 lg:mt-0 lg:mb-0 max-w-full lg:max-w-[58%] flex flex-col items-start gap-2.5 lg:gap-3 transition-transform duration-500 hover:-translate-y-1 gsap-fade-up">
                    <span class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-50 to-white border border-teal-100 text-teal-800 rounded-full px-4 py-1.5 text-xs sm:text-sm font-bold shadow-md">
                        <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                        <?php echo esc_html(pll__($why_floating_badge)); ?>
                    </span>

                    <div class="pt-0.5 pb-0">
                        <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 mb-1 sm:mb-1.5 tracking-tight font-heading leading-none">
                            <?php echo esc_html(pll__($why_box_title)); ?>
                        </h2>
                        <p class="text-slate-500 text-sm sm:text-base font-normal leading-snug font-sans">
                            <?php echo esc_html(pll__($why_box_sub)); ?>
                        </p>
                    </div>
                </div>

                <div class="why-question-icon-wrap absolute top-[-20px] end-[20px] sm:end-[60px] lg:end-[60px] rtl:end-[10px] sm:rtl:end-[30px] translate-x-1/4 -translate-y-1/4 z-30 transition-transform duration-700 hover:rotate-12 hover:scale-110 w-16 h-16 sm:w-auto sm:h-auto" aria-hidden="true">
                    <img src="<?php echo esc_url(alsalam_fix_asset_url($why_deco_icon)); ?>" 
                        width="110" height="110"
                        alt="" aria-hidden="true"
                        class="w-full h-full object-contain drop-shadow-[0_15px_25px_rgba(20,184,166,0.4)]" loading="lazy" decoding="async" />
                </div>
            </div>

            <div class="text-start">
                <header class="mb-4 gsap-fade-up">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4 leading-tight font-heading">
                        <?php echo wp_kses_post(pll__(get_theme_mod('_alsalam_why_title', 'Advanced Pharmaceutical <span class="text-primary font-extrabold">Solutions</span>'))); ?>
                    </h2>
                    <p class="text-slate-500 text-base font-normal font-sans leading-relaxed">
                        <?php echo wp_kses_post(pll__(get_theme_mod('_alsalam_why_desc', 'Integrated sterile manufacturing, oncology precision, biosimilars, and EU-GMP secondary packaging engineered for patient safety.'))); ?>
                    </p>
                </header>

                <ul class="grid grid-cols-1 md:grid-cols-2 lg:flex lg:flex-col gap-4">
                    <?php 
                    $suffix        = alsalam_get_lang_suffix();
                    $features_json = ($suffix ? get_theme_mod('_alsalam_why_features' . $suffix) : '') ?: get_theme_mod('_alsalam_why_features');
                    $features      = json_decode($features_json, true);
                    
                    if (!is_array($features) || empty($features)) {
                        $features = [
                            ['icon' => alsalam_img('medal-star.svg'), 'title' => 'Enhanced Safety', 'desc' => 'Reduced risk of breakage and contamination in clinical settings.'],
                            ['icon' => alsalam_img('truck.svg'), 'title' => 'Better Handling', 'desc' => 'Lightweight and easy to transport, optimizing logistics.'],
                            ['icon' => alsalam_img('target.svg'), 'title' => 'Clinical Efficiency', 'desc' => 'Streamlined design for medical staff and fast setup.'],
                            ['icon' => alsalam_img('layer-group.svg'), 'title' => 'Advanced Materials', 'desc' => 'Multi-layered technology for optimal medical protection.']
                        ];
                    }

                    foreach ($features as $feature) :
                        if (empty($feature['title'])) continue;
                        $icon_url = !empty($feature['icon']) ? alsalam_fix_asset_url($feature['icon']) : '';
                    ?>
                    <li class="why-stagger-item flex items-center gap-4 bg-white rounded-3xl lg:rounded-full py-3 lg:py-1.5 ps-3.5 lg:ps-3 pe-4 shadow-md shadow-slate-200/50 transition-transform duration-300 hover:-translate-y-1 cursor-default border border-slate-100">
                        <?php if (!empty($icon_url)) : ?>
                        <img src="<?php echo esc_url($icon_url); ?>" alt="" class="w-8 h-8 shrink-0" loading="lazy">
                        <?php endif; ?>
                        <article class="flex flex-col">
                            <h3 class="text-slate-800 font-bold text-base font-heading"><?php echo esc_html(pll__($feature['title'])); ?></h3>
                            <p class="text-slate-500 text-sm line-clamp-2 font-sans"><?php echo esc_html(pll__($feature['desc'])); ?></p>
                        </article>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
