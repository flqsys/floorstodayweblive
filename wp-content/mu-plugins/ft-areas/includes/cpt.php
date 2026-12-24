<?php
/**
 * "Service Area City" post type: /areas/ (hub) and /areas/{city-slug}/ (city pages).
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    register_post_type(FT_AREAS_CPT, [
        'labels' => [
            'name'               => 'Service Area Cities',
            'singular_name'      => 'Service Area City',
            'menu_name'          => 'Areas',
            'all_items'          => 'All Cities',
            'add_new'            => 'Add City',
            'add_new_item'       => 'Add Service Area City',
            'edit_item'          => 'Edit Service Area City',
            'new_item'           => 'New Service Area City',
            'view_item'          => 'View City Page',
            'search_items'       => 'Search Cities',
            'not_found'          => 'No cities yet.',
            'not_found_in_trash' => 'No cities in the bin.',
            'archives'           => 'Service Areas',
        ],
        'public'              => true,
        'show_in_rest'        => false, // classic editor screen with the field groups
        'menu_position'       => 21,
        'menu_icon'           => 'dashicons-location-alt',
        'capability_type'     => 'page',
        'map_meta_cap'        => true,
        'hierarchical'        => false,
        // The Areas page (Pages) owns /areas/ while it is published there; otherwise the archive is the hub.
        'has_archive'         => ft_areas_hub_page_owns_slug() ? false : 'areas',
        'rewrite'             => ['slug' => 'areas', 'with_front' => false],
        'supports'            => ['title', 'page-attributes', 'revisions'],
        'exclude_from_search' => false,
    ]);
}, 5);

/*
 * mu-plugins have no activation hook, so rewrite rules are refreshed once
 * whenever this version changes (first load after a deploy) or the Areas page
 * starts or stops owning /areas/ (published, drafted, binned, slug changed).
 */
add_action('init', function () {
    $state = FT_AREAS_VERSION . (ft_areas_hub_page_owns_slug() ? ':page' : '');
    if (get_option('ft_areas_rewrite_version') !== $state) {
        flush_rewrite_rules(false);
        update_option('ft_areas_rewrite_version', $state, false);
    }
}, 99);

/* The hub lists every city on one page, ordered by the Order box, then name. */
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive(FT_AREAS_CPT)) {
        return;
    }
    $query->set('posts_per_page', -1);
    $query->set('orderby', ['menu_order' => 'ASC', 'title' => 'ASC']);
});

/* The hub is a real page even before the first city is published. */
add_filter('pre_handle_404', function ($handled, $wp_query) {
    if ($wp_query->is_post_type_archive(FT_AREAS_CPT) && !$wp_query->is_paged()) {
        status_header(200);
        return true;
    }
    return $handled;
}, 10, 2);

/* Admin list: city, region, postal codes, status columns. */
add_filter('manage_' . FT_AREAS_CPT . '_posts_columns', function ($cols) {
    $new = [];
    foreach ($cols as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['ft_region'] = 'Region';
            $new['ft_codes']  = 'Postal codes';
            $new['ft_flags']  = 'Status';
        }
    }
    return $new;
});

add_action('manage_' . FT_AREAS_CPT . '_posts_custom_column', function ($col, $post_id) {
    if ($col === 'ft_region') {
        echo esc_html(ft_areas_region_label(ft_areas_field('region', $post_id)) ?: '—');
    } elseif ($col === 'ft_codes') {
        $codes = ft_areas_split_codes(ft_areas_field('fsa_prefixes', $post_id), 'prefix');
        foreach (ft_areas_rows('neighbourhoods', ['name', 'fsas'], $post_id) as $row) {
            $codes = array_merge($codes, ft_areas_split_codes($row['fsas'] ?? ''));
        }
        $codes = array_values(array_unique($codes));
        echo $codes ? esc_html(implode(', ', array_slice($codes, 0, 12)) . (count($codes) > 12 ? ' …' : '')) : '—';
    } elseif ($col === 'ft_flags') {
        $flags = [ft_areas_is_active($post_id) ? 'Active' : 'Hidden'];
        if (ft_areas_field('is_featured', $post_id)) {
            $flags[] = 'Featured';
        }
        echo esc_html(implode(' · ', $flags));
    }
}, 10, 2);
