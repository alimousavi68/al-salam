<?php
/**
 * Capability / Service Page Metaboxes
 *
 * Handles structured PHP-array metaboxes for `page-capability.php` and
 * `page-capabilities.php`, auto-syncing clean searchable HTML to `post_content`
 * for WordPress search and Rank Math SEO analysis.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

/**
 * Hide duplicate Classic Editor box on individual Capability pages where
 * structured sections drive both display and auto-synced post_content.
 */
add_action('admin_head', 'alsalam_hide_capability_classic_editor');
function alsalam_hide_capability_classic_editor() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->id !== 'page') {
        return;
    }

    $post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    if (!$post_id) {
        return;
    }

    $template = get_post_meta($post_id, '_wp_page_template', true);
    if ($template === 'page-capability.php') {
        echo '<style>#postdivrich { display: none !important; }</style>';
    }
}

/**
 * Render tabs header items for Capability / Services templates inside `alsalam_page_settings`.
 */
function alsalam_render_capability_metabox_tabs($template) {
    if ($template === 'page-capability.php') {
        echo '<div class="alsalam-tab" data-target="tab-cap-overview"><span class="dashicons dashicons-grid-view" style="margin-right:5px; margin-top:2px;"></span> Overview &amp; KPIs</div>';
        echo '<div class="alsalam-tab" data-target="tab-cap-sections"><span class="dashicons dashicons-editor-table" style="margin-right:5px; margin-top:2px;"></span> Content Sections</div>';
        echo '<div class="alsalam-tab" data-target="tab-cap-specs"><span class="dashicons dashicons-list-view" style="margin-right:5px; margin-top:2px;"></span> Specs &amp; Partners</div>';
        echo '<div class="alsalam-tab" data-target="tab-cap-cta"><span class="dashicons dashicons-megaphone" style="margin-right:5px; margin-top:2px;"></span> CTA &amp; Linking</div>';
    } elseif ($template === 'page-capabilities.php') {
        echo '<div class="alsalam-tab" data-target="tab-caps-overview"><span class="dashicons dashicons-layout" style="margin-right:5px; margin-top:2px;"></span> Services Overview</div>';
    }
}

/**
 * Render tab contents and interactive JS for Capability / Services templates.
 */
