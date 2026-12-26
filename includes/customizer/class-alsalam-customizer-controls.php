<?php
/**
 * AL-SALAM Customizer Controls
 *
 * Defines polished WP_Customize_Control classes for Media (Image/Video),
 * Relative Links with Page Picker, Toggles, Sliders, and Repeaters.
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

if (!class_exists('WP_Customize_Control')) {
    return;
}

/**
 * Toggle Switch Control (horizontal row, LTR/RTL friendly)
 */
class Alsalam_Toggle_Control extends WP_Customize_Control {
    public $type = 'alsalam_toggle';

    public function render_content() {
        $value = $this->value() ? '1' : '0';
        ?>
        <div class="alsalam-toggle-row">
            <div class="alsalam-toggle-text">
                <label for="<?php echo esc_attr($this->id); ?>" class="customize-control-title"><?php echo esc_html($this->label); ?></label>
                <?php if (!empty($this->description)) : ?>
                    <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
                <?php endif; ?>
            </div>
            <div class="alsalam-toggle-wrapper">
                <input type="checkbox" id="<?php echo esc_attr($this->id); ?>" class="alsalam-toggle-input" value="1" <?php checked($value, '1'); ?> <?php $this->link(); ?> />
                <label for="<?php echo esc_attr($this->id); ?>" class="alsalam-toggle-label" aria-hidden="true"></label>
            </div>
        </div>
        <?php
    }
}

/**
 * Range Slider Control with Unit Pill
 */
class Alsalam_Slider_Control extends WP_Customize_Control {
    public $type = 'alsalam_slider';
    public $choices = []; // e.g. ['min' => 50, 'max' => 300, 'step' => 5, 'unit' => 'px']

    public function render_content() {
        $min  = isset($this->choices['min']) ? $this->choices['min'] : 0;
        $max  = isset($this->choices['max']) ? $this->choices['max'] : 100;
        $step = isset($this->choices['step']) ? $this->choices['step'] : 1;
        $unit = isset($this->choices['unit']) ? (string) $this->choices['unit'] : '';
        $val  = $this->value();
        ?>
        <label>
            <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
            <?php if (!empty($this->description)) : ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>
            <div class="alsalam-slider-wrapper">
                <input type="range" class="alsalam-slider-range" min="<?php echo esc_attr($min); ?>" max="<?php echo esc_attr($max); ?>" step="<?php echo esc_attr($step); ?>" value="<?php echo esc_attr($val); ?>" <?php $this->link(); ?> />
                <span class="alsalam-slider-value-pill">
                    <span class="alsalam-slider-value"><?php echo esc_html($val); ?></span><?php if ($unit !== '') : ?> <span class="alsalam-slider-unit"><?php echo esc_html($unit); ?></span><?php endif; ?>
                </span>
            </div>
        </label>
        <?php
    }
}

/**
 * Media Picker Control (Image or Video)
 * Shows visual preview directly without exposing raw URL inputs and saves root-relative paths.
 */
class Alsalam_Media_Control extends WP_Customize_Control {
    public $type       = 'alsalam_media';
    public $media_type = 'image';   // 'image' | 'video'
    public $preview_bg = 'checker'; // 'light' | 'dark' | 'checker'

