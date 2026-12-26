<?php
/**
 * The template for displaying search results pages
 *
 * @package alsalam
 */
defined('ABSPATH') || exit;

get_header();
$search_term = get_search_query();
?>
<main id="main-content" class="flex-grow bg-[#F4F7FE]">
    <?php
    get_template_part('template-parts/global/subpage-hero', null, [
        'breadcrumbs' => [
            ['label' => pll__('Home'), 'url' => home_url('/')],
            ['label' => pll__('Search'), 'url' => null],
        ],
        'eyebrow'  => pll__('Site Search'),
        'title'    => $search_term
            ? sprintf(esc_html(pll__('Search Results for: %s')), '<span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">' . esc_html($search_term) . '</span>')
            : esc_html(pll__('Search')),
        'subtitle' => esc_html(pll__('Explore manufacturing platforms, pharmaceutical products, quality infrastructure, and updates across AL-SALAM.')),
    ]);
    ?>

    <section class="py-12 sm:py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="max-w-2xl mx-auto mb-12">
                <div class="flex items-center bg-white rounded-full p-2 border border-slate-200 shadow-sm focus-within:border-primary transition-colors">
                    <label for="alsalam-search-input" class="sr-only"><?php echo esc_html(pll__('Search for:')); ?></label>
                    <input id="alsalam-search-input" type="search" name="s" value="<?php echo esc_attr($search_term); ?>" placeholder="<?php echo esc_attr(pll__('Search capabilities, products, or technical specifications...')); ?>" class="flex-1 bg-transparent border-none outline-none px-4 py-2 text-sm sm:text-base text-[#071D2C] placeholder-slate-400">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#071D2C] hover:bg-primary text-white text-sm font-semibold px-6 py-2.5 rounded-full transition-colors cursor-pointer shrink-0">
                        <?php echo esc_html(pll__('Search')); ?>
                    </button>
                </div>
            </form>

            <?php if (have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    <?php
                    while (have_posts()) : the_post();
                        $pt_obj   = get_post_type_object(get_post_type());
                        $pt_label = ($pt_obj && !empty($pt_obj->labels->singular_name)) ? $pt_obj->labels->singular_name : pll__('Page');
                        $tpl      = get_page_template_slug(get_the_ID());
                        if ($tpl === 'page-capability.php') {
                            $pt_label = pll__('Service & Capability');
                        }
                        $summary = get_post_meta(get_the_ID(), '_alsalam_cap_short_summary', true)
                            ?: get_post_meta(get_the_ID(), '_alsalam_hero_subtitle', true)
                            ?: wp_strip_all_tags(get_the_excerpt());
                    ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-[28px] p-6 sm:p-7 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between text-start'); ?>>
                            <div>
                                <span class="inline-block rounded-full bg-primary/10 px-3 py-1 text-[11px] font-bold tracking-wider text-primary-dark uppercase mb-4">
                                    <?php echo esc_html($pt_label); ?>
                                </span>
                                <header class="entry-header mb-3">
                                    <?php the_title(sprintf('<h2 class="text-xl font-bold font-heading text-[#071D2C] leading-snug"><a href="%s" class="hover:text-primary transition-colors" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                                </header>
                                <?php if (!empty($summary)) : ?>
                                    <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                        <?php echo esc_html(wp_trim_words($summary, 28)); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="pt-5 mt-5 border-t border-slate-100">
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="inline-flex items-center gap-2 text-primary-dark hover:text-primary font-bold text-sm transition-colors">
                                    <span><?php echo esc_html(pll__('View Details')); ?></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:-scale-x-100">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="mt-12 flex justify-center">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => esc_html(pll__('Previous')),
                        'next_text' => esc_html(pll__('Next')),
                        'class'     => 'alsalam-pagination flex gap-2',
                    ));
                    ?>
                </div>
            <?php else : ?>
                <div class="max-w-2xl mx-auto bg-white rounded-[28px] p-10 border border-slate-100 shadow-sm text-center space-y-5">
                    <h2 class="text-2xl font-bold font-heading text-[#071D2C]"><?php echo esc_html(pll__('No matching results found')); ?></h2>
                    <p class="text-slate-500 text-base"><?php echo esc_html(pll__('Sorry, but nothing matched your search terms. Please try again with some different keywords.')); ?></p>
                    <div class="pt-2">
                        <a href="<?php echo esc_url(alsalam_get_capabilities_overview_url()); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white px-7 py-3 rounded-full font-semibold text-sm transition-colors">
                            <?php echo esc_html(pll__('Explore Services')); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();
