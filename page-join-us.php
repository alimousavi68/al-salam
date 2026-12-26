<?php
/**
 * Template Name: Join Us
 * Dedicated Careers & Join Us Page - AL-SALAM
 * Premium modern aesthetics, interactive career intake form, and culture cards.
 * Fully supports RTL/LTR using Tailwind CSS logical properties.
 */

defined('ABSPATH') || exit;

get_header();

$meta = function($key, $default = '') {
    $val = get_post_meta(get_the_ID(), $key, true);
    return $val === '' ? $default : $val;
};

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
    <?php $ju_deco_tr = alsalam_img('top-right-bg.png'); $ju_deco_bl = alsalam_img('bottom-left.png'); ?>
    <img 
      src="<?php echo esc_url($ju_deco_tr); ?>" <?php echo alsalam_img_dim_attrs($ju_deco_tr); ?> decoding="async"
      alt="" 
      class="absolute top-0 end-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
      role="presentation"
    >
    <img 
      src="<?php echo esc_url($ju_deco_bl); ?>" <?php echo alsalam_img_dim_attrs($ju_deco_bl); ?> decoding="async"
      alt="" 
      class="absolute bottom-0 start-0 w-auto h-auto max-w-[65%] lg:max-w-[50%] object-contain pointer-events-none z-[3]" 
      role="presentation"
    >

    <!-- Hero Banner Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center pt-36">
      <!-- Breadcrumbs -->
      <nav aria-label="<?php echo esc_attr(pll__('Breadcrumb')); ?>" class="flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-white/50 tracking-wider uppercase font-sans">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary-light transition-colors duration-200"><?php echo esc_html(pll__('Home')); ?></a>
        <span class="text-white/30 font-light" aria-hidden="true">/</span>
        <span class="text-white/85" aria-current="page"><?php the_title(); ?></span>
      </nav>
      
      <!-- Title -->
      <?php $hero_title = $meta('_alsalam_hero_title') ?: 'Join <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">Our Team</span>'; ?>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight font-heading leading-tight mb-4">
        <?php echo wp_kses_post(pll__($hero_title)); ?>
      </h1>
      
      <!-- Subtitle -->
      <p class="max-w-2xl mx-auto text-base sm:text-lg text-white/70 font-normal leading-relaxed">
        <?php echo wp_kses_post(pll__($meta('_alsalam_hero_subtitle', 'Build your career with Iraq\'s leading sterile pharmaceutical manufacturer. We offer opportunities across R&D, clinical QA, engineering, and commercial operations.'))); ?>
      </p>
    </div>
  </section>
  <?php endif; ?>

  <!-- SECTION 1: WORK CULTURE & BENEFITS CARDS -->
  <section class="py-16 lg:py-20 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      
      <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-xs font-bold tracking-wider text-primary-dark uppercase font-sans mb-3">
          <?php echo esc_html(pll__($meta('_alsalam_joinus_culture_badge', 'Work Culture & Growth'))); ?>
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#071D2C] tracking-tight font-heading leading-tight mb-4">
          <?php echo wp_kses_post(pll__($meta('_alsalam_joinus_culture_title', 'Why Build Your Career with AL-SALAM?'))); ?>
        </h2>
        <p class="text-text-secondary text-sm leading-relaxed">
          <?php echo wp_kses_post(pll__($meta('_alsalam_joinus_culture_desc', 'Join a world-class team of sterile manufacturing specialists, pharmaceutical engineers, and clinical professionals dedicated to setting new benchmarks in Iraq.'))); ?>
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        
        <!-- Card 1: European GMP Environment -->
        <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
              <?php echo alsalam_render_facility_icon('globe', 'w-6 h-6'); ?>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
              <?php echo esc_html(pll__('European GMP Standards')); ?>
            </h3>
            <p class="text-text-secondary text-sm leading-relaxed">
              <?php echo esc_html(pll__('Work alongside international pharmaceutical standards in state-of-the-art Class A/B cleanroom facilities.')); ?>
            </p>
          </div>
        </div>

        <!-- Card 2: Continuous Training -->
        <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
              <?php echo alsalam_render_facility_icon('academic-cap', 'w-6 h-6'); ?>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
              <?php echo esc_html(pll__('Clinical Development')); ?>
            </h3>
            <p class="text-text-secondary text-sm leading-relaxed">
              <?php echo esc_html(pll__('Structured career progression tracks, continuous aseptic technology workshops, and leadership mentorship.')); ?>
            </p>
          </div>
        </div>

        <!-- Card 3: Advanced BFS Automation -->
        <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
              <?php echo alsalam_render_facility_icon('beaker', 'w-6 h-6'); ?>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
              <?php echo esc_html(pll__('Cutting-Edge Tech')); ?>
            </h3>
            <p class="text-text-secondary text-sm leading-relaxed">
              <?php echo esc_html(pll__('Operate automated sterile filling lines, high-containment isolators, and computerized quality assurance systems.')); ?>
            </p>
          </div>
        </div>

        <!-- Card 4: Impact & Purpose -->
        <div class="bg-[#F4F7FE] rounded-[30px] p-8 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 group flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
              <?php echo alsalam_render_facility_icon('heart', 'w-6 h-6'); ?>
            </div>
            <h3 class="text-lg font-bold font-heading text-[#071D2C] mb-2">
              <?php echo esc_html(pll__('Healthcare Impact')); ?>
            </h3>
            <p class="text-text-secondary text-sm leading-relaxed">
              <?php echo esc_html(pll__('Be part of a mission expanding access to parenteral, oncology, and biologic medicines across regional healthcare networks.')); ?>
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- SECTION 2: CAREER APPLICATION FORM -->
  <section class="py-20 lg:py-24 bg-[#F4F7FE] relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      
      <div class="bg-white rounded-[30px] shadow-xl border border-slate-100 p-8 sm:p-12">
        <div class="border-b border-slate-100 pb-6 mb-8 text-center sm:text-start">
          <span class="inline-block rounded-full bg-[#E5F0F6] px-4 py-1.5 text-xs font-bold tracking-wider text-primary-dark uppercase font-sans mb-3">
            <?php echo esc_html(pll__($meta('_alsalam_joinus_form_badge', 'Careers Intake'))); ?>
          </span>
          <h2 class="text-2xl font-extrabold font-heading text-[#071D2C]"><?php echo esc_html(pll__($meta('_alsalam_joinus_form_title', 'Submit Your Profile'))); ?></h2>
          <p class="text-text-secondary text-sm mt-1"><?php echo esc_html(pll__($meta('_alsalam_joinus_form_desc', 'Fill out your credentials below. Our HR and talent acquisition team will evaluate your clinical or technical experience for relevant vacancies.'))); ?></p>
        </div>

        <div id="joinus-form-feedback" role="status" aria-live="polite" class="hidden mb-6 rounded-2xl px-5 py-4 text-sm font-medium border"></div>

        <form id="joinus-form" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="space-y-6">
          <?php wp_nonce_field('alsalam_joinus_submit', 'nonce'); ?>
          <input type="hidden" name="action" value="alsalam_submit_joinus">
          <input type="hidden" name="lang" value="<?php echo esc_attr(function_exists('pll_current_language') ? pll_current_language() : ''); ?>">
          <div class="sr-only" aria-hidden="true">
            <label for="joinus_hp_website">Website Verification</label>
            <input type="text" id="joinus_hp_website" name="alsalam_hp_website" tabindex="-1" autocomplete="off" value="">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Full Name -->
            <div class="flex flex-col gap-2">
              <label for="name" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Full Name *')); ?></label>
              <input type="text" id="name" name="name" required placeholder="<?php echo esc_attr(pll__('e.g. Dr. Sarah Hassan')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>

            <!-- Email Address -->
            <div class="flex flex-col gap-2">
              <label for="email" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Email Address *')); ?></label>
              <input type="email" id="email" name="email" required placeholder="<?php echo esc_attr(pll__('e.g. name@domain.com')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Phone Number -->
            <div class="flex flex-col gap-2">
              <label for="phone" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Phone Number *')); ?></label>
              <input type="tel" id="phone" name="phone" required placeholder="<?php echo esc_attr(pll__('+964 770 123 4567')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>

            <!-- Target Department -->
            <div class="flex flex-col gap-2">
              <label for="department" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Specialized Field / Role *')); ?></label>
              <select id="department" name="department" required class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 appearance-none cursor-pointer">
                <option value="" disabled selected><?php echo esc_html(pll__('Select your specialization...')); ?></option>
                <?php foreach (alsalam_get_joinus_department_options() as $dept_val => $dept_label) : ?>
                <option value="<?php echo esc_attr($dept_val); ?>"><?php echo esc_html(pll__($dept_label)); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Experience Level -->
            <div class="flex flex-col gap-2">
              <label for="experience" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Years of Experience')); ?></label>
              <input type="text" id="experience" name="experience" placeholder="<?php echo esc_attr(pll__('e.g. 5 Years in Cleanroom Operations')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>

            <!-- CV / LinkedIn URL -->
            <div class="flex flex-col gap-2">
              <label for="cv_url" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('CV / LinkedIn Profile URL')); ?></label>
              <input type="text" id="cv_url" name="cv_url" dir="ltr" placeholder="<?php echo esc_attr(pll__('e.g. https://linkedin.com/in/yourprofile')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>
          </div>

          <!-- Cover Note / Credentials Summary -->
          <div class="flex flex-col gap-2">
            <label for="notes" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Qualifications & Cover Note')); ?></label>
            <textarea id="notes" name="notes" rows="4" placeholder="<?php echo esc_attr(pll__('Summarize your medical/technical background, key qualifications, or link to your online portfolio/CV...')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 resize-none"></textarea>
          </div>

          <!-- Submit Button -->
          <div class="pt-4 flex justify-end">
            <button type="submit" class="bg-primary hover:bg-primary-dark active:bg-primary text-white text-sm font-semibold px-8 py-3.5 rounded-full shadow-lg shadow-primary/20 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
              </svg>
              <span><?php echo esc_html(pll__('Submit Application')); ?></span>
            </button>
          </div>

        </form>
      </div>

    </div>
  </section>