    public function render_content() {
        $raw_val     = trim((string) $this->value());
        $preview_url = '';
        $filename    = '';
        if ($raw_val !== '') {
            $preview_url = ($this->media_type === 'video')
                ? alsalam_fix_asset_url($raw_val, false)
                : alsalam_fix_asset_url($raw_val, false);
            $path     = (string) parse_url($raw_val, PHP_URL_PATH);
            $filename = rawurldecode(basename($path !== '' ? $path : $raw_val));
        }
        $has_val      = ($raw_val !== '');
        $bg_class     = 'is-bg-' . sanitize_key($this->preview_bg);
        $select_label = ($this->media_type === 'video')
            ? ($has_val ? __('Change Video', 'alsalam') : __('Select Video', 'alsalam'))
            : ($has_val ? __('Change Image', 'alsalam') : __('Select Image', 'alsalam'));
        $empty_label  = ($this->media_type === 'video')
            ? __('No video selected', 'alsalam')
            : __('No image selected', 'alsalam');
        ?>
        <div class="alsalam-media-control" data-media-type="<?php echo esc_attr($this->media_type); ?>">
            <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
            <?php if (!empty($this->description)) : ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>

            <input type="hidden" id="<?php echo esc_attr($this->id); ?>" class="alsalam-media-value" value="<?php echo esc_attr($raw_val); ?>" <?php $this->link(); ?> />

            <div class="alsalam-media-card <?php echo esc_attr($bg_class); ?> <?php echo $has_val ? 'has-media' : 'is-empty'; ?>">
                <div class="alsalam-media-preview">
                    <?php if ($this->media_type === 'video') : ?>
                        <video class="alsalam-preview-video" src="<?php echo $has_val ? esc_url($preview_url) : ''; ?>" controls muted playsinline preload="metadata" style="<?php echo $has_val ? '' : 'display:none;'; ?>"></video>
                    <?php else : ?>
                        <img class="alsalam-preview-img" src="<?php echo $has_val ? esc_url($preview_url) : ''; ?>" alt="" style="<?php echo $has_val ? '' : 'display:none;'; ?>" />
                    <?php endif; ?>
                    <div class="alsalam-media-placeholder" style="<?php echo $has_val ? 'display:none;' : ''; ?>">
                        <span class="dashicons <?php echo $this->media_type === 'video' ? 'dashicons-video-alt3' : 'dashicons-format-image'; ?>" aria-hidden="true"></span>
                        <span><?php echo esc_html($empty_label); ?></span>
                    </div>
                </div>
                <div class="alsalam-media-meta" style="<?php echo $has_val ? '' : 'display:none;'; ?>">
                    <span class="dashicons dashicons-media-default" aria-hidden="true"></span>
                    <span class="alsalam-media-filename" title="<?php echo esc_attr($filename); ?>"><?php echo esc_html($filename); ?></span>
                </div>
            </div>

            <div class="alsalam-media-actions">
                <button type="button" class="button button-secondary alsalam-media-select"
                    data-label-select="<?php echo esc_attr($this->media_type === 'video' ? __('Select Video', 'alsalam') : __('Select Image', 'alsalam')); ?>"
                    data-label-change="<?php echo esc_attr($this->media_type === 'video' ? __('Change Video', 'alsalam') : __('Change Image', 'alsalam')); ?>">
                    <?php echo esc_html($select_label); ?>
                </button>
                <button type="button" class="button-link-delete alsalam-media-remove" style="<?php echo $has_val ? '' : 'display:none;'; ?>">
                    <?php esc_html_e('Remove', 'alsalam'); ?>
                </button>
            </div>
        </div>
        <?php
    }
}

/**
 * Relative Link Control with Published Page Picker
 * Accepts internal relative paths (/about/), anchors (#section), or external URLs.
 */
class Alsalam_Link_Control extends WP_Customize_Control {
    public $type = 'alsalam_link';

    protected function get_page_options() {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $cached = [];
        $pages = get_posts([
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'posts_per_page' => 100,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'lang'           => '',
        ]);
        $default_lang = function_exists('pll_default_language') ? pll_default_language() : 'en';
        foreach ($pages as $page) {
            $lang = function_exists('pll_get_post_language') ? (string) pll_get_post_language($page->ID) : '';
            // Prefer default-language pages in picker to keep relative slugs language-neutral
            if ($lang !== '' && $lang !== $default_lang) {
                continue;
            }
            $rel = alsalam_to_relative_url(get_permalink($page->ID));
            $label = $page->post_title !== '' ? $page->post_title : ('#' . $page->ID);
            if ($lang !== '') {
                $label .= ' [' . strtoupper($lang) . ']';
            }
            $cached[$rel] = $label;
        }
        return $cached;
    }

