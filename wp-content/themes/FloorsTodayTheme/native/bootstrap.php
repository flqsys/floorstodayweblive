<?php
/**
 * Floors Today native templates: pages rendered by our own PHP templates instead of Elementor.
 *
 * Each part (product pages, category pages, ...) is switched on separately in
 * Appearance > Native Pages, so parts can go live one at a time and be switched back instantly.
 * Admins can preview any part before switching it on with ?ft_native=1 (or force Elementor with ?ft_native=0).
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FT_NATIVE_DIR', __DIR__);
define('FT_NATIVE_OPTION', 'ft_native_parts');

/** Parts that have a native template, with the label shown in the admin page. */
function ft_native_parts() {
    return [
        'home' => 'Homepage',
        'product' => 'Product pages (all 5 categories)',
        'category' => 'Category pages (Solid Hardwood, Engineered Hardwood, Laminate, Vinyl, Carpet)',
        'text' => 'Text pages (pages with "Use the text page layout" on: Privacy Policy, Terms, Warranty, Product Care, 3-Year Warranty)',
        'error404' => '404 page (Pages > 404 Page)',
        'products-archive' => 'All products list (/our-products/)',
        'post' => 'Blog posts',
        'blog-archive' => 'Blog archives and search results (categories, tags, authors, dates, search)',
    ] + ft_native_page_parts();
}

/** Pages with their own native design: templates/page-<slug>.php, one switch each. */
function ft_native_page_parts() {
    $parts = [];
    foreach (glob(FT_NATIVE_DIR . '/templates/page-*.php') ?: [] as $file) {
        $slug = substr(basename($file, '.php'), 5);
        $page = get_page_by_path($slug);
        $parts['page-' . $slug] = 'Page: ' . ($page ? $page->post_title : $slug) . ' (/' . $slug . '/)';
    }
    return $parts;
}

/** Is this part rendered natively for the current request? */
function ft_native_is_on($part) {
    if (isset($_GET['ft_native']) && current_user_can('edit_theme_options')) {
        return $_GET['ft_native'] === '1';
    }
    $on = get_option(FT_NATIVE_OPTION, []);
    return is_array($on) && !empty($on[$part]);
}

/** The part the current request belongs to, or '' when it has no native template. */
function ft_native_request_part() {
    if (is_front_page() && !is_paged()) {
        return 'home';
    }
    if (is_singular('our-products')) {
        return 'product';
    }
    if (is_tax('categories')) {
        return 'category';
    }
    if (is_404()) {
        return 'error404';
    }
    if (is_singular('post')) {
        return 'post';
    }
    if ((is_home() && !is_front_page()) || is_category() || is_tag() || is_author() || is_date() || is_search()) {
        return 'blog-archive';
    }
    if (is_post_type_archive('our-products')) {
        return 'products-archive';
    }
    if (is_page() && !is_front_page()) {
        $page = get_queried_object();
        if ($page && is_readable(FT_NATIVE_DIR . '/templates/page-' . $page->post_name . '.php')) {
            return 'page-' . $page->post_name;
        }
    }
    if (is_page() && !is_front_page() && function_exists('get_field') && get_field('ftn_text_layout', get_queried_object_id())) {
        return 'text';
    }
    return '';
}

/** Part rendered natively on this request ('' = Elementor/theme as before). Cached per request. */
function ft_native_current() {
    static $current = null;
    if ($current === null) {
        $part = ft_native_request_part();
        $current = ($part !== '' && ft_native_is_on($part)) ? $part : '';
    }
    return $current;
}

require_once FT_NATIVE_DIR . '/fields.php';
require_once FT_NATIVE_DIR . '/helpers.php';
require_once FT_NATIVE_DIR . '/home/home.php';
if (is_admin()) {
    require_once FT_NATIVE_DIR . '/admin.php';
}

/* Route the request to our template. Runs last so Elementor Pro's theme builder can't take it back. */
add_filter('template_include', function ($template) {
    $part = ft_native_current();
    if ($part === '') {
        return $template;
    }
    $file = FT_NATIVE_DIR . '/templates/' . $part . '.php';
    return is_readable($file) ? $file : $template;
}, PHP_INT_MAX);

add_filter('body_class', function ($classes) {
    if (ft_native_current() !== '') {
        $classes[] = 'ft-native';
        $classes[] = 'ft-native-' . ft_native_current();
    }
    return $classes;
});

