<?php
/**
 * Native "Booking" page (/booking/), same design as the old Elementor page: full screen, no site header or footer.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-booking.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(9029);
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
<div class="elementor elementor-9029">
<div class="elementor-element elementor-element-5f2efbe e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-5d20de4 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('booking_hero_logo', $ftn_id, 'large'); ?>															</div>
		<div class="elementor-element elementor-element-adad4fb e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-18aaf96 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('booking_hero_heading', $ftn_id, []); ?></h1>				</div>
				<div class="elementor-element elementor-element-a92bd5c elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('booking_hero_intro', $ftn_id, []); ?>								</div>
				</div>
				<div class="elementor-element elementor-element-801d3d5 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_booking_form_light]'); ?></div>
						</div>
					</div>
				</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
