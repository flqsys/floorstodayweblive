<?php
/**
 * Native category page (replaces the 5 Elementor "Product Category Style - <category>" templates).
 * Every text and image comes from the category's fields ("Category page" tab); the big title is the
 * category's "Category Title" field and the text under it is the category description. Empty fields hide their piece.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$term = get_queried_object();
$title = (string) ftn_field('category_title', $term);
$hero = wp_get_attachment_image_url((int) ftn_term_field($term, 'ftn_cat_hero_image'), 'full');
$explore = (string) ftn_term_field($term, 'ftn_cat_explore_title');
$find_title = ftn_term_field($term, 'ftn_cat_find_title');
$find_text = ftn_term_field($term, 'ftn_cat_find_text');
$arrow = ftn_image(ftn_term_field($term, 'ftn_cat_arrow_image'), 'full', ['width' => 50, 'height' => 50]);
?>
<main id="content" class="ftn-category ftn-cat-<?php echo esc_attr($term->slug); ?>">

    <section class="ftn-hero"<?php echo $hero ? ' style="background-image:url(' . esc_url($hero) . ')"' : ''; ?>>
        <div class="ftn-hero__inner">
            <div class="ftn-hero__text">
                <?php if ($title !== '') : ?><h1 class="ftn-hero__title"><?php echo esc_html($title); ?></h1><?php endif; ?>
                <?php $desc = term_description($term); if ($desc) : ?>
                    <div class="ftn-hero__desc"><?php echo wp_kses_post($desc); ?></div>
                <?php endif; ?>
                <?php if ($explore !== '') : ?><h2 class="ftn-hero__explore"><?php echo esc_html($explore); ?></h2><?php endif; ?>
                <?php if ($arrow) : ?>
                <div class="ftn-hero__arrow">
                    <a href="#filter">
                        <?php echo $arrow; ?>
                        <span class="ftn-hero__ring" aria-hidden="true"><span></span></span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php if (ftn_term_field($term, 'ftn_cat_form_show')) : ?><div class="ftn-hero__form"><?php echo do_shortcode('[floors_booking_form_light]'); ?></div><?php endif; ?>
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

    <?php if (ftn_term_field($term, 'ftn_cat_newsletter')) : ?>
        <section class="ftn-newsletter"><div class="ftn-newsletter__inner"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div></section>
    <?php endif; ?>

</main>
<?php
get_footer();
