<?php
/**
 * Native "Newsletter" page (/newsletter/), same design as the old Elementor page: full screen, no site header or footer.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-newsletter.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(8996);
add_filter('body_class', function ($c) { $c[] = 'elementor-template-canvas'; return $c; });
$ftn_id = get_queried_object_id();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="elementor elementor-8996">
<div class="elementor-element elementor-element-5d0a9c1b e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-e38f105 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('newsletter_logo_image', $ftn_id, 'large'); ?>															</div>
				<div class="elementor-element elementor-element-5243661b elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('newsletter_5243661b_editor', $ftn_id); ?>								</div>
					</div>
				</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