function alsalam_render_capability_metabox_panels($post, $template) {
    if ($template !== 'page-capability.php' && $template !== 'page-capabilities.php') {
        return;
    }

    $meta = function($key, $default = '') use ($post) {
        $val = get_post_meta($post->ID, $key, true);
        return ($val === '' || $val === false) ? $default : $val;
    };

    $icons = alsalam_get_facility_icons();

    if ($template === 'page-capabilities.php') {
        echo '<div id="tab-caps-overview" class="alsalam-tab-content">';
        echo '<div class="alsalam-section-title"><span class="dashicons dashicons-info"></span> Overview Intro</div>';
        alsalam_render_meta_input('Section Badge', '_alsalam_caps_intro_badge', $meta('_alsalam_caps_intro_badge', 'Manufacturing & Services'));
        alsalam_render_meta_input('Section Title', '_alsalam_caps_intro_title', $meta('_alsalam_caps_intro_title', 'Specialized Pharmaceutical Platforms'));
        alsalam_render_meta_textarea('Section Description', '_alsalam_caps_intro_desc', $meta('_alsalam_caps_intro_desc', 'Explore our sterile parenteral lines, high-containment anticancer manufacturing, biosimilar infrastructure, and contract secondary packaging services.'));

        echo '<div class="alsalam-section-title"><span class="dashicons dashicons-megaphone"></span> Bottom Partnership CTA</div>';
        alsalam_render_meta_input('CTA Title', '_alsalam_caps_cta_title', $meta('_alsalam_caps_cta_title', 'Looking for a Pharmaceutical Manufacturing Partner?'));
        alsalam_render_meta_textarea('CTA Description', '_alsalam_caps_cta_desc', $meta('_alsalam_caps_cta_desc', 'Connect with our commercial and technical teams to discuss product supply, formulation, or contract packaging requirements.'));
        alsalam_render_meta_input('CTA Button Text', '_alsalam_caps_cta_btn_text', $meta('_alsalam_caps_cta_btn_text', 'Request Commercial Inquiry'));
        echo '</div>';
        return;
    }

    // --- Single Capability Template (`page-capability.php`) ---
    $kpis = get_post_meta($post->ID, '_alsalam_cap_kpis', true);
    if (!is_array($kpis) || empty($kpis)) {
        $kpis = [['value' => '', 'label' => '']];
    }

    $sections = get_post_meta($post->ID, '_alsalam_cap_sections', true);
    if (!is_array($sections) || empty($sections)) {
        $sections = [[
            'nav_label'     => '',
            'title'         => '',
            'paragraphs'    => '',
            'bullets'       => '',
            'note'          => '',
            'style_variant' => 'editorial',
            'icon_key'      => 'shield-check',
        ]];
    }

    $specs = get_post_meta($post->ID, '_alsalam_cap_specs', true);
    if (!is_array($specs) || empty($specs)) {
        $specs = [['label' => '', 'value' => '']];
    }

    $partners = get_post_meta($post->ID, '_alsalam_cap_partners', true);
    if (!is_array($partners)) {
        $partners = [];
    }

    $selected_cat = absint($meta('_alsalam_cap_product_cat', 0));
    $product_cats = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'lang'       => '',
    ]);

    $selected_icon = $meta('_alsalam_cap_icon_key', 'shield-check');
    $selected_preset = $meta('_alsalam_cap_inquiry_preset', 'General Commercial');
    $inquiry_options = alsalam_get_inquiry_type_options();
    ?>
    <style>
        .alsalam-cap-card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
        .alsalam-cap-card-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 8px; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; cursor: move; }
        .alsalam-cap-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .alsalam-cap-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        .alsalam-cap-card label { display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px; color: #334155; }
        .alsalam-cap-card input[type="text"], .alsalam-cap-card select, .alsalam-cap-card textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; font-size: 13px; }
        .alsalam-cap-help { font-size: 11px; color: #64748b; margin-top: 3px; display: block; }
    </style>

    <!-- TAB: OVERVIEW & KPIs -->
    <div id="tab-cap-overview" class="alsalam-tab-content">
        <input type="hidden" name="alsalam_cap_form_rendered" value="1" />
        <div class="alsalam-section-title"><span class="dashicons dashicons-id"></span> Card &amp; Hero Identity</div>
        <div class="alsalam-cap-grid-2">
            <div class="alsalam-form-row">
                <label>Eyebrow Label</label>
                <input type="text" name="_alsalam_cap_eyebrow" value="<?php echo esc_attr($meta('_alsalam_cap_eyebrow', 'AL-SALAM PHARMACEUTICAL COMPANY')); ?>" />
            </div>
            <div class="alsalam-form-row">
                <label>Primary Card Icon</label>
                <select name="_alsalam_cap_icon_key" style="width:100%; padding:8px; border-radius:6px; border:1px solid #cbd5e1;">
                    <?php foreach ($icons as $ikey => $idata) : ?>
                        <option value="<?php echo esc_attr($ikey); ?>" <?php selected($selected_icon, $ikey); ?>><?php echo esc_html($idata['label']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php alsalam_render_meta_textarea('Short Summary (Homepage & Services Overview Cards)', '_alsalam_cap_short_summary', $meta('_alsalam_cap_short_summary', '')); ?>

        <div class="alsalam-section-title"><span class="dashicons dashicons-chart-area"></span> Hero KPI Strip (Up to 3 Highlights)</div>
        <div id="alsalam-cap-kpis-list" class="alsalam-cap-sortable">
            <?php foreach ($kpis as $idx => $kpi) : ?>
                <div class="alsalam-cap-card alsalam-cap-kpi-row">
                    <div class="alsalam-cap-card-head">
                        <strong><span class="dashicons dashicons-menu"></span> KPI Highlight</strong>
                        <button type="button" class="button alsalam-cap-remove-card">Remove</button>
                    </div>
                    <div class="alsalam-cap-grid-2">
                        <div>
                            <label>Metric Value (e.g. OEB 5, 11,000 m², 700 m²)</label>
                            <input type="text" name="alsalam_cap_kpis[<?php echo (int) $idx; ?>][value]" value="<?php echo esc_attr($kpi['value'] ?? ''); ?>" />
                        </div>
                        <div>
                            <label>Metric Label (e.g. Containment Level)</label>
                            <input type="text" name="alsalam_cap_kpis[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr($kpi['label'] ?? ''); ?>" />
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="alsalam-add-kpi">+ Add KPI Highlight</button>
    </div>

    <!-- TAB: CONTENT SECTIONS -->
    <div id="tab-cap-sections" class="alsalam-tab-content">
        <div class="alsalam-section-title"><span class="dashicons dashicons-welcome-widgets-menus"></span> Structured Page Sections</div>
        <p class="description" style="margin-bottom:12px;">Separate paragraphs with a blank line. For bullets, write one item per line using <code>Title: Description</code> format to highlight the title cleanly.</p>
        <div id="alsalam-cap-sections-list" class="alsalam-cap-sortable">
            <?php foreach ($sections as $idx => $sec) :
                $variant = $sec['style_variant'] ?? 'editorial';
                $sec_icon = $sec['icon_key'] ?? 'shield-check';
            ?>
                <div class="alsalam-cap-card alsalam-cap-section-row">
                    <div class="alsalam-cap-card-head">
                        <strong><span class="dashicons dashicons-menu"></span> Section: <?php echo esc_html($sec['title'] ?: ('#' . ($idx + 1))); ?></strong>
                        <button type="button" class="button alsalam-cap-remove-card">Remove</button>
                    </div>
                    <div class="alsalam-cap-grid-3" style="margin-bottom:10px;">
                        <div>
                            <label>Section Heading (H2)</label>
                            <input type="text" name="alsalam_cap_sections[<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr($sec['title'] ?? ''); ?>" />
                        </div>
                        <div>
                            <label>Jump Nav Short Label</label>
                            <input type="text" name="alsalam_cap_sections[<?php echo (int) $idx; ?>][nav_label]" value="<?php echo esc_attr($sec['nav_label'] ?? ''); ?>" placeholder="e.g. Capabilities" />
                        </div>
                        <div>
                            <label>Layout Style</label>
                            <select name="alsalam_cap_sections[<?php echo (int) $idx; ?>][style_variant]">
                                <option value="editorial" <?php selected($variant, 'editorial'); ?>>Editorial (Clean Narrative)</option>
                                <option value="cards_grid" <?php selected($variant, 'cards_grid'); ?>>Feature Cards Grid</option>
                                <option value="dark_spotlight" <?php selected($variant, 'dark_spotlight'); ?>>Dark Tech Spotlight (#041424)</option>
                                <option value="split_bullets" <?php selected($variant, 'split_bullets'); ?>>Split Text + Bullet Cards</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:10px;">
                        <label>Section Icon</label>
                        <select name="alsalam_cap_sections[<?php echo (int) $idx; ?>][icon_key]" style="max-width:280px;">
                            <?php foreach ($icons as $ikey => $idata) : ?>
                                <option value="<?php echo esc_attr($ikey); ?>" <?php selected($sec_icon, $ikey); ?>><?php echo esc_html($idata['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="margin-bottom:10px;">
                        <label>Paragraphs (HTML &lt;strong&gt; supported)</label>
                        <textarea name="alsalam_cap_sections[<?php echo (int) $idx; ?>][paragraphs]" rows="4"><?php echo esc_textarea($sec['paragraphs'] ?? ''); ?></textarea>
                    </div>
                    <div class="alsalam-cap-grid-2">
                        <div>
                            <label>Bullet Items (One per line, optional "Label: Text")</label>
                            <textarea name="alsalam_cap_sections[<?php echo (int) $idx; ?>][bullets]" rows="4"><?php echo esc_textarea($sec['bullets'] ?? ''); ?></textarea>
                        </div>
                        <div>
                            <label>Subtle Footnote / Parameter Note (Optional)</label>
                            <textarea name="alsalam_cap_sections[<?php echo (int) $idx; ?>][note]" rows="4"><?php echo esc_textarea($sec['note'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="alsalam-add-section">+ Add Content Section</button>
    </div>

    <!-- TAB: SPECIFICATIONS & PARTNERS -->
    <div id="tab-cap-specs" class="alsalam-tab-content">
        <div class="alsalam-section-title"><span class="dashicons dashicons-clipboard"></span> Facility at a Glance Table</div>
        <?php alsalam_render_meta_input('Table Heading', '_alsalam_cap_specs_title', $meta('_alsalam_cap_specs_title', 'Facility at a Glance')); ?>
        <div id="alsalam-cap-specs-list" class="alsalam-cap-sortable">
            <?php foreach ($specs as $idx => $spec) : ?>
                <div class="alsalam-cap-card alsalam-cap-spec-row">
                    <div class="alsalam-cap-card-head">
                        <strong><span class="dashicons dashicons-menu"></span> Specification Row</strong>
                        <button type="button" class="button alsalam-cap-remove-card">Remove</button>
                    </div>
                    <div class="alsalam-cap-grid-2">
                        <div>
                            <label>Parameter Label</label>
                            <input type="text" name="alsalam_cap_specs[<?php echo (int) $idx; ?>][label]" value="<?php echo esc_attr($spec['label'] ?? ''); ?>" />
                        </div>
                        <div>
                            <label>Value / Specification</label>
                            <input type="text" name="alsalam_cap_specs[<?php echo (int) $idx; ?>][value]" value="<?php echo esc_attr($spec['value'] ?? ''); ?>" />
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="alsalam-add-spec" style="margin-bottom:16px;">+ Add Spec Row</button>
        <?php alsalam_render_meta_textarea('Subtle Specification Footnote (Optional)', '_alsalam_cap_specs_footnote', $meta('_alsalam_cap_specs_footnote', '')); ?>

        <div class="alsalam-section-title"><span class="dashicons dashicons-networking"></span> Technology Partners (Optional)</div>
        <?php alsalam_render_meta_input('Partners Block Heading', '_alsalam_cap_partners_title', $meta('_alsalam_cap_partners_title', 'Technology & Engineering Partners')); ?>
        <div id="alsalam-cap-partners-list" class="alsalam-cap-sortable">
            <?php foreach ($partners as $idx => $partner) : ?>
                <div class="alsalam-cap-card alsalam-cap-partner-row">
                    <div class="alsalam-cap-card-head">
                        <strong><span class="dashicons dashicons-menu"></span> Partner Card</strong>
                        <button type="button" class="button alsalam-cap-remove-card">Remove</button>
                    </div>
                    <div class="alsalam-cap-grid-3">
                        <div>
                            <label>Partner Name</label>
                            <input type="text" name="alsalam_cap_partners[<?php echo (int) $idx; ?>][name]" value="<?php echo esc_attr($partner['name'] ?? ''); ?>" />
                        </div>
                        <div>
                            <label>Origin / Badge</label>
                            <input type="text" name="alsalam_cap_partners[<?php echo (int) $idx; ?>][origin]" value="<?php echo esc_attr($partner['origin'] ?? ''); ?>" />
                        </div>
                        <div>
                            <label>Technical Scope</label>
                            <input type="text" name="alsalam_cap_partners[<?php echo (int) $idx; ?>][role]" value="<?php echo esc_attr($partner['role'] ?? ''); ?>" />
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="alsalam-add-partner">+ Add Technology Partner</button>
    </div>

    <!-- TAB: CTA & PRODUCT LINKING -->
    <div id="tab-cap-cta" class="alsalam-tab-content">
        <div class="alsalam-section-title"><span class="dashicons dashicons-products"></span> Linked Product Category (Future Catalog Bridge)</div>
        <div class="alsalam-form-row">
            <label>Linked Product Category (from <code>alsalam_product</code>)</label>
            <select name="_alsalam_cap_product_cat" style="width:100%; padding:8px; border-radius:6px; border:1px solid #cbd5e1;">
                <option value="0">-- None (Hide product grid on this page) --</option>
                <?php if (!empty($product_cats) && !is_wp_error($product_cats)) :
                    foreach ($product_cats as $cat) : ?>
                        <option value="<?php echo (int) $cat->term_id; ?>" <?php selected($selected_cat, (int) $cat->term_id); ?>>
                            <?php echo esc_html($cat->name . ' (' . $cat->slug . ')'); ?>
                        </option>
                    <?php endforeach;
                endif; ?>
            </select>
            <span class="alsalam-cap-help">When products are published in this category, they appear automatically on this capability page.</span>
        </div>
        <?php alsalam_render_meta_input('Linked Products Section Heading', '_alsalam_cap_related_products_title', $meta('_alsalam_cap_related_products_title', 'Related Products & Formulations')); ?>

        <div class="alsalam-section-title"><span class="dashicons dashicons-email"></span> Partnership CTA Banner</div>
        <?php alsalam_render_meta_input('CTA Heading', '_alsalam_cap_cta_title', $meta('_alsalam_cap_cta_title', 'Partner With AL-SALAM')); ?>
        <?php alsalam_render_meta_textarea('CTA Description', '_alsalam_cap_cta_desc', $meta('_alsalam_cap_cta_desc', 'Discuss technical specifications, contract manufacturing, or regional supply partnerships with our team.')); ?>
        <div class="alsalam-cap-grid-2">
            <div class="alsalam-form-row">
                <label>CTA Button Text</label>
                <input type="text" name="_alsalam_cap_cta_btn_text" value="<?php echo esc_attr($meta('_alsalam_cap_cta_btn_text', 'Request Inquiry')); ?>" />
            </div>
            <div class="alsalam-form-row">
                <label>Inquiry Form Pre-selection</label>
                <select name="_alsalam_cap_inquiry_preset" style="width:100%; padding:8px; border-radius:6px; border:1px solid #cbd5e1;">
                    <?php foreach ($inquiry_options as $opt_val => $opt_label) : ?>
                        <option value="<?php echo esc_attr($opt_val); ?>" <?php selected($selected_preset, $opt_val); ?>><?php echo esc_html($opt_label); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <script>
    jQuery(function($) {
        var iconOptionsHtml = <?php echo wp_json_encode(implode('', array_map(function($k, $v) {
            return '<option value="' . esc_attr($k) . '">' . esc_html($v['label']) . '</option>';
        }, array_keys($icons), $icons))); ?>;

        function reindexList($list, prefix) {
            $list.children('.alsalam-cap-card').each(function(newIdx) {
                $(this).find('[name^="' + prefix + '["]').each(function() {
                    var name = $(this).attr('name');
                    $(this).attr('name', name.replace(new RegExp('^' + prefix + '\\[\\d+\\]'), prefix + '[' + newIdx + ']'));
                });
            });
        }

        if ($.fn.sortable) {
            $('.alsalam-cap-sortable').sortable({
                handle: '.alsalam-cap-card-head',
                axis: 'y',
                opacity: 0.75,
                stop: function() {
                    reindexList($('#alsalam-cap-kpis-list'), 'alsalam_cap_kpis');
                    reindexList($('#alsalam-cap-sections-list'), 'alsalam_cap_sections');
                    reindexList($('#alsalam-cap-specs-list'), 'alsalam_cap_specs');
                    reindexList($('#alsalam-cap-partners-list'), 'alsalam_cap_partners');
                }
            });
        }

        $(document).on('click', '.alsalam-cap-remove-card', function() {
            var $list = $(this).closest('.alsalam-cap-sortable');
            $(this).closest('.alsalam-cap-card').remove();
            if ($list.is('#alsalam-cap-kpis-list')) reindexList($list, 'alsalam_cap_kpis');
            if ($list.is('#alsalam-cap-sections-list')) reindexList($list, 'alsalam_cap_sections');
            if ($list.is('#alsalam-cap-specs-list')) reindexList($list, 'alsalam_cap_specs');
            if ($list.is('#alsalam-cap-partners-list')) reindexList($list, 'alsalam_cap_partners');
        });

        $('#alsalam-add-kpi').on('click', function() {
            var idx = $('#alsalam-cap-kpis-list .alsalam-cap-card').length;
            if (idx >= 3) { alert('Maximum 3 KPI highlights recommended.'); return; }
            $('#alsalam-cap-kpis-list').append(
                '<div class="alsalam-cap-card alsalam-cap-kpi-row">' +
                '<div class="alsalam-cap-card-head"><strong><span class="dashicons dashicons-menu"></span> KPI Highlight</strong><button type="button" class="button alsalam-cap-remove-card">Remove</button></div>' +
                '<div class="alsalam-cap-grid-2">' +
                '<div><label>Metric Value</label><input type="text" name="alsalam_cap_kpis[' + idx + '][value]" value="" /></div>' +
                '<div><label>Metric Label</label><input type="text" name="alsalam_cap_kpis[' + idx + '][label]" value="" /></div>' +
                '</div></div>'
            );
        });

        $('#alsalam-add-section').on('click', function() {
            var idx = $('#alsalam-cap-sections-list .alsalam-cap-card').length;
            $('#alsalam-cap-sections-list').append(
                '<div class="alsalam-cap-card alsalam-cap-section-row">' +
                '<div class="alsalam-cap-card-head"><strong><span class="dashicons dashicons-menu"></span> Section #' + (idx + 1) + '</strong><button type="button" class="button alsalam-cap-remove-card">Remove</button></div>' +
                '<div class="alsalam-cap-grid-3" style="margin-bottom:10px;">' +
                '<div><label>Section Heading (H2)</label><input type="text" name="alsalam_cap_sections[' + idx + '][title]" value="" /></div>' +
                '<div><label>Jump Nav Short Label</label><input type="text" name="alsalam_cap_sections[' + idx + '][nav_label]" value="" /></div>' +
                '<div><label>Layout Style</label><select name="alsalam_cap_sections[' + idx + '][style_variant]">' +
                '<option value="editorial">Editorial (Clean Narrative)</option><option value="cards_grid">Feature Cards Grid</option>' +
                '<option value="dark_spotlight">Dark Tech Spotlight (#041424)</option><option value="split_bullets">Split Text + Bullet Cards</option>' +
                '</select></div></div>' +
                '<div style="margin-bottom:10px;"><label>Section Icon</label><select name="alsalam_cap_sections[' + idx + '][icon_key]" style="max-width:280px;">' + iconOptionsHtml + '</select></div>' +
                '<div style="margin-bottom:10px;"><label>Paragraphs</label><textarea name="alsalam_cap_sections[' + idx + '][paragraphs]" rows="4"></textarea></div>' +
                '<div class="alsalam-cap-grid-2">' +
                '<div><label>Bullet Items</label><textarea name="alsalam_cap_sections[' + idx + '][bullets]" rows="4"></textarea></div>' +
                '<div><label>Subtle Footnote (Optional)</label><textarea name="alsalam_cap_sections[' + idx + '][note]" rows="4"></textarea></div>' +
                '</div></div>'
            );
        });

        $('#alsalam-add-spec').on('click', function() {
            var idx = $('#alsalam-cap-specs-list .alsalam-cap-card').length;
            $('#alsalam-cap-specs-list').append(
                '<div class="alsalam-cap-card alsalam-cap-spec-row">' +
                '<div class="alsalam-cap-card-head"><strong><span class="dashicons dashicons-menu"></span> Specification Row</strong><button type="button" class="button alsalam-cap-remove-card">Remove</button></div>' +
                '<div class="alsalam-cap-grid-2">' +
                '<div><label>Parameter Label</label><input type="text" name="alsalam_cap_specs[' + idx + '][label]" value="" /></div>' +
                '<div><label>Value / Specification</label><input type="text" name="alsalam_cap_specs[' + idx + '][value]" value="" /></div>' +
                '</div></div>'
            );
        });

        $('#alsalam-add-partner').on('click', function() {
            var idx = $('#alsalam-cap-partners-list .alsalam-cap-card').length;
            $('#alsalam-cap-partners-list').append(
                '<div class="alsalam-cap-card alsalam-cap-partner-row">' +
                '<div class="alsalam-cap-card-head"><strong><span class="dashicons dashicons-menu"></span> Partner Card</strong><button type="button" class="button alsalam-cap-remove-card">Remove</button></div>' +
                '<div class="alsalam-cap-grid-3">' +
                '<div><label>Partner Name</label><input type="text" name="alsalam_cap_partners[' + idx + '][name]" value="" /></div>' +
                '<div><label>Origin / Badge</label><input type="text" name="alsalam_cap_partners[' + idx + '][origin]" value="" /></div>' +
                '<div><label>Technical Scope</label><input type="text" name="alsalam_cap_partners[' + idx + '][role]" value="" /></div>' +
                '</div></div>'
            );
        });
    });
    </script>
    <?php
}

/**
 * Compile structured capability sections & specs into clean HTML for post_content
 * (enables native WP search and Rank Math content scoring without duplicate editing).
 */
function alsalam_compile_capability_content_html($subtitle, $summary, $sections, $specs, $partners) {
    $parts = [];
    if ($subtitle) {
        $parts[] = '<p>' . esc_html($subtitle) . '</p>';
    }
    if ($summary) {
        $parts[] = '<p>' . esc_html($summary) . '</p>';
    }
    foreach ((array) $sections as $sec) {
        if (!empty($sec['title'])) {
            $parts[] = '<h2>' . esc_html($sec['title']) . '</h2>';
        }
        if (!empty($sec['paragraphs'])) {
            $paras = preg_split('/\r\n\r\n|\n\n/', trim($sec['paragraphs']));
            foreach ($paras as $p) {
                $p = trim($p);
                if ($p !== '') {
                    $parts[] = '<p>' . wp_kses_post($p) . '</p>';
                }
            }
        }
        if (!empty($sec['bullets'])) {
            $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $sec['bullets'])));
            if (!empty($lines)) {
                $lis = '';
                foreach ($lines as $line) {
                    $lis .= '<li>' . wp_kses_post($line) . '</li>';
                }
                $parts[] = '<ul>' . $lis . '</ul>';
            }
        }
        if (!empty($sec['note'])) {
            $parts[] = '<p><em>' . esc_html($sec['note']) . '</em></p>';
        }
    }
    if (!empty($specs)) {
        $rows = '';
        foreach ($specs as $sp) {
            if (!empty($sp['label']) || !empty($sp['value'])) {
                $rows .= '<tr><th>' . esc_html($sp['label'] ?? '') . '</th><td>' . esc_html($sp['value'] ?? '') . '</td></tr>';
            }
        }
        if ($rows !== '') {
            $parts[] = '<table><tbody>' . $rows . '</tbody></table>';
        }
    }
    if (!empty($partners)) {
        $p_items = '';
        foreach ($partners as $pt) {
            if (!empty($pt['name'])) {
                $p_items .= '<li><strong>' . esc_html($pt['name']) . '</strong>' . (!empty($pt['origin']) ? ' (' . esc_html($pt['origin']) . ')' : '') . (!empty($pt['role']) ? ' — ' . esc_html($pt['role']) : '') . '</li>';
            }
        }
        if ($p_items !== '') {
            $parts[] = '<ul>' . $p_items . '</ul>';
        }
    }

    return implode("\n\n", $parts);
}

/**
 * Save Capability / Services Overview metadata and sync searchable HTML to post_content.
 */
function alsalam_save_capability_meta($post_id) {
    $template = get_post_meta($post_id, '_wp_page_template', true);
    if ($template !== 'page-capability.php' && $template !== 'page-capabilities.php') {
        return;
    }

    if ($template === 'page-capabilities.php') {
        $caps_fields = [
            '_alsalam_caps_intro_badge',
            '_alsalam_caps_intro_title',
            '_alsalam_caps_intro_desc',
            '_alsalam_caps_cta_title',
            '_alsalam_caps_cta_desc',
            '_alsalam_caps_cta_btn_text',
        ];
        foreach ($caps_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $field, wp_kses_post(wp_unslash($_POST[$field])));
            }
        }
        return;
    }

    // Scalar fields for `page-capability.php`
    if (empty($_POST['alsalam_cap_form_rendered'])) {
        return;
    }
    $icons = alsalam_get_facility_icons();
    $inquiry_options = alsalam_get_inquiry_type_options();
    $allowed_variants = ['editorial', 'cards_grid', 'dark_spotlight', 'split_bullets'];

    $scalar_text = [
        '_alsalam_cap_eyebrow',
        '_alsalam_cap_specs_title',
        '_alsalam_cap_partners_title',
        '_alsalam_cap_related_products_title',
        '_alsalam_cap_cta_title',
        '_alsalam_cap_cta_btn_text',
    ];
    foreach ($scalar_text as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }

    $scalar_textarea = [
        '_alsalam_cap_short_summary',
        '_alsalam_cap_specs_footnote',
        '_alsalam_cap_cta_desc',
    ];
    foreach ($scalar_textarea as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_textarea_field(wp_unslash($_POST[$field])));
        }
    }

    if (isset($_POST['_alsalam_cap_icon_key'])) {
        $ikey = sanitize_key(wp_unslash($_POST['_alsalam_cap_icon_key']));
        update_post_meta($post_id, '_alsalam_cap_icon_key', isset($icons[$ikey]) ? $ikey : 'shield-check');
    }

    if (isset($_POST['_alsalam_cap_product_cat'])) {
        update_post_meta($post_id, '_alsalam_cap_product_cat', absint($_POST['_alsalam_cap_product_cat']));
    }

    if (isset($_POST['_alsalam_cap_inquiry_preset'])) {
        $preset = sanitize_text_field(wp_unslash($_POST['_alsalam_cap_inquiry_preset']));
        update_post_meta($post_id, '_alsalam_cap_inquiry_preset', isset($inquiry_options[$preset]) ? $preset : 'General Commercial');
    }

    // Structured PHP Arrays (no JSON encoding corruption)
    $clean_kpis = [];
    if (isset($_POST['alsalam_cap_kpis']) && is_array($_POST['alsalam_cap_kpis'])) {
        foreach (array_slice($_POST['alsalam_cap_kpis'], 0, 3) as $row) {
            $val = sanitize_text_field(wp_unslash($row['value'] ?? ''));
            $lbl = sanitize_text_field(wp_unslash($row['label'] ?? ''));
            if ($val !== '' || $lbl !== '') {
                $clean_kpis[] = ['value' => $val, 'label' => $lbl];
            }
        }
    }
    update_post_meta($post_id, '_alsalam_cap_kpis', $clean_kpis);

    $clean_sections = [];
    if (isset($_POST['alsalam_cap_sections']) && is_array($_POST['alsalam_cap_sections'])) {
        foreach ($_POST['alsalam_cap_sections'] as $sec) {
            $title   = sanitize_text_field(wp_unslash($sec['title'] ?? ''));
            $nav_lbl = sanitize_text_field(wp_unslash($sec['nav_label'] ?? ''));
            $paras   = wp_kses_post(wp_unslash($sec['paragraphs'] ?? ''));
            $bullets = wp_kses_post(wp_unslash($sec['bullets'] ?? ''));
            $note    = sanitize_textarea_field(wp_unslash($sec['note'] ?? ''));
            $variant = sanitize_key(wp_unslash($sec['style_variant'] ?? 'editorial'));
            $s_icon  = sanitize_key(wp_unslash($sec['icon_key'] ?? 'shield-check'));

            if ($title !== '' || trim($paras) !== '' || trim($bullets) !== '') {
                $clean_sections[] = [
                    'title'         => $title,
                    'nav_label'     => $nav_lbl,
                    'paragraphs'    => $paras,
                    'bullets'       => $bullets,
                    'note'          => $note,
                    'style_variant' => in_array($variant, $allowed_variants, true) ? $variant : 'editorial',
                    'icon_key'      => isset($icons[$s_icon]) ? $s_icon : 'shield-check',
                ];
            }
        }
    }
    update_post_meta($post_id, '_alsalam_cap_sections', $clean_sections);

    $clean_specs = [];
    if (isset($_POST['alsalam_cap_specs']) && is_array($_POST['alsalam_cap_specs'])) {
        foreach ($_POST['alsalam_cap_specs'] as $row) {
            $lbl = sanitize_text_field(wp_unslash($row['label'] ?? ''));
            $val = sanitize_text_field(wp_unslash($row['value'] ?? ''));
            if ($lbl !== '' || $val !== '') {
                $clean_specs[] = ['label' => $lbl, 'value' => $val];
            }
        }
    }
    update_post_meta($post_id, '_alsalam_cap_specs', $clean_specs);

    $clean_partners = [];
    if (isset($_POST['alsalam_cap_partners']) && is_array($_POST['alsalam_cap_partners'])) {
        foreach ($_POST['alsalam_cap_partners'] as $row) {
            $name   = sanitize_text_field(wp_unslash($row['name'] ?? ''));
            $origin = sanitize_text_field(wp_unslash($row['origin'] ?? ''));
            $role   = sanitize_text_field(wp_unslash($row['role'] ?? ''));
            if ($name !== '') {
                $clean_partners[] = ['name' => $name, 'origin' => $origin, 'role' => $role];
            }
        }
    }
    update_post_meta($post_id, '_alsalam_cap_partners', $clean_partners);

    // Sync clean HTML to post_content for native search & Rank Math SEO scoring
    static $is_syncing = false;
    if (!$is_syncing && !empty($clean_sections)) {
        $is_syncing = true;
        $subtitle = get_post_meta($post_id, '_alsalam_hero_subtitle', true);
        $summary  = get_post_meta($post_id, '_alsalam_cap_short_summary', true);
        $compiled = alsalam_compile_capability_content_html($subtitle, $summary, $clean_sections, $clean_specs, $clean_partners);

        remove_action('save_post', 'alsalam_save_page_meta');
        wp_update_post([
            'ID'           => $post_id,
            'post_content' => $compiled,
            'post_excerpt' => $summary ?: wp_strip_all_tags($subtitle),
        ]);
        add_action('save_post', 'alsalam_save_page_meta');
        $is_syncing = false;
    }
}
