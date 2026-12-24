<?php
/**
 * Front end: templates, the one shared CSS/JS pair, SEO tags and JSON-LD.
 * The active theme still prints its own header and footer (templates call get_header()/get_footer()).
 */

if (!defined('ABSPATH')) {
    exit;
}

/* The hub: the Areas page (Pages, "Areas hub" template) or, without it, the post type archive. */
function ft_areas_is_hub() {
    return is_post_type_archive(FT_AREAS_CPT) || ft_areas_is_hub_page();
}

function ft_areas_is_city() {
    return is_singular(FT_AREAS_CPT);
}

function ft_areas_is_areas_page() {
    return ft_areas_is_hub() || ft_areas_is_city();
}

/* A theme can override with its own archive-ft_service_city.php / single-ft_service_city.php. */
add_filter('template_include', function ($template) {
    if (ft_areas_is_hub()) {
        $theme = locate_template('archive-' . FT_AREAS_CPT . '.php');
        return $theme ?: FT_AREAS_DIR . '/templates/archive-' . FT_AREAS_CPT . '.php';
    }
    if (ft_areas_is_city()) {
        $theme = locate_template('single-' . FT_AREAS_CPT . '.php');
        return $theme ?: FT_AREAS_DIR . '/templates/single-' . FT_AREAS_CPT . '.php';
    }
    return $template;
}, 99);

add_filter('body_class', function ($classes) {
    if (ft_areas_is_areas_page()) {
        $classes[] = 'ft-areas-page';
    }
    return $classes;
});

/* Shared stylesheet and script, only on Areas pages, versioned by file time. */
add_action('wp_enqueue_scripts', function () {
    if (!ft_areas_is_areas_page()) {
        return;
    }
    $css = FT_AREAS_DIR . '/assets/ft-areas.css';
    $js  = FT_AREAS_DIR . '/assets/ft-areas.js';

    wp_enqueue_style('ft-areas-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap', [], null);
    wp_enqueue_style('ft-areas', FT_AREAS_URL . '/assets/ft-areas.css', ['ft-areas-fonts'], (string) @filemtime($css));
    // Brand colours from the site settings (the same blue and gold as the header and homepage).
    $site = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
    $blue = sanitize_hex_color($site['primary_color'] ?? '') ?: '#235bb8';
    $gold = sanitize_hex_color($site['secondary_color'] ?? '') ?: '#cc9c2e';
    wp_add_inline_style('ft-areas', '.ft-lp{--ft-blue:' . $blue . ';--ft-gold:' . $gold . ';}');
    wp_enqueue_script('ft-areas', FT_AREAS_URL . '/assets/ft-areas.js', [], (string) @filemtime($js), ['in_footer' => true, 'strategy' => 'defer']);

    $city_slug = ft_areas_is_city() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
    $city_name = ft_areas_is_city() ? ft_areas_city_name(get_queried_object_id()) : '';

    wp_add_inline_script('ft-areas', 'window.FT_AREAS = ' . wp_json_encode([
        'router'     => ft_areas_router_client_data(),
        'lookupUrl'  => rest_url('ft-areas/v1/lookup'),
        'leadUrl'    => ft_areas_lead_endpoint(),
        'couponUrl'  => ft_areas_newsletter_endpoint(),
        'leadSource' => ft_areas_setting('lead_source'),
        'couponSource' => ft_areas_setting('coupon_source'),
        'hubUrl'     => ft_areas_hub_url(),
        'phone'      => ft_areas_is_city() ? ft_areas_city_phone(get_queried_object_id()) : ft_areas_setting('phone'),
        'citySlug'   => $city_slug,
        'cityName'   => $city_name,
    ]) . ';', 'before');
}, 20);

add_filter('wp_resource_hints', function ($urls, $type) {
    if ($type === 'preconnect' && ft_areas_is_areas_page()) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
    }
    return $urls;
}, 10, 2);

/* ---------------- SEO ---------------- */

function ft_areas_seo() {
    static $seo = null;
    if ($seo !== null) {
        return $seo;
    }
    if (ft_areas_is_city()) {
        $id = get_queried_object_id();
        $city = ft_areas_city_name($id);
        $title = trim((string) ft_areas_field('seo_title', $id)) ?: sprintf('Flooring Installation in %s | Floors Today', $city);
        $desc = trim((string) ft_areas_field('meta_description', $id))
            ?: wp_trim_words(wp_strip_all_tags((string) ft_areas_field('hero_lead', $id)), 28, '…');
        $photo = (int) ft_areas_field('hero_photo', $id);
        $seo = [
            'title' => $title,
            'desc' => $desc,
            'url' => get_permalink($id),
            'image' => $photo ? (string) wp_get_attachment_image_url($photo, 'large') : '',
            'robots' => ft_areas_is_active($id) ? '' : 'noindex, follow',
        ];
    } elseif (ft_areas_is_hub_page()) {
        $seo = []; // a normal page: Rank Math uses the title and description saved in its box on the page
    } elseif (ft_areas_is_hub()) {
        $seo = [
            'title' => ft_areas_setting('hub_seo_title'),
            'desc' => ft_areas_setting('hub_meta'),
            'url' => ft_areas_hub_url(),
            'image' => '',
            'robots' => '',
        ];
    } else {
        $seo = [];
    }
    return $seo;
}

