<?php
/**
 * Helpers for the native templates.
 */

if (!defined('ABSPATH')) {
    exit;
}

const FTN_PP_OPTIONS = 'ft_product_page';

/** Shared product-page text from Our Products > Product Page Layout, falling back to the wording used on the site today. */
function ftn_pp($name) {
    $defaults = [
        'ftn_pp_quote_text' => 'Wondering what your project will cost? Our team will measure your space and provide a free, no-obligation quote. You\'ll get accurate pricing, expert guidance, and no unexpected surprises along the way.',
        'ftn_pp_natural_title' => 'Natural Colour Variation',
        'ftn_pp_natural_text' => 'This species is photosensitive and may naturally darken or change color when exposed to sunlight over time.',
        'ftn_pp_faq_title' => 'FAQ',
        'ftn_pp_related_title' => 'You May Also Love',
        'ftn_pp_related_text' => 'Love this look? Explore more flooring options with complementary colours, textures, and designs.',
        'ftn_pp_related_count' => 6,
        'ftn_pp_solutions_title' => 'Flooring Solutions for Every Room',
        'ftn_pp_solutions_text' => 'Discover flooring options that enhance the look and feel of your space. From the timeless elegance of hardwood to the waterproof durability of vinyl and the comfort of carpet, we have the perfect solution for every home.',
    ];
    $value = function_exists('get_field') ? get_field($name, FTN_PP_OPTIONS) : null;
    if ($value === null || $value === '' || $value === false) {
        return $defaults[$name] ?? '';
    }
    return $value;
}

/** Category cards for "Flooring Solutions for Every Room". */
function ftn_pp_cards() {
    $cards = function_exists('get_field') ? get_field('ftn_pp_cards', FTN_PP_OPTIONS) : null;
    if (is_array($cards) && $cards) {
        return $cards;
    }
    $defaults = [
        ['SOLID HARDWOOD', 'Premium hardwood flooring with timeless beauty and durability.', 'Shop Now', '/categories/solid-hardwood/', 1147],
        ['ENGINEERED HARDWOOD', 'Real hardwood flooring with enhanced stability and performance.', 'View Collection', '/categories/engineered-hardwood/', 1146],
        ['LAMINATE FLOOR', 'Affordable flooring offering style, durability, and easy maintenance.', 'Shop Now', '/categories/laminate/', 1289],
        ['VINYL FLOOR', 'Waterproof flooring delivering durability and modern style.', 'Shop Vinyl', '/categories/vinyl/', 1286],
        ['CARPET FLOOR', 'Soft carpet flooring providing warmth, comfort, and elegance.', 'View Styles', '/categories/carpet/', 1149],
    ];
    return array_map(function ($c) {
        return ['title' => $c[0], 'text' => $c[1], 'button' => $c[2], 'link' => $c[3], 'image' => $c[4]];
    }, $defaults);
}

/** The product's category (taxonomy "categories") that drives its page section. */
function ftn_product_term($post_id) {
    $terms = get_the_terms($post_id, 'categories');
    if (!$terms || is_wp_error($terms)) {
        return null;
    }
    foreach ($terms as $term) {
        if (function_exists('get_field') && get_field('ftn_pp_intro_title', $term)) {
            return $term;
        }
    }
    return $terms[0];
}

/** Category-level product page fields, falling back to the wording used on the site today. */
function ftn_term_field($term, $name) {
    $value = ($term && function_exists('get_field')) ? get_field($name, $term) : null;
    if ($value !== null && $value !== '' && $value !== false) {
        return $value;
    }
    $slug = $term ? $term->slug : '';
    $defaults = [
        'engineered-hardwood' => ['Real Wood Beauty, Built for Modern Living', 'Enjoy the natural beauty of real wood with enhanced stability and versatility. Engineered hardwood combines timeless style with performance designed for today’s homes.', 8550, false],
        'vinyl' => ['Versatile Style. Everyday Performance.', 'Bring together beautiful design and practical performance with vinyl flooring. Durable, easy to maintain, and available in a wide range of looks for virtually any space.', 8623, false],
        'carpet' => ['Carpet Details & Features', 'Review the product details, specifications, and key benefits that help you choose the right carpet for your home, lifestyle, and space.', 8560, false],
        'solid-hardwood' => ['Natural Beauty That Lasts for Generations', 'Experience the authentic character and timeless appeal of solid hardwood. Crafted from real wood, it brings lasting beauty, warmth, and value to your home.', 8644, true],
        'laminate' => ['Beautiful Style Made for Real Life', 'Get the look you love with flooring designed for everyday living. Laminate combines modern style, durability, easy maintenance, and exceptional value.', 8591, false],
    ];
    $d = $defaults[$slug] ?? ['', '', 0, false];
    $map = ['ftn_pp_intro_title' => 0, 'ftn_pp_intro_text' => 1, 'ftn_pp_intro_image' => 2, 'ftn_pp_natural_note' => 3];
    return $d[$map[$name]] ?? '';
}

