<?php
/**
 * AL-SALAM Form Inbox System
 * Registers a hidden Custom Post Type 'alsalam_message' to serve as a central Admin Inbox for form submissions.
 */

defined('ABSPATH') || exit;

// 1. Register Custom Post Type & Taxonomy for Messages
add_action('init', 'alsalam_register_inbox_cpt');
function alsalam_register_inbox_cpt() {
    $labels = [
        'name'               => __('Form Inbox', 'alsalam'),
        'singular_name'      => __('Message', 'alsalam'),
        'menu_name'          => __('Inbox', 'alsalam'),
        'all_items'          => __('All Messages', 'alsalam'),
        'view_item'          => __('View Message', 'alsalam'),
        'search_items'       => __('Search Messages', 'alsalam'),
        'not_found'          => __('No messages found.', 'alsalam'),
        'not_found_in_trash' => __('No messages found in Trash.', 'alsalam')
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'capability_type'    => 'post',
        'map_meta_cap'       => true,
        'capabilities'       => [
            'create_posts' => 'do_not_allow',
        ],
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 25,
        'menu_icon'          => 'dashicons-email-alt',
        'supports'           => ['title'],
    ];

    register_post_type('alsalam_message', $args);

    // Taxonomy for Form Type (Contact, Inquiry, Join Us)
    register_taxonomy('message_type', 'alsalam_message', [
        'labels' => [
            'name' => __('Form Type', 'alsalam'),
            'singular_name' => __('Form Type', 'alsalam'),
        ],
        'public' => false,
        'show_ui' => true,
        'hierarchical' => true,
    ]);
}

// 2. Unread Tracking, Admin Badge & List Table UI
/**
 * Count unread published inbox messages (legacy messages without read meta count as unread).
 *
 * @return int
 */
function alsalam_get_unread_inbox_count() {
    global $wpdb;
    return (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(DISTINCT p.ID)
         FROM {$wpdb->posts} p
         LEFT JOIN {$wpdb->postmeta} pm
           ON pm.post_id = p.ID AND pm.meta_key = %s
         WHERE p.post_type = %s
           AND p.post_status = 'publish'
           AND (pm.meta_value IS NULL OR pm.meta_value <> '1')",
        '_alsalam_msg_is_read',
        'alsalam_message'
    ));
}

/**
 * Determine whether a specific inbox message is unread.
 *
 * @param int $post_id Message post ID.
 * @return bool
 */
function alsalam_is_message_unread($post_id) {
    return get_post_meta($post_id, '_alsalam_msg_is_read', true) !== '1';
}

/**
 * Return the clean Email-Box Reader URL for a given inbox message ID.
 *
 * @param int $post_id Message post ID.
 * @return string
 */
function alsalam_get_message_view_url($post_id) {
    return admin_url('edit.php?post_type=alsalam_message&page=alsalam_view_message&id=' . absint($post_id));
}

/**
 * Route Inbox row title/edit links to the Email-Box Reader view instead of the Post Editor.
 */
add_filter('get_edit_post_link', 'alsalam_filter_inbox_edit_link', 10, 2);
function alsalam_filter_inbox_edit_link($link, $post_id) {
    if (is_admin() && get_post_type($post_id) === 'alsalam_message') {
        return alsalam_get_message_view_url($post_id);
    }
    return $link;
}

/**
 * Register the hidden Email-Box Reader admin screen under Inbox.
 */
add_action('admin_menu', 'alsalam_register_message_viewer_page');
function alsalam_register_message_viewer_page() {
    add_submenu_page(
        'edit.php?post_type=alsalam_message',
        __('View Message', 'alsalam'),
        __('View Message', 'alsalam'),
        'edit_posts',
        'alsalam_view_message',
        'alsalam_render_message_viewer_page'
    );
}

/**
 * Hide the internal "View Message" submenu link from the left sidebar while keeping Inbox active.
 */
add_action('admin_head', 'alsalam_hide_message_viewer_submenu_css');
function alsalam_hide_message_viewer_submenu_css() {
    echo '<style>#adminmenu a[href*="page=alsalam_view_message"] { display: none !important; }</style>';
}

/**
 * Mark an inbox message as read before admin_menu renders so the badge updates immediately,
 * and redirect legacy post.php edit URLs into the minimal Email-Box Reader view.
 */