/* Rank Math is a normal plugin and loads after this mu-plugin, so decide once all plugins are in. */
add_action('plugins_loaded', 'ft_areas_register_seo_tags', 20);

function ft_areas_register_seo_tags() {
if (defined('RANK_MATH_VERSION') || class_exists('RankMath')) {
    /* Rank Math prints the tags; hand it ours. */
    add_filter('rank_math/frontend/title', function ($v) { $s = ft_areas_seo(); return !empty($s['title']) ? $s['title'] : $v; }, 99);
    add_filter('rank_math/frontend/description', function ($v) { $s = ft_areas_seo(); return !empty($s['desc']) ? $s['desc'] : $v; }, 99);
    add_filter('rank_math/frontend/canonical', function ($v) { $s = ft_areas_seo(); return !empty($s['url']) ? $s['url'] : $v; }, 99);
    foreach (['facebook/og_title' => 'title', 'facebook/og_description' => 'desc', 'facebook/og_url' => 'url', 'twitter/twitter_title' => 'title', 'twitter/twitter_description' => 'desc'] as $prop => $key) {
        add_filter('rank_math/opengraph/' . $prop, function ($v) use ($key) { $s = ft_areas_seo(); return !empty($s[$key]) ? $s[$key] : $v; }, 99);
    }
    add_filter('rank_math/frontend/robots', function ($robots) {
        $s = ft_areas_seo();
        if (!empty($s)) {
            $robots['index'] = ($s['robots'] === '') ? 'index' : 'noindex';
            $robots['follow'] = 'follow';
        }
        return $robots;
    }, 99);
    /* Our own JSON-LD replaces Rank Math's here, so no store address can appear on these pages. */
    add_filter('rank_math/json_ld', function ($data) {
        return ft_areas_is_areas_page() ? [] : $data;
    }, 99);
    add_action('rank_math/opengraph/facebook', function () {
        $s = ft_areas_seo();
        if (!empty($s['image'])) {
            printf("<meta property=\"og:image\" content=\"%s\" />\n", esc_url($s['image']));
        }
    }, 30);
} else {
    add_filter('pre_get_document_title', function ($v) { $s = ft_areas_seo(); return !empty($s['title']) ? $s['title'] : $v; }, 99);
    add_action('wp_head', function () {
        $s = ft_areas_seo();
        if (empty($s)) {
            return;
        }
        remove_action('wp_head', 'rel_canonical');
        printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($s['desc']));
        printf("<link rel=\"canonical\" href=\"%s\">\n", esc_url($s['url']));
        if ($s['robots'] !== '') {
            printf("<meta name=\"robots\" content=\"%s\">\n", esc_attr($s['robots']));
        }
        printf("<meta property=\"og:type\" content=\"website\">\n<meta property=\"og:locale\" content=\"en_CA\">\n");
        printf("<meta property=\"og:title\" content=\"%s\">\n<meta property=\"og:description\" content=\"%s\">\n<meta property=\"og:url\" content=\"%s\">\n", esc_attr($s['title']), esc_attr($s['desc']), esc_url($s['url']));
        if ($s['image'] !== '') {
            printf("<meta property=\"og:image\" content=\"%s\">\n", esc_url($s['image']));
        }
        printf("<meta name=\"twitter:card\" content=\"summary_large_image\">\n");
    }, 1);
}
}

