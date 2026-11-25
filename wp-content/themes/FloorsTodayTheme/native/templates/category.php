<?php
/**
 * Native category page (replaces the 5 Elementor "Product Category Style - <category>" templates).
 * Per category: hero image, "Find the perfect..." heading/text and newsletter switch (category fields);
 * the big title is the category's existing "Category title" field, the text under it is the category description.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$term = get_queried_object();
$title = function_exists('get_field') ? (string) get_field('category_title', $term) : '';
if ($title === '') {
    $title = $term->name;
}
$hero = wp_get_attachment_image_url((int) ftn_cat_field($term, 'ftn_cat_hero_image'), 'full');
$find_title = ftn_cat_field($term, 'ftn_cat_find_title');
$find_text = ftn_cat_field($term, 'ftn_cat_find_text');
$arrow = wp_get_attachment_image((int) FTN_CAT_ARROW_IMAGE, 'full', false, ['alt' => 'Down arrow icon | FloorsToday.ca', 'width' => 50, 'height' => 50]);
?>
<main id="content" class="ftn-category ftn-cat-<?php echo esc_attr($term->slug); ?>">

    <section class="ftn-hero"<?php echo $hero ? ' style="background-image:url(' . esc_url($hero) . ')"' : ''; ?>>
        <div class="ftn-hero__inner">
            <div class="ftn-hero__text">
                <h1 class="ftn-hero__title"><?php echo esc_html($title); ?></h1>
                <?php $desc = term_description($term); if ($desc) : ?>
                    <div class="ftn-hero__desc"><?php echo wp_kses_post($desc); ?></div>
                <?php endif; ?>
                <h2 class="ftn-hero__explore">Explore Our <?php echo esc_html($term->name); ?> Collection</h2>
                <div class="ftn-hero__arrow">
                    <a href="#filter" aria-label="Go to the products">
                        <?php echo $arrow; ?>
                        <span class="ftn-hero__ring" aria-hidden="true"><span></span></span>
                    </a>
                </div>
            </div>
            <div class="ftn-hero__form"><?php echo do_shortcode('[floors_booking_form_light]'); ?></div>
        </div>
    </section>

    <?php if ($find_title || $find_text) : ?>
        <section class="ftn-find">
            <?php if ($find_title) : ?><h2 class="ftn-h2"><?php echo esc_html($find_title); ?></h2><?php endif; ?>
            <?php if ($find_text) : ?><p><?php echo esc_html($find_text); ?></p><?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="ftn-filter" id="filter">
        <?php echo do_shortcode('[floors_category_product_filter category="' . esc_attr($term->slug) . '"]'); ?>
    </section>

    <?php if (ftn_cat_field($term, 'ftn_cat_newsletter')) : ?>
        <section class="ftn-newsletter"><div class="ftn-newsletter__inner"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div></section>
    <?php endif; ?>

</main>
<?php
get_footer();
