<?php
/**
 * Native Shop page (/shop/). Texts: the page's "Page – Shop" fields. Hero background: the page's featured image.
 * The product list is the site's product filter.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$id = get_queried_object_id();
$hero = get_the_post_thumbnail_url($id, 'full');
$heading = (string) ftn_field('shop_hero_heading', $id);
$intro = (string) ftn_field('shop_hero_intro', $id);
$label = (string) ftn_field('shop_hero_button_label', $id);
$url = ftn_url((string) ftn_field('shop_hero_button_url', $id));
$coll_heading = (string) ftn_field('shop_collection_heading', $id);
$coll_intro = (string) ftn_field('shop_collection_intro', $id);
?>
<main id="content" class="ftn-shop">

    <section class="ftn-shop__hero"<?php echo $hero ? ' style="background-image:url(' . esc_url($hero) . ')"' : ''; ?>>
        <div class="ftn-shop__hero-inner">
            <div class="ftn-shop__hero-text">
                <?php if ($heading !== '') : ?><h1 class="ftn-shop__title"><?php echo esc_html($heading); ?></h1><?php endif; ?>
                <?php if ($intro !== '') : ?><div class="ftn-shop__intro"><?php echo wp_kses_post(wpautop($intro)); ?></div><?php endif; ?>
                <?php if ($label !== '' && $url !== '') : ?>
                    <div class="ftn-shop__cta">
                        <a class="ftn-kit-btn" href="<?php echo esc_url($url); ?>">
                            <span><?php echo esc_html($label); ?></span>
                            <?php echo ftn_icon('arrow-right'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($coll_heading !== '' || $coll_intro !== '') : ?>
        <section class="ftn-shop__collection">
            <?php if ($coll_heading !== '') : ?><h2 class="ftn-shop__coll-title"><?php echo esc_html($coll_heading); ?></h2><?php endif; ?>
            <?php if ($coll_intro !== '') : ?><div class="ftn-shop__coll-intro"><?php echo wp_kses_post(wpautop($coll_intro)); ?></div><?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="ftn-shop__filter">
        <?php echo do_shortcode('[floors_product_filter_shop]'); ?>
    </section>

</main>
<?php
get_footer();
