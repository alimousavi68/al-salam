<?php 
/**
 * Template Name: Inquiry Page
 * 
 * Dedicated Request Inquiry Page - AL-SALAM
 * B2B / Clinical / Manufacturing & Packaging Partnership Intake Form.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

get_header(); 

$meta = function($key, $default = '') {
    $val = get_post_meta(get_the_ID(), $key, true);
    return $val === '' ? $default : $val;
};

if (!function_exists('alsalam_label')) {
    function alsalam_label($key, $fallback) {
        if (function_exists('pll__')) {
            return pll__($fallback);
        }
        return esc_html__($fallback, 'alsalam');
    }
}

// Fetch live products from `alsalam_product` CPT (active language)
$prod_query_args = [
    'post_type'      => 'alsalam_product',
    'post_status'    => 'publish',
    'posts_per_page' => 50,
    'orderby'        => 'title',
    'order'          => 'ASC',
];
if (function_exists('pll_current_language')) {
    $curr_lang = pll_current_language();
    if (!empty($curr_lang)) {
        $prod_query_args['lang'] = $curr_lang;
    }
}
$live_products = get_posts($prod_query_args);
$productsList  = [];
foreach ($live_products as $prod_post) {
    $productsList[] = ['title' => get_the_title($prod_post->ID)];
}

$selectedProduct     = isset($_GET['product']) ? sanitize_text_field(wp_unslash($_GET['product'])) : '';
$selectedInquiryType = isset($_GET['inquiry_type']) ? sanitize_text_field(wp_unslash($_GET['inquiry_type'])) : '';
$inquiryOptions      = alsalam_get_inquiry_type_options();
$serviceBasedTypes   = alsalam_get_service_inquiry_types();
$isServicePreset     = in_array($selectedInquiryType, $serviceBasedTypes, true);
?>

<main id="main-content" class="flex-grow">
  
  <?php if (get_post_meta(get_the_ID(), '_alsalam_show_hero', true) !== '0') :
      $hero_title    = $meta('_alsalam_hero_title') ?: pll__('Request <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-light to-teal-300">Inquiry</span>');
      $hero_subtitle = $meta('_alsalam_hero_subtitle') ?: pll__('Submit formal product distribution requests, cleanroom API sourcing, or contract manufacturing proposals directly to our operations.');
      get_template_part('template-parts/global/subpage-hero', null, [
          'breadcrumbs' => [
              ['label' => pll__('Home'), 'url' => home_url('/')],
              ['label' => get_the_title(), 'url' => null],
          ],
          'title'    => $hero_title,
          'subtitle' => $hero_subtitle,
      ]);
  endif; ?>

  <section class="py-16 sm:py-20 lg:py-24 bg-[#F4F7FE] relative overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      
      <!-- Stepper Indicator -->
      <div class="max-w-2xl mx-auto mb-10 sm:mb-12">
        <div class="flex items-center justify-between relative">
          <div class="absolute start-0 end-0 top-1/2 h-0.5 bg-slate-200 -translate-y-1/2 z-0"></div>
          <div id="stepper-progress" class="absolute start-0 top-1/2 h-0.5 bg-primary -translate-y-1/2 z-0 transition-all duration-300 w-[50%]"></div>
          
          <button id="step-btn-1" type="button" class="relative z-10 w-10 h-10 rounded-full bg-primary text-white font-bold text-sm flex items-center justify-center border-4 border-white shadow-md focus:outline-none transition-all duration-200">
            1
          </button>
          <button id="step-btn-2" type="button" class="relative z-10 w-10 h-10 rounded-full bg-white text-slate-400 font-bold text-sm flex items-center justify-center border-4 border-slate-100 shadow-sm focus:outline-none transition-all duration-200">
            2
          </button>
        </div>
        <div class="flex justify-between mt-3 text-xs font-bold text-[#071D2C] uppercase tracking-wider">
          <span class="text-primary-dark"><?php echo esc_html($meta('_alsalam_inquiry_step1_badge', pll__('1. Business Profile'))); ?></span>
          <span class="text-slate-400" id="step-label-2"><?php echo esc_html($meta('_alsalam_inquiry_step2_badge', pll__('2. Scope & Specifications'))); ?></span>
        </div>
      </div>

      <!-- Form Wrapper -->
      <div class="bg-white rounded-[30px] shadow-xl border border-slate-100 p-6 sm:p-10 lg:p-12">
        
        <div id="inquiry-form-feedback" role="status" aria-live="polite" class="hidden mb-6 rounded-2xl px-5 py-4 text-sm font-medium border"></div>

        <form id="inquiry-form" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="space-y-8">
          <?php wp_nonce_field('alsalam_inquiry_submit', 'alsalam_inquiry_nonce'); ?>
          <input type="hidden" name="action" value="alsalam_submit_inquiry">
          <input type="hidden" name="lang" value="<?php echo esc_attr(function_exists('pll_current_language') ? pll_current_language() : ''); ?>">
          
          <!-- Honeypot anti-spam field -->
          <div class="sr-only" aria-hidden="true">
            <label for="inquiry_hp_website">Website Verification</label>
            <input type="text" id="inquiry_hp_website" name="alsalam_hp_website" tabindex="-1" autocomplete="off" value="">
          </div>

          <!-- STEP 1 CONTAINER -->
          <div id="step-container-1" class="transition-all duration-300 opacity-100 space-y-6">
            <div class="border-b border-slate-100 pb-4 mb-6">
              <h2 class="text-xl font-bold font-heading text-[#071D2C]"><?php echo esc_html($meta('_alsalam_inquiry_step1_title', pll__('Commercial & Business Profile'))); ?></h2>
              <p class="text-text-secondary text-xs mt-1"><?php echo esc_html($meta('_alsalam_inquiry_step1_desc', pll__('Please provide company credentials for commercial and technical review.'))); ?></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div class="flex flex-col gap-2">
                <label for="company_name" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_company_name', 'Company Name *')); ?></label>
                <input type="text" id="company_name" name="company_name" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_company_placeholder', 'Al-Rafidain Health Distributors')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
              <div class="flex flex-col gap-2">
                <label for="country" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_country', 'Operating Country *')); ?></label>
                <input type="text" id="country" name="country" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_country_placeholder', 'Iraq')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <div class="flex flex-col gap-2">
                <label for="contact_name" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_rep_name', 'Representative Name *')); ?></label>
                <input type="text" id="contact_name" name="contact_name" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_rep_placeholder', 'Dr. Ahmed Ali')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
              <div class="flex flex-col gap-2">
                <label for="job_title" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_job_title', 'Job Title / Role *')); ?></label>
                <input type="text" id="job_title" name="job_title" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_job_placeholder', 'Procurement Director')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
              <div class="flex flex-col gap-2">
                <label for="business_email" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_email', 'Business Email *')); ?></label>
                <input type="email" id="business_email" name="email" required placeholder="<?php echo esc_attr(pll__('e.g. procurement@company.com')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
              <div class="flex flex-col gap-2">
                <label for="phone" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_phone', 'Direct Phone *')); ?></label>
                <input type="tel" id="phone" name="phone" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_phone_placeholder', '+964 770 123 4567')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
              <div class="flex flex-col gap-2">
                <label for="website" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_website', 'Website URL')); ?></label>
                <input type="url" id="website" name="website" placeholder="<?php echo esc_attr(pll__('e.g. https://company.com')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
            </div>

            <div class="flex justify-end pt-4">
              <button type="button" id="next-step-btn" class="bg-primary hover:bg-primary-dark active:bg-primary text-white text-sm font-semibold px-8 py-3.5 rounded-full shadow-lg shadow-primary/20 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer flex items-center gap-2">
                <span><?php echo esc_html(alsalam_label('inquiry_proceed_step2', 'Proceed to Step 2')); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:-scale-x-100">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
              </button>
            </div>
          </div>

          <!-- STEP 2 CONTAINER -->
          <div id="step-container-2" class="hidden transition-all duration-300 opacity-0 space-y-6">
            <div class="border-b border-slate-100 pb-4 mb-6">
              <h2 class="text-xl font-bold font-heading text-[#071D2C]"><?php echo esc_html($meta('_alsalam_inquiry_step2_title', pll__('Inquiry & Technical Scope'))); ?></h2>
              <p class="text-text-secondary text-xs mt-1"><?php echo esc_html($meta('_alsalam_inquiry_step2_desc', pll__('Specify your manufacturing, packaging, or product distribution requirements.'))); ?></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <!-- Inquiry Type Dropdown -->
              <div class="flex flex-col gap-2">
                <label for="inquiry_type" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_type', 'Inquiry Type *')); ?></label>
                <select id="inquiry_type" name="inquiry_type" required class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 appearance-none cursor-pointer">
                  <option value="" disabled <?php echo empty($selectedInquiryType) ? 'selected' : ''; ?>><?php echo esc_html(alsalam_label('inquiry_type_select', 'Select option...')); ?></option>
                  <?php foreach ($inquiryOptions as $opt_val => $opt_label) : ?>
                    <option value="<?php echo esc_attr($opt_val); ?>" <?php selected($selectedInquiryType, $opt_val); ?>>
                      <?php echo esc_html(pll__($opt_label)); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Conditional Product of Interest Dropdown -->
              <div id="product-interest-group" class="flex flex-col gap-2 <?php echo $isServicePreset ? 'hidden' : ''; ?>">
                <label for="product_interest" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('product_interest', 'Product of Interest *')); ?></label>
                <select id="product_interest" name="product_interest" <?php echo $isServicePreset ? '' : 'required'; ?> class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 appearance-none cursor-pointer">
                  <option value="" disabled <?php echo empty($selectedProduct) ? 'selected' : ''; ?>><?php echo esc_html(alsalam_label('inquiry_select_product', 'Select product...')); ?></option>
                  <option value="all" <?php echo ($selectedProduct === 'all') ? 'selected' : ''; ?>><?php echo esc_html(alsalam_label('inquiry_multiple_products', 'Multiple Products / General Order')); ?></option>
                  <option value="Contract Service" <?php echo $isServicePreset ? 'selected' : ''; ?>><?php echo esc_html(pll__('Facility / Service Partnership')); ?></option>
                  <?php foreach ($productsList as $p) : ?>
                    <option value="<?php echo esc_attr($p['title']); ?>" <?php echo ($p['title'] === $selectedProduct) ? 'selected' : ''; ?>>
                      <?php echo esc_html($p['title']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Conditional Service / Dosage Scope Field -->
              <div id="service-scope-group" class="flex flex-col gap-2 <?php echo $isServicePreset ? '' : 'hidden'; ?>">
                <label for="service_scope" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(pll__('Dosage Format / Service Scope')); ?></label>
                <input type="text" id="service_scope" name="service_scope" placeholder="<?php echo esc_attr(pll__('e.g. Oncology Tablets, PFS / Vials, Vial Secondary Packaging')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
              </div>
            </div>

            <!-- Estimated Volume -->
            <div class="flex flex-col gap-2">
              <label for="volume" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_volume', 'Estimated Annual Volume Needs (Units)')); ?></label>
              <input type="text" id="volume" name="volume"
                     data-placeholder-default="<?php echo esc_attr(alsalam_label('inquiry_volume_placeholder', 'e.g. 500,000 infusion bottles')); ?>"
                     data-placeholder-service="<?php echo esc_attr(pll__('e.g. Batch size, annual unit forecast, or packaging volume')); ?>"
                     placeholder="<?php echo $isServicePreset ? esc_attr(pll__('e.g. Batch size, annual unit forecast, or packaging volume')) : esc_attr(alsalam_label('inquiry_volume_placeholder', 'e.g. 500,000 infusion bottles')); ?>"
                     class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200">
            </div>

            <!-- Specifications Message -->
            <div class="flex flex-col gap-2">
              <label for="specifications" class="text-xs font-bold text-[#071D2C] uppercase tracking-wider"><?php echo esc_html(alsalam_label('inquiry_specs', 'Technical Specs / Message *')); ?></label>
              <textarea id="specifications" name="specifications" rows="5" required placeholder="<?php echo esc_attr(alsalam_label('inquiry_specs_placeholder', 'Outline formulation requirements, containment/packaging specs, or delivery terms...')); ?>" class="w-full bg-[#F4F7FE] border border-slate-200/80 rounded-2xl px-5 py-3.5 text-sm text-text-primary placeholder-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all duration-200 resize-none"></textarea>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-4 pt-4">
              <button type="button" id="back-step-btn" class="bg-slate-100 hover:bg-slate-200 active:bg-slate-100 text-slate-800 text-sm font-semibold px-8 py-3.5 rounded-full transition-all duration-200 cursor-pointer flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:rotate-180">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span><?php echo esc_html(alsalam_label('inquiry_back_step1', 'Back to Step 1')); ?></span>
              </button>

              <button type="submit" class="bg-primary hover:bg-primary-dark active:bg-primary text-white text-sm font-semibold px-8 py-3.5 rounded-full shadow-lg shadow-primary/20 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?php echo esc_html(alsalam_label('inquiry_submit_btn', 'Submit B2B Inquiry')); ?></span>
              </button>
            </div>
          </div>

        </form>

      </div>
    </div>
  </section>

</main>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const step1 = document.getElementById('step-container-1');
    const step2 = document.getElementById('step-container-2');
    const nextBtn = document.getElementById('next-step-btn');
    const backBtn = document.getElementById('back-step-btn');
    const stepBtn2 = document.getElementById('step-btn-2');
    const stepLabel2 = document.getElementById('step-label-2');
    const stepperProgress = document.getElementById('stepper-progress');
    const form = document.getElementById('inquiry-form');
    const feedback = document.getElementById('inquiry-form-feedback');

    const inquiryTypeSelect = document.getElementById('inquiry_type');
    const productGroup = document.getElementById('product-interest-group');
    const productSelect = document.getElementById('product_interest');
    const scopeGroup = document.getElementById('service-scope-group');
    const volumeInput = document.getElementById('volume');
    const serviceTypes = <?php echo wp_json_encode($serviceBasedTypes); ?>;

    function showFeedback(message, isError) {
      if (!feedback) return;
      feedback.textContent = message;
      feedback.classList.remove('hidden', 'bg-red-50', 'border-red-200', 'text-red-700', 'bg-teal-50', 'border-teal-200', 'text-teal-800');
      if (isError) {
        feedback.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
      } else {
        feedback.classList.add('bg-teal-50', 'border-teal-200', 'text-teal-800');
      }
      feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideFeedback() {
      if (feedback) feedback.classList.add('hidden');
    }

    function syncInquiryMode() {
      if (!inquiryTypeSelect) return;
      const isService = serviceTypes.indexOf(inquiryTypeSelect.value) !== -1;
      if (isService) {
        if (productGroup) productGroup.classList.add('hidden');
        if (productSelect) {
          productSelect.removeAttribute('required');
          if (!productSelect.value) productSelect.value = 'Contract Service';
        }
        if (scopeGroup) scopeGroup.classList.remove('hidden');
        if (volumeInput && volumeInput.dataset.placeholderService) {
          volumeInput.placeholder = volumeInput.dataset.placeholderService;
        }
      } else {
        if (productGroup) productGroup.classList.remove('hidden');
        if (productSelect) productSelect.setAttribute('required', 'required');
        if (scopeGroup) scopeGroup.classList.add('hidden');
        if (volumeInput && volumeInput.dataset.placeholderDefault) {
          volumeInput.placeholder = volumeInput.dataset.placeholderDefault;
        }
      }
    }

    if (inquiryTypeSelect) {
      inquiryTypeSelect.addEventListener('change', syncInquiryMode);
      syncInquiryMode();
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        hideFeedback();
        const companyName = document.getElementById('company_name').value.trim();
        const country = document.getElementById('country').value.trim();
        const contactName = document.getElementById('contact_name').value.trim();
        const jobTitle = document.getElementById('job_title').value.trim();
        const emailEl = document.getElementById('business_email');
        const emailVal = emailEl ? emailEl.value.trim() : '';
        const phone = document.getElementById('phone').value.trim();

        if (!companyName || !country || !contactName || !jobTitle || !emailVal || !phone) {
          showFeedback('<?php echo esc_js(alsalam_label('inquiry_step1_validation', 'Please fill out all required fields marked with * on Step 1.')); ?>', true);
          return;
        }
        if (emailEl && !emailEl.checkValidity()) {
          showFeedback('<?php echo esc_js(pll__('Please provide a valid email address.')); ?>', true);
          return;
        }

        step1.classList.add('hidden');
        step1.classList.remove('opacity-100');
        step2.classList.remove('hidden');
        setTimeout(() => step2.classList.add('opacity-100'), 50);

        stepBtn2.classList.add('bg-primary', 'text-white');
        stepBtn2.classList.remove('bg-white', 'text-slate-400', 'border-slate-100');
        stepLabel2.classList.add('text-primary-dark');
        stepLabel2.classList.remove('text-slate-400');
        stepperProgress.classList.add('w-full');
        stepperProgress.classList.remove('w-[50%]');
      });
    }

    if (backBtn) {
      backBtn.addEventListener('click', () => {
        hideFeedback();
        step2.classList.add('hidden');
        step2.classList.remove('opacity-100');
        step1.classList.remove('hidden');
        setTimeout(() => step1.classList.add('opacity-100'), 50);

        stepBtn2.classList.remove('bg-primary', 'text-white');
        stepBtn2.classList.add('bg-white', 'text-slate-400', 'border-slate-100');
        stepLabel2.classList.remove('text-primary-dark');
        stepLabel2.classList.add('text-slate-400');
        stepperProgress.classList.remove('w-full');
        stepperProgress.classList.add('w-[50%]');
      });
    }

    if (form) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        hideFeedback();
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        const formData = new FormData(form);
        fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            form.reset();
            if (backBtn) backBtn.click();
            showFeedback(data.data.message || '<?php echo esc_js($meta('_alsalam_inquiry_success_alert', pll__('Thank you! Your commercial inquiry has been registered. Our procurement team will review your business credentials.'))); ?>', false);
          } else {
            showFeedback((data.data && data.data.message) ? data.data.message : '<?php echo esc_js(pll__('Something went wrong. Please try again.')); ?>', true);
          }
        })
        .catch(() => {
          showFeedback('<?php echo esc_js(pll__('An unexpected error occurred. Please try again.')); ?>', true);
        })
        .finally(() => {
          if (submitBtn) submitBtn.disabled = false;
        });
      });
    }
  });
</script>

<?php get_footer(); ?>
