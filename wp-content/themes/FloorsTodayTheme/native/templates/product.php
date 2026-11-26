<?php
/**
 * Native product page (replaces the 5 Elementor "Product Template - <category>" templates).
 * Shared texts: Our Products > Product Page Layout. Per category: the category's "Product page" fields.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    $term = ftn_product_term($post_id);
    $intro_title = ftn_term_field($term, 'ftn_pp_intro_title');
    $intro_text = ftn_term_field($term, 'ftn_pp_intro_text');
    $intro_image = wp_get_attachment_image_url((int) ftn_term_field($term, 'ftn_pp_intro_image'), 'full');
    $natural = strtolower(trim((string) get_post_meta($post_id, 'natural_colour_variation', true)));
    $show_natural = ftn_term_field($term, 'ftn_pp_natural_note') && (ftn_pp('ftn_pp_natural_title') !== '' || ftn_pp('ftn_pp_natural_text') !== '') && $natural !== '' && $natural[0] === 'y';
    $features_title = function_exists('get_field') ? (string) get_field('seo_title_products', $post_id) : '';
    $features = function_exists('get_field') ? (string) get_field('key_features', $post_id) : '';
    $faq_items = function_exists('ft_acf_faq_rows') ? ft_acf_faq_rows($post_id) : [];
    $per_page = (int) ftn_pp('ftn_pp_related_count');
    $seed = 0;
    $related = ($term && ftn_pp('ftn_pp_related_show') && $per_page > 0) ? ftn_related_query($term->term_id, 1, $per_page, $seed = wp_rand(1, 999999)) : null;
    ?>
    <main id="content" class="ftn-product<?php echo $term ? ' ftn-cat-' . esc_attr($term->slug) : ''; ?>">

        <section class="ftn-top">
            <div class="ftn-top__main">
                <h1 class="ftn-title"><?php the_title(); ?></h1>
                <div class="ftn-content<?php echo get_post_meta(get_the_ID(), '_elementor_edit_mode', true) === 'builder' ? ' ftn-content--boxed' : ''; ?>"><?php the_content(); ?></div>
            </div>
            <div class="ftn-top__side">
                <?php if (has_post_thumbnail()) : ?>
                    <div class="ftn-photo"><?php the_post_thumbnail('large', ['loading' => 'eager', 'fetchpriority' => 'high']); ?></div>
                <?php endif; ?>
                <?php if ($show_natural) : ?>
                    <div class="ftn-alert" id="natural" role="note">
                        <strong class="ftn-alert__title"><?php echo esc_html(ftn_pp('ftn_pp_natural_title')); ?></strong>
                        <span class="ftn-alert__text"><?php echo esc_html(ftn_pp('ftn_pp_natural_text')); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (ftn_pp('ftn_pp_quote_text') !== '') : ?>
                <div class="ftn-quote">
                    <span class="ftn-quote__icon" aria-hidden="true"><svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M256 8C119.043 8 8 119.083 8 256c0 136.997 111.043 248 248 248s248-111.003 248-248C504 119.083 392.957 8 256 8zm0 448c-110.532 0-200-89.431-200-200 0-110.495 89.472-200 200-200 110.491 0 200 89.471 200 200 0 110.53-89.431 200-200 200zm107.244-255.2c0 67.052-72.421 68.084-72.421 92.863V300c0 6.627-5.373 12-12 12h-45.647c-6.627 0-12-5.373-12-12v-8.659c0-35.745 27.1-50.034 47.579-61.516 17.561-9.845 28.324-16.541 28.324-29.579 0-17.246-21.999-28.693-39.784-28.693-23.189 0-33.894 10.977-48.942 29.969-4.057 5.12-11.46 6.071-16.666 2.124l-27.824-21.098c-5.107-3.872-6.251-11.066-2.644-16.363C184.846 131.491 214.94 112 261.794 112c49.071 0 101.45 38.304 101.45 88.8zM298 368c0 23.159-18.841 42-42 42s-42-18.841-42-42 18.841-42 42-42 42 18.841 42 42z"/></svg></span>
                    <p class="ftn-quote__text"><?php echo esc_html(ftn_pp('ftn_pp_quote_text')); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($intro_title || $intro_text) : ?>
            <section class="ftn-heading">
                <?php if ($intro_title) : ?><h2 class="ftn-h2"><?php echo esc_html($intro_title); ?></h2><?php endif; ?>
                <?php if ($intro_text) : ?><p><?php echo esc_html($intro_text); ?></p><?php endif; ?>
            </section>
        <?php endif; ?>

        <section class="ftn-specs">
            <div class="ftn-specs__list"><?php echo do_shortcode('[product_specifications title="' . esc_attr(ftn_pp('ftn_pp_specs_title')) . '"]'); ?></div>
            <div class="ftn-specs__image"<?php echo $intro_image ? ' style="background-image:url(' . esc_url($intro_image) . ')"' : ''; ?>></div>
        </section>

        <section class="ftn-features">
            <div class="ftn-features__inner">
                <div class="ftn-features__text">
                    <?php if ($features_title !== '') : ?><h2 class="ftn-h2"><?php echo esc_html($features_title); ?></h2><?php endif; ?>
                    <?php if ($features !== '') : ?><div class="ftn-features__body"><?php echo wp_kses_post($features); ?></div><?php endif; ?>
                </div>
                <?php if (ftn_pp('ftn_pp_form_show')) : ?><div class="ftn-features__form"><?php echo do_shortcode('[floors_booking_form_light]'); ?></div><?php endif; ?>
            </div>
        </section>

        <?php if ($faq_items && function_exists('ft_acf_faq_markup')) : ?>
            <section class="ftn-faq">
                <div class="ftn-faq__inner">
                    <?php echo ft_acf_faq_markup('ft-acf-faq-product', $faq_items, ['main_title' => ftn_pp('ftn_pp_faq_title')]); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($related && $related->have_posts()) : ?>
            <section class="ftn-heading">
                <?php if (ftn_pp('ftn_pp_related_title') !== '') : ?><h2 class="ftn-h2"><?php echo esc_html(ftn_pp('ftn_pp_related_title')); ?></h2><?php endif; ?>
                <?php if (ftn_pp('ftn_pp_related_text') !== '') : ?><p><?php echo esc_html(ftn_pp('ftn_pp_related_text')); ?></p><?php endif; ?>
            </section>
            <section class="ftn-related">
                <div class="ftn-grid" id="ftn-related-grid">
                    <?php foreach ($related->posts as $p) { echo ftn_product_card($p->ID); } ?>
                </div>
                <?php if ($related->max_num_pages > 1 && ftn_pp('ftn_pp_more_label') !== '') : ?>
                    <div class="ftn-more">
                        <button type="button" class="ftn-btn ftn-more__btn" data-term="<?php echo (int) $term->term_id; ?>" data-per="<?php echo (int) $per_page; ?>" data-page="1" data-seed="<?php echo (int) $seed; ?>" data-max="<?php echo (int) min(5, $related->max_num_pages); ?>"><?php echo esc_html(ftn_pp('ftn_pp_more_label')); ?></button>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if (ftn_pp('ftn_pp_solutions_show')) : ?>
        <?php if (ftn_pp('ftn_pp_solutions_title') !== '' || ftn_pp('ftn_pp_solutions_text') !== '') : ?>
        <section class="ftn-solutions-head">
            <?php $sol_tag = ($term && $term->slug === 'vinyl') ? 'h3' : 'h2'; // the vinyl design used an h3 here ?>
            <?php if (ftn_pp('ftn_pp_solutions_title') !== '') : ?><<?php echo $sol_tag; ?> class="ftn-h2"><?php echo esc_html(ftn_pp('ftn_pp_solutions_title')); ?></<?php echo $sol_tag; ?>><?php endif; ?>
            <?php if (ftn_pp('ftn_pp_solutions_text') !== '') : ?><p><?php echo esc_html(ftn_pp('ftn_pp_solutions_text')); ?></p><?php endif; ?>
        </section>
        <?php endif; ?>
        <section class="ftn-solutions">
            <?php foreach (ftn_pp_cards() as $card) :
                $img = !empty($card['image']) ? wp_get_attachment_image_url((int) $card['image'], 'medium_large') : '';
                $link = !empty($card['link']) ? home_url($card['link']) : '';
                ?>
                <div class="ftn-cta">
                    <div class="ftn-cta__content">
                        <h5 class="ftn-cta__title"><?php echo esc_html($card['title'] ?? ''); ?></h5>
                        <div class="ftn-cta__text"><?php echo esc_html($card['text'] ?? ''); ?></div>
                        <?php if (!empty($card['button']) && $link) : ?>
                            <a class="ftn-cta__btn" href="<?php echo esc_url($link); ?>"><?php echo esc_html($card['button']); ?></a>
                        <?php endif; ?>
                    </div>
                    <?php if ($img) : ?>
                        <a class="ftn-cta__image" href="<?php echo esc_url($link); ?>" tabindex="-1" aria-hidden="true"><span style="background-image:url(<?php echo esc_url($img); ?>)"></span></a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
        <?php endif; ?>

        <?php if (ftn_pp('ftn_pp_newsletter_show')) : ?>
        <section class="ftn-newsletter"><div class="ftn-newsletter__inner"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div></section>
        <?php endif; ?>

    </main>
    <?php
endwhile;

get_footer();
