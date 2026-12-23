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

/** Categories whose "You may also love" grid shows products in random order (as their Elementor template did). */
function ftn_related_random_terms() {
    return ['carpet'];
}

/** Products for the "You may also love" grid: same category, newest first (random for some categories).
 * Random order uses a seed kept for the whole page view, so "Load More" never repeats a product. */
function ftn_related_query($term_id, $page, $per_page, $seed = 0) {
    $args = [
        'post_type' => 'our-products',
        'post_status' => 'publish',
        'posts_per_page' => max(1, (int) $per_page),
        'paged' => max(1, (int) $page),
        'tax_query' => [['taxonomy' => 'categories', 'field' => 'term_id', 'terms' => (int) $term_id]],
        'no_found_rows' => false,
    ];
    $term = get_term((int) $term_id, 'categories');
    if ($term && !is_wp_error($term) && in_array($term->slug, ftn_related_random_terms(), true)) {
        $args['orderby'] = 'RAND(' . max(1, (int) $seed) . ')';
    }
    return new WP_Query($args);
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
    $q = ftn_related_query($term, $page, $per, absint($_GET['seed'] ?? 0));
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

/* ---- Pages generated from their old Elementor design (templates/page-*.php) ---- */

/** Call at the top of such a template: loads the shared layout CSS and the body classes the design expects. */
function ftn_elementor_layout($design_id, array $fonts = []) {
    $GLOBALS['ftn_layout'] = (int) $design_id;
    $GLOBALS['ftn_layout_fonts'] = $fonts;
    add_filter('body_class', function ($classes) use ($design_id) {
        $classes[] = 'elementor-kit-' . (int) get_option('elementor_active_kit', 15);
        $classes[] = 'elementor-page';
        $classes[] = 'elementor-page-' . (int) $design_id;
        return $classes;
    });
}

/** Text from a field, with the before/after/fallback text the design used around it. */
function ftn_dyn_text($field, $post_id, array $args = []) {
    $value = ftn_field($field, $post_id);
    if (is_array($value)) {
        $value = $value['url'] ?? ($value['title'] ?? '');
    }
    $value = (string) $value;
    if ($value === '') {
        return (string) ($args['fallback'] ?? '');
    }
    return ($args['before'] ?? '') . $value . ($args['after'] ?? '');
}

/** Same, for headings and short texts that may hold a little HTML (a <br>, bold, a link). */
function ftn_dyn_html($field, $post_id, array $args = []) {
    return wp_kses_post(ftn_dyn_text($field, $post_id, $args));
}

/** Same, for text blocks: the field's formatted value, then shortcodes and typography, exactly like the old text widget did. */
function ftn_dyn_editor($field, $post_id, array $args = []) {
    $content = ftn_dyn_text($field, $post_id, $args);
    if ($content === '') {
        return '';
    }
    return wptexturize(do_shortcode(shortcode_unautop($content)));
}

/** Attachment id from an image field (whatever its return format). */
function ftn_dyn_image_id($field, $post_id) {
    $value = function_exists('get_field') ? get_field($field, $post_id, false) : '';
    if (is_array($value)) {
        $value = $value['ID'] ?? ($value['id'] ?? 0);
    }
    if (!is_numeric($value) && is_string($value) && $value !== '') {
        $value = attachment_url_to_postid($value);
    }
    return (int) $value;
}

function ftn_dyn_image_url($field, $post_id, $size = 'full') {
    $id = ftn_dyn_image_id($field, $post_id);
    return $id ? (string) wp_get_attachment_image_url($id, $size) : '';
}

/** <img> for an image field. Alt text: the page's "<field>_alt" field if filled, otherwise the Media Library alt. */
function ftn_dyn_img($field, $post_id, $size = 'large') {
    $id = ftn_dyn_image_id($field, $post_id);
    if (!$id) {
        return '';
    }
    $attr = [];
    $alt = (string) ftn_field($field . '_alt', $post_id);
    if ($alt !== '') {
        $attr['alt'] = $alt;
    }
    return wp_get_attachment_image($id, $size, false, $attr);
}

/** style="background-image:..." for a box whose background comes from a field or the featured image. */
function ftn_dyn_bg_attr($url) {
    if ($url) {
        echo ' style="background-image:url(\'' . esc_url($url) . '\')"';
    }
}

/** FAQ rows from numbered fields: <prefix>_1_question / <prefix>_1_answer, <prefix>_2_question, ... Empty pairs are skipped. */
function ftn_faq_numbered($post_id, $prefix, $max = 30) {
    $items = [];
    for ($n = 1; $n <= $max; $n++) {
        $q = (string) ftn_field("{$prefix}_{$n}_question", $post_id);
        $a = (string) ftn_field("{$prefix}_{$n}_answer", $post_id);
        if (trim(wp_strip_all_tags($q)) === '' && trim(wp_strip_all_tags($a)) === '') {
            continue;
        }
        $items[] = ['question' => $q, 'answer' => $a];
    }
    return $items;
}

/* ---- Blog lists ---- */

/** Post cards (Blog page, archives): newest posts, same markup as the old Elementor "Posts" cards. */
function ftn_posts_cards($per_page, $size = 'medium_large', $read_more = '', $ratio = 0.66) {
    $q = new WP_Query(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => (int) $per_page, 'no_found_rows' => true]);
    ob_start();
    // "elementor-has-item-ratio" and "elementor-fit-height" were added by Elementor's script; worked out here instead.
    echo '<div class="elementor-posts-container elementor-posts elementor-posts--skin-cards elementor-grid elementor-has-item-ratio" role="list">';
    $first = true;
    foreach ($q->posts as $p) {
        $url = get_permalink($p);
        $title = get_the_title($p);
        $cats = get_the_category($p->ID);
        echo '<article class="elementor-post elementor-grid-item ' . esc_attr(implode(' ', get_post_class('', $p->ID))) . '" role="listitem"><div class="elementor-post__card">';
        if (has_post_thumbnail($p)) {
            $meta = wp_get_attachment_image_src(get_post_thumbnail_id($p), $size);
            $fit = ($meta && $meta[1] > 0 && ($meta[2] / $meta[1]) < $ratio) ? ' elementor-fit-height' : '';
            echo '<a class="elementor-post__thumbnail__link" href="' . esc_url($url) . '" tabindex="-1"><div class="elementor-post__thumbnail' . $fit . '">'
                . get_the_post_thumbnail($p, $size, $first ? ['fetchpriority' => 'high', 'loading' => false] : []) . '</div></a>';
        }
        if ($cats) {
            echo '<div class="elementor-post__badge">' . esc_html($cats[0]->name) . '</div>';
        }
        echo '<div class="elementor-post__text"><h3 class="elementor-post__title"><a href="' . esc_url($url) . '">' . esc_html($title) . '</a></h3>';
        if ($read_more !== '') {
            echo '<a class="elementor-post__read-more" href="' . esc_url($url) . '" aria-label="' . esc_attr(sprintf(__('Read more about %s', 'elementor-pro'), $title)) . '" tabindex="-1">' . esc_html($read_more) . '</a>';
        }
        echo '</div><div class="elementor-post__meta-data"><span class="elementor-post-date"> ' . esc_html(get_the_date('', $p)) . ' </span> '
            . '<span class="elementor-post-avatar"> ' . esc_html(get_comments_number_text(false, false, false, $p->ID)) . ' </span></div>';
        echo '</div></article>';
        $first = false;
    }
    echo '</div>';
    return ob_get_clean();
}

