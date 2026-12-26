<?php
/**
 * Custom Post Type Metaboxes (Products & Gallery)
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

/**
 * Register Metaboxes for CPTs
 */
function alsalam_add_cpt_metaboxes() {
    // Products Metabox
    add_meta_box(
        'alsalam_product_specs',
        __('Product Specifications & Tags', 'alsalam'),
        'alsalam_render_product_metabox',
        'alsalam_product',
        'normal',
        'high'
    );

    // Gallery Metabox (Details)
    add_meta_box(
        'alsalam_gallery_details',
        __('Gallery Item Details', 'alsalam'),
        'alsalam_render_gallery_metabox',
        'alsalam_gallery',
        'side',
        'default'
    );

    // Gallery Multi-Media Album Metabox (Photos & Videos)
    add_meta_box(
        'alsalam_gallery_album',
        __('Gallery Media (Photos & Videos)', 'alsalam'),
        'alsalam_render_gallery_album_metabox',
        'alsalam_gallery',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'alsalam_add_cpt_metaboxes');

add_action('admin_enqueue_scripts', 'alsalam_enqueue_cpt_metabox_assets');
function alsalam_enqueue_cpt_metabox_assets($hook) {
    if ($hook !== 'post.php' && $hook !== 'post-new.php') return;
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'alsalam_gallery') {
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
    }
}

/**
 * Render Product Metabox
 */
