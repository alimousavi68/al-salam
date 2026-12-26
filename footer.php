<?php
/**
 * The template for displaying the footer
 *
 * @package alsalam
 */
defined('ABSPATH') || exit;
?>
<footer class="relative w-full bg-[#EAF3F5] pt-16 sm:pt-20 pb-8 overflow-hidden z-0 mt-auto">
    <!-- Background Patterns -->
    <div class="absolute bottom-0 start-0 opacity-100 w-[200px] sm:w-[300px] lg:w-[450px] pointer-events-none" aria-hidden="true">
        <img src="<?php echo esc_url(alsalam_img('bottom-left.svg')); ?>" alt="" width="450" height="647" loading="lazy" decoding="async" data-no-lazy="1" class="skip-lazy w-full h-auto object-cover opacity-90" style="filter: brightness(0) invert(1);" />
    </div>
    <div class="absolute top-0 end-0 opacity-100 w-[120px] sm:w-[180px] lg:w-80 pointer-events-none" aria-hidden="true">
        <img src="<?php echo esc_url(alsalam_img('top-right-bg.svg')); ?>" alt="" width="320" height="704" loading="lazy" decoding="async" data-no-lazy="1" class="skip-lazy w-full h-auto object-cover opacity-90" style="filter: brightness(0) invert(1);" />
    </div>
    <!-- Decorative Blurs (Desktop only to prevent mobile GPU compositing white screen) -->
    <div class="hidden sm:block start-[-75px] bottom-[-50px] rtl:-scale-x-100" style="position: absolute; width: 134.17px; height: 375.09px; background: var(--color-primary, #239BA8); filter: blur(60px); border-radius: 273px; transform: matrix(0.95, -0.31, 0.37, 0.93, 0, 0); pointer-events: none;"></div>
    <div class="hidden sm:block end-[-50px] top-[-100px] rtl:-scale-x-100 opacity-75" style="position: absolute; width: 183.58px; height: 538.95px; background: var(--color-primary, #239BA8); filter: blur(60px); border-radius: 92.8206px; transform: matrix(0.95, -0.31, 0.37, 0.93, 0, 0); pointer-events: none;"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 mb-10 md:mb-12">
        <!-- Col 1: Branding & Newsletter -->
        <div class="lg:col-span-4 flex flex-col">
            <h2 class="text-3xl font-extrabold mb-8 leading-tight">
                <?php echo wp_kses_post(pll__(get_theme_mod('_alsalam_footer_title', 'Excellence <br/> in Pharmaceutical Manufacturing'))); ?>
            </h2>

            <form id="alsalam-newsletter-form" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" class="relative flex flex-col mb-8" method="POST">
                <div class="sr-only" aria-hidden="true">
                    <label for="newsletter_hp_website">Website Verification</label>
                    <input type="text" id="newsletter_hp_website" name="alsalam_hp_website" tabindex="-1" autocomplete="off" value="">
                </div>
                <div class="relative flex items-center bg-white rounded-full p-1.5 shadow-sm">
                    <label for="alsalam-newsletter-email" class="sr-only"><?php echo esc_html(pll__('Email address')); ?></label>
                    <input id="alsalam-newsletter-email" type="email" name="email" required placeholder="<?php echo esc_attr(pll__(get_theme_mod('_alsalam_footer_newsletter', 'Enter your email address'))); ?>" class="flex-1 min-w-0 bg-transparent border-none outline-none ps-4 text-sm text-slate-600 placeholder-slate-400">
                    <?php wp_nonce_field('alsalam_newsletter_submit', 'newsletter_nonce'); ?>
                    <input type="hidden" name="lang" value="<?php echo esc_attr(function_exists('pll_current_language') ? pll_current_language() : ''); ?>">
                    <button type="submit" aria-label="<?php echo esc_attr(pll__('Subscribe to newsletter')); ?>" class="w-10 h-10 rounded-full bg-primary hover:bg-primary-dark text-white flex items-center justify-center transition-colors shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 rtl:-scale-x-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
                <div id="newsletter-form-msg" role="status" aria-live="polite" class="hidden mt-2 text-sm text-center font-medium w-full"></div>
            </form>

            <div class="flex items-center gap-3">
                <?php
                $socials = json_decode(get_theme_mod('_alsalam_social_links', '[]'), true);
                if (is_array($socials) && !empty($socials)) {
                    foreach ($socials as $social_idx => $social) {
                        if (!empty($social['icon']) && !empty($social['url'])) {
                            $s_url   = (string) $social['url'];
                            $s_icon  = (string) $social['icon'];
                            $s_label_i18n = !empty($social['label']) ? pll__((string) $social['label']) : '';
                            if ($s_label_i18n === '') {
                                if (strpos($s_icon, 'm22 2-7') !== false || stripos($s_url, 't.me') !== false) {
                                    $s_label_i18n = pll__('Telegram');
                                } elseif (strpos($s_icon, 'M16 8a6') !== false || stripos($s_url, 'linkedin') !== false) {
                                    $s_label_i18n = pll__('LinkedIn');
                                } elseif (strpos($s_icon, 'M16 11.37') !== false || stripos($s_url, 'instagram') !== false) {
                                    $s_label_i18n = pll__('Instagram');
                                } elseif (strpos($s_icon, 'M22 16.92') !== false || strpos($s_url, 'tel:') === 0) {
                                    $s_label_i18n = pll__('Phone');
                                } elseif (stripos($s_url, 'facebook') !== false) {
                                    $s_label_i18n = pll__('Facebook');
                                } elseif (stripos($s_url, 'youtube') !== false) {
                                    $s_label_i18n = pll__('YouTube');
                                } else {
                                    $s_label_i18n = sprintf(pll__('Social profile %d'), $social_idx + 1);
                                }
                            }
                            $is_external = (strpos($s_url, 'http') === 0 && strpos($s_url, home_url('/')) !== 0);
                            $rel_attr = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
                            echo '<a href="' . esc_url($s_url) . '"' . $rel_attr . ' aria-label="' . esc_attr($s_label_i18n) . '" class="w-11 h-11 rounded-full flex items-center justify-center text-white bg-primary hover:bg-primary-dark transition-transform hover:-translate-y-1 shadow-sm">';
                            if (strpos($s_icon, '<svg') !== false) {
                                echo '<span aria-hidden="true">' . alsalam_sanitize_inline_svg($s_icon) . '</span>';
                            } else {
                                echo '<img src="' . esc_url(alsalam_fix_asset_url($s_icon)) . '" width="20" height="20" loading="lazy" decoding="async" class="w-5 h-5 invert" alt="" aria-hidden="true" />';
                            }
                            echo '</a>';
                        }
                    }
                }
                ?>
            </div>
        </div>

        <!-- Cols 2 to 5: Links -->
        <?php
        $current_lang = function_exists('pll_current_language') ? pll_current_language() : 'en';
        $suffix       = alsalam_get_lang_suffix();
        $nav_locs     = get_nav_menu_locations();

        $render_footer_col = function($mod_base, $location_base) use ($suffix, $current_lang, $nav_locs) {
            $menu_id = $suffix ? get_theme_mod($mod_base . $suffix) : 0;
            if ($menu_id && empty(wp_get_nav_menu_items($menu_id))) {
                $menu_id = 0;
            }
            $args = [
                'container'   => false,
                'menu_class'  => 'flex flex-col gap-4',
                'walker'      => new Alsalam_Footer_Nav_Walker(),
                'fallback_cb' => false,
            ];
            if ($menu_id) {
                $args['menu'] = $menu_id;
                wp_nav_menu($args);
                return;
            }
            $lang_loc = $location_base . '___' . $current_lang;
            if (!empty($nav_locs[$lang_loc])) {
                $args['theme_location'] = $lang_loc;
                wp_nav_menu($args);
                return;
            }
            $base_menu_id = get_theme_mod($mod_base);
            if ($base_menu_id && !empty(wp_get_nav_menu_items($base_menu_id))) {
                $args['menu'] = $base_menu_id;
                wp_nav_menu($args);
            } elseif (!empty($nav_locs[$location_base])) {
                $args['theme_location'] = $location_base;
                wp_nav_menu($args);
            }
        };
        $footer_columns = [
            [
                'id'       => 'footer-acc-quick',
                'title'    => pll__('Quick Access'),
                'mod_base' => '_alsalam_footer_quick_menu',
                'location' => 'footer_quick_access',
            ],
            [
                'id'       => 'footer-acc-services',
                'title'    => pll__('Services'),
                'mod_base' => '_alsalam_footer_services_menu',
                'location' => 'footer_services',
            ],
            [
                'id'       => 'footer-acc-resources',
                'title'    => pll__('Resources'),
                'mod_base' => '_alsalam_footer_resources_menu',
                'location' => 'footer_resources',
            ],
        ];
        ?>
        <!-- Link Columns: Accordion (closed by default) on mobile < md, balanced 3-col grid on md+, full flush-end alignment on lg+ -->
        <div class="lg:col-span-8 lg:ps-12 min-w-0">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.45fr)_minmax(0,1fr)] gap-0 md:gap-8 lg:gap-10 border-t border-slate-300/60 md:border-t-0">
                <?php foreach ($footer_columns as $col) : ?>
                <div class="footer-acc-item min-w-0 border-b border-slate-300/60 md:border-b-0">
                    <button
                        type="button"
                        class="footer-acc-trigger w-full flex items-center justify-between gap-3 py-4 md:py-0 md:mb-6 text-start md:pointer-events-none cursor-pointer md:cursor-default focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/50 rounded-lg"
                        aria-expanded="false"
                        aria-controls="<?php echo esc_attr($col['id']); ?>"
                    >
                        <h3 class="text-slate-900 font-bold text-base md:text-lg leading-snug"><?php echo esc_html($col['title']); ?></h3>
                        <svg xmlns="http://www.w3.org/2000/svg" class="footer-acc-chevron w-4 h-4 text-slate-600 shrink-0 transition-transform duration-200 md:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div
                        id="<?php echo esc_attr($col['id']); ?>"
                        class="footer-acc-panel grid grid-rows-[0fr] md:grid-rows-[1fr] transition-[grid-template-rows] duration-300 ease-out"
                    >
                        <div class="overflow-hidden">
                            <div class="pb-5 pt-1 md:py-0">
                                <?php $render_footer_col($col['mod_base'], $col['location']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Divider & Policy Links -->
    <div class="relative z-10 max-w-7xl mx-auto px-4">
        <?php
        $policy_menu_id = $suffix ? (int) get_theme_mod('_alsalam_footer_policy_menu' . $suffix) : (int) get_theme_mod('_alsalam_footer_policy_menu');
        if ($policy_menu_id && empty(wp_get_nav_menu_items($policy_menu_id))) {
            $policy_menu_id = 0;
        }
        $policy_loc = !empty($nav_locs['footer___' . $current_lang]) ? 'footer___' . $current_lang : (!empty($nav_locs['footer']) ? 'footer' : '');
        if (!$policy_menu_id && !$policy_loc) {
            $fallback_policy = (int) get_theme_mod('_alsalam_footer_policy_menu');
            if ($fallback_policy && !empty(wp_get_nav_menu_items($fallback_policy))) {
                $policy_menu_id = $fallback_policy;
            }
        }
        if ($policy_menu_id || $policy_loc) :
        ?>
        <div class="flex flex-wrap items-center gap-4 text-xs font-bold text-slate-600 mb-4">
            <?php
            $policy_args = array(
                'container'   => false,
                'menu_class'  => 'flex flex-wrap items-center gap-4',
                'items_wrap'  => '<ul class="%2$s">%3$s</ul>',
                'fallback_cb' => false,
            );
            if ($policy_menu_id) {
                $policy_args['menu'] = $policy_menu_id;
            } else {
                $policy_args['theme_location'] = $policy_loc;
            }
            wp_nav_menu($policy_args);
            ?>
        </div>
        <?php endif; ?>
        <hr class="border-slate-300/50 mb-6" />
    </div>

    <!-- Copyright Pill & Back to Top -->
    <div class="relative z-10 bg-white rounded-[2rem] sm:rounded-full p-3 sm:p-2 px-6 flex flex-col sm:flex-row justify-between items-center shadow-sm max-w-7xl mx-4 lg:mx-auto gap-3 sm:gap-0">
        <div class="hidden sm:block w-10 shrink-0" aria-hidden="true"></div>
        <p class="text-xs md:text-sm text-slate-600 font-medium text-center flex-1">
            <?php 
            $copyright = pll__(get_theme_mod('_alsalam_footer_copyright', 'Copyright © [year] AL-SALAM. All rights reserved.'));
            echo wp_kses_post(str_replace('[year]', alsalam_number(date('Y')), $copyright)); 
            ?>
        </p>
        <?php if (get_theme_mod('_alsalam_footer_scroll_top', '1') === '1') : ?>
        <button id="scrollToTopBtn" class="w-10 h-10 rounded-full bg-slate-900 hover:bg-primary hover:-translate-y-1 hover:shadow-lg text-white flex items-center justify-center shrink-0 cursor-pointer transition-all duration-300 group" aria-label="<?php echo esc_attr(pll__('Back to Top')); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform duration-300 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
            </svg>
        </button>
        <?php else : ?>
        <div class="hidden sm:block w-10 shrink-0" aria-hidden="true"></div>
        <?php endif; ?>
    </div>
</footer>

<script data-no-optimize="1">
    (function() {
        function initFooterWidgets() {
            var btn = document.getElementById('scrollToTopBtn');
            if (btn) {
                btn.addEventListener('click', function() {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // Footer Accordions (mobile < 768px closed by default, always expanded on md+)
            var accTriggers = document.querySelectorAll('.footer-acc-trigger');
            var desktopMq = window.matchMedia('(min-width: 768px)');
            function syncFooterAria() {
                accTriggers.forEach(function(trigger) {
                    var panelId = trigger.getAttribute('aria-controls');
                    var panel = panelId ? document.getElementById(panelId) : null;
                    if (desktopMq.matches) {
                        trigger.setAttribute('aria-expanded', 'true');
                    } else if (panel) {
                        trigger.setAttribute('aria-expanded', panel.classList.contains('grid-rows-[1fr]') ? 'true' : 'false');
                    }
                });
            }
            syncFooterAria();
            if (typeof desktopMq.addEventListener === 'function') {
                desktopMq.addEventListener('change', syncFooterAria);
            }
            accTriggers.forEach(function(trigger) {
                if (trigger.dataset.bound === '1') return;
                trigger.dataset.bound = '1';
                trigger.addEventListener('click', function() {
                    if (desktopMq.matches) return;
                    var panelId = trigger.getAttribute('aria-controls');
                    var panel = panelId ? document.getElementById(panelId) : null;
                    var chevron = trigger.querySelector('.footer-acc-chevron');
                    var isOpen = trigger.getAttribute('aria-expanded') === 'true';
                    trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                    if (panel) {
                        panel.classList.toggle('grid-rows-[0fr]', isOpen);
                        panel.classList.toggle('grid-rows-[1fr]', !isOpen);
                    }
                    if (chevron) {
                        chevron.classList.toggle('rotate-180', !isOpen);
                    }
                });
            });

            // Newsletter Form Handling
            var newsletterForm = document.getElementById('alsalam-newsletter-form');
            var newsletterMsg = document.getElementById('newsletter-form-msg');
            if (!newsletterForm || !newsletterMsg || newsletterForm.dataset.bound === '1') {
                return;
            }
            newsletterForm.dataset.bound = '1';

            var fallbackError = '<?php echo esc_js(pll__("An unexpected error occurred. Please try again.")); ?>';
            var ajaxUrl = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';

            function showNewsletterMessage(text, isSuccess) {
                newsletterMsg.textContent = text;
                newsletterMsg.classList.remove('hidden', 'text-red-600', 'text-teal-700');
                newsletterMsg.classList.add(isSuccess ? 'text-teal-700' : 'text-red-600');
            }

            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(newsletterForm);
                formData.append('action', 'alsalam_submit_newsletter');

                var submitBtn = newsletterForm.querySelector('button[type="submit"]');
                var originalBtnContent = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                    submitBtn.disabled = true;
                }

                newsletterMsg.classList.add('hidden');

                fetch(ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: formData
                })
                .then(function(response) {
                    return response.text();
                })
                .then(function(rawText) {
                    var data = null;
                    try {
                        data = JSON.parse(rawText);
                    } catch (err) {
                        showNewsletterMessage(fallbackError, false);
                        return;
                    }
                    var msg = (data && data.data && data.data.message) ? data.data.message : fallbackError;
                    if (data && data.success) {
                        showNewsletterMessage(msg, true);
                        newsletterForm.reset();
                    } else {
                        showNewsletterMessage(msg, false);
                    }
                })
                .catch(function() {
                    showNewsletterMessage(fallbackError, false);
                })
                .finally(function() {
                    if (submitBtn) {
                        submitBtn.innerHTML = originalBtnContent;
                        submitBtn.disabled = false;
                    }
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initFooterWidgets);
        } else {
            initFooterWidgets();
        }
    })();
</script>

<?php wp_footer(); ?>
</body>
</html>
