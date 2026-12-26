<?php
/**
 * Template Name: Front Page
 * The template for displaying the front page
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="flex-grow overflow-x-clip">
    <h1 class="sr-only"><?php echo esc_html(pll__(get_bloginfo('name')) . ' - ' . pll__(get_bloginfo('description'))); ?></h1>

    <?php
    get_template_part('template-parts/front-page/hero');
    get_template_part('template-parts/front-page/about');
    get_template_part('template-parts/front-page/capabilities');
    get_template_part('template-parts/front-page/infrastructure');
    get_template_part('template-parts/front-page/products');
    get_template_part('template-parts/front-page/gallery');
    get_template_part('template-parts/front-page/why-choose-us');
    get_template_part('template-parts/front-page/news');
    get_template_part('template-parts/front-page/testimonials');
    get_template_part('template-parts/front-page/features-marquee');
    ?>
</main>

<?php
get_footer();