    public function render_content() {
        $val   = trim((string) $this->value());
        $pages = $this->get_page_options();
        $kind  = 'empty';
        $kind_label = __('Empty', 'alsalam');
        if ($val !== '') {
            if ($val[0] === '#') {
                $kind = 'anchor';
                $kind_label = __('Anchor', 'alsalam');
            } elseif (preg_match('/^(mailto|tel):/i', $val)) {
                $kind = 'protocol';
                $kind_label = __('Direct', 'alsalam');
            } elseif (strpos($val, 'http://') === 0 || strpos($val, 'https://') === 0) {
                $kind = 'external';
                $kind_label = __('External', 'alsalam');
            } else {
                $kind = 'internal';
                $kind_label = __('Relative', 'alsalam');
            }
        }
        ?>
        <div class="alsalam-link-control">
            <div class="alsalam-link-header">
                <label for="<?php echo esc_attr($this->id); ?>" class="customize-control-title"><?php echo esc_html($this->label); ?></label>
                <span class="alsalam-link-badge is-<?php echo esc_attr($kind); ?>"><?php echo esc_html($kind_label); ?></span>
            </div>
            <?php if (!empty($this->description)) : ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>

            <select class="alsalam-link-page-picker" aria-label="<?php esc_attr_e('Choose a page', 'alsalam'); ?>">
                <option value=""><?php esc_html_e('— Choose a site page —', 'alsalam'); ?></option>
                <?php foreach ($pages as $rel_url => $page_title) : ?>
                    <option value="<?php echo esc_attr($rel_url); ?>" <?php selected($val, $rel_url); ?>><?php echo esc_html($page_title . ' (' . $rel_url . ')'); ?></option>
                <?php endforeach; ?>
            </select>

            <input type="text" id="<?php echo esc_attr($this->id); ?>" class="alsalam-link-input" dir="ltr" value="<?php echo esc_attr($val); ?>" placeholder="<?php esc_attr_e('/about/ or #section or https://...', 'alsalam'); ?>" <?php $this->link(); ?> />
        </div>
        <?php
    }
}

/**
 * Repeater Control
 * Stores data as JSON string with polished thumbnail previews, relative URL support,
 * drag-and-drop sorting, item limits, and no exposed raw URL clutter for media fields.
 */
class Alsalam_Repeater_Control extends WP_Customize_Control {
    public $type   = 'alsalam_repeater';
    public $fields = [];
    public $limit  = 0;