const FTN_CAT_ARROW_IMAGE = 1274; // red/gold down-arrow used in the category hero

/** Category page fields, falling back to the wording/images used on the site today. */
function ftn_cat_field($term, $name) {
    $value = ($term && function_exists('get_field')) ? get_field($name, $term) : null;
    if ($name === 'ftn_cat_newsletter') {
        // Stored as '0' or '1'; empty (never saved) means the site's current setting.
        $raw = ($term && function_exists('get_field')) ? get_field($name, $term, false) : null;
        if ($raw !== null && $raw !== '' && $raw !== false) {
            return (bool) $raw;
        }
        return ($term ? $term->slug : '') !== 'vinyl';
    }
    if ($value !== null && $value !== '' && $value !== false) {
        return $value;
    }
    $defaults = [
        'solid-hardwood' => [1269, 'Find the Perfect Solid Hardwood Flooring', 'Discover timeless solid hardwood flooring crafted from genuine wood for unmatched beauty and long-lasting value. Choose from a wide selection of species, colors, widths, and finishes to complement any home. Use the filters below to find the perfect hardwood floor backed by professional installation and our 3-Year Limited Warranty.'],
        'engineered-hardwood' => [1310, 'Find the Perfect Engineered Hardwood Flooring', 'Enjoy the authentic beauty of real wood with the added stability of engineered hardwood flooring. Designed for today\'s homes, engineered hardwood offers exceptional durability and versatility for every room. Browse our collection below and filter by style, color, species, width, finish, and price.'],
        'laminate' => [1296, 'Stylish & Durable Laminate Flooring', 'Upgrade your home with affordable laminate flooring that delivers the realistic appearance of hardwood while providing outstanding durability and easy maintenance. Browse waterproof and scratch-resistant options using the filters below to find the perfect match for your lifestyle and budget.'],
        'vinyl' => [1302, 'Shop Waterproof Luxury Vinyl Flooring', 'Find premium luxury vinyl flooring designed to withstand busy households, pets, and everyday life. Available in realistic wood and stone looks, our waterproof vinyl combines comfort, durability, and easy maintenance. Filter by color, thickness, wear layer, brand, and price to discover your ideal floor.'],
        'carpet' => [1307, 'Find the Perfect Carpet Flooring', 'Create a warm and inviting space with our collection of premium carpet flooring. From soft plush textures to durable family-friendly options, you\'ll find styles perfect for bedrooms, living rooms, stairs, and more. Use the filters below to compare colors, textures, brands, and prices for your next project.'],
    ];
    $d = $defaults[$term ? $term->slug : ''] ?? [0, '', ''];
    $map = ['ftn_cat_hero_image' => 0, 'ftn_cat_find_title' => 1, 'ftn_cat_find_text' => 2];
    return $d[$map[$name] ?? -1] ?? '';
}

/** One "You may also love" card. */
function ftn_product_card($post_id) {
    $image = get_the_post_thumbnail_url($post_id, 'large');
    $hover_id = function_exists('get_field') ? get_field('catalog_image', $post_id, false) : 0;
    $hover = $hover_id ? wp_get_attachment_image_url((int) $hover_id, 'large') : '';
    $style = $image ? '--ftn-card-bg:url(' . esc_url($image) . ');' : '';
    if ($hover) {
        $style .= '--ftn-card-hover:url(' . esc_url($hover) . ');';
    }
    ob_start();
    ?>
    <a class="ftn-card<?php echo $hover ? ' has-hover' : ''; ?>" href="<?php echo esc_url(get_permalink($post_id)); ?>" style="<?php echo esc_attr($style); ?>">
        <span class="ftn-card__title"><span class="ftn-card__name"><?php echo esc_html(get_the_title($post_id)); ?></span></span>
    </a>
    <?php
    return ob_get_clean();
}

/** Products for the "You may also love" grid: same category, newest first. */
function ftn_related_query($term_id, $page, $per_page) {
    return new WP_Query([
        'post_type' => 'our-products',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => max(1, (int) $page),
        'tax_query' => [['taxonomy' => 'categories', 'field' => 'term_id', 'terms' => (int) $term_id]],
        'no_found_rows' => false,
    ]);
}

/* "Load More" on the product page grid. Public, read-only. */
add_action('wp_ajax_ftn_related', 'ftn_ajax_related');
add_action('wp_ajax_nopriv_ftn_related', 'ftn_ajax_related');
function ftn_ajax_related() {
    $term = absint($_GET['term'] ?? 0);
    $page = absint($_GET['page'] ?? 1);
    $per = min(24, max(3, absint($_GET['per'] ?? 6)));
    if (!$term || $page < 2 || $page > 5) { // the old grid stopped after 5 pages
        wp_send_json_success(['html' => '', 'more' => false]);
    }
    $q = ftn_related_query($term, $page, $per);
    $html = '';
    foreach ($q->posts as $p) {
        $html .= ftn_product_card($p->ID);
    }
    wp_send_json_success(['html' => $html, 'more' => $page < min(5, (int) $q->max_num_pages)]);
}
