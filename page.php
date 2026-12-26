<?php
/**
 * The template for displaying all single pages
 *
 * @package alsalam
 */
defined('ABSPATH') || exit;

// If this page is designated as front page, or is a Polylang translation of the front page, load front-page.php
$front_id = get_option('page_on_front');
$current_id = get_the_ID();
$is_front = is_front_page() || is_page_template('front-page.php');

if (!$is_front && $front_id && $current_id) {
    if ($front_id == $current_id) {
        $is_front = true;
    } elseif (function_exists('pll_get_post_translations')) {
        $translations = pll_get_post_translations($front_id);
        if (is_array($translations) && in_array($current_id, $translations)) {
            $is_front = true;
        }
    }
}

if ($is_front) {
    get_template_part('front-page');
    return;
}

get_header();
$subtitle = get_post_meta(get_the_ID(), '_alsalam_hero_subtitle', true);
?>
<main id="main-content" class="flex-grow bg-[#F4F7FE]">
    <?php
    while (have_posts()) : the_post();
        get_template_part('template-parts/global/subpage-hero', null, [
            'breadcrumbs' => [
                ['label' => pll__('Home'), 'url' => home_url('/')],
                ['label' => get_the_title(), 'url' => null],
            ],
            'title'    => esc_html(get_the_title()),
            'subtitle' => !empty($subtitle) ? wp_kses_post(pll__($subtitle)) : '',
        ]);
    ?>
    <section class="py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-[30px] p-6 sm:p-10 lg:p-12 shadow-sm border border-slate-100'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="mb-8 rounded-3xl overflow-hidden shadow-md">
                        <?php the_post_thumbnail('full', array('class' => 'w-full h-auto')); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content text-[#3A3A3A] text-base leading-relaxed [&_h2]:text-xl [&_h2]:sm:text-2xl [&_h2]:font-bold [&_h2]:font-heading [&_h2]:text-[#071D2C] [&_h2]:mt-8 [&_h2]:mb-3 [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-[#071D2C] [&_h3]:mt-6 [&_h3]:mb-2 [&_p]:mb-4 [&_ul]:list-disc [&_ul]:ps-6 [&_ul]:mb-4 [&_a]:text-primary [&_a]:font-medium [&_a]:underline">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links mt-8">' . esc_html(pll__('Pages:')),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        </div>
    </section>
    <?php endwhile; ?>
</main>
<?php
get_footer();