/* JSON-LD @graph: breadcrumbs, the business (no street address, mobile service), the service and FAQs. */
add_action('wp_head', function () {
    if (!ft_areas_is_areas_page()) {
        return;
    }
    $home = home_url('/');
    $hub = ft_areas_hub_url();
    $phone = ft_areas_setting('phone');
    $digits = preg_replace('/\D/', '', $phone);
    $business = [
        '@type' => 'HomeAndConstructionBusiness',
        '@id' => $home . '#business',
        'name' => 'Floors Today',
        'url' => $home,
        'telephone' => '+1-' . substr($digits, -10, 3) . '-' . substr($digits, -7, 3) . '-' . substr($digits, -4),
        'description' => 'Shop-at-home flooring: a specialist brings samples to your home, measures your rooms and gives you a written quote including installation.',
    ];
    $crumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Service Areas', 'item' => $hub],
    ];
    $graph = [];

    if (ft_areas_is_city()) {
        $id = get_queried_object_id();
        $city = ft_areas_city_name($id);
        $url = get_permalink($id);
        $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $city, 'item' => $url];
        $served = [['@type' => 'City', 'name' => $city]];
        foreach (ft_areas_rows('neighbourhoods', ['name', 'fsas'], $id) as $row) {
            if (trim((string) $row['name']) !== '') {
                $served[] = ['@type' => 'Place', 'name' => trim($row['name']) . ', ' . $city];
            }
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
        $graph[] = $business;
        $graph[] = [
            '@type' => 'Service',
            'name' => 'Flooring Installation in ' . $city,
            'serviceType' => 'Shop-at-Home Flooring Installation',
            'provider' => ['@id' => $home . '#business'],
            'url' => $url,
            'areaServed' => $served,
            'description' => ft_areas_seo()['desc'] ?? '',
        ];
        $faqs = ft_areas_rows('faqs', ['question', 'answer'], $id);
        if ($faqs) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(function ($f) {
                    return [
                        '@type' => 'Question',
                        'name' => wp_strip_all_tags((string) $f['question']),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(wp_strip_all_tags((string) $f['answer']))],
                    ];
                }, $faqs),
            ];
        }
    } else {
        $served = [['@type' => 'AdministrativeArea', 'name' => 'Ontario']];
        foreach (ft_areas_router_map()['cities'] as $c) {
            $served[] = ['@type' => 'City', 'name' => $c['name']];
        }
        $business['areaServed'] = $served;
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
        $graph[] = $business;
        $graph[] = [
            '@type' => 'Service',
            'name' => 'Shop-at-Home Flooring & Installation in Ontario',
            'serviceType' => 'Flooring Installation',
            'provider' => ['@id' => $home . '#business'],
            'url' => $hub,
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => 'Ontario'],
        ];
    }

    echo "<script type=\"application/ld+json\">" . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 30);

/* ---------------- Template helpers ---------------- */

function ft_areas_img($id, $size = 'large', $attrs = []) {
    $id = (int) $id;
    if (!$id) {
        return '';
    }
    return wp_get_attachment_image($id, $size, false, array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attrs));
}

/* Rich text from the editor: allowed post HTML, with paragraphs. */
function ft_areas_rich($html) {
    $html = trim((string) $html);
    return $html === '' ? '' : wp_kses_post(wpautop($html));
}

/* Short text that may hold a link. */
function ft_areas_inline($text) {
    return wp_kses((string) $text, ['a' => ['href' => true, 'target' => true, 'rel' => true], 'strong' => [], 'em' => [], 'br' => []]);
}

function ft_areas_flooring_choices() {
    return ['Solid Hardwood', 'Engineered Hardwood', 'Vinyl Plank', 'Laminate', 'Carpet', 'Not sure yet'];
}

/**
 * The shared 3-step estimate form. $city is the city name ('' on the hub, where a community list is shown).
 */
function ft_areas_render_estimate_form($city = '', $phone = '', $form_title = '', $form_subtitle = '') {
    $phone = $phone ?: ft_areas_setting('phone');
    $privacy = home_url('/privacy-policy/');
    $terms = home_url('/terms-of-use/');
    $map = ft_areas_router_map();
    $uid = 'ftar-' . wp_unique_id();
    include FT_AREAS_DIR . '/templates/part-estimate-form.php';
}

/* Newsletter band: the site's own [floors_newsletter_cta], the same form as the other pages. */
function ft_areas_render_coupon() {
    $html = function_exists('ft_next_newsletter_cta_shortcode') ? ft_next_newsletter_cta_shortcode() : do_shortcode('[floors_newsletter_cta]');
    if (trim((string) $html) === '') {
        return;
    }
    echo '<section class="ft-lp__news"><div class="ft-lp__news-inner">' . $html . '</div></section>'; // the shortcode escapes its own output
}

/*
 * The photo for a flooring sample card: the homepage flooring card with the same type
 * ("Vinyl Plank" = "Vinyl Plank Flooring" = "Vinyl"), so every page shows the same, correct photo
 * for each floor. '' when no homepage card matches (the sample's own image is used then).
 */
function ft_areas_sample_photo($name) {
    static $photos = null;
    $key = function ($text) {
        $text = strtolower(wp_strip_all_tags((string) $text));
        $text = preg_replace('/\b(flooring|floors?|plank|planks)\b/', ' ', $text);
        return trim(preg_replace('/\s+/', ' ', $text));
    };
    if ($photos === null) {
        $photos = [];
        $settings = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
        foreach ((array) ($settings['categories'] ?? []) as $c) {
            $k = $key($c['name'] ?? '');
            if ($k !== '' && !empty($c['image']) && !isset($photos[$k])) {
                $photos[$k] = (string) $c['image'];
            }
        }
    }
    return $photos[$key($name)] ?? '';
}

/* The homepage hero photo (Homepage settings), used behind the /areas/ hero when the Areas page has none of its own. */
function ft_areas_home_hero_image() {
    $settings = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
    $base = (function_exists('ft_next_homepage_asset_url') ? ft_next_homepage_asset_url() : home_url('/public/')) . 'images/estimate-hero/';
    return (string) ($settings['estimate_hero_image'] ?? '') ?: $base . 'hero-wood.webp';
}
