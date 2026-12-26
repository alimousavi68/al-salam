<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package alsalam
 */
defined('ABSPATH') || exit;

get_header();
?>
<?php
$title_404 = get_theme_mod('_alsalam_404_title', 'Page Not Found');
$btn_404   = get_theme_mod('_alsalam_404_btn', 'Back to Home');
$img_404_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_404_img', ''), '');
?>
<main id="main-content" class="flex-grow bg-[#F4F7FE]">
    <?php
    get_template_part('template-parts/global/subpage-hero', null, [
        'breadcrumbs' => [
            ['label' => pll__('Home'), 'url' => home_url('/')],
            ['label' => '404', 'url' => null],
        ],
        'eyebrow'  => '404',
        'title'    => wp_kses_post(pll__($title_404)),
        'subtitle' => esc_html(pll__('It looks like nothing was found at this location. Maybe try a search?')),
    ]);
    ?>

    <section class="py-16 lg:py-24">
        <div class="max-w-2xl mx-auto px-4 text-center space-y-8">
            <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-slate-100 shadow-sm space-y-6">
                <?php if (!empty($img_404_url)) : ?>
                    <img src="<?php echo esc_url($img_404_url); ?>" alt="404" class="mx-auto max-h-48 w-auto object-contain" loading="lazy">
                <?php else : ?>
                    <p class="text-6xl font-black font-heading text-primary/25">404</p>
                <?php endif; ?>
                <h2 class="text-2xl sm:text-3xl font-bold font-heading text-[#071D2C]">
                    <?php echo esc_html(pll__('Oops! That page can’t be found.')); ?>
                </h2>
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="max-w-md mx-auto">
                    <div class="flex items-center bg-[#F4F7FE] rounded-full p-1.5 border border-slate-200 focus-within:border-primary transition-colors">
                        <input type="search" name="s" placeholder="<?php echo esc_attr(pll__('Search site...')); ?>" class="flex-1 bg-transparent border-none outline-none px-4 py-2 text-sm text-[#071D2C] placeholder-slate-400">
                        <button type="submit" class="bg-[#071D2C] hover:bg-primary text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full transition-colors cursor-pointer">
                            <?php echo esc_html(pll__('Search')); ?>
                        </button>
                    </div>
                </form>
                <div class="pt-2 flex flex-wrap justify-center gap-3">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white px-7 py-3 rounded-full font-semibold text-sm transition-all shadow-lg shadow-primary/20">
                        <?php echo esc_html(pll__($btn_404)); ?>
                    </a>
                    <a href="<?php echo esc_url(alsalam_get_capabilities_overview_url()); ?>" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-[#071D2C] px-7 py-3 rounded-full font-semibold text-sm transition-colors">
                        <?php echo esc_html(pll__('Explore Services')); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
