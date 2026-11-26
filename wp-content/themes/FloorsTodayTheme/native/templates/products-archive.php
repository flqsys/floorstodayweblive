<?php
/**
 * Native "all products" list (/our-products/), replacing the Elementor "Shop Page" archive template:
 * the site's product filter, nothing else.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="content" class="ftn-products-archive">
    <section class="ftn-shop__filter"><?php echo do_shortcode('[floors_product_filter_shop]'); ?></section>
</main>
<?php
get_footer();
