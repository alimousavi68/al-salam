<?php
/**
 * Testimonials Section Template Part
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;
?>
<?php if (get_theme_mod('_alsalam_testi_enable', '1') !== '1') return; ?>
<section class="w-full mt-4 sm:mt-16 overflow-hidden" style="overflow-x:hidden;">
    <div class="w-full max-w-7xl mx-auto px-0 sm:px-4">
        <div class="flex flex-col lg:flex-row w-full lg:max-h-[420px] lg:h-[420px] relative shadow-sm">
            <div class="w-full lg:w-1/2 relative flex flex-col justify-center px-5 sm:px-8 lg:px-16 py-10 sm:py-8 z-10">
                <div class="absolute inset-y-0 end-0 w-full lg:w-[50vw] bg-primary -z-10"></div>
                
                <header class="flex items-center gap-3 mb-8 text-white gsap-fade-up">
                    <?php
                    $testi_icon_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_testi_icon', ''), 'chats-text.svg');
                    ?>
                    <img src="<?php echo esc_url($testi_icon_url); ?>" width="40" height="40" alt="" aria-hidden="true" class="w-10 h-10 drop-shadow-sm" loading="lazy" decoding="async">
                    <h2 class="text-3xl font-bold font-heading">
                        <?php echo wp_kses_post(pll__(get_theme_mod('_alsalam_testi_title', 'What Our Partners Say'))); ?>
                    </h2>
                </header>

                <div class="relative w-full gsap-fade-up">
                    <?php
                    $suffix       = alsalam_get_lang_suffix();
                    $reviews_json = ($suffix ? get_theme_mod('_alsalam_testi_reviews' . $suffix) : '') ?: get_theme_mod('_alsalam_testi_reviews');
                    $reviews      = json_decode($reviews_json, true);
                    $reviews      = is_array($reviews) ? array_values(array_filter($reviews, function ($r) {
                        return is_array($r) && !empty($r['name']);
                    })) : array();
                    ?>
                    <?php if (!empty($reviews)) : ?>
                    <div class="swiper comment-swiper w-full pb-6">
                        <div class="swiper-wrapper">
                            <?php foreach ($reviews as $review): ?>
                            <div class="swiper-slide pt-4 pb-6">
                                <article class="bg-[#F8FAFC] rounded-[2rem] p-6 sm:p-8 relative w-full sm:w-[88%] mx-auto">
                                    <div class="absolute -top-2 end-6 ltr:translate-x-[20%] rtl:-translate-x-[20%] z-20 bg-black/30 backdrop-blur-md rounded-full px-5 py-2 flex items-center gap-2.5 shadow-lg">
                                        <span class="text-white text-base font-bold">(<?php echo esc_html($review['rating'] ?? '5.0'); ?>)</span>
                                        <div class="flex gap-1" aria-label="<?php echo esc_attr(sprintf(pll__('Rated %s out of 5'), $review['rating'] ?? '5.0')); ?>">
                                            <?php 
                                            $rating = floatval($review['rating'] ?? 5.0);
                                            $stars = round($rating);
                                            if ($stars > 5) $stars = 5;
                                            if ($stars < 1) $stars = 1;
                                            for ($i = 0; $i < $stars; $i++): 
                                            ?>
                                                <img src="<?php echo esc_url(alsalam_img('rating-star.svg')); ?>" width="20" height="20" alt="" aria-hidden="true" class="w-5 h-5 object-contain" loading="lazy" decoding="async">
                                            <?php endfor; ?>
                                        </div>
                                    </div>

                                     <div class="flex items-center"> 
                                        <?php 
                                        $avatar = alsalam_resolve_theme_asset($review['avatar'] ?? '', 'avatar-man.jpg');
                                        ?>
                                        <img src="<?php echo esc_url($avatar); ?>" width="56" height="56" alt="<?php echo esc_attr(pll__($review['name'])); ?>" class="w-14 h-14 rounded-full border-2 border-white shadow-sm object-cover" loading="lazy" decoding="async">
                                        <div class="ms-4 flex flex-col">
                                            <span class="font-bold text-slate-900 font-heading"><?php echo esc_html(pll__($review['name'])); ?></span>
                                            <span class="text-sm text-slate-500 font-sans"><?php echo esc_html(pll__($review['role'] ?? '')); ?></span>
                                        </div>
                                        <span class="text-xs text-slate-400 ms-auto font-medium bg-slate-100 px-2 py-1 rounded-md font-sans"><?php echo esc_html(pll__($review['date'] ?? '')); ?></span>
                                    </div>

                                    <p class="text-slate-600 leading-relaxed mt-4 text-sm lg:text-base line-clamp-3 font-sans">
                                        "<?php echo esc_html(pll__($review['comment'] ?? '')); ?>"
                                    </p>
                                </article>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- On mobile: pagination + nav buttons are in the same flex row -->
                        <div class="flex items-center justify-center gap-3 mt-2 relative z-10">
                            <button type="button" class="comment-prev text-white p-2 bg-primary hover:bg-primary-dark rounded-full transition-all focus:outline-none flex items-center justify-center shadow-md shrink-0 sm:hidden" aria-label="<?php echo esc_attr(pll__('Previous testimonial')); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 rtl:rotate-180">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                </svg>
                            </button>
                            <div class="comment-pagination flex justify-center relative z-10"></div>
                            <button type="button" class="comment-next text-white p-2 bg-primary hover:bg-primary-dark rounded-full transition-all focus:outline-none flex items-center justify-center shadow-md shrink-0 sm:hidden" aria-label="<?php echo esc_attr(pll__('Next testimonial')); ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 rtl:rotate-180">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Desktop-only prev/next (hidden on mobile, shown sm+) -->
                    <button type="button" class="comment-prev hidden sm:flex absolute top-[45%] -translate-y-1/2 start-2 lg:-start-6 z-20 text-white p-2.5 bg-primary hover:bg-primary-dark rounded-full transition-all focus:outline-none items-center justify-center shadow-md cursor-pointer" aria-label="<?php echo esc_attr(pll__('Previous testimonial')); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 rtl:rotate-180">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button type="button" class="comment-next hidden sm:flex absolute top-[45%] -translate-y-1/2 end-2 lg:-end-6 z-20 text-white p-2.5 bg-primary hover:bg-primary-dark rounded-full transition-all focus:outline-none items-center justify-center shadow-md cursor-pointer" aria-label="<?php echo esc_attr(pll__('Next testimonial')); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6 rtl:rotate-180">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <?php else : ?>
                    <div class="bg-[#F8FAFC] rounded-[2rem] p-8 sm:p-10 text-center w-full sm:w-[88%] mx-auto">
                        <p class="font-bold text-slate-900 font-heading mb-2"><?php echo esc_html(pll__('Partner reviews will be published soon.')); ?></p>
                        <p class="text-sm text-slate-500 font-sans"><?php echo esc_html(pll__('Verified hospital and procurement partner feedback is being updated.')); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full lg:w-1/2 relative h-[220px] sm:h-[300px] lg:h-auto z-20">
                <!-- 
                  RTL FIX: Center button on mobile, put on edge on desktop.
                -->
                <a href="<?php echo esc_url(alsalam_localize_url(get_theme_mod('_alsalam_testi_btn_link', '/about/'))); ?>" class="peer absolute bottom-8 sm:bottom-12 start-1/2 -translate-x-1/2 lg:start-0 lg:ltr:-translate-x-1/2 lg:rtl:translate-x-1/2 z-30 bg-primary text-white px-6 py-2.5 rounded-full flex items-center gap-2 shadow-lg hover:bg-primary-dark transition-colors cursor-pointer whitespace-nowrap">
                    <span class="font-medium font-heading"><?php echo esc_html(pll__(get_theme_mod('_alsalam_testi_btn_text', 'All Comments'))); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 rtl:-scale-x-100">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>

                <div class="absolute inset-y-0 start-0 w-full lg:w-[50vw] bg-slate-100 -z-10 overflow-hidden">
                    <!-- Gradient overlay for better button readability -->
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-primary/30 z-10 pointer-events-none"></div>
                    <?php $testi_photo_url = alsalam_resolve_theme_asset(get_theme_mod('_alsalam_testi_image', ''), 'testominals.webp'); ?>
                    <img src="<?php echo esc_url($testi_photo_url); ?>" <?php echo alsalam_img_dim_attrs($testi_photo_url); ?> class="w-full h-full object-cover" alt="<?php echo esc_attr(pll__('Healthcare partners reviewing quality')); ?>" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>
