<?php
/**
 * Native 404 page (replaces the Elementor "404 Template"). Full screen, no site header/footer, like before.
 * Everything on it comes from Pages > 404 Page.
 */

if (!defined('ABSPATH')) {
    exit;
}

$title = (string) ftn_field('ftn_404_title', 'ft_404_page');
$text = (string) ftn_field('ftn_404_text', 'ft_404_page');
$button = (string) ftn_field('ftn_404_button', 'ft_404_page');
$link = (string) ftn_field('ftn_404_link', 'ft_404_page');
if ($link !== '' && $link[0] === '/') {
    $link = home_url($link);
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main id="content" class="ftn-404">
    <div class="ftn-404__col">
        <?php if ($title !== '') : ?><h1 class="ftn-404__title"><?php echo esc_html($title); ?></h1><?php endif; ?>
        <?php if ($text !== '') : ?><div class="ftn-404__text"><?php echo wp_kses_post($text); ?></div><?php endif; ?>
        <?php if ($button !== '' && $link !== '') : ?>
            <a class="ftn-404__btn" href="<?php echo esc_url($link); ?>"><?php echo esc_html($button); ?></a>
        <?php endif; ?>
    </div>
</main>
<?php wp_footer(); ?>
</body>
</html>