add_action('admin_init', 'alsalam_maybe_mark_message_read_on_view');
function alsalam_maybe_mark_message_read_on_view() {
    global $pagenow;
    $post_id = 0;

    if ($pagenow === 'post.php' && isset($_GET['action'], $_GET['post']) && $_GET['action'] === 'edit') {
        $candidate = absint($_GET['post']);
        if ($candidate && get_post_type($candidate) === 'alsalam_message') {
            if (current_user_can('edit_post', $candidate)) {
                wp_safe_redirect(alsalam_get_message_view_url($candidate));
                exit;
            }
        }
        return;
    }

    if ($pagenow === 'edit.php' && isset($_GET['post_type'], $_GET['page'], $_GET['id'])
        && $_GET['post_type'] === 'alsalam_message'
        && $_GET['page'] === 'alsalam_view_message'
    ) {
        $post_id = absint($_GET['id']);
    }

    if (!$post_id || get_post_type($post_id) !== 'alsalam_message') {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (empty($_GET['alsalam_keep_unread']) && alsalam_is_message_unread($post_id)) {
        update_post_meta($post_id, '_alsalam_msg_is_read', '1');
        update_post_meta($post_id, '_alsalam_msg_read_at', current_time('mysql'));
    }
}

/**
 * Add WordPress-standard notification badge (same style as Comments) next to Inbox menu item.
 */
add_action('admin_menu', 'alsalam_add_inbox_unread_badge', 999);
function alsalam_add_inbox_unread_badge() {
    if (!current_user_can('edit_posts')) {
        return;
    }
    $unread = alsalam_get_unread_inbox_count();
    if ($unread < 1) {
        return;
    }
    $badge_label = sprintf(
        _n('%s unread message', '%s unread messages', $unread, 'alsalam'),
        number_format_i18n($unread)
    );
    $badge_html = sprintf(
        ' <span class="awaiting-mod count-%1$d"><span class="pending-count" aria-hidden="true">%2$s</span><span class="comments-in-moderation-text screen-reader-text">%3$s</span></span>',
        $unread,
        esc_html(number_format_i18n($unread)),
        esc_html($badge_label)
    );

    global $menu, $submenu;
    if (is_array($menu)) {
        foreach ($menu as $key => $item) {
            if (isset($item[2]) && $item[2] === 'edit.php?post_type=alsalam_message') {
                $menu[$key][0] .= $badge_html;
                break;
            }
        }
    }
    if (isset($submenu['edit.php?post_type=alsalam_message']) && is_array($submenu['edit.php?post_type=alsalam_message'])) {
        foreach ($submenu['edit.php?post_type=alsalam_message'] as $sub_key => $sub_item) {
            if (isset($sub_item[2]) && $sub_item[2] === 'edit.php?post_type=alsalam_message') {
                $submenu['edit.php?post_type=alsalam_message'][$sub_key][0] .= $badge_html;
                break;
            }
        }
    }
}

// 2b. Custom Columns in Admin List Table
add_filter('manage_alsalam_message_posts_columns', 'alsalam_inbox_columns');
function alsalam_inbox_columns($columns) {
    $new_columns = [
        'cb'           => $columns['cb'],
        'title'        => __('Sender / Subject', 'alsalam'),
        'form_type'    => __('Form Type', 'alsalam'),
        'email_phone'  => __('Contact Info', 'alsalam'),
        'inbox_status' => __('Status', 'alsalam'),
        'date'         => $columns['date']
    ];
    return $new_columns;
}

add_action('manage_alsalam_message_posts_custom_column', 'alsalam_inbox_column_content', 10, 2);
function alsalam_inbox_column_content($column, $post_id) {
    switch ($column) {
        case 'form_type':
            $terms = get_the_terms($post_id, 'message_type');
            if ($terms && !is_wp_error($terms)) {
                $types = array_map(function($t) { return $t->name; }, $terms);
                echo '<strong>' . esc_html(implode(', ', $types)) . '</strong>';
            } else {
                echo '—';
            }
            break;
        case 'email_phone':
            $email = get_post_meta($post_id, '_alsalam_sender_email', true);
            $phone = get_post_meta($post_id, '_alsalam_sender_phone', true);
            if ($email) echo '<div>📧 ' . esc_html($email) . '</div>';
            if ($phone) echo '<div>📞 ' . esc_html($phone) . '</div>';
            break;
        case 'inbox_status':
            if (alsalam_is_message_unread($post_id)) {
                echo '<span class="alsalam-status-badge is-unread">' . esc_html__('New', 'alsalam') . '</span>';
            } else {
                echo '<span class="alsalam-status-badge is-read">' . esc_html__('Read', 'alsalam') . '</span>';
            }
            break;
    }
}

add_filter('post_class', 'alsalam_inbox_row_classes', 10, 3);
function alsalam_inbox_row_classes($classes, $css_class, $post_id) {
    if (is_admin() && get_post_type($post_id) === 'alsalam_message' && alsalam_is_message_unread($post_id)) {
        $classes[] = 'alsalam-msg-unread';
    }
    return $classes;
}

add_action('admin_head-edit.php', 'alsalam_inbox_admin_styles');
function alsalam_inbox_admin_styles() {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'alsalam_message') {
        return;
    }
    echo '<style>
        .post-type-alsalam_message .alsalam-msg-unread .row-title { font-weight: 700; color: #0f172a; }
        .post-type-alsalam_message .alsalam-msg-unread th,
        .post-type-alsalam_message .alsalam-msg-unread td { background-color: #f0fdfa; }
        .post-type-alsalam_message .alsalam-status-badge {
            display: inline-block; padding: 2px 9px; border-radius: 9999px;
            font-size: 11px; font-weight: 600; line-height: 1.5;
        }
        .post-type-alsalam_message .alsalam-status-badge.is-unread {
            background: #d63638; color: #fff;
        }
        .post-type-alsalam_message .alsalam-status-badge.is-read {
            background: #e2e8f0; color: #475569;
        }
        .post-type-alsalam_message .column-inbox_status { width: 90px; }
    </style>';
}

// 2c. Row Actions, Bulk Actions, Unread View & Form Type Filter
add_filter('post_row_actions', 'alsalam_inbox_row_actions', 10, 2);
function alsalam_inbox_row_actions($actions, $post) {
    if ($post->post_type !== 'alsalam_message' || !current_user_can('edit_post', $post->ID) || $post->post_status === 'trash') {
        return $actions;
    }
    unset($actions['edit'], $actions['inline hide-if-no-js']);
    $new_actions = [
        'view_msg' => '<a href="' . esc_url(alsalam_get_message_view_url($post->ID)) . '"><strong>' . esc_html__('View Message', 'alsalam') . '</strong></a>',
    ];
    $is_unread = alsalam_is_message_unread($post->ID);
    $new_state = $is_unread ? 'read' : 'unread';
    $label     = $is_unread ? __('Mark as read', 'alsalam') : __('Mark as unread', 'alsalam');
    $url       = wp_nonce_url(
        admin_url('admin-post.php?action=alsalam_toggle_message_read&post=' . absint($post->ID) . '&state=' . $new_state),
        'alsalam_toggle_read_' . $post->ID
    );
    $new_actions['alsalam_toggle_read'] = '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    return array_merge($new_actions, $actions);
}

add_action('admin_post_alsalam_toggle_message_read', 'alsalam_handle_toggle_message_read');
function alsalam_handle_toggle_message_read() {
    $post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    $state   = isset($_GET['state']) ? sanitize_key($_GET['state']) : '';
    if (!$post_id || get_post_type($post_id) !== 'alsalam_message' || !current_user_can('edit_post', $post_id)) {
        wp_die(esc_html__('You do not have sufficient permissions to modify this message.', 'alsalam'));
    }
    check_admin_referer('alsalam_toggle_read_' . $post_id);
    if ($state === 'read') {
        update_post_meta($post_id, '_alsalam_msg_is_read', '1');
        update_post_meta($post_id, '_alsalam_msg_read_at', current_time('mysql'));
        $redirect = wp_get_referer() ?: admin_url('edit.php?post_type=alsalam_message');
    } else {
        update_post_meta($post_id, '_alsalam_msg_is_read', '0');
        delete_post_meta($post_id, '_alsalam_msg_read_at');
        $ref = wp_get_referer();
        // If toggling back to unread from inside the reader, return to inbox list so it stays unread
        if ($ref && strpos($ref, 'page=alsalam_view_message') !== false) {
            $redirect = admin_url('edit.php?post_type=alsalam_message');
        } else {
            $redirect = $ref ?: admin_url('edit.php?post_type=alsalam_message');
        }
    }
    wp_safe_redirect($redirect);
    exit;
}

add_filter('bulk_actions-edit-alsalam_message', 'alsalam_inbox_bulk_actions');
function alsalam_inbox_bulk_actions($actions) {
    $actions['alsalam_mark_read']   = __('Mark as read', 'alsalam');
    $actions['alsalam_mark_unread'] = __('Mark as unread', 'alsalam');
    return $actions;
}

add_filter('handle_bulk_actions-edit-alsalam_message', 'alsalam_handle_inbox_bulk_actions', 10, 3);
function alsalam_handle_inbox_bulk_actions($redirect_to, $doaction, $post_ids) {
    if (!in_array($doaction, ['alsalam_mark_read', 'alsalam_mark_unread'], true)) {
        return $redirect_to;
    }
    $updated = 0;
    $val = ($doaction === 'alsalam_mark_read') ? '1' : '0';
    foreach ((array) $post_ids as $post_id) {
        $post_id = absint($post_id);
        if (!$post_id || get_post_type($post_id) !== 'alsalam_message' || !current_user_can('edit_post', $post_id)) {
            continue;
        }
        update_post_meta($post_id, '_alsalam_msg_is_read', $val);
        if ($val === '1') {
            update_post_meta($post_id, '_alsalam_msg_read_at', current_time('mysql'));
        } else {
            delete_post_meta($post_id, '_alsalam_msg_read_at');
        }
        $updated++;
    }
    return add_query_arg('alsalam_bulk_updated', $updated, $redirect_to);
}

add_action('admin_notices', 'alsalam_inbox_bulk_admin_notice');
function alsalam_inbox_bulk_admin_notice() {
    if (!isset($_GET['alsalam_bulk_updated'])) {
        return;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'alsalam_message') {
        return;
    }
    $count = absint($_GET['alsalam_bulk_updated']);
    if ($count > 0) {
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
            esc_html(sprintf(_n('%s message updated.', '%s messages updated.', $count, 'alsalam'), number_format_i18n($count)))
        );
    }
}

add_filter('views_edit-alsalam_message', 'alsalam_inbox_unread_view');
function alsalam_inbox_unread_view($views) {
    $unread = alsalam_get_unread_inbox_count();
    $is_current = isset($_GET['alsalam_read_status']) && $_GET['alsalam_read_status'] === 'unread';
    $url = admin_url('edit.php?post_type=alsalam_message&alsalam_read_status=unread');
    $class = $is_current ? ' class="current" aria-current="page"' : '';
    $views['unread'] = sprintf(
        '<a href="%s"%s>%s <span class="count">(%s)</span></a>',
        esc_url($url),
        $class,
        esc_html__('Unread', 'alsalam'),
        esc_html(number_format_i18n($unread))
    );
    return $views;
}

add_action('pre_get_posts', 'alsalam_filter_inbox_unread_query');
function alsalam_filter_inbox_unread_query($query) {
    if (!is_admin() || !$query->is_main_query() || $query->get('post_type') !== 'alsalam_message') {
        return;
    }
    if (isset($_GET['alsalam_read_status']) && $_GET['alsalam_read_status'] === 'unread') {
        $query->set('post_status', 'publish');
        $meta_query = (array) $query->get('meta_query');
        $meta_query[] = [
            'relation' => 'OR',
            [
                'key'     => '_alsalam_msg_is_read',
                'compare' => 'NOT EXISTS',
            ],
            [
                'key'     => '_alsalam_msg_is_read',
                'value'   => '1',
                'compare' => '!=',
            ],
        ];
        $query->set('meta_query', $meta_query);
    }
}

add_action('restrict_manage_posts', 'alsalam_inbox_type_filter_dropdown');
function alsalam_inbox_type_filter_dropdown($post_type) {
    if ($post_type !== 'alsalam_message') {
        return;
    }
    $selected = isset($_GET['message_type']) ? sanitize_text_field(wp_unslash($_GET['message_type'])) : '';
    wp_dropdown_categories([
        'show_option_all' => __('All Form Types', 'alsalam'),
        'taxonomy'        => 'message_type',
        'name'            => 'message_type',
        'orderby'         => 'name',
        'selected'        => $selected,
        'value_field'     => 'slug',
        'hierarchical'    => true,
        'show_count'      => true,
        'hide_empty'      => false,
    ]);
}

// 3. Minimal Email-Box Reader Screen (replaces WP Post Editor UX)
function alsalam_render_message_viewer_page() {
    $post_id = isset($_GET['id']) ? absint($_GET['id']) : 0;
    $post    = $post_id ? get_post($post_id) : null;

    if (!$post || $post->post_type !== 'alsalam_message' || !current_user_can('edit_post', $post->ID)) {
        echo '<div class="wrap"><div class="notice notice-error"><p>' . esc_html__('Message not found or you do not have permission to view it.', 'alsalam') . '</p></div>';
        echo '<p><a class="button" href="' . esc_url(admin_url('edit.php?post_type=alsalam_message')) . '">' . esc_html__('Back to Inbox', 'alsalam') . '</a></p></div>';
        return;
    }

    $terms      = get_the_terms($post->ID, 'message_type');
    $form_type  = ($terms && !is_wp_error($terms)) ? implode(', ', wp_list_pluck($terms, 'name')) : __('Message', 'alsalam');
    $is_unread  = alsalam_is_message_unread($post->ID);
    $sender     = (string) get_post_meta($post->ID, '_alsalam_sender_name', true);
    $email      = (string) get_post_meta($post->ID, '_alsalam_sender_email', true);
    $phone      = (string) get_post_meta($post->ID, '_alsalam_sender_phone', true);
    $lang_code  = (string) get_post_meta($post->ID, '_alsalam_msg_language', true);
    $subject    = (string) get_post_meta($post->ID, '_alsalam_msg_subject', true);
    $mail_sent  = get_post_meta($post->ID, '_alsalam_mail_sent', true);
    $mail_to    = (string) get_post_meta($post->ID, '_alsalam_mail_to', true);
    $mail_at    = (string) get_post_meta($post->ID, '_alsalam_mail_sent_at', true);

    $display_name = $sender !== '' ? $sender : ($email !== '' ? $email : __('Website Visitor', 'alsalam'));
    $initial      = mb_strtoupper(mb_substr(trim($display_name), 0, 1, 'UTF-8'), 'UTF-8');
    $display_subj = $subject !== '' ? $subject : $post->post_title;
    $date_full    = get_the_date(get_option('date_format') . ' · ' . get_option('time_format'), $post);
    $date_rel     = sprintf(__('%s ago', 'alsalam'), human_time_diff(get_post_time('U', true, $post), current_time('timestamp', true)));

    // Build conditional metadata cards
    $meta_labels = [
        '_alsalam_msg_company_name'     => __('Company', 'alsalam'),
        '_alsalam_msg_country'          => __('Country', 'alsalam'),
        '_alsalam_msg_job_title'        => __('Job Title', 'alsalam'),
        '_alsalam_msg_website'          => __('Website', 'alsalam'),
        '_alsalam_msg_inquiry_type'     => __('Inquiry Type', 'alsalam'),
        '_alsalam_msg_product_interest' => __('Product Interest', 'alsalam'),
        '_alsalam_msg_service_scope'    => __('Service Scope', 'alsalam'),
        '_alsalam_msg_estimated_volume' => __('Estimated Volume', 'alsalam'),
        '_alsalam_msg_department'       => __('Department', 'alsalam'),
        '_alsalam_msg_experience'       => __('Experience', 'alsalam'),
        '_alsalam_msg_cv_url'           => __('CV / LinkedIn', 'alsalam'),
    ];
    $meta_rows = [];
    foreach ($meta_labels as $mkey => $mlabel) {
        $mval = trim((string) get_post_meta($post->ID, $mkey, true));
        if ($mval !== '') {
            $meta_rows[$mkey] = ['label' => $mlabel, 'value' => $mval];
        }
    }

    $inbox_url   = admin_url('edit.php?post_type=alsalam_message');
    $unread_url  = wp_nonce_url(
        admin_url('admin-post.php?action=alsalam_toggle_message_read&post=' . absint($post->ID) . '&state=unread'),
        'alsalam_toggle_read_' . $post->ID
    );
    $trash_url   = get_delete_post_link($post->ID);
    $reply_url   = $email !== '' ? 'mailto:' . rawurlencode($email) . '?subject=' . rawurlencode('Re: ' . $display_subj) : '';

    // Newer / Older neighbor navigation
    $newer = get_posts([
        'post_type'      => 'alsalam_message',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'ASC',
        'fields'         => 'ids',
        'date_query'     => [['after' => $post->post_date, 'inclusive' => false]],
    ]);
    $older = get_posts([
        'post_type'      => 'alsalam_message',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'fields'         => 'ids',
        'date_query'     => [['before' => $post->post_date, 'inclusive' => false]],
    ]);
    $newer_id = !empty($newer) ? (int) $newer[0] : 0;
    $older_id = !empty($older) ? (int) $older[0] : 0;
    ?>
    <div class="wrap alsalam-mail-wrap">
        <style>
            .alsalam-mail-wrap { max-width: 920px; margin: 18px auto 40px; }
            .alsalam-mail-toolbar {
                display: flex; align-items: center; justify-content: space-between;
                flex-wrap: wrap; gap: 10px; margin-bottom: 16px;
            }
            .alsalam-mail-toolbar-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
            .alsalam-mail-btn {
                display: inline-flex; align-items: center; gap: 6px;
                padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 500;
                border: 1px solid #cbd5e1; background: #fff; color: #1e293b;
                text-decoration: none; cursor: pointer; transition: all 0.15s ease;
            }
            .alsalam-mail-btn:hover { background: #f1f5f9; color: #0f172a; border-color: #94a3b8; }
            .alsalam-mail-btn.is-primary { background: #239BA8; border-color: #239BA8; color: #fff; }
            .alsalam-mail-btn.is-primary:hover { background: #1c8590; color: #fff; }
            .alsalam-mail-btn.is-danger { color: #b91c1c; border-color: #fecaca; }
            .alsalam-mail-btn.is-danger:hover { background: #fef2f2; color: #991b1b; }
            .alsalam-mail-btn .dashicons { font-size: 16px; width: 16px; height: 16px; line-height: 16px; }
            .alsalam-mail-card {
                background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
                box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05); overflow: hidden;
            }
            .alsalam-mail-head { padding: 24px 28px 20px; border-bottom: 1px solid #f1f5f9; }
            .alsalam-mail-pills { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
            .alsalam-mail-pill {
                display: inline-flex; align-items: center; padding: 3px 10px;
                border-radius: 9999px; font-size: 11px; font-weight: 700; letter-spacing: 0.02em;
            }
            .alsalam-mail-pill.is-type { background: #e6f7f8; color: #0f766e; }
            .alsalam-mail-pill.is-lang { background: #f1f5f9; color: #334155; }
            .alsalam-mail-pill.is-unread { background: #d63638; color: #fff; }
            .alsalam-mail-pill.is-read { background: #f1f5f9; color: #64748b; }
            .alsalam-mail-subject {
                margin: 0 0 18px; font-size: 21px; font-weight: 700; line-height: 1.35; color: #0f172a;
            }
            .alsalam-mail-sender-row {
                display: flex; align-items: center; justify-content: space-between;
                flex-wrap: wrap; gap: 12px;
            }
            .alsalam-mail-sender { display: flex; align-items: center; gap: 12px; min-width: 0; }
            .alsalam-mail-avatar {
                width: 44px; height: 44px; border-radius: 9999px; flex-shrink: 0;
                background: linear-gradient(135deg, #239BA8, #0f5f6a);
                color: #fff; font-size: 17px; font-weight: 700;
                display: flex; align-items: center; justify-content: center;
            }
            .alsalam-mail-sender-name { font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
            .alsalam-mail-contacts { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 12.5px; color: #475569; }
            .alsalam-mail-contacts a { color: #0f766e; text-decoration: none; direction: ltr; unicode-bidi: embed; }
            .alsalam-mail-contacts a:hover { text-decoration: underline; }
            .alsalam-mail-date { text-align: end; font-size: 12px; color: #64748b; }
            .alsalam-mail-date strong { display: block; color: #334155; font-weight: 600; margin-bottom: 2px; }
            .alsalam-mail-meta-grid {
                display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
                gap: 12px; padding: 18px 28px; background: #f8fafc; border-bottom: 1px solid #f1f5f9;
            }
            .alsalam-mail-meta-item {
                background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px;
            }
            .alsalam-mail-meta-label { font-size: 11px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 3px; }
            .alsalam-mail-meta-val { font-size: 13px; font-weight: 600; color: #0f172a; word-break: break-word; }
            .alsalam-mail-meta-val a { color: #0f766e; text-decoration: none; }
            .alsalam-mail-meta-val a:hover { text-decoration: underline; }
            .alsalam-mail-body {
                padding: 28px; font-size: 14.5px; line-height: 1.85; color: #1e293b;
                white-space: pre-wrap; word-break: break-word; min-height: 120px;
            }
            .alsalam-mail-empty {
                padding: 28px; background: #f0fdfa; color: #0f766e; font-size: 14px; font-weight: 500;
            }
            .alsalam-mail-footer {
                padding: 14px 28px; background: #f8fafc; border-top: 1px solid #f1f5f9;
                display: flex; align-items: center; justify-content: space-between;
                flex-wrap: wrap; gap: 10px; font-size: 12px; color: #475569;
            }
            .alsalam-mail-delivery-dot {
                display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-inline-end: 6px;
            }
            .alsalam-mail-delivery-dot.is-ok { background: #10b981; }
            .alsalam-mail-delivery-dot.is-fail { background: #ef4444; }
            .alsalam-mail-nav {
                display: flex; align-items: center; justify-content: space-between;
                margin-top: 16px; gap: 10px;
            }
            @media print {
                #adminmenumain, #wpadminbar, .alsalam-mail-toolbar, .alsalam-mail-nav { display: none !important; }
                #wpcontent { margin: 0 !important; padding: 0 !important; }
                .alsalam-mail-card { box-shadow: none; border-color: #cbd5e1; }
            }
        </style>

        <div class="alsalam-mail-toolbar">
            <div class="alsalam-mail-toolbar-group">
                <a href="<?php echo esc_url($inbox_url); ?>" class="alsalam-mail-btn">
                    <span class="dashicons <?php echo is_rtl() ? 'dashicons-arrow-right-alt' : 'dashicons-arrow-left-alt'; ?>" aria-hidden="true"></span>
                    <span><?php esc_html_e('Back to Inbox', 'alsalam'); ?></span>
                </a>
                <a href="<?php echo esc_url($unread_url); ?>" class="alsalam-mail-btn">
                    <span class="dashicons dashicons-email" aria-hidden="true"></span>
                    <span><?php esc_html_e('Mark as unread', 'alsalam'); ?></span>
                </a>
                <button type="button" class="alsalam-mail-btn" onclick="window.print();">
                    <span class="dashicons dashicons-printer" aria-hidden="true"></span>
                    <span><?php esc_html_e('Print', 'alsalam'); ?></span>
                </button>
            </div>
            <div class="alsalam-mail-toolbar-group">
                <?php if ($reply_url !== '') : ?>
                    <a href="<?php echo esc_url($reply_url); ?>" class="alsalam-mail-btn is-primary">
                        <span class="dashicons dashicons-undo" aria-hidden="true"></span>
                        <span><?php esc_html_e('Reply', 'alsalam'); ?></span>
                    </a>
                <?php endif; ?>
                <?php if ($trash_url) : ?>
                    <a href="<?php echo esc_url($trash_url); ?>" class="alsalam-mail-btn is-danger" onclick="return confirm('<?php echo esc_js(__('Move this message to Trash?', 'alsalam')); ?>');">
                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                        <span><?php esc_html_e('Delete', 'alsalam'); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <article class="alsalam-mail-card">
            <header class="alsalam-mail-head">
                <div class="alsalam-mail-pills">
                    <span class="alsalam-mail-pill is-type"><?php echo esc_html($form_type); ?></span>
                    <?php if ($lang_code !== '') : ?>
                        <span class="alsalam-mail-pill is-lang"><?php echo esc_html(strtoupper($lang_code)); ?></span>
                    <?php endif; ?>
                    <span class="alsalam-mail-pill <?php echo $is_unread ? 'is-unread' : 'is-read'; ?>">
                        <?php echo esc_html($is_unread ? __('New', 'alsalam') : __('Read', 'alsalam')); ?>
                    </span>
                </div>

                <h1 class="alsalam-mail-subject"><?php echo esc_html($display_subj); ?></h1>

                <div class="alsalam-mail-sender-row">
                    <div class="alsalam-mail-sender">
                        <div class="alsalam-mail-avatar" aria-hidden="true"><?php echo esc_html($initial); ?></div>
                        <div>
                            <div class="alsalam-mail-sender-name"><?php echo esc_html($display_name); ?></div>
                            <div class="alsalam-mail-contacts">
                                <?php if ($email !== '') : ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                                <?php endif; ?>
                                <?php if ($phone !== '') : ?>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="alsalam-mail-date">
                        <strong><?php echo esc_html($date_full); ?></strong>
                        <span><?php echo esc_html($date_rel); ?></span>
                    </div>
                </div>
            </header>

            <?php if (!empty($meta_rows)) : ?>
                <section class="alsalam-mail-meta-grid">
                    <?php foreach ($meta_rows as $mkey => $row) :
                        $is_link = in_array($mkey, ['_alsalam_msg_website', '_alsalam_msg_cv_url'], true) && filter_var($row['value'], FILTER_VALIDATE_URL);
                    ?>
                        <div class="alsalam-mail-meta-item">
                            <div class="alsalam-mail-meta-label"><?php echo esc_html($row['label']); ?></div>
                            <div class="alsalam-mail-meta-val">
                                <?php if ($is_link) : ?>
                                    <a href="<?php echo esc_url($row['value']); ?>" target="_blank" rel="noopener noreferrer" dir="ltr"><?php echo esc_html($row['value']); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($row['value']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <?php if (trim((string) $post->post_content) !== '') : ?>
                <section class="alsalam-mail-body"><?php echo esc_html(trim((string) $post->post_content)); ?></section>
            <?php else : ?>
                <section class="alsalam-mail-empty">
                    <?php esc_html_e('Newsletter subscription registered with the email address above.', 'alsalam'); ?>
                </section>
            <?php endif; ?>

            <footer class="alsalam-mail-footer">
                <div>
                    <?php if ($mail_sent === '1') : ?>
                        <span class="alsalam-mail-delivery-dot is-ok" aria-hidden="true"></span>
                        <span><?php echo esc_html(sprintf(__('Admin email notification sent to %s', 'alsalam'), $mail_to)); ?><?php echo $mail_at ? ' · ' . esc_html($mail_at) : ''; ?></span>
                    <?php elseif ($mail_sent === '0') : ?>
                        <span class="alsalam-mail-delivery-dot is-fail" aria-hidden="true"></span>
                        <span><?php echo esc_html(sprintf(__('Admin email notification failed (target: %s)', 'alsalam'), $mail_to)); ?></span>
                    <?php else : ?>
                        <span><?php esc_html_e('No email notification log recorded for this message.', 'alsalam'); ?></span>
                    <?php endif; ?>
                </div>
                <span><?php echo esc_html('#' . $post->ID); ?></span>
            </footer>
        </article>

        <nav class="alsalam-mail-nav" aria-label="<?php esc_attr_e('Message navigation', 'alsalam'); ?>">
            <div>
                <?php if ($newer_id) : ?>
                    <a href="<?php echo esc_url(alsalam_get_message_view_url($newer_id)); ?>" class="alsalam-mail-btn">
                        <span class="dashicons <?php echo is_rtl() ? 'dashicons-arrow-right-alt2' : 'dashicons-arrow-left-alt2'; ?>" aria-hidden="true"></span>
                        <span><?php esc_html_e('Newer Message', 'alsalam'); ?></span>
                    </a>
                <?php endif; ?>
            </div>
            <div>
                <?php if ($older_id) : ?>
                    <a href="<?php echo esc_url(alsalam_get_message_view_url($older_id)); ?>" class="alsalam-mail-btn">
                        <span><?php esc_html_e('Older Message', 'alsalam'); ?></span>
                        <span class="dashicons <?php echo is_rtl() ? 'dashicons-arrow-left-alt2' : 'dashicons-arrow-right-alt2'; ?>" aria-hidden="true"></span>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
    <?php
}

// 3b. Request Language Detection, Honeypot & IP Transient Rate Limiting Guard
function alsalam_detect_request_lang() {
    $lang = sanitize_key(wp_unslash($_POST['lang'] ?? ''));
    if ($lang !== '' && in_array($lang, ['en', 'ar', 'fa'], true)) {
        return $lang;
    }
    $ref = wp_get_referer();
    if (is_string($ref) && $ref !== '') {
        $path = (string) parse_url($ref, PHP_URL_PATH);
        if (preg_match('#^/(ar|fa)(/|$)#', $path, $m)) {
            return $m[1];
        }
    }
    if (function_exists('pll_current_language')) {
        $curr = pll_current_language();
        if (!empty($curr)) {
            return sanitize_key($curr);
        }
    }
    return '';
}

function alsalam_check_form_guard($form_key, $lang = '') {
    if (!empty($_POST['alsalam_hp_website'])) {
        wp_send_json_error(['message' => alsalam_translate('Spam check failed.', $lang)]);
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $transient_key = 'alsalam_rl_' . md5($form_key . '|' . $ip);
    $attempts = (int) get_transient($transient_key);

    if ($attempts >= 5) {
        wp_send_json_error(['message' => alsalam_translate('Too many requests. Please wait a few minutes before submitting again.', $lang)]);
    }

    set_transient($transient_key, $attempts + 1, 15 * MINUTE_IN_SECONDS);
}

/**
 * Send dynamic notification email to WordPress Admin Email (`admin_email` option).
 * Logs delivery status on the inbox post so form submission remains reliable even if SMTP is pending.
 */
function alsalam_send_admin_notification($subject, $fields, $reply_to_email = '', $post_id = 0) {
    $recipient = sanitize_email(apply_filters('alsalam_admin_notification_email', get_option('admin_email')));
    if (empty($recipient) || !is_email($recipient)) {
        return false;
    }

    $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $lines = [
        sprintf(__('New submission on %s', 'alsalam'), $site_name),
        str_repeat('-', 40),
    ];
    foreach ((array) $fields as $label => $value) {
        if ($value === '' || $value === null) continue;
        $lines[] = $label . ': ' . $value;
    }
    if ($post_id > 0) {
        $lines[] = str_repeat('-', 40);
        $lines[] = __('View in Admin Inbox', 'alsalam') . ': ' . alsalam_get_message_view_url($post_id);
    }

    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    $reply_to = sanitize_email($reply_to_email);
    if (!empty($reply_to) && is_email($reply_to)) {
        $headers[] = 'Reply-To: ' . $reply_to;
    }

    $sent = wp_mail($recipient, '[' . $site_name . '] ' . $subject, implode("\n", $lines), $headers);
    if ($post_id > 0) {
        update_post_meta($post_id, '_alsalam_mail_to', $recipient);
        update_post_meta($post_id, '_alsalam_mail_sent', $sent ? '1' : '0');
        update_post_meta($post_id, '_alsalam_mail_sent_at', current_time('mysql'));
    }
    return (bool) $sent;
}

// 4. AJAX Handlers for Front-end Submissions
// --- Contact Form AJAX ---
add_action('wp_ajax_alsalam_submit_contact', 'alsalam_handle_contact_submission');
add_action('wp_ajax_nopriv_alsalam_submit_contact', 'alsalam_handle_contact_submission');

function alsalam_handle_contact_submission() {
    check_ajax_referer('alsalam_contact_submit', 'nonce');
    $req_lang = alsalam_detect_request_lang();
    alsalam_check_form_guard('contact', $req_lang);

    $name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email   = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $subject = sanitize_text_field(wp_unslash($_POST['subject'] ?? 'Direct Contact Message'));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    if (empty($name) || empty($email) || !is_email($email) || empty($message)) {
        wp_send_json_error(['message' => alsalam_translate('Please fill out all required fields with a valid email address.', $req_lang)]);
    }

    $post_id = wp_insert_post([
        'post_title'   => "Contact: {$name} - {$subject}",
        'post_content' => $message,
        'post_status'  => 'publish',
        'post_type'    => 'alsalam_message'
    ]);

    if (!is_wp_error($post_id)) {
        wp_set_object_terms($post_id, 'Contact Form', 'message_type');
        update_post_meta($post_id, '_alsalam_msg_is_read', '0');
        if ($req_lang !== '') {
            update_post_meta($post_id, '_alsalam_msg_language', strtoupper($req_lang));
        }
        update_post_meta($post_id, '_alsalam_sender_name', $name);
        update_post_meta($post_id, '_alsalam_sender_email', $email);
        update_post_meta($post_id, '_alsalam_sender_phone', $phone);
        update_post_meta($post_id, '_alsalam_msg_subject', $subject);

        alsalam_send_admin_notification(
            sprintf(__('Contact Form: %s', 'alsalam'), $subject),
            [
                'Name'    => $name,
                'Email'   => $email,
                'Phone'   => $phone,
                'Subject' => $subject,
                'Message' => $message,
            ],
            $email,
            $post_id
        );

        wp_send_json_success(['message' => alsalam_translate('Thank you! Your message has been sent successfully to the AL-SALAM relations team.', $req_lang)]);
    } else {
        wp_send_json_error(['message' => alsalam_translate('Could not save submission.', $req_lang)]);
    }
}

// --- Inquiry Form AJAX ---
add_action('wp_ajax_alsalam_submit_inquiry', 'alsalam_handle_inquiry_submission');
add_action('wp_ajax_nopriv_alsalam_submit_inquiry', 'alsalam_handle_inquiry_submission');

function alsalam_handle_inquiry_submission() {
    check_ajax_referer('alsalam_inquiry_submit', 'alsalam_inquiry_nonce');
    $req_lang = alsalam_detect_request_lang();
    alsalam_check_form_guard('inquiry', $req_lang);

    $company_name     = sanitize_text_field(wp_unslash($_POST['company_name'] ?? ''));
    $country          = sanitize_text_field(wp_unslash($_POST['country'] ?? ''));
    $contact_name     = sanitize_text_field(wp_unslash($_POST['contact_name'] ?? ''));
    $job_title        = sanitize_text_field(wp_unslash($_POST['job_title'] ?? ''));
    $email            = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone            = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $website          = esc_url_raw(wp_unslash($_POST['website'] ?? ''));
    $inquiry_type     = sanitize_text_field(wp_unslash($_POST['inquiry_type'] ?? ''));
    $product_interest = sanitize_text_field(wp_unslash($_POST['product_interest'] ?? ''));
    $service_scope    = sanitize_text_field(wp_unslash($_POST['service_scope'] ?? ''));
    $volume           = sanitize_text_field(wp_unslash($_POST['volume'] ?? ''));
    $specifications   = sanitize_textarea_field(wp_unslash($_POST['specifications'] ?? ''));

    $allowed_types = array_keys(alsalam_get_inquiry_type_options());
    if (!empty($inquiry_type) && !in_array($inquiry_type, $allowed_types, true)) {
        $inquiry_type = 'General Commercial';
    }

    if (empty($company_name) || empty($contact_name) || empty($phone) || empty($specifications) || (!empty($email) && !is_email($email))) {
        wp_send_json_error(['message' => alsalam_translate('Please fill out all required fields accurately.', $req_lang)]);
    }

    $post_id = wp_insert_post([
        'post_title'   => "Inquiry: {$company_name} ({$contact_name})",
        'post_content' => $specifications,
        'post_status'  => 'publish',
        'post_type'    => 'alsalam_message'
    ]);

    if (!is_wp_error($post_id)) {
        wp_set_object_terms($post_id, 'Request Inquiry', 'message_type');
        update_post_meta($post_id, '_alsalam_msg_is_read', '0');
        if ($req_lang !== '') {
            update_post_meta($post_id, '_alsalam_msg_language', strtoupper($req_lang));
        }
        update_post_meta($post_id, '_alsalam_msg_company_name', $company_name);
        update_post_meta($post_id, '_alsalam_msg_country', $country);
        update_post_meta($post_id, '_alsalam_sender_name', $contact_name);
        if (!empty($email)) {
            update_post_meta($post_id, '_alsalam_sender_email', $email);
        }
        update_post_meta($post_id, '_alsalam_msg_job_title', $job_title);
        update_post_meta($post_id, '_alsalam_sender_phone', $phone);
        update_post_meta($post_id, '_alsalam_msg_website', $website);
        update_post_meta($post_id, '_alsalam_msg_inquiry_type', $inquiry_type);
        update_post_meta($post_id, '_alsalam_msg_product_interest', $product_interest);
        if (!empty($service_scope)) {
            update_post_meta($post_id, '_alsalam_msg_service_scope', $service_scope);
        }
        update_post_meta($post_id, '_alsalam_msg_estimated_volume', $volume);

        alsalam_send_admin_notification(
            sprintf(__('B2B Inquiry: %s', 'alsalam'), $company_name),
            [
                'Company'         => $company_name,
                'Country'         => $country,
                'Contact Person'  => $contact_name,
                'Job Title'       => $job_title,
                'Email'           => $email,
                'Phone'           => $phone,
                'Website'         => $website,
                'Inquiry Type'    => $inquiry_type,
                'Product'         => $product_interest,
                'Service Scope'   => $service_scope,
                'Volume'          => $volume,
                'Specifications'  => $specifications,
            ],
            $email,
            $post_id
        );

        wp_send_json_success(['message' => alsalam_translate('Thank you! Your commercial inquiry has been registered. Our procurement team will review your business credentials.', $req_lang)]);
    } else {
        wp_send_json_error(['message' => alsalam_translate('Could not save submission.', $req_lang)]);
    }
}

// --- Join Us Form AJAX ---
add_action('wp_ajax_alsalam_submit_joinus', 'alsalam_handle_joinus_submission');
add_action('wp_ajax_nopriv_alsalam_submit_joinus', 'alsalam_handle_joinus_submission');

function alsalam_handle_joinus_submission() {
    check_ajax_referer('alsalam_joinus_submit', 'nonce');
    $req_lang = alsalam_detect_request_lang();
    alsalam_check_form_guard('joinus', $req_lang);

    $name       = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email      = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone      = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $department = sanitize_text_field(wp_unslash($_POST['department'] ?? ''));
    $experience = sanitize_text_field(wp_unslash($_POST['experience'] ?? ''));
    $cv_raw     = trim((string) wp_unslash($_POST['cv_url'] ?? ''));
    if ($cv_raw !== '' && !preg_match('#^https?://#i', $cv_raw)) {
        $cv_raw = 'https://' . ltrim($cv_raw, '/');
    }
    $cv_url     = esc_url_raw($cv_raw);
    $notes      = sanitize_textarea_field(wp_unslash($_POST['notes'] ?? ''));

    $allowed_depts = array_keys(alsalam_get_joinus_department_options());
    if (empty($department) || !in_array($department, $allowed_depts, true)) {
        wp_send_json_error(['message' => alsalam_translate('Please select a valid department.', $req_lang)]);
    }

    if (empty($name) || empty($email) || !is_email($email) || empty($phone)) {
        wp_send_json_error(['message' => alsalam_translate('Please fill out all required fields with a valid email address.', $req_lang)]);
    }

    $post_id = wp_insert_post([
        'post_title'   => "Job Application: {$name} ({$department})",
        'post_content' => $notes,
        'post_status'  => 'publish',
        'post_type'    => 'alsalam_message'
    ]);

    if (!is_wp_error($post_id)) {
        wp_set_object_terms($post_id, 'Join Us / Careers', 'message_type');
        update_post_meta($post_id, '_alsalam_msg_is_read', '0');
        if ($req_lang !== '') {
            update_post_meta($post_id, '_alsalam_msg_language', strtoupper($req_lang));
        }
        update_post_meta($post_id, '_alsalam_sender_name', $name);
        update_post_meta($post_id, '_alsalam_sender_email', $email);
        update_post_meta($post_id, '_alsalam_sender_phone', $phone);
        update_post_meta($post_id, '_alsalam_msg_department', $department);
        update_post_meta($post_id, '_alsalam_msg_experience', $experience);
        if ($cv_url) {
            update_post_meta($post_id, '_alsalam_msg_cv_url', $cv_url);
        }

        alsalam_send_admin_notification(
            sprintf(__('Career Application: %1$s (%2$s)', 'alsalam'), $name, $department),
            [
                'Applicant'  => $name,
                'Email'      => $email,
                'Phone'      => $phone,
                'Department' => $department,
                'Experience' => $experience,
                'CV URL'     => $cv_url,
                'Notes'      => $notes,
            ],
            $email,
            $post_id
        );

        wp_send_json_success(['message' => alsalam_translate('Thank you! Your career application has been submitted to the AL-SALAM HR team.', $req_lang)]);
    } else {
        wp_send_json_error(['message' => alsalam_translate('Could not submit application.', $req_lang)]);
    }
}

// --- Newsletter AJAX ---
add_action('wp_ajax_alsalam_submit_newsletter', 'alsalam_handle_newsletter_submission');
add_action('wp_ajax_nopriv_alsalam_submit_newsletter', 'alsalam_handle_newsletter_submission');

function alsalam_handle_newsletter_submission() {
    check_ajax_referer('alsalam_newsletter_submit', 'newsletter_nonce');
    $req_lang = alsalam_detect_request_lang();
    alsalam_check_form_guard('newsletter', $req_lang);

    $email = strtolower(sanitize_email(wp_unslash($_POST['email'] ?? '')));

    if (empty($email) || !is_email($email)) {
        wp_send_json_error(['message' => alsalam_translate('Please provide a valid email address.', $req_lang)]);
    }

    // Check if email already exists
    $existing = get_posts([
        'post_type'      => 'alsalam_message',
        'post_status'    => 'publish',
        'meta_key'       => '_alsalam_sender_email',
        'meta_value'     => $email,
        'tax_query'      => [
            [
                'taxonomy' => 'message_type',
                'field'    => 'name',
                'terms'    => 'Newsletter Subscription'
            ]
        ],
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);

    if (!empty($existing)) {
        wp_send_json_error(['message' => alsalam_translate('You are already subscribed!', $req_lang)]);
    }

    $post_id = wp_insert_post([
        'post_title'   => "Subscriber: {$email}",
        'post_content' => '',
        'post_status'  => 'publish',
        'post_type'    => 'alsalam_message'
    ]);

    if (!is_wp_error($post_id)) {
        wp_set_object_terms($post_id, 'Newsletter Subscription', 'message_type');
        update_post_meta($post_id, '_alsalam_msg_is_read', '0');
        update_post_meta($post_id, '_alsalam_sender_email', $email);
        if ($req_lang !== '') {
            update_post_meta($post_id, '_alsalam_msg_language', strtoupper($req_lang));
        }

        alsalam_send_admin_notification(
            sprintf(__('Newsletter Subscription: %s', 'alsalam'), $email),
            [
                'Email'    => $email,
                'Language' => $req_lang !== '' ? strtoupper($req_lang) : '',
            ],
            $email,
            $post_id
        );

        wp_send_json_success(['message' => alsalam_translate('Thank you for subscribing to our newsletter!', $req_lang)]);
    } else {
        wp_send_json_error(['message' => alsalam_translate('Could not save subscription.', $req_lang)]);
    }
}

// 5. CSV Export for Newsletter
add_action('admin_menu', 'alsalam_newsletter_export_menu');
function alsalam_newsletter_export_menu() {
    add_submenu_page(
        'edit.php?post_type=alsalam_message',
        __('Newsletter Emails', 'alsalam'),
        __('Export Newsletters', 'alsalam'),
        'manage_options',
        'alsalam_export_newsletters',
        'alsalam_export_newsletters_page'
    );
}

function alsalam_export_newsletters_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Export Newsletter Subscribers', 'alsalam'); ?></h1>
        <p><?php _e('Download a CSV file of all newsletter subscribers.', 'alsalam'); ?></p>
        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
            <input type="hidden" name="action" value="alsalam_download_newsletter_csv">
            <?php wp_nonce_field('alsalam_newsletter_export_nonce', 'alsalam_export_nonce'); ?>
            <?php submit_button(__('Download CSV', 'alsalam')); ?>
        </form>
    </div>
    <?php
}

add_action('admin_post_alsalam_download_newsletter_csv', 'alsalam_handle_newsletter_export');
function alsalam_handle_newsletter_export() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }

    check_admin_referer('alsalam_newsletter_export_nonce', 'alsalam_export_nonce');

    $args = [
        'post_type'      => 'alsalam_message',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'message_type',
                'field'    => 'name',
                'terms'    => 'Newsletter Subscription'
            ]
        ]
    ];

    $subscribers = get_posts($args);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=newsletter_subscribers_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Email', 'Date Subscribed'));

    foreach ($subscribers as $sub) {
        $email = (string) get_post_meta($sub->ID, '_alsalam_sender_email', true);
        $date = get_the_date('Y-m-d H:i:s', $sub->ID);
        if ($email !== '') {
            if (preg_match('/^[=+\-@\t\r]/', $email)) {
                $email = "'" . $email;
            }
            fputcsv($output, array($email, $date));
        }
    }
    fclose($output);
    exit;
}
