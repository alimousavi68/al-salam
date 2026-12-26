(function($) {
    var cfg = window.alsalamCustomizer || {};
    var i18n = cfg.i18n || {};
    var knownHosts = (cfg.knownHosts || []).map(function(h) { return String(h).toLowerCase(); });

    function toRelativeUrl(raw) {
        var val = $.trim(String(raw || ''));
        if (!val || val.charAt(0) === '#') {
            return val;
        }
        if (/^(mailto|tel):/i.test(val)) {
            return val;
        }
        if (/^https?:\/\//i.test(val)) {
            try {
                var parsed = new URL(val);
                var host = parsed.hostname.toLowerCase();
                if (host === window.location.hostname.toLowerCase() || knownHosts.indexOf(host) !== -1) {
                    var rel = parsed.pathname || '/';
                    if (parsed.search) rel += parsed.search;
                    if (parsed.hash) rel += parsed.hash;
                    return '/' + rel.replace(/^\/+/, '');
                }
            } catch (e) {}
            return val;
        }
        return '/' + val.replace(/^\/+/, '');
    }

    function fileBasename(url) {
        var str = String(url || '');
        if (!str) return '';
        var clean = str.split('#')[0].split('?')[0];
        var parts = clean.split('/');
        var name = parts[parts.length - 1] || clean;
        try { return decodeURIComponent(name); } catch (e) { return name; }
    }

    function classifyLink(val) {
        val = $.trim(String(val || ''));
        if (!val) return { kind: 'empty', label: i18n.linkEmpty || 'Empty' };
        if (val.charAt(0) === '#') return { kind: 'anchor', label: i18n.linkAnchor || 'Anchor' };
        if (/^(mailto|tel):/i.test(val)) return { kind: 'protocol', label: i18n.linkDirect || 'Direct' };
        if (/^https?:\/\//i.test(val)) return { kind: 'external', label: i18n.linkExternal || 'External' };
        return { kind: 'internal', label: i18n.linkRelative || 'Relative' };
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /* -----------------------------------------
     * Standalone Media Control (Image / Video)
     * ----------------------------------------- */
    function initMediaControl($control) {
        if ($control.data('alsalamMediaInit')) return;
        $control.data('alsalamMediaInit', true);

        var mediaType = $control.attr('data-media-type') || 'image';
        var $input = $control.find('.alsalam-media-value');
        var $card = $control.find('.alsalam-media-card');
        var $img = $control.find('.alsalam-preview-img');
        var $video = $control.find('.alsalam-preview-video');
        var $placeholder = $control.find('.alsalam-media-placeholder');
        var $meta = $control.find('.alsalam-media-meta');
        var $filename = $control.find('.alsalam-media-filename');
        var $selectBtn = $control.find('.alsalam-media-select');
        var $removeBtn = $control.find('.alsalam-media-remove');

        function renderState(storedVal, previewUrl) {
            var has = $.trim(storedVal || '') !== '';
            $card.toggleClass('has-media', has).toggleClass('is-empty', !has);
            if (has) {
                var fname = fileBasename(storedVal);
                if (mediaType === 'video') {
                    $video.attr('src', previewUrl || storedVal).show();
                } else {
                    $img.attr('src', previewUrl || storedVal).show();
                }
                $placeholder.hide();
                $filename.text(fname).attr('title', fname);
                $meta.show();
                $removeBtn.show();
                $selectBtn.text($selectBtn.attr('data-label-change') || 'Change');
            } else {
                if (mediaType === 'video') {
                    $video.attr('src', '').hide();
                } else {
                    $img.attr('src', '').hide();
                }
                $placeholder.show();
                $meta.hide();
                $removeBtn.hide();
                $selectBtn.text($selectBtn.attr('data-label-select') || 'Select');
            }
        }

        $selectBtn.on('click', function(e) {
            e.preventDefault();
            var frame = wp.media({
                title: mediaType === 'video' ? (i18n.selectVideo || 'Select Video') : (i18n.selectImage || 'Select Image'),
                library: { type: mediaType },
                button: { text: mediaType === 'video' ? (i18n.useVideo || 'Use this video') : (i18n.useImage || 'Use this image') },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                var rel = toRelativeUrl(attachment.url);
                $input.val(rel).trigger('change');
                renderState(rel, attachment.url);
            });
            frame.open();
        });

        $removeBtn.on('click', function(e) {
            e.preventDefault();
            $input.val('').trigger('change');
            renderState('', '');
        });
    }

    /* -----------------------------------------
     * Standalone Relative Link Control
     * ----------------------------------------- */
    function initLinkControl($control) {
        if ($control.data('alsalamLinkInit')) return;
        $control.data('alsalamLinkInit', true);

        var $picker = $control.find('.alsalam-link-page-picker');
        var $input = $control.find('.alsalam-link-input');
        var $badge = $control.find('.alsalam-link-badge');

        function syncBadge(val) {
            var info = classifyLink(val);
            $badge
                .removeClass('is-internal is-external is-anchor is-protocol is-empty')
                .addClass('is-' + info.kind)
                .text(info.label);
        }

        $picker.on('change', function() {
            var chosen = $(this).val();
            if (chosen) {
                $input.val(chosen).trigger('change');
                syncBadge(chosen);
            }
        });

        $input.on('blur', function() {
            var normalized = toRelativeUrl($(this).val());
            if (normalized !== $(this).val()) {
                $(this).val(normalized).trigger('change');
            }
            syncBadge(normalized);
            var matched = $picker.find('option[value="' + normalized.replace(/"/g, '\\"') + '"]').length > 0;
            $picker.val(matched ? normalized : '');
        });

        $input.on('input', function() {
            syncBadge($(this).val());
        });
    }

    /* -----------------------------------------
     * Repeater Control
     * ----------------------------------------- */
    function initRepeaterControl($control) {
        if ($control.data('alsalamRepeaterInit')) return;
        $control.data('alsalamRepeaterInit', true);

        var $input = $control.find('.alsalam-repeater-value');
        var $itemsContainer = $control.find('.alsalam-repeater-items');
        var $countBadge = $control.find('.alsalam-repeater-count');
        var $addBtn = $control.find('.alsalam-repeater-add');
        var limit = parseInt($control.attr('data-limit'), 10) || 0;
        var thumbKey = $control.attr('data-thumb-key') || '';
        var thumbBg = $control.attr('data-thumb-bg') || 'checker';
        var fieldsJSON = $itemsContainer.attr('data-fields');
        var fields = {};
        try { fields = fieldsJSON ? JSON.parse(fieldsJSON) : {}; } catch (e) { fields = {}; }

        function refreshCounter() {
            var count = $itemsContainer.find('> .alsalam-repeater-item').length;
            $countBadge.text(limit > 0 ? (count + ' / ' + limit) : String(count));
            $addBtn.prop('disabled', limit > 0 && count >= limit);
        }

        function refreshItemHeader($item, index) {
            var label = '';
            ['label', 'title', 'name', 'badge1', 'url'].some(function(key) {
                var val = $item.find('[data-field="' + key + '"]').val();
                if (val && $.trim(val) !== '' && $.trim(val) !== '#') {
                    label = $.trim(val).replace(/<[^>]*>/g, '');
                    return true;
                }
                return false;
            });
            $item.find('> .alsalam-repeater-item-header .item-title').text(label || ('Item #' + (index + 1)));

            if (thumbKey) {
                var $thumb = $item.find('> .alsalam-repeater-item-header .alsalam-item-thumb');
                var raw = $.trim($item.find('[data-field="' + thumbKey + '"]').val() || '');
                if (!raw) {
                    $thumb.addClass('is-empty').html('<span class="dashicons dashicons-format-image"></span>');
                } else if (raw.toLowerCase().indexOf('<svg') === 0) {
                    $thumb.removeClass('is-empty').html(raw);
                } else {
                    $thumb.removeClass('is-empty').empty().append($('<img>', { src: raw, alt: '' }));
                }
            }
        }

        function updateRepeaterValue() {
            var data = [];
            $itemsContainer.find('> .alsalam-repeater-item').each(function(idx) {
                var $item = $(this);
                var itemData = {};
                $item.find('[data-field]').each(function() {
                    var fieldId = $(this).attr('data-field');
                    itemData[fieldId] = $(this).val();
                });
                refreshItemHeader($item, idx);
                data.push(itemData);
            });
            refreshCounter();
            $input.val(JSON.stringify(data)).trigger('change');
        }

        // Toggle accordion
        $itemsContainer.on('click', '.alsalam-repeater-item-header', function(e) {
            if ($(e.target).closest('.alsalam-repeater-item-remove, .alsalam-drag-handle').length) {
                return;
            }
            e.preventDefault();
            var $item = $(this).closest('.alsalam-repeater-item');
            var $content = $item.find('> .alsalam-repeater-item-content');
            var isOpen = !$content.hasClass('active');
            $content.toggleClass('active', isOpen);
            $item.toggleClass('is-open', isOpen);
            $(this).find('.alsalam-repeater-item-toggle').attr('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Remove item
        $itemsContainer.on('click', '.alsalam-repeater-item-remove', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (window.confirm(i18n.confirmRemove || 'Are you sure you want to remove this item?')) {
                $(this).closest('.alsalam-repeater-item').remove();
                updateRepeaterValue();
            }
        });

        // Field updates (normalize relative URLs on blur)
        $itemsContainer.on('blur', '.alsalam-repeater-link', function() {
            var norm = toRelativeUrl($(this).val());
            if (norm !== $(this).val()) {
                $(this).val(norm);
            }
            updateRepeaterValue();
        });

        $itemsContainer.on('input change', 'input[data-field], textarea[data-field], select[data-field]', function() {
            updateRepeaterValue();
        });

        // Add Item (safe DOM assembly)
        $addBtn.on('click', function(e) {
            e.preventDefault();
            var currentCount = $itemsContainer.find('> .alsalam-repeater-item').length;
            if (limit > 0 && currentCount >= limit) return;

            var idx = currentCount + 1;
            var $item = $('<div class="alsalam-repeater-item is-open"></div>');
            var $header = $('<div class="alsalam-repeater-item-header"></div>');
            $header.append('<span class="alsalam-drag-handle dashicons dashicons-menu" aria-hidden="true"></span>');
            if (thumbKey) {
                $header.append('<span class="alsalam-item-thumb is-bg-' + escapeHtml(thumbBg) + ' is-empty" aria-hidden="true"><span class="dashicons dashicons-format-image"></span></span>');
            }
            $header.append($('<span class="item-title"></span>').text('Item #' + idx));
            $header.append(
                '<div class="alsalam-repeater-item-actions">' +
                    '<button type="button" class="alsalam-repeater-item-toggle" aria-expanded="true"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>' +
                    '<button type="button" class="alsalam-repeater-item-remove"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>' +
                '</div>'
            );

            var $content = $('<div class="alsalam-repeater-item-content active"></div>');

            $.each(fields, function(fieldId, field) {
                var ftype = field.type || 'text';
                var $fwrap = $('<div class="alsalam-repeater-field"></div>');
                $fwrap.append($('<span class="customize-control-title"></span>').text(field.label || fieldId));

                if (ftype === 'text' || ftype === 'date') {
                    $fwrap.append($('<input type="text">').attr({ 'data-field': fieldId, placeholder: field.placeholder || '' }));
                } else if (ftype === 'link' || ftype === 'url') {
                    $fwrap.append($('<input type="text" class="alsalam-repeater-link" dir="ltr">').attr({ 'data-field': fieldId, placeholder: field.placeholder || '/about/ or https://...' }));
                } else if (ftype === 'number') {
                    $fwrap.append($('<input type="number">').attr({
                        'data-field': fieldId,
                        min: field.min !== undefined ? field.min : 1,
                        max: field.max !== undefined ? field.max : 5,
                        step: field.step !== undefined ? field.step : 0.1,
                        value: field.default !== undefined ? field.default : ''
                    }));
                } else if (ftype === 'select' && field.choices) {
                    var $sel = $('<select></select>').attr('data-field', fieldId);
                    $.each(field.choices, function(cv, cl) {
                        $sel.append($('<option></option>').attr('value', cv).text(cl));
                    });
                    $fwrap.append($sel);
                } else if (ftype === 'textarea') {
                    $fwrap.append($('<textarea rows="3"></textarea>').attr({ 'data-field': fieldId, placeholder: field.placeholder || '' }));
                } else if (ftype === 'image' || ftype === 'svg') {
                    var fbg = field.preview_bg || 'checker';
                    var allowSvg = field.allow_svg ? '1' : '0';
                    var $up = $('<div class="image-uploader"></div>').addClass('is-bg-' + fbg).attr('data-allow-svg', allowSvg);
                    $up.append($('<input type="hidden" class="image-url-input">').attr('data-field', fieldId));
                    $up.append(
                        '<div class="alsalam-rep-media-card">' +
                            '<div class="alsalam-rep-media-preview">' +
                                '<div class="svg-preview" style="display:none;"></div>' +
                                '<img src="" class="image-preview" alt="" style="display:none;" />' +
                                '<div class="alsalam-rep-placeholder"><span class="dashicons dashicons-format-image" aria-hidden="true"></span><span>' + escapeHtml(i18n.noImage || 'No image selected') + '</span></div>' +
                            '</div>' +
                            '<div class="alsalam-rep-filename" style="display:none;"></div>' +
                        '</div>'
                    );
                    var $acts = $('<div class="alsalam-rep-media-actions"></div>');
                    $acts.append($('<button type="button" class="button button-secondary alsalam-upload-button"></button>').text(i18n.selectImage || 'Select Image'));
                    if (allowSvg === '1') {
                        $acts.append($('<button type="button" class="button-link alsalam-toggle-svg-input"></button>').text(i18n.customSvg || 'Custom SVG'));
                    }
                    $acts.append($('<button type="button" class="button-link-delete alsalam-remove-button" style="display:none;"></button>').text(i18n.remove || 'Remove'));
                    $up.append($acts);
                    if (allowSvg === '1') {
                        $up.append('<div class="alsalam-svg-code-wrap" style="display:none;"><textarea class="alsalam-svg-code-input" rows="3" dir="ltr" placeholder="<svg>...</svg>"></textarea></div>');
                    }
                    $fwrap.append($up);
                }

                if (field.help) {
                    $fwrap.append($('<span class="description customize-control-description"></span>').text(field.help));
                }
                $content.append($fwrap);
            });

            $item.append($header).append($content);
            $itemsContainer.append($item);
            updateRepeaterValue();
        });

        // Media Library Uploader inside Repeater
        $itemsContainer.on('click', '.alsalam-upload-button', function(e) {
            e.preventDefault();
            var $wrapper = $(this).closest('.image-uploader');
            var $fieldInput = $wrapper.find('.image-url-input');
            var $preview = $wrapper.find('.image-preview');
            var $svgPreview = $wrapper.find('.svg-preview');
            var $placeholder = $wrapper.find('.alsalam-rep-placeholder');
            var $fname = $wrapper.find('.alsalam-rep-filename');
            var $removeBtn = $wrapper.find('.alsalam-remove-button');
            var $uploadBtn = $(this);

            var customUploader = wp.media({
                title: i18n.selectImage || 'Select Image',
                library: { type: 'image' },
                button: { text: i18n.useImage || 'Use this image' },
                multiple: false
            }).on('select', function() {
                var attachment = customUploader.state().get('selection').first().toJSON();
                var rel = toRelativeUrl(attachment.url);
                $fieldInput.val(rel);
                $svgPreview.empty().hide();
                $placeholder.hide();
                $preview.attr('src', attachment.url).show();
                $fname.text(fileBasename(rel)).show();
                $removeBtn.show();
                $uploadBtn.text(i18n.changeImage || 'Change Image');
                $wrapper.find('.alsalam-svg-code-input').val('');
                updateRepeaterValue();
            });
            customUploader.open();
        });

        // Media Remove inside Repeater
        $itemsContainer.on('click', '.alsalam-remove-button', function(e) {
            e.preventDefault();
            var $wrapper = $(this).closest('.image-uploader');
            $wrapper.find('.image-url-input').val('');
            $wrapper.find('.image-preview').attr('src', '').hide();
            $wrapper.find('.svg-preview').empty().hide();
            $wrapper.find('.alsalam-rep-placeholder').show();
            $wrapper.find('.alsalam-rep-filename').text('').hide();
            $wrapper.find('.alsalam-upload-button').text(i18n.selectImage || 'Select Image');
            $wrapper.find('.alsalam-svg-code-input').val('');
            $(this).hide();
            updateRepeaterValue();
        });

        // Optional inline SVG editor (enabled only for Social Links)
        $itemsContainer.on('click', '.alsalam-toggle-svg-input', function(e) {
            e.preventDefault();
            $(this).closest('.image-uploader').find('.alsalam-svg-code-wrap').slideToggle(150);
        });

        $itemsContainer.on('input change', '.alsalam-svg-code-input', function() {
            var val = $.trim($(this).val());
            var $wrapper = $(this).closest('.image-uploader');
            var $fieldInput = $wrapper.find('.image-url-input');
            var $preview = $wrapper.find('.image-preview');
            var $svgPreview = $wrapper.find('.svg-preview');
            var $placeholder = $wrapper.find('.alsalam-rep-placeholder');
            var $fname = $wrapper.find('.alsalam-rep-filename');
            var $removeBtn = $wrapper.find('.alsalam-remove-button');

            if (val.toLowerCase().indexOf('<svg') === 0) {
                $fieldInput.val(val);
                $preview.attr('src', '').hide();
                $placeholder.hide();
                $svgPreview.html(val).show();
                $fname.text(i18n.inlineSvg || 'Inline SVG icon').show();
                $removeBtn.show();
                updateRepeaterValue();
            }
        });

        // Sortable strictly via drag handle
        if (typeof $.fn.sortable !== 'undefined') {
            $itemsContainer.sortable({
                handle: '.alsalam-drag-handle',
                update: function() {
                    updateRepeaterValue();
                }
            });
        }

        refreshCounter();
    }

    function initAllInContainer($root) {
        $root.find('.alsalam-media-control').each(function() { initMediaControl($(this)); });
        $root.find('.alsalam-link-control').each(function() { initLinkControl($(this)); });
        $root.find('.alsalam-repeater-control').each(function() { initRepeaterControl($(this)); });
    }

    wp.customize.bind('ready', function() {
        $(document).on('input change', '.alsalam-slider-range', function() {
            var val = $(this).val();
            $(this).siblings('.alsalam-slider-value-pill').find('.alsalam-slider-value').text(val);
            var settingId = $(this).attr('data-customize-setting-link');
            if (settingId) {
                wp.customize(settingId, function(setting) {
                    setting.set(val);
                });
            }
        });

        initAllInContainer($(document));

        if (wp.customize.control && typeof wp.customize.control.bind === 'function') {
            wp.customize.control.bind('add', function(control) {
                if (control.container) {
                    initAllInContainer(control.container);
                }
            });
        }
    });
})(jQuery);
