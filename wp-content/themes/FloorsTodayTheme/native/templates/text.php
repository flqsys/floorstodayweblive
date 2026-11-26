<?php
/**
 * Native text page (replaces the Elementor "Standard Pages" template): the page title,
 * the content from the page editor and, if switched on in the page's "Page Layout" box, the newsletter band.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    ?>
    <main id="content" class="ftn-text">
        <section class="ftn-text__head">
            <h1 class="ftn-text__title"><?php the_title(); ?></h1>
        </section>
        <section class="ftn-text__body">
            <div class="ftn-text__content"><?php the_content(); ?></div>
        </section>
        <?php if (ftn_field('ftn_text_newsletter', get_the_ID())) : ?>
            <section class="ftn-newsletter"><div class="ftn-newsletter__inner"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div></section>
        <?php endif; ?>
    </main>
    <?php
endwhile;

get_footer();