/** Post grid using a card design from templates/parts/ (under each post), with a "Load more" button. */
function ftn_loop_grid($card_id, $per_page, $load_more = '') {
    // Page number comes from ?ftn_page=N. On a single post, /2/, ?page=2 and ?paged=2 are sent back to the
    // post itself by the WordPress canonical redirect, so Load more would only ever get page 1 again.
    $page = isset($_GET['ftn_page']) ? max(1, (int) $_GET['ftn_page']) : 1;
    $args = ['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => (int) $per_page, 'paged' => $page];
    if (is_singular('post')) {
        $args['post__not_in'] = [get_queried_object_id()]; // never list the post being viewed
    }
    $q = new WP_Query($args);
    $part = FT_NATIVE_DIR . '/templates/parts/loop-' . (int) $card_id . '.php';
    $css = FT_NATIVE_DIR . '/assets/parts/loop-' . (int) $card_id . '.css';
    ob_start();
    echo '<div class="elementor-loop-container elementor-grid" role="list">';
    if (is_readable($css)) {
        echo '<style id="loop-' . (int) $card_id . '">' . file_get_contents($css) . '</style>';
    }
    foreach ($q->posts as $p) {
        $ftn_id = $p->ID;
        if (is_readable($part)) {
            include $part;
        }
    }
    echo '</div>';
    if ($q->max_num_pages > 1 && $load_more !== '') {
        $base = is_singular() ? get_permalink() : get_pagenum_link(1);
        $next = $page < $q->max_num_pages ? add_query_arg('ftn_page', $page + 1, $base) : '';
        echo '<div class="e-load-more-anchor" data-page="' . $page . '" data-max-page="' . (int) $q->max_num_pages . '" data-next-page="' . esc_url($next) . '"></div>';
        if ($next !== '') { // last page (or past it): no button that would do nothing
            echo '<div class="e-loop__load-more elementor-button-wrapper"><a class="elementor-button elementor-size-sm" role="button"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">' . esc_html($load_more) . '</span></span></a></div>';
            echo '<div class="e-load-more-message"></div>';
        }
    }
    return ob_get_clean();
}