/* Native pages load our CSS/JS and none of Elementor's front-end files. */
add_action('wp_enqueue_scripts', function () {
    if (ft_native_current() === '') {
        return;
    }
    $css = FT_NATIVE_DIR . '/assets/native.css';
    $js = FT_NATIVE_DIR . '/assets/native.js';
    $base = get_stylesheet_directory_uri() . '/native/assets/';
    $rev = '-2'; // raise to make browsers and Cloudflare fetch fresh copies of every native file
    wp_enqueue_style('ft-native-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap', [], null);
    $kit = FT_NATIVE_DIR . '/assets/kit.css';
    wp_enqueue_style('ft-native-kit', $base . 'kit.css', [], is_readable($kit) ? (string) filemtime($kit) . $rev : null);
    wp_enqueue_style('ft-native', $base . 'native.css', ['ft-native-kit'], is_readable($css) ? (string) filemtime($css) . $rev : null);
    // Pages generated from their old Elementor design: the shared layout rules first.
    $deps = ['ft-native'];
    if (!empty($GLOBALS['ftn_layout'])) {
        $layout = FT_NATIVE_DIR . '/assets/layout/layout.css';
        wp_enqueue_style('ft-native-layout', $base . 'layout/layout.css', ['ft-native'], (string) filemtime($layout) . $rev);
        wp_enqueue_style('ft-native-robotoslab', 'https://fonts.googleapis.com/css?family=Roboto+Slab:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic&display=swap', [], null);
        $deps[] = 'ft-native-layout';
        foreach ((array) ($GLOBALS['ftn_layout_fonts'] ?? []) as $i => $family) {
            // Same Google Fonts request Elementor made for the fonts the design uses (Cloudflare serves them from the site).
            wp_enqueue_style('ft-native-gf-' . sanitize_title($family), 'https://fonts.googleapis.com/css?family=' . rawurlencode($family) . ':100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic&display=swap', [], null);
        }
    }
    // Each part's own styles, only on that part's pages.
    $part_css = FT_NATIVE_DIR . '/assets/parts/' . ft_native_current() . '.css';
    if (is_readable($part_css)) {
        wp_enqueue_style('ft-native-' . ft_native_current(), $base . 'parts/' . ft_native_current() . '.css', $deps, (string) filemtime($part_css) . $rev);
    }
    $fonts = ft_native_part_fonts(ft_native_current());
    if ($fonts) {
        wp_enqueue_style('ft-native-part-fonts', 'https://fonts.googleapis.com/css2?' . $fonts . '&display=swap', [], null);
    }
    wp_enqueue_script('ft-native', $base . 'native.js', [], is_readable($js) ? (string) filemtime($js) . $rev : null, true);
    wp_localize_script('ft-native', 'ftNative', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
    ]);
}, 20);

add_action('wp_enqueue_scripts', 'ft_native_drop_elementor_assets', 9999);
add_action('wp_print_styles', 'ft_native_drop_elementor_assets', 9999);
add_action('wp_print_footer_scripts', 'ft_native_drop_elementor_assets', 1);
function ft_native_drop_elementor_assets() {
    if (ft_native_current() === '') {
        return;
    }
    $match = '/^(elementor|e-animation|e-transitions|e-sticky|widget-|swiper|font-awesome|fontawesome|filebird-elementor|elementor-pro|pro-elements|e-gallery|e-popup|elementor-gf-)/';
    foreach ([wp_styles(), wp_scripts()] as $registry) {
        foreach ((array) $registry->queue as $handle) {
            if (preg_match($match, $handle)) {
                $registry === wp_styles() ? wp_dequeue_style($handle) : wp_dequeue_script($handle);
            }
        }
    }
}

/** Extra Google fonts a part's design uses (query string for fonts.googleapis.com/css2). */
function ft_native_part_fonts($part) {
    $fonts = [
        'error404' => 'family=Poppins:wght@500;700',
    ];
    return $fonts[$part] ?? '';
}

/* Once Elementor is switched off: keep the site's global kit styles (headings, links, buttons) on every page, as before. */
add_action('wp_enqueue_scripts', function () {
    if (did_action('elementor/loaded')) {
        return; // Elementor still loads its own kit
    }
    $file = FT_NATIVE_DIR . '/assets/layout/site-kit.css';
    wp_enqueue_style('ft-site-kit', get_stylesheet_directory_uri() . '/native/assets/layout/site-kit.css', [], (string) filemtime($file) . '-2');
}, 5);
add_filter('body_class', function ($classes) {
    if (!did_action('elementor/loaded')) {
        $classes[] = 'elementor-kit-' . (int) get_option('elementor_active_kit', 15);
        // Same classes Elementor gave pages that were built with it (the theme's full-width rules rely on them).
        $classes[] = 'elementor-default';
        if (is_singular() && get_post_meta(get_queried_object_id(), '_elementor_edit_mode', true) === 'builder') {
            $classes[] = 'elementor-page';
            $classes[] = 'elementor-page-' . get_queried_object_id();
        }
    }
    return array_values(array_unique($classes));
});

/* WordPress 6.7+ "sizes=auto" on lazy images gives them a 3000x1500 placeholder size until they load, which stretches
 * boxes that size themselves to their image. Elementor switched this off; keep it off. */
add_filter('wp_img_tag_add_auto_sizes', '__return_false');
