<?php
/**
 * Custom Navigation Walkers for AL-SALAM Theme
 * - Desktop Primary Navigation (with accessible Dropdown Submenus)
 * - Mobile Drawer Navigation (with Accordion Submenus & 44px touch targets)
 * - Footer Column Navigation
 *
 * @package alsalam
 */

defined('ABSPATH') || exit;

class Alsalam_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '<div class="nav-dropdown-panel absolute top-full start-0 pt-3 min-w-[270px] z-40 opacity-0 invisible translate-y-1 pointer-events-none group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200">';
            $output .= '<ul class="rounded-2xl bg-[#041424]/[0.97] border border-white/15 shadow-2xl py-2 px-1.5 flex flex-col gap-0.5">';
        } else {
            $output .= '<ul class="ps-3 mt-1 flex flex-col gap-0.5">';
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</ul></div>';
        } else {
            $output .= '</ul>';
        }
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes      = empty($item->classes) ? array() : (array) $item->classes;
        $classes[]    = 'menu-item-' . $item->ID;
        $has_children = in_array('menu-item-has-children', $classes, true);

        $is_active = in_array('current-menu-item', $classes, true)
            || in_array('current-menu-ancestor', $classes, true)
            || in_array('current-menu-parent', $classes, true);

        // Fallback for Front Page (especially with Polylang ?lang=en query strings)
        if ($depth === 0 && !$is_active && (is_front_page() || is_home())) {
            $item_url = untrailingslashit(strtok((string) $item->url, '?'));
            $home_url = untrailingslashit(strtok(home_url('/'), '?'));
            if ($item_url === $home_url || strpos((string) $item->url, '#home') !== false) {
                $is_active = true;
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);

        $attributes  = '';
        $attributes .= !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target)     ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn)        ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url)        ? ' href="' . esc_attr($item->url) . '"' : '';

        if ($depth === 0) {
            $li_classes = 'relative group flex items-center';
            if ($has_children) {
                $li_classes .= ' nav-dropdown-item';
            }
            $output .= '<li class="' . esc_attr($li_classes) . '">';

            $a_classes  = 'nav-link-item relative flex items-center gap-2 text-sm xl:text-[13px] min-[1400px]:text-sm font-medium whitespace-nowrap transition-all duration-200 focus:outline-none ';
            $a_classes .= $is_active ? 'text-white' : 'text-white/80 hover:text-white focus:text-white';
            $attributes .= ' class="' . esc_attr($a_classes) . '" data-nav-link="true"';

            $dot_classes  = 'nav-dot w-2 h-2 rounded-full bg-primary-light shadow-[0_0_8px_#79F5FF] shrink-0 transition-all duration-200 ';
            $dot_classes .= $is_active ? 'opacity-100 scale-100' : 'opacity-0 scale-0 group-hover:opacity-50 group-hover:scale-75';

            $label_classes  = 'nav-label transition-colors duration-200 ';
            $label_classes .= $is_active ? 'text-primary-light font-semibold' : '';

            $item_output  = $args->before ?? '';
            $item_output .= '<a' . $attributes . '>';
            $item_output .= '<span class="' . esc_attr($dot_classes) . '" aria-hidden="true"></span>';
            $item_output .= '<span class="' . esc_attr($label_classes) . '">';
            $item_output .= ($args->link_before ?? '') . $title . ($args->link_after ?? '');
            $item_output .= '</span>';
            $item_output .= '</a>';

            if ($has_children) {
                $item_output .= '<button type="button" class="nav-dropdown-toggle ms-1 p-1 text-white/75 hover:text-primary-light focus:outline-none transition-transform duration-200" aria-haspopup="true" aria-expanded="false" aria-label="' . esc_attr(sprintf(pll__('Toggle %s submenu'), wp_strip_all_tags($title))) . '">';
                $item_output .= '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 nav-chevron transition-transform duration-200" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>';
                $item_output .= '</button>';
            }

            $item_output .= $args->after ?? '';
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        } else {
            $output .= '<li class="relative">';

            $sub_classes  = 'flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-colors duration-150 ';
            $sub_classes .= $is_active ? 'bg-primary/20 text-primary-light font-semibold' : 'text-white/85 hover:text-white hover:bg-white/10';
            $attributes  .= ' class="' . esc_attr($sub_classes) . '" data-nav-link="true"';

            $item_output  = $args->before ?? '';
            $item_output .= '<a' . $attributes . '>';
            $item_output .= '<span>' . ($args->link_before ?? '') . $title . ($args->link_after ?? '') . '</span>';
            $item_output .= '</a>';
            $item_output .= $args->after ?? '';
            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

class Alsalam_Mobile_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<ul class="mobile-submenu hidden flex-col gap-1 mt-1 mb-2 ps-4 border-s-2 border-primary/40">';
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</ul>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes      = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes, true);
        $is_active    = in_array('current-menu-item', $classes, true)
            || in_array('current-menu-ancestor', $classes, true)
            || in_array('current-menu-parent', $classes, true);

        $title = apply_filters('the_title', $item->title, $item->ID);

        $attributes  = '';
        $attributes .= !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target)     ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn)        ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url)        ? ' href="' . esc_attr($item->url) . '"' : '';

        $li_class = $is_active ? 'current-menu-item w-full' : 'w-full';
        $output .= '<li class="' . esc_attr($li_class) . '">';

        if ($depth === 0 && $has_children) {
            $output .= '<div class="flex items-center justify-between gap-2 w-full">';
            $attributes .= ' class="flex-1 min-h-[44px] flex items-center justify-start px-4 py-2.5 rounded-xl font-heading text-lg font-semibold ' . ($is_active ? 'text-[#5eead4]' : 'text-white/90 hover:text-white') . '" data-nav-link-mobile="true"';
            $output .= '<a' . $attributes . '><span>' . $title . '</span></a>';
            $output .= '<button type="button" class="mobile-submenu-toggle w-11 h-11 rounded-xl border border-white/15 bg-white/5 text-white/80 hover:text-white hover:bg-white/10 flex items-center justify-center shrink-0 transition-colors" aria-expanded="false" aria-label="' . esc_attr(sprintf(pll__('Expand %s submenu'), wp_strip_all_tags($title))) . '">';
            $output .= '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 mobile-submenu-chevron transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>';
            $output .= '</button>';
            $output .= '</div>';
        } elseif ($depth > 0) {
            $attributes .= ' class="mobile-sub-link min-h-[44px] flex items-center px-4 py-2 rounded-xl text-sm font-medium ' . ($is_active ? 'text-[#5eead4] bg-white/10' : 'text-white/75 hover:text-white hover:bg-white/5') . '" data-nav-link-mobile="true"';
            $output .= '<a' . $attributes . '><span>' . $title . '</span></a>';
        } else {
            $attributes .= ' class="min-h-[44px] flex items-center justify-start px-4 py-2.5 rounded-xl font-heading text-lg font-semibold ' . ($is_active ? 'text-[#5eead4] bg-[#5eead4]/10' : 'text-white/90 hover:text-white hover:bg-white/5') . '" data-nav-link-mobile="true"';
            $output .= '<a' . $attributes . '><span>' . $title . '</span></a>';
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

class Alsalam_Footer_Nav_Walker extends Walker_Nav_Menu {
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $output .= '<li class="relative group">';

        $attributes  = '';
        $attributes .= !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target)     ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn)        ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url)        ? ' href="' . esc_attr($item->url) . '"' : '';
        $attributes .= ' class="flex items-start gap-3 group min-w-0"';

        $title = apply_filters('the_title', $item->title, $item->ID);

        $item_output  = $args->before ?? '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= '<span class="w-2.5 h-1.5 mt-[7px] rounded-full bg-primary shrink-0 transition-all group-hover:w-4"></span>';
        $item_output .= '<span class="text-slate-700 group-hover:text-primary text-sm font-medium leading-snug break-words min-w-0 transition-colors">';
        $item_output .= ($args->link_before ?? '') . $title . ($args->link_after ?? '');
        $item_output .= '</span>';
        $item_output .= '</a>';
        $item_output .= $args->after ?? '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
