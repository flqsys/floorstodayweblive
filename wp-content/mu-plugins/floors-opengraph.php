<?php
/**
 * Plugin Name: Floors Open Graph
 * Description: Open Graph fixes for Rank Math: og:locale is always en_CA, and og:type follows the
 *              kind of page (blog post = article, product = product, everything else = website).
 * Version: 1.0.0
 * Author: Floors Today
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
 * Rank Math only allows locales from Facebook's list, which has no en_CA, so it falls back to en_US
 * even though the site language is English (Canada). Force the Canadian locale on every page.
 */
add_filter('rank_math/opengraph/facebook/og_locale', function () {
    return 'en_CA';
});

/*
 * Rank Math tags every single page (and categories, blog index) as "article".
 * Blog posts stay "article", product pages are "product", all other pages are "website",
 * which is also the default for any page added later.
 */
add_filter('rank_math/opengraph/type', function ($type) {
    if (is_singular('post')) {
        return 'article';
    }
    if (is_singular('our-products')) {
        return 'product';
    }
    return 'website';
});