    public function render_content() {
        $values = json_decode((string) $this->value(), true);
        if (!is_array($values)) {
            $values = [];
        }
        $limit = absint($this->limit);
        $count = count($values);
        $at_limit = ($limit > 0 && $count >= $limit);

        $thumb_key = '';
        foreach ($this->fields as $fk => $fdef) {
            if (in_array($fdef['type'] ?? '', ['image', 'svg'], true)) {
                $thumb_key = $fk;
                break;
            }
        }
        $thumb_bg = ($thumb_key !== '' && !empty($this->fields[$thumb_key]['preview_bg']))
            ? sanitize_key($this->fields[$thumb_key]['preview_bg'])
            : 'checker';
        ?>
        <div class="alsalam-repeater-control" data-limit="<?php echo esc_attr($limit); ?>" data-thumb-key="<?php echo esc_attr($thumb_key); ?>" data-thumb-bg="<?php echo esc_attr($thumb_bg); ?>">
            <div class="alsalam-repeater-head">
                <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                <span class="alsalam-repeater-count"><?php echo esc_html($limit > 0 ? "{$count} / {$limit}" : (string) $count); ?></span>
            </div>
            <?php if (!empty($this->description)) : ?>
                <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
            <?php endif; ?>

            <input type="hidden" id="<?php echo esc_attr($this->id); ?>" class="alsalam-repeater-value" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>" />

            <div class="alsalam-repeater-items" data-fields="<?php echo esc_attr(wp_json_encode($this->fields)); ?>">
                <?php foreach ($values as $index => $item_values) :
                    if (!is_array($item_values)) continue;
                    $item_title = '';
                    foreach (['label', 'title', 'name', 'badge1', 'url'] as $title_key) {
                        if (!empty($item_values[$title_key]) && $item_values[$title_key] !== '#') {
                            $item_title = wp_strip_all_tags((string) $item_values[$title_key]);
                            break;
                        }
                    }
                    if ($item_title === '') {
                        $item_title = sprintf(__('Item #%d', 'alsalam'), $index + 1);
                    }
                    $header_thumb_val = ($thumb_key !== '' && isset($item_values[$thumb_key])) ? trim((string) $item_values[$thumb_key]) : '';
                    $header_is_svg    = ($header_thumb_val !== '' && stripos($header_thumb_val, '<svg') === 0);
                    $header_thumb_url = (!$header_is_svg && $header_thumb_val !== '') ? alsalam_fix_asset_url($header_thumb_val, false) : '';
                ?>
                    <div class="alsalam-repeater-item">
                        <div class="alsalam-repeater-item-header">
                            <span class="alsalam-drag-handle dashicons dashicons-menu" title="<?php esc_attr_e('Drag to reorder', 'alsalam'); ?>" aria-hidden="true"></span>
                            <?php if ($thumb_key !== '') : ?>
                                <span class="alsalam-item-thumb is-bg-<?php echo esc_attr($thumb_bg); ?> <?php echo $header_thumb_val === '' ? 'is-empty' : ''; ?>" aria-hidden="true">
                                    <?php if ($header_is_svg) : ?>
                                        <?php echo alsalam_sanitize_inline_svg($header_thumb_val); ?>
                                    <?php elseif ($header_thumb_url !== '') : ?>
                                        <img src="<?php echo esc_url($header_thumb_url); ?>" alt="" />
                                    <?php else : ?>
                                        <span class="dashicons dashicons-format-image"></span>
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                            <span class="item-title"><?php echo esc_html($item_title); ?></span>
                            <div class="alsalam-repeater-item-actions">
                                <button type="button" class="alsalam-repeater-item-toggle" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle item', 'alsalam'); ?>">
                                    <span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="alsalam-repeater-item-remove" aria-label="<?php esc_attr_e('Remove item', 'alsalam'); ?>">
                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>

                        <div class="alsalam-repeater-item-content">
                            <?php foreach ($this->fields as $field_id => $field) :
                                $ftype         = $field['type'] ?? 'text';
                                $current_value = isset($item_values[$field_id]) ? (string) $item_values[$field_id] : '';
                                $trimmed_val   = trim($current_value);
                                $is_svg        = ($trimmed_val !== '' && stripos($trimmed_val, '<svg') === 0);
                                $placeholder   = isset($field['placeholder']) ? (string) $field['placeholder'] : '';
                                $help          = isset($field['help']) ? (string) $field['help'] : '';
                            ?>
                                <div class="alsalam-repeater-field">
                                    <span class="customize-control-title"><?php echo esc_html($field['label'] ?? $field_id); ?></span>
                                    <?php if ($ftype === 'text' || $ftype === 'date') : ?>
                                        <input type="text" data-field="<?php echo esc_attr($field_id); ?>" value="<?php echo esc_attr($current_value); ?>" placeholder="<?php echo esc_attr($placeholder); ?>" />
                                    <?php elseif ($ftype === 'link' || $ftype === 'url') : ?>
                                        <input type="text" class="alsalam-repeater-link" dir="ltr" data-field="<?php echo esc_attr($field_id); ?>" value="<?php echo esc_attr($current_value); ?>" placeholder="<?php echo esc_attr($placeholder ?: '/about/ or https://...'); ?>" />
                                    <?php elseif ($ftype === 'number') :
                                        $n_min  = isset($field['min']) ? $field['min'] : 1;
                                        $n_max  = isset($field['max']) ? $field['max'] : 5;
                                        $n_step = isset($field['step']) ? $field['step'] : 0.1;
                                    ?>
                                        <input type="number" data-field="<?php echo esc_attr($field_id); ?>" min="<?php echo esc_attr($n_min); ?>" max="<?php echo esc_attr($n_max); ?>" step="<?php echo esc_attr($n_step); ?>" value="<?php echo esc_attr($current_value); ?>" />
                                    <?php elseif ($ftype === 'select' && !empty($field['choices']) && is_array($field['choices'])) : ?>
                                        <select data-field="<?php echo esc_attr($field_id); ?>">
                                            <?php foreach ($field['choices'] as $c_val => $c_label) : ?>
                                                <option value="<?php echo esc_attr($c_val); ?>" <?php selected($current_value, $c_val); ?>><?php echo esc_html($c_label); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php elseif ($ftype === 'textarea') : ?>
                                        <textarea data-field="<?php echo esc_attr($field_id); ?>" rows="3" placeholder="<?php echo esc_attr($placeholder); ?>"><?php echo esc_textarea($current_value); ?></textarea>
                                    <?php elseif ($ftype === 'image' || $ftype === 'svg') :
                                        $f_bg      = !empty($field['preview_bg']) ? sanitize_key($field['preview_bg']) : 'checker';
                                        $allow_svg = !empty($field['allow_svg']);
                                        $img_src   = (!$is_svg && $trimmed_val !== '') ? alsalam_fix_asset_url($trimmed_val, false) : '';
                                        $fname     = (!$is_svg && $trimmed_val !== '') ? rawurldecode(basename((string) parse_url($trimmed_val, PHP_URL_PATH))) : ($is_svg ? __('Inline SVG icon', 'alsalam') : '');
                                    ?>
                                        <div class="image-uploader is-bg-<?php echo esc_attr($f_bg); ?>" data-allow-svg="<?php echo $allow_svg ? '1' : '0'; ?>">
                                            <input type="hidden" class="image-url-input" data-field="<?php echo esc_attr($field_id); ?>" value="<?php echo esc_attr($current_value); ?>" />
                                            <div class="alsalam-rep-media-card">
                                                <div class="alsalam-rep-media-preview">
                                                    <div class="svg-preview" style="<?php echo $is_svg ? '' : 'display:none;'; ?>">
                                                        <?php echo $is_svg ? alsalam_sanitize_inline_svg($trimmed_val) : ''; ?>
                                                    </div>
                                                    <img src="<?php echo esc_url($img_src); ?>" class="image-preview" alt="" style="<?php echo ($is_svg || $img_src === '') ? 'display:none;' : ''; ?>" />
                                                    <div class="alsalam-rep-placeholder" style="<?php echo ($trimmed_val !== '') ? 'display:none;' : ''; ?>">
                                                        <span class="dashicons dashicons-format-image" aria-hidden="true"></span>
                                                        <span><?php esc_html_e('No image selected', 'alsalam'); ?></span>
                                                    </div>
                                                </div>
                                                <div class="alsalam-rep-filename" style="<?php echo ($fname !== '') ? '' : 'display:none;'; ?>"><?php echo esc_html($fname); ?></div>
                                            </div>
                                            <div class="alsalam-rep-media-actions">
                                                <button type="button" class="button button-secondary alsalam-upload-button"><?php echo $trimmed_val !== '' ? esc_html__('Change Image', 'alsalam') : esc_html__('Select Image', 'alsalam'); ?></button>
                                                <?php if ($allow_svg) : ?>
                                                    <button type="button" class="button-link alsalam-toggle-svg-input"><?php esc_html_e('Custom SVG', 'alsalam'); ?></button>
                                                <?php endif; ?>
                                                <button type="button" class="button-link-delete alsalam-remove-button" style="<?php echo $trimmed_val === '' ? 'display:none;' : ''; ?>"><?php esc_html_e('Remove', 'alsalam'); ?></button>
                                            </div>
                                            <?php if ($allow_svg) : ?>
                                                <div class="alsalam-svg-code-wrap" style="display:none;">
                                                    <textarea class="alsalam-svg-code-input" rows="3" dir="ltr" placeholder="<svg>...</svg>"><?php echo $is_svg ? esc_textarea($trimmed_val) : ''; ?></textarea>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($help !== '') : ?>
                                        <span class="description customize-control-description"><?php echo esc_html($help); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="button button-primary alsalam-repeater-add" <?php disabled($at_limit); ?>>
                <span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
                <span><?php esc_html_e('Add Item', 'alsalam'); ?></span>
            </button>
        </div>
        <?php
    }
}
