<?php
/**
 * Helpers for the native templates. Every text and image comes from a field (see fields.php):
 * an empty field hides its piece of the page, nothing is written in the code.
 */

if (!defined('ABSPATH')) {
    exit;
}

const FTN_PP_OPTIONS = 'ft_product_page';

/** A field value, or '' when it is empty. */
function ftn_field($name, $where) {
    if (!function_exists('get_field') || !$where) {
        return '';
    }
    $value = get_field($name, $where);
    return ($value === null || $value === false) ? '' : $value;
}

/** Shared product-page field (Our Products > Product Page Layout). */
function ftn_pp($name) {
    return ftn_field($name, FTN_PP_OPTIONS);
}

/** Category cards for "Flooring Solutions". */
function ftn_pp_cards() {
    $cards = ftn_pp('ftn_pp_cards');
    return is_array($cards) ? $cards : [];
}

/** The product's category (taxonomy "categories") that drives its page section. */
function ftn_product_term($post_id) {
    $terms = get_the_terms($post_id, 'categories');
    if (!$terms || is_wp_error($terms)) {
        return null;
    }
    foreach ($terms as $term) {
        if (ftn_field('ftn_pp_intro_title', $term) !== '') {
            return $term;
        }
    }
    return $terms[0];
}

/** Per-category field: the category page, and this category's part of the product pages. */
function ftn_term_field($term, $name) {
    return ftn_field($name, $term);
}

/** Image tag for an image field, with the alt text from the Media Library. */
function ftn_image($id, $size = 'full', $attr = []) {
    return $id ? wp_get_attachment_image((int) $id, $size, false, $attr) : '';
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
        'posts_per_page' => max(1, (int) $per_page),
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

/** A link typed in a field: "/booking/" becomes a full address on this site, full addresses are kept. */
function ftn_url($value) {
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    return ($value[0] === '/') ? home_url($value) : $value;
}

/** Small inline icons used in the designs (Font Awesome shapes, so no icon font is loaded). */
function ftn_icon($name) {
    $icons = [
        'arrow-right' => ['0 0 448 512', 'M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z'],
    ];
    if (!isset($icons[$name])) {
        return '';
    }
    return '<svg class="ftn-icon" aria-hidden="true" viewBox="' . $icons[$name][0] . '" xmlns="http://www.w3.org/2000/svg"><path d="' . $icons[$name][1] . '"/></svg>';
}