function alsalam_render_product_metabox($post) {
    wp_nonce_field('alsalam_save_product_meta', 'alsalam_product_meta_nonce');

    $tag1 = get_post_meta($post->ID, '_alsalam_product_tag1', true);
    $tag2 = get_post_meta($post->ID, '_alsalam_product_tag2', true);
    $tag3 = get_post_meta($post->ID, '_alsalam_product_tag3', true);

    // Default fallbacks
    if (empty($tag1)) $tag1 = 'BFS Sterile Bottle';
    if (empty($tag2)) $tag2 = '500ml';
    if (empty($tag3)) $tag3 = 'GMP Certified';

    ?>
    <div class="alsalam-metabox-wrapper" style="padding: 10px 0;">
        <style>
            .alsalam-row { margin-bottom: 15px; }
            .alsalam-row label { display: block; font-weight: 600; margin-bottom: 5px; color: #1e1e1e; }
            .alsalam-row input[type="text"] { width: 100%; padding: 6px 10px; border-radius: 4px; border: 1px solid #8c8f94; }
            .alsalam-help { font-size: 12px; color: #646970; margin-top: 4px; display: block; }
            .alsalam-box { background: #f0f0f1; border: 1px solid #c3c4c7; padding: 15px; border-radius: 6px; }
        </style>

        <div class="alsalam-box">
            <div class="alsalam-row">
                <label for="alsalam_product_tag1"><?php esc_html_e('Packaging Presentation (Tag 1)', 'alsalam'); ?></label>
                <input type="text" id="alsalam_product_tag1" name="alsalam_product_tag1" value="<?php echo esc_attr($tag1); ?>">
                <span class="alsalam-help"><?php esc_html_e('e.g., BFS Sterile Bottle, Aseptic BFS Pack', 'alsalam'); ?></span>
            </div>

            <div class="alsalam-row">
                <label for="alsalam_product_tag2"><?php esc_html_e('Volume Availability (Tag 2)', 'alsalam'); ?></label>
                <input type="text" id="alsalam_product_tag2" name="alsalam_product_tag2" value="<?php echo esc_attr($tag2); ?>">
                <span class="alsalam-help"><?php esc_html_e('e.g., 500ml, 100ml', 'alsalam'); ?></span>
            </div>

            <div class="alsalam-row">
                <label for="alsalam_product_tag3"><?php esc_html_e('Quality Grade (Tag 3)', 'alsalam'); ?></label>
                <input type="text" id="alsalam_product_tag3" name="alsalam_product_tag3" value="<?php echo esc_attr($tag3); ?>">
                <span class="alsalam-help"><?php esc_html_e('e.g., GMP Certified, USP Standard, European GMP', 'alsalam'); ?></span>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render Gallery Metabox
 */
function alsalam_render_gallery_metabox($post) {
    wp_nonce_field('alsalam_save_gallery_meta', 'alsalam_gallery_meta_nonce');

    $location = get_post_meta($post->ID, '_alsalam_gallery_location', true);
    $photographer = get_post_meta($post->ID, '_alsalam_gallery_photographer', true);
    $media_type = get_post_meta($post->ID, '_alsalam_gallery_media_type', true) ?: 'image';

    ?>
    <div class="alsalam-metabox-wrapper">
        <style>
            .alsalam-side-row { margin-bottom: 15px; }
            .alsalam-side-row label { display: block; font-weight: 600; margin-bottom: 5px; color: #1e1e1e; }
            .alsalam-side-row input[type="text"], .alsalam-side-row select { width: 100%; padding: 5px; border-radius: 4px; border: 1px solid #8c8f94; }
        </style>

        <p style="font-size:13px; color:#646970; margin-top:0;">
            <?php esc_html_e('Optional details to display alongside the gallery item.', 'alsalam'); ?>
        </p>

        <div class="alsalam-side-row">
            <label for="alsalam_gallery_media_type"><?php esc_html_e('Media Type', 'alsalam'); ?></label>
            <select id="alsalam_gallery_media_type" name="alsalam_gallery_media_type">
                <option value="image" <?php selected($media_type, 'image'); ?>><?php esc_html_e('Image', 'alsalam'); ?></option>
                <option value="video" <?php selected($media_type, 'video'); ?>><?php esc_html_e('Video', 'alsalam'); ?></option>
            </select>
        </div>

        <div class="alsalam-side-row">
            <label for="alsalam_gallery_location"><?php esc_html_e('Location / Facility', 'alsalam'); ?></label>
            <input type="text" id="alsalam_gallery_location" name="alsalam_gallery_location" value="<?php echo esc_attr($location); ?>" placeholder="e.g., Cleanroom A">
        </div>

        <div class="alsalam-side-row">
            <label for="alsalam_gallery_photographer"><?php esc_html_e('Photographer / Source', 'alsalam'); ?></label>
            <input type="text" id="alsalam_gallery_photographer" name="alsalam_gallery_photographer" value="<?php echo esc_attr($photographer); ?>" placeholder="e.g., AL-SALAM Media">
        </div>
    </div>
    <?php
}

/**
 * Render Multi-Media Gallery Album Metabox (Photos & Videos) for alsalam_gallery CPT
 */
function alsalam_render_gallery_album_metabox($post) {
    $raw_ids   = get_post_meta($post->ID, '_alsalam_gallery_images', true);
    $image_ids = array_filter(array_map('absint', explode(',', (string) $raw_ids)));
    $videos    = get_post_meta($post->ID, '_alsalam_gallery_videos', true);
    if (!is_array($videos)) {
        $videos = [];
    }
    ?>
    <div id="alsalam-gallery-album-wrap" style="padding:8px 0;">
        <h4 style="margin:0 0 6px;font-size:13px;color:#1d2327;"><?php esc_html_e('Photos', 'alsalam'); ?></h4>
        <p style="margin-top:0;color:#646970;">
            <?php esc_html_e('Select multiple photos to display as a responsive carousel and interactive lightbox on this gallery page (in addition to the Featured Image). Drag photos to reorder.', 'alsalam'); ?>
        </p>
        <input type="hidden" id="alsalam_gallery_images_input" name="alsalam_gallery_images" value="<?php echo esc_attr(implode(',', $image_ids)); ?>" />
        <div id="alsalam-gallery-thumbs" style="display:flex;flex-wrap:wrap;gap:12px;margin:12px 0;">
            <?php foreach ($image_ids as $img_id) :
                $thumb = wp_get_attachment_image_url($img_id, 'thumbnail');
                if (!$thumb) continue;
            ?>
                <div class="alsalam-album-thumb" data-id="<?php echo esc_attr($img_id); ?>" style="position:relative;width:104px;height:104px;border-radius:8px;overflow:hidden;border:1px solid #cbd5e1;cursor:move;background:#f8fafc;">
                    <img src="<?php echo esc_url($thumb); ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">
                    <button type="button" class="alsalam-album-remove" title="<?php esc_attr_e('Remove photo', 'alsalam'); ?>" style="position:absolute;top:4px;right:4px;width:22px;height:22px;border:none;border-radius:50%;background:rgba(15,23,42,0.8);color:#fff;cursor:pointer;line-height:1;font-size:14px;">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="alsalam-gallery-add-images" class="button button-primary"><?php esc_html_e('Add / Select Gallery Photos', 'alsalam'); ?></button>
        <button type="button" id="alsalam-gallery-clear-images" class="button" style="<?php echo empty($image_ids) ? 'display:none;' : ''; ?>margin-left:6px;"><?php esc_html_e('Clear All', 'alsalam'); ?></button>

        <hr style="margin:20px 0;border:0;border-top:1px solid #dcdcde;">

        <h4 style="margin:0 0 6px;font-size:13px;color:#1d2327;"><?php esc_html_e('Videos', 'alsalam'); ?></h4>
        <p style="margin-top:0;color:#646970;">
            <?php esc_html_e('Add one or more videos from the Media Library (MP4, WebM, MOV) or paste YouTube / Vimeo links. Videos appear right inside the carousel and lightbox alongside photos.', 'alsalam'); ?>
        </p>
        <div id="alsalam-gallery-videos-list" style="display:flex;flex-direction:column;gap:10px;margin:12px 0;">
            <?php foreach ($videos as $v_idx => $video) :
                $v_url   = isset($video['url']) ? (string) $video['url'] : '';
                $v_title = isset($video['title']) ? (string) $video['title'] : '';
            ?>
                <div class="alsalam-video-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:6px;">
                    <span class="alsalam-video-handle" title="<?php esc_attr_e('Drag to reorder', 'alsalam'); ?>" style="cursor:move;color:#646970;font-size:16px;padding:0 4px;">&#8942;&#8942;</span>
                    <input type="url" name="alsalam_gallery_videos[<?php echo esc_attr($v_idx); ?>][url]" value="<?php echo esc_url($v_url); ?>" placeholder="https://... (MP4 / WebM / YouTube / Vimeo)" class="alsalam-video-url" style="flex:2 1 240px;padding:5px 8px;" />
                    <input type="text" name="alsalam_gallery_videos[<?php echo esc_attr($v_idx); ?>][title]" value="<?php echo esc_attr($v_title); ?>" placeholder="<?php esc_attr_e('Optional caption / title', 'alsalam'); ?>" style="flex:1 1 160px;padding:5px 8px;" />
                    <button type="button" class="button alsalam-video-pick"><?php esc_html_e('Select Video', 'alsalam'); ?></button>
                    <button type="button" class="button alsalam-video-remove" style="color:#b32d2e;">&times;</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="alsalam-gallery-add-video" class="button"><?php esc_html_e('+ Add Video', 'alsalam'); ?></button>
    </div>
    <script>
    jQuery(function($){
        var $wrap = $('#alsalam-gallery-thumbs');
        var $input = $('#alsalam_gallery_images_input');
        var $clearBtn = $('#alsalam-gallery-clear-images');
        var $videosList = $('#alsalam-gallery-videos-list');
        var frame;

        function syncIds() {
            var ids = [];
            $wrap.find('.alsalam-album-thumb').each(function(){
                var id = $(this).data('id');
                if (id) ids.push(id);
            });
            $input.val(ids.join(','));
            $clearBtn.toggle(ids.length > 0);
        }

        function reindexVideos() {
            $videosList.find('.alsalam-video-row').each(function(idx){
                $(this).find('input').each(function(){
                    var name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace(/\[\d+\]/, '[' + idx + ']'));
                    }
                });
            });
        }

        if (typeof $.fn.sortable !== 'undefined') {
            $wrap.sortable({ update: syncIds });
            $videosList.sortable({ handle: '.alsalam-video-handle', update: reindexVideos });
        }

        $wrap.on('click', '.alsalam-album-remove', function(){
            $(this).closest('.alsalam-album-thumb').remove();
            syncIds();
        });

        $clearBtn.on('click', function(){
            $wrap.empty();
            syncIds();
        });

        $('#alsalam-gallery-add-images').on('click', function(e){
            e.preventDefault();
            if (!frame) {
                frame = wp.media({
                    title: '<?php echo esc_js(__('Select Gallery Photos', 'alsalam')); ?>',
                    button: { text: '<?php echo esc_js(__('Add to Gallery', 'alsalam')); ?>' },
                    multiple: 'add',
                    library: { type: 'image' }
                });
                frame.on('select', function(){
                    var selection = frame.state().get('selection');
                    selection.each(function(att){
                        var obj = att.toJSON();
                        if ($wrap.find('.alsalam-album-thumb[data-id="' + obj.id + '"]').length) return;
                        var url = (obj.sizes && obj.sizes.thumbnail) ? obj.sizes.thumbnail.url : obj.url;
                        $wrap.append(
                            '<div class="alsalam-album-thumb" data-id="' + obj.id + '" style="position:relative;width:104px;height:104px;border-radius:8px;overflow:hidden;border:1px solid #cbd5e1;cursor:move;background:#f8fafc;">' +
                            '<img src="' + url + '" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">' +
                            '<button type="button" class="alsalam-album-remove" style="position:absolute;top:4px;right:4px;width:22px;height:22px;border:none;border-radius:50%;background:rgba(15,23,42,0.8);color:#fff;cursor:pointer;line-height:1;font-size:14px;">&times;</button>' +
                            '</div>'
                        );
                    });
                    syncIds();
                });
            }
            frame.open();
        });

        $('#alsalam-gallery-add-video').on('click', function(e){
            e.preventDefault();
            var idx = $videosList.find('.alsalam-video-row').length;
            var rowHtml = '' +
                '<div class="alsalam-video-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:6px;">' +
                '  <span class="alsalam-video-handle" title="<?php echo esc_js(__('Drag to reorder', 'alsalam')); ?>" style="cursor:move;color:#646970;font-size:16px;padding:0 4px;">&#8942;&#8942;</span>' +
                '  <input type="url" name="alsalam_gallery_videos[' + idx + '][url]" value="" placeholder="https://... (MP4 / WebM / YouTube / Vimeo)" class="alsalam-video-url" style="flex:2 1 240px;padding:5px 8px;" />' +
                '  <input type="text" name="alsalam_gallery_videos[' + idx + '][title]" value="" placeholder="<?php echo esc_js(__('Optional caption / title', 'alsalam')); ?>" style="flex:1 1 160px;padding:5px 8px;" />' +
                '  <button type="button" class="button alsalam-video-pick"><?php echo esc_js(__('Select Video', 'alsalam')); ?></button>' +
                '  <button type="button" class="button alsalam-video-remove" style="color:#b32d2e;">&times;</button>' +
                '</div>';
            $videosList.append(rowHtml);
        });

        $videosList.on('click', '.alsalam-video-remove', function(){
            $(this).closest('.alsalam-video-row').remove();
            reindexVideos();
        });

        $videosList.on('click', '.alsalam-video-pick', function(e){
            e.preventDefault();
            var $row = $(this).closest('.alsalam-video-row');
            var vFrame = wp.media({
                title: '<?php echo esc_js(__('Select Video File', 'alsalam')); ?>',
                button: { text: '<?php echo esc_js(__('Use Video', 'alsalam')); ?>' },
                multiple: false,
                library: { type: 'video' }
            });
            vFrame.on('select', function(){
                var obj = vFrame.state().get('selection').first().toJSON();
                $row.find('.alsalam-video-url').val(obj.url || '');
                var $titleInput = $row.find('input[type="text"]');
                if (!$titleInput.val() && obj.title) {
                    $titleInput.val(obj.title);
                }
            });
            vFrame.open();
        });
    });
    </script>
    <?php
}

/**
 * Save Metabox Data
 */
function alsalam_save_cpt_meta($post_id) {
    // Check if our nonce is set and verify it.
    if (isset($_POST['alsalam_product_meta_nonce']) && wp_verify_nonce($_POST['alsalam_product_meta_nonce'], 'alsalam_save_product_meta')) {
        // Stop WP from clearing custom fields on autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        if (isset($_POST['alsalam_product_tag1'])) {
            update_post_meta($post_id, '_alsalam_product_tag1', sanitize_text_field($_POST['alsalam_product_tag1']));
        }
        if (isset($_POST['alsalam_product_tag2'])) {
            update_post_meta($post_id, '_alsalam_product_tag2', sanitize_text_field($_POST['alsalam_product_tag2']));
        }
        if (isset($_POST['alsalam_product_tag3'])) {
            update_post_meta($post_id, '_alsalam_product_tag3', sanitize_text_field($_POST['alsalam_product_tag3']));
        }
    }

    if (isset($_POST['alsalam_gallery_meta_nonce']) && wp_verify_nonce($_POST['alsalam_gallery_meta_nonce'], 'alsalam_save_gallery_meta')) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        if (isset($_POST['alsalam_gallery_location'])) {
            update_post_meta($post_id, '_alsalam_gallery_location', sanitize_text_field($_POST['alsalam_gallery_location']));
        }
        if (isset($_POST['alsalam_gallery_photographer'])) {
            update_post_meta($post_id, '_alsalam_gallery_photographer', sanitize_text_field($_POST['alsalam_gallery_photographer']));
        }
        if (isset($_POST['alsalam_gallery_media_type'])) {
            update_post_meta($post_id, '_alsalam_gallery_media_type', sanitize_text_field($_POST['alsalam_gallery_media_type']));
        }
        if (isset($_POST['alsalam_gallery_images'])) {
            $raw_ids = array_filter(array_map('absint', explode(',', sanitize_text_field(wp_unslash($_POST['alsalam_gallery_images'])))));
            update_post_meta($post_id, '_alsalam_gallery_images', implode(',', array_unique($raw_ids)));
        }
        if (isset($_POST['alsalam_gallery_videos']) && is_array($_POST['alsalam_gallery_videos'])) {
            $clean_videos = [];
            foreach (wp_unslash($_POST['alsalam_gallery_videos']) as $entry) {
                if (!is_array($entry)) {
                    continue;
                }
                $v_url = isset($entry['url']) ? esc_url_raw(trim((string) $entry['url'])) : '';
                if ($v_url === '') {
                    continue;
                }
                $v_title = isset($entry['title']) ? sanitize_text_field((string) $entry['title']) : '';
                $clean_videos[] = [
                    'url'   => $v_url,
                    'title' => $v_title,
                ];
            }
            if (!empty($clean_videos)) {
                update_post_meta($post_id, '_alsalam_gallery_videos', $clean_videos);
            } else {
                delete_post_meta($post_id, '_alsalam_gallery_videos');
            }
        } else {
            delete_post_meta($post_id, '_alsalam_gallery_videos');
        }
    }
}
add_action('save_post', 'alsalam_save_cpt_meta');