</main>

<script data-no-optimize="1">
  (function() {
    function initJoinUsForm() {
      var form = document.getElementById('joinus-form');
      var feedback = document.getElementById('joinus-form-feedback');
      if (!form || form.dataset.bound === '1') return;
      form.dataset.bound = '1';

      var defaultSuccess = '<?php echo esc_js(pll__($meta('_alsalam_joinus_success_alert', 'Thank you! Your career application has been submitted to the AL-SALAM HR team.'))); ?>';
      var defaultError = '<?php echo esc_js(pll__('Something went wrong. Please try again.')); ?>';
      var unexpectedError = '<?php echo esc_js(pll__('An unexpected error occurred. Please try again.')); ?>';
      var sendingLabel = '<?php echo esc_js(pll__('Sending...')); ?>';
      var ajaxUrl = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';

      function showJoinFeedback(message, isError) {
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
            showJoinFeedback(unexpectedError, true);
            return;
          }
          if (data && data.success) {
            form.reset();
            showJoinFeedback((data.data && data.data.message) ? data.data.message : defaultSuccess, false);
          } else {
            showJoinFeedback((data && data.data && data.data.message) ? data.data.message : defaultError, true);
          }
        })
        .catch(function() {
          showJoinFeedback(unexpectedError, true);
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
      document.addEventListener('DOMContentLoaded', initJoinUsForm);
    } else {
      initJoinUsForm();
    }
  })();
</script>

<?php get_footer(); ?>
