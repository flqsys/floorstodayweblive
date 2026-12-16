<?php
/**
 * Plugin Name: Floors Today - Fresh XML sitemaps
 * Description: Rank Math builds the XML sitemaps fresh on every request so renamed products (new permalinks) show up right away and old redirected URLs drop out. Clears the old stored sitemap cache once.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Never serve a stored sitemap: the cache only cleared on some kinds of saves and went stale (old product URLs kept, new ones missing).
add_filter('rank_math/sitemap/enable_caching', '__return_false');

// One time: delete the stale sitemap files/transients Rank Math already stored.
add_action('init', function () {
    if (get_option('floors_sitemap_cache_purged') === '1') {
        return;
    }
    if (!class_exists('\RankMath\Sitemap\Cache')) {
        return;
    }
    \RankMath\Sitemap\Cache::invalidate_storage();
    update_option('floors_sitemap_cache_purged', '1', false);
}, 20);
