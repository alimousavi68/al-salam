# AL-SALAM Pharmaceutical WordPress Theme (`alsalam-theme`)

Custom trilingual (`EN` LTR / `AR` & `FA` RTL) WordPress theme for **AL-SALAM Pharmaceutical Company**, built with Tailwind CSS, GSAP, Swiper, Polylang, and Rank Math SEO.

## Architecture Overview

### Two-Tier Content Model (Products vs. Manufacturing Pillars)
- **Commercial Drug SKUs (`alsalam_product` + `product_cat` taxonomy)**
   - Used strictly for finished commercial formulations (sterile parenteral IV products across `EN`, `AR`, and `FA` under `Parenteral Solutions` / `المحاليل الوريدية` / `محلول‌های تزریقی`).
   - Category archive template: `taxonomy-product_cat.php`. Uses `'has_archive' => false` so `/products/` and its localized counterparts render `page-products.php`.
   - Company Gallery (`alsalam_gallery` + `gallery_cat` taxonomy) uses `'has_archive' => false` and `'rewrite' => ['slug' => 'gallery']` with `taxonomy-gallery_cat.php` and single-post multi-image carousel + fullscreen lightbox in `single-alsalam_gallery.php`.
2. **Manufacturing & Service Pillars (`Services` Overview + Reusable Capability Pages)**
   - Parent overview template: `page-capabilities.php` (`/services/` EN, localized AR/FA slugs).
   - Child capability template: `page-capability.php` supporting:
     - Parenteral & IV Manufacturing (`/services/parenteral-manufacturing/`)
     - Anticancer Manufacturing (`/services/anticancer-manufacturing/`)
     - Biosimilar Manufacturing (`/services/biosimilar-manufacturing/`)
     - Secondary Packaging (`/services/secondary-packaging/`)
   - Optional `product_cat` linking connects a capability page to published SKUs if a category grows into commercial product lines.

### Key Theme Modules (`includes/`)
- `setup.php` — Theme supports (`title-tag`, `post-thumbnails`), menus (`primary`, `footer_quick_access`, `footer_services`, `footer_resources`), i18n textdomain (`alsalam`).
- `enqueue.php` — Local compiled `assets/css/tailwind.css`, custom styles, Swiper, GSAP, and localized script variables (`alsalamAjax`).
- `helpers.php` — Asset URL helpers (`alsalam_resolve_theme_asset()`, `alsalam_get_post_image_url()`, `alsalam_prefer_webp()`), AJAX/Polylang helpers (`alsalam_translate()`, `alsalam_localize_url()`, `alsalam_get_lang_suffix()`), and contact/about default helpers.
- `facility-icons.php` — Allowlisted inline SVG registry (`alsalam_get_facility_icons()`, `alsalam_render_facility_icon()`), capability query helpers, and shared option registries (`alsalam_get_inquiry_type_options()`, `alsalam_get_service_inquiry_types()`, `alsalam_get_joinus_department_options()`).
- `page-metaboxes.php` — Shared Subpage Hero banner settings tab (`eyebrow`, `title`, `subtitle`) + template-specific metabox routing.
- `capability-metaboxes.php` — Structured array metabox panels for `page-capability.php` (KPIs, ordered sections with `editorial` / `cards_grid` / `dark_spotlight` / `split_bullets` layouts, specification `<dl>` rows, engineering partners, optional `product_cat`, and pre-selected Inquiry CTA). Auto-compiles structured clean HTML into `post_content` on save for native WordPress Search (`?s=`) and Rank Math content analysis.
- `navigation-walker.php` — `Alsalam_Nav_Walker` (accessible desktop dropdowns via hover + click + Escape + ARIA), `Alsalam_Mobile_Nav_Walker` (accordion submenus with >=44px touch targets), and `Alsalam_Footer_Nav_Walker`.
- `customizer.php` & `includes/customizer/` — Accordion Customizer controls (`Hero`, `About`, `Capabilities & Services`, `Infrastructure`, `Products`, `Why Choose Us`, `Testimonials`, `Marquee`, `Footer`, `Polylang`).
- `inbox-system.php` — `alsalam_message` CPT inbox and AJAX form handlers (`alsalam_submit_contact`, `alsalam_submit_inquiry`, `alsalam_submit_joinus`, `alsalam_submit_newsletter`) with nonce verification, honeypot (`alsalam_hp_website`), and IP transient rate limiting (max 5 requests per 15 minutes).
- `polylang-strings.php` — Polylang UI & Customizer string registration (`AL-SALAM UI`, `AL-SALAM Settings`, `AL-SALAM Dynamic Lists`).
- `cpt-metaboxes.php` — Product specs metabox + Gallery details and multi-image album picker (`_alsalam_gallery_images`).
- `security.php` — Nonce validation helper plus XML-RPC disable, REST users endpoint restriction, `wp_generator` removal, and author archive redirect.

## Template Highlights
- `template-parts/global/subpage-hero.php` — Shared dark subpage hero banner with breadcrumb trail, eyebrow, H1, optional pills/KPIs, and safe fallback if `_alsalam_inner_header_bg` references a missing file.
- `template-parts/front-page/capabilities.php` — 4-card Capabilities & Services section on `front-page.php`.
- `search.php` & `404.php` — Built over `subpage-hero.php` on the light `#F4F7FE` page palette.
- `page-inquiry.php` — Multi-step B2B inquiry form with required business email, live `alsalam_product` dropdown, `?inquiry_type=` prefill, and conditional dosage/service scope field.
- `page-join-us.php` — Careers application form updated with Oncology (`OEB-5`), Biologics & Biosimilars, and Secondary Packaging departments.

## CSS Build (Tailwind CLI)
> Note: Use `node ./node_modules/tailwindcss/lib/cli.js` directly instead of `npm run build` if `.bin/tailwindcss` symlink is broken.

```bash
cd wp-content/themes/alsalam-theme
node ./node_modules/tailwindcss/lib/cli.js -c ./tailwind.config.js -i ./assets/css/input.css -o ./assets/css/tailwind.css --minify
```

> **Production Archive Exclusions:** Keep `.git/` and `node_modules/` in local source control/development only, and exclude them (along with `package.json`, `package-lock.json`, `tailwind.config.js`, `assets/css/input.css`, and `wp-content/litespeed/`) when creating a deployment `.zip`.

## SEO & Multilingual Setup
- **Rank Math SEO** (`seo-by-rank-math`): Active with XML Sitemap (`/sitemap_index.xml`), Organization Knowledge Graph metadata, and localized SEO titles/descriptions across Home, Services, Capabilities, Core Pages, and category archives.
- **Polylang**: Full `EN` (`LTR`), `AR` (`RTL`), and `FA` (`RTL`) page translations, primary/footer menu synchronization, language-suffixed Customizer theme mods, and `PLL_MO` string dictionaries (plus AJAX language translation via `alsalam_translate()`).

## Security & Operations Notes
- All files under `includes/` and `template-parts/` enforce `defined('ABSPATH') || exit;`.
- Dynamic data is escaped on output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) and sanitized on input.
- Forms save directly to WordPress Inbox (`alsalam_message`) and dispatch dynamic `wp_mail()` notifications to `admin_email` (logged via `_alsalam_mail_*` meta). Configure an SMTP plugin on the production server to ensure reliable mail delivery.
