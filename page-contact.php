<?php 
/**
 * Template Name: Contact Us
 * Dedicated Contact Us Page - AL-SALAM
 * Premium modern aesthetics, interactive styled form, and info cards.
 * Fully supports RTL/LTR using Tailwind CSS logical properties.
 */

defined('ABSPATH') || exit;

get_header(); 

$c_defaults = alsalam_get_default_contact_info();
$meta = function($key) {
    return get_post_meta(get_the_ID(), $key, true);
};

// Check if Hero should be shown
$show_hero = $meta('_alsalam_show_hero') !== '0';
?>

  <!-- Main Content Layout -->
  <main id="main-content" class="flex-grow">
    
    <?php if ($show_hero): ?>
    <!-- SUBPAGE HERO / BANNER -->
    <section class="relative bg-[#041424] min-h-[400px] flex flex-col justify-end pb-16 overflow-hidden">
      
      <!-- Layer 1: Teal/Slate gradient overlay with glassmorphism matching homepage hero -->
      <div class="absolute inset-0 z-[1] bg-gradient-to-tr from-[#041424]/95 via-[#05293b]/80 to-[#0a3d3f]/55 backdrop-blur-[2px]"></div>
      <div class="absolute inset-0 z-[2] bg-primary/10 backdrop-blur-sm"></div>

      <!-- Layer 2: Decoration PNG Images matching homepage hero -->
      <?php $ct_deco_tr = alsalam_img('top-right-bg.png'); $ct_deco_bl = alsalam_img('bottom-left.png'); ?>
      <img 
        src="<?php echo esc_url($ct_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($ct_deco_tr); ?> decoding="async"
        alt="" 
        class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
        role="presentation"
      >
      <img 
        src="<?php echo esc_url($ct_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($ct_deco_bl); ?> decoding="async"
        alt="" 
        class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
        role="presentation"
      >

      <!-- Hero Banner Content -->
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-36">
        <!-- Breadcrumbs -->
        <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
          <a href="<?php echo home_url('/'); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
          <span class="text-white/30 font-light" aria-hidden="true">/</span>
          <span class="text-white/85" aria-current="page"><?php the_title(); ?></span>
        </nav>
        
        <!-- Title -->
        <?php $hero_title = $meta('_alsalam_hero_title') ?: 'Get in <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">Touch</span>'; ?>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight font-heading leading-tight mb-4">
          <?php echo wp_kses_post(pll__($hero_title)); ?>
        </h1>
        
        <!-- Subtitle -->
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-white/70 font-normal leading-relaxed">
          <?php 
          $subtitle = $meta('_alsalam_hero_subtitle');
          echo wp_kses_post(pll__($subtitle ?: 'Have questions about our sterile manufacturing capabilities, product distribution, or regulatory compliance? Reach out to our teams.')); 
          ?>
        </p>
      </div>
    </section>
    <?php endif; ?>

    <!-- SECTION 1: CONTACT INFORMATION CARDS -->
    <section class="py-16 lg:py-20 bg-white relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          
          <!-- Card 1: Facility Location -->
          <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                <?php echo alsalam_render_facility_icon('map-point', 'w-6 h-6'); ?>
              </div>
              <h2 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_facility_title') ?: $c_defaults['facility_title'])); ?>
              </h2>
              <p class="text-text-secondary text-sm leading-relaxed mb-4">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_facility_desc') ?: $c_defaults['facility_desc'])); ?>
              </p>
            </div>
            <?php $map_direct_url = $meta('_alsalam_contact_map_url') ?: $c_defaults['map_url']; ?>
            <a href="<?php echo esc_url($map_direct_url); ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-primary hover:text-primary-dark tracking-wider uppercase inline-flex items-center gap-1.5 transition-colors duration-200">
              <span><?php echo esc_html(pll__('Open in Maps')); ?></span>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 rtl:-scale-x-100">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
              </svg>
            </a>
          </div>

          <!-- Card 2: Phone Numbers -->
          <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                <?php echo alsalam_render_facility_icon('phone', 'w-6 h-6'); ?>
              </div>
              <h2 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_phone_title') ?: $c_defaults['phone_title'])); ?>
              </h2>
              <p class="text-text-secondary text-sm leading-relaxed mb-4">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_phone_desc') ?: $c_defaults['phone_desc'])); ?>
              </p>
            </div>
            <div class="flex flex-col gap-1 items-start">
              <?php 
              $phones = array_filter((array) get_post_meta(get_the_ID(), '_alsalam_contact_phones', true), function($p) {
                  return trim((string) $p) !== '';
              });
              if (!empty($phones)) :
                  foreach ($phones as $phone) : 
              ?>
              <a href="tel:<?php echo esc_attr(str_replace(' ', '', $phone)); ?>" dir="ltr" class="text-sm font-bold text-[#071D2C] hover:text-primary transition-colors inline-block text-left"><?php echo esc_html($phone); ?></a>
              <?php endforeach; else : ?>
              <span class="text-xs font-medium text-slate-500"><?php echo esc_html(pll__('Direct phone lines will be updated shortly.')); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Card 3: Email Channels -->
          <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                <?php echo alsalam_render_facility_icon('email', 'w-6 h-6'); ?>
              </div>
              <h2 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_email_title') ?: $c_defaults['email_title'])); ?>
              </h2>
              <p class="text-text-secondary text-sm leading-relaxed mb-4">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_email_desc') ?: $c_defaults['email_desc'])); ?>
              </p>
            </div>
            <div class="flex flex-col gap-1">
              <?php 
              $emails = array_filter((array) get_post_meta(get_the_ID(), '_alsalam_contact_emails', true), function($e) {
                  return trim((string) $e) !== '';
              });
              if (empty($emails)) $emails = $c_defaults['emails'];
              foreach ($emails as $email): 
              ?>
              <a href="mailto:<?php echo esc_attr($email); ?>" class="text-sm font-bold text-[#071D2C] hover:text-primary transition-colors break-words"><?php echo esc_html($email); ?></a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Card 4: Hours of Operation -->
          <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                <?php echo alsalam_render_facility_icon('clock', 'w-6 h-6'); ?>
              </div>
              <h2 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_hours_title') ?: $c_defaults['hours_title'])); ?>
              </h2>
              <p class="text-text-secondary text-sm leading-relaxed mb-4">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_hours_desc') ?: $c_defaults['hours_desc'])); ?>
              </p>
            </div>
            <div>
              <p class="text-sm font-bold text-[#071D2C]"><?php echo wp_kses_post(pll__($meta('_alsalam_contact_hours_val') ?: $c_defaults['hours_val'])); ?></p>
              <p class="text-xs text-text-secondary"><?php echo wp_kses_post(pll__($meta('_alsalam_contact_hours_closed') ?: $c_defaults['hours_closed'])); ?></p>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- SECTION 2: CONTACT FORM & INTERACTIVE MAP -->
    <section class="py-20 lg:py-24 bg-[#EAF3F5] relative overflow-hidden">
      <!-- Background Decorative Blur Blob -->
      <div class="absolute top-1/2 start-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[130px] pointer-events-none z-0"></div>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">
          
          <!-- Column 1: Interactive Contact Form (7 cols on desktop) -->
          <div class="lg:col-span-7 bg-white rounded-[30px] p-8 sm:p-10 shadow-xl border border-slate-100 flex flex-col justify-between">
            <div>
              <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-sm font-semibold tracking-wide text-slate-800 font-sans mb-4">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_form_badge') ?: $c_defaults['form_badge'])); ?>
              </span>
              <h2 class="text-2xl sm:text-3xl font-extrabold text-[#071D2C] tracking-tight mb-2 font-heading leading-tight">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_form_title') ?: $c_defaults['form_title'])); ?>
              </h2>
              <p class="text-[#3A3A3A] text-sm leading-relaxed mb-8">
                <?php echo wp_kses_post(pll__($meta('_alsalam_contact_form_desc') ?: $c_defaults['form_desc'])); ?>
              </p>
              
              <!-- Contact Form -->
              <div id="contact-form-feedback" role="status" aria-live="polite" class="hidden mb-6 rounded-2xl px-5 py-4 text-sm font-medium border"></div>
              <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="space-y-6" id="contact-form">
                <?php wp_nonce_field('alsalam_contact_submit', 'nonce'); ?>
                <input type="hidden" name="action" value="alsalam_submit_contact">
                <input type="hidden" name="lang" value="<?php echo esc_attr(function_exists('pll_current_language') ? pll_current_language() : ''); ?>">
                <div class="sr-only" aria-hidden="true">
                  <label for="contact_hp_website">Website Verification</label>
                  <input type="text" id="contact_hp_website" name="alsalam_hp_website" tabindex="-1" autocomplete="off" value="">
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                  <!-- Name Input -->
                  <div class="flex flex-col gap-2">
                    <label for="name" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Full Name')); ?></label>
                    <input 
                      type="text" 
                      id="name" 
                      name="name" 
                      required 
                      placeholder="<?php echo esc_attr(pll__('Full Name')); ?>" 
                      class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200"
                    >
                  </div>
                  <!-- Email Input -->
                  <div class="flex flex-col gap-2">
                    <label for="email" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Email Address')); ?></label>
                    <input 
                      type="email" 
                      id="email" 
                      name="email" 
                      required 
                      placeholder="<?php echo esc_attr(pll__('Email Address')); ?>" 
                      class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200"
                    >
                  </div>
                </div>

                <!-- Subject Input -->
                <div class="flex flex-col gap-2">
                  <label for="subject" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Subject')); ?></label>
                  <input 
                    type="text" 
                    id="subject" 
                    name="subject" 
                    required 
                    placeholder="<?php echo esc_attr(pll__('Subject')); ?>" 
                    class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200"
                  >
                </div>

                <!-- Message Input -->
                <div class="flex flex-col gap-2">
                  <label for="message" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Message')); ?></label>
                  <textarea 
                    id="message" 
                    name="message" 
                    rows="5" 
                    required 
                    placeholder="<?php echo esc_attr(pll__('Message')); ?>" 
                    class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 resize-none"
                  ></textarea>
                </div>

                <!-- Submit Button -->
                <button 
                  type="submit" 
                  class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark active:bg-primary text-white text-sm font-semibold px-8 py-4 rounded-full shadow-lg shadow-primary/20 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer"
                >
                  <?php echo alsalam_render_facility_icon('plain', 'w-4 h-4 shrink-0 rtl:-scale-x-100'); ?>
                  <span><?php echo esc_html(pll__('Send Message')); ?></span>
                </button>
              </form>
            </div>
          </div>

          <!-- Column 2: Styled Map / Graphic (5 cols on desktop) -->
          <?php $map_embed_url = $meta('_alsalam_contact_map_embed_url') ?: $c_defaults['map_embed_url']; ?>
          <div class="lg:col-span-5 relative w-full rounded-[30px] overflow-hidden isolate shadow-xl min-h-[380px] lg:min-h-full bg-background-dark flex flex-col justify-between">
            <!-- Dark Styled Map Card (default view, zero iframe compositing artifacts) -->
            <div class="relative flex-1 flex flex-col justify-between p-8 z-10 min-h-[380px]">
              <!-- Grid background effect -->
              <div class="absolute inset-0 bg-[linear-gradient(to_right,#082032_1px,transparent_1px),linear-gradient(to_bottom,#082032_1px,transparent_1px)] bg-[size:3rem_3rem] opacity-40 pointer-events-none"></div>

              <!-- Top Content: Badge & Title -->
              <div class="relative z-20">
                <span class="inline-block rounded-full bg-white/10 border border-white/10 px-3.5 py-1 text-[11px] font-bold tracking-wider text-primary-light uppercase font-sans mb-3">
                  <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_badge') ?: $c_defaults['map_badge'])); ?>
                </span>
                <h2 class="text-xl font-bold font-heading text-white">
                  <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_title') ?: $c_defaults['map_title'])); ?>
                </h2>
                <p class="text-white/70 text-xs mt-1 leading-relaxed">
                  <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_desc') ?: $c_defaults['map_desc'])); ?>
                </p>
              </div>

              <!-- Center Map Marker with pulsing ring + Click-to-Load Interactive Map button -->
              <div class="relative z-20 my-8 flex flex-col items-center">
                <div class="relative flex items-center justify-center w-12 h-12">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-9 w-9 bg-primary-light flex items-center justify-center text-[#071D2C] shadow-lg">
                    <?php echo alsalam_render_facility_icon('map-point', 'w-5 h-5'); ?>
                  </span>
                </div>
                <div class="mt-3 bg-[#071D2C]/90 backdrop-blur-md border border-white/10 rounded-xl px-4 py-3 shadow-2xl text-center">
                  <p class="text-xs font-bold text-white font-heading"><?php echo esc_html(pll__($meta('_alsalam_contact_map_pin_title') ?: $c_defaults['map_pin_title'])); ?></p>
                  <p class="text-[11px] text-primary-light font-medium mt-0.5"><?php echo esc_html(pll__($meta('_alsalam_contact_map_pin_sub') ?: $c_defaults['map_pin_sub'])); ?></p>
                </div>
                <?php if (!empty($map_embed_url)) : ?>
                <button
                  type="button"
                  id="contact-map-open-btn"
                  data-map-src="<?php echo esc_url($map_embed_url); ?>"
                  class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-primary border border-white/20 hover:border-primary px-5 py-2 text-xs font-semibold text-white transition-colors duration-200 cursor-pointer"
                >
                  <?php echo alsalam_render_facility_icon('map-point', 'w-3.5 h-3.5 shrink-0'); ?>
                  <span><?php echo esc_html(pll__('Open in Maps')); ?></span>
                </button>
                <?php endif; ?>
              </div>

              <!-- Bottom Content: Coordinates & details -->
              <div class="relative z-20 flex justify-between items-end gap-4 border-t border-white/10 pt-5">
                <div>
                  <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">
                    <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_coords') ?: $c_defaults['map_coords'])); ?>
                  </p>
                  <p dir="ltr" class="text-xs font-semibold text-white/90 font-sans mt-0.5 text-start"><?php echo esc_html($meta('_alsalam_contact_map_coords_val') ?: $c_defaults['map_coords_val']); ?></p>
                </div>
                <div class="text-end">
                  <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest font-sans">
                    <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_gmp') ?: $c_defaults['map_gmp'])); ?>
                  </p>
                  <p class="text-xs font-semibold text-primary-light font-sans mt-0.5">
                    <?php echo wp_kses_post(pll__($meta('_alsalam_contact_map_classa') ?: $c_defaults['map_classa'])); ?>
                  </p>
                </div>
              </div>
            </div>

            <!-- Click-to-load clean Google Maps overlay (no invert filter compositing bug) -->
            <div id="contact-map-frame-wrap" class="hidden absolute inset-0 z-30 bg-slate-900 rounded-[30px] overflow-hidden">
              <button
                type="button"
                id="contact-map-close-btn"
                aria-label="<?php echo esc_attr(pll__('Close')); ?>"
                class="absolute top-4 end-4 z-40 w-9 h-9 rounded-full bg-background-dark/90 hover:bg-primary text-white border border-white/20 flex items-center justify-center shadow-lg transition-colors cursor-pointer"
              >
                <span aria-hidden="true" class="text-lg leading-none">×</span>
              </button>
              <iframe
                id="contact-map-iframe"
                src=""
                class="w-full h-full border-0 block"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="AL-SALAM Plant Map"
              ></iframe>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <script data-no-optimize="1">
    (function() {
      function initContactForm() {
        var form = document.getElementById('contact-form');
        var feedback = document.getElementById('contact-form-feedback');
        if (!form || form.dataset.bound === '1') return;
        form.dataset.bound = '1';

        var defaultSuccess = '<?php echo esc_js(pll__('Thank you! Your message has been sent successfully to the AL-SALAM relations team.')); ?>';
        var defaultError = '<?php echo esc_js(pll__('Something went wrong. Please try again.')); ?>';
        var unexpectedError = '<?php echo esc_js(pll__('An unexpected error occurred. Please try again.')); ?>';
        var sendingLabel = '<?php echo esc_js(pll__('Sending...')); ?>';
        var ajaxUrl = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';

        function showContactFeedback(message, isError) {
          if (!feedback) return;
          feedback.textContent = message;
          feedback.classList.remove('hidden', 'bg-red-50', 'border-red-200', 'text-red-700', 'bg-teal-50', 'border-teal-200', 'text-teal-800');
          feedback.classList.add(isError ? 'bg-red-50' : 'bg-teal-50', isError ? 'border-red-200' : 'border-teal-200', isError ? 'text-red-700' : 'text-teal-800');
          feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        form.addEventListener('submit', function(e) {
          e.preventDefault();
          if (feedback) feedback.classList.add('hidden');
          var submitBtn = form.querySelector('button[type="submit"]');
          var btnSpan = submitBtn ? submitBtn.querySelector('span') : null;
          var origText = btnSpan ? btnSpan.textContent : '';
          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-70', 'cursor-wait');
          }
          if (btnSpan) btnSpan.textContent = sendingLabel;

          var formData = new FormData(form);
          fetch(ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
          })
          .then(function(res) { return res.text(); })
          .then(function(rawText) {
            var data = null;
            try {
              data = JSON.parse(rawText);
            } catch (err) {
              showContactFeedback(unexpectedError, true);
              return;
            }
            if (data && data.success) {
              form.reset();
              showContactFeedback((data.data && data.data.message) ? data.data.message : defaultSuccess, false);
            } else {
              showContactFeedback((data && data.data && data.data.message) ? data.data.message : defaultError, true);
            }
          })
          .catch(function() {
            showContactFeedback(unexpectedError, true);
          })
          .finally(function() {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.classList.remove('opacity-70', 'cursor-wait');
            }
            if (btnSpan) btnSpan.textContent = origText;
          });
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initContactForm);
      } else {
        initContactForm();
      }

      // Click-to-load interactive map overlay
      function initContactMap() {
        var openBtn = document.getElementById('contact-map-open-btn');
        var closeBtn = document.getElementById('contact-map-close-btn');
        var wrap = document.getElementById('contact-map-frame-wrap');
        var iframe = document.getElementById('contact-map-iframe');
        if (!openBtn || !wrap || !iframe) return;
        openBtn.addEventListener('click', function() {
          var src = openBtn.getAttribute('data-map-src');
          if (src && !iframe.getAttribute('src')) {
            iframe.setAttribute('src', src);
          }
          wrap.classList.remove('hidden');
        });
        if (closeBtn) {
          closeBtn.addEventListener('click', function() {
            wrap.classList.add('hidden');
          });
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initContactMap);
      } else {
        initContactMap();
      }
    })();
  </script>

<?php get_footer(); ?>
