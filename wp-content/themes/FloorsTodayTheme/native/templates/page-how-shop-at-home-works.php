<?php
/**
 * Native "How Shop at Home Works" page (/how-shop-at-home-works/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-how-shop-at-home-works.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(1632);
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-1632">
<div class="elementor-element elementor-element-9d71d23 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-0a36841 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-ea8c617 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('howitworks_hero_heading', $ftn_id, []); ?></h1>				</div>
				<div class="elementor-element elementor-element-7807f9a elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('howitworks_hero_subheading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-62b2322 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('howitworks_hero_intro', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-80272fa elementor-mobile-align-justify elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('howitworks_hero_button_url', $ftn_id, []))); ?>">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('howitworks_hero_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
				</div>
		<div class="elementor-element elementor-element-f71eb50 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-6fab83f e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-05fe956 e-flex e-con-boxed e-con e-child">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-c655a63 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('howitworks_process_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-9302d2d elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('howitworks_process_intro', $ftn_id, []); ?>								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-d04083d e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-45cadb3 elementor-position-top elementor-widget elementor-widget-image-box">
					<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><?php echo ftn_dyn_img('howitworks_step_1_image', $ftn_id, 'full'); ?></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title"><?php echo ftn_dyn_html('howitworks_step_1_title', $ftn_id, []); ?></h3><p class="elementor-image-box-description"><?php echo ftn_dyn_html('howitworks_step_1_text', $ftn_id, []); ?></p></div></div>				</div>
				</div>
		<div class="elementor-element elementor-element-d34f217 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-2e75990 elementor-position-top elementor-widget elementor-widget-image-box">
					<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><?php echo ftn_dyn_img('howitworks_step_2_image', $ftn_id, 'full'); ?></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title"><?php echo ftn_dyn_html('howitworks_step_2_title', $ftn_id, []); ?></h3><p class="elementor-image-box-description"><?php echo ftn_dyn_html('howitworks_step_2_text', $ftn_id, []); ?></p></div></div>				</div>
				</div>
		<div class="elementor-element elementor-element-fed8505 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-c625396 elementor-position-top elementor-widget elementor-widget-image-box">
					<div class="elementor-image-box-wrapper"><figure class="elementor-image-box-img"><?php echo ftn_dyn_img('howitworks_step_3_image', $ftn_id, 'full'); ?></figure><div class="elementor-image-box-content"><h3 class="elementor-image-box-title"><?php echo ftn_dyn_html('howitworks_step_3_title', $ftn_id, []); ?></h3><p class="elementor-image-box-description"><?php echo ftn_dyn_html('howitworks_step_3_text', $ftn_id, []); ?></p></div></div>				</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-426ab4e e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-244aa33 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-fa38db5 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('howitworks_why_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-578b985 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('howitworks_why_intro', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-4ff5f91 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-1016f9f elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('howitworks_why_list', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-b244d28 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-1a179eb elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_booking_form]'); ?></div>
						</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-e272889 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-529e04f e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-d4f934c elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('howitworks_faqs_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-fd91446 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('howitworks_faqs_intro', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-2e3c2d7 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-444a484 elementor-widget elementor-widget-html">
					<?php echo ft_acf_faq_markup('ft-acf-faq-444a484', ftn_faq_numbered($ftn_id, 'howitworks_faq'), array (
  'main_title' => '',
  'description' => '',
  'first_open' => false,
  'icon_closed' => '<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-alt-circle-down" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 137-111 248-248 248S8 393 8 256 119 8 256 8s248 111 248 248zM212 140v116h-70.9c-10.7 0-16.1 13-8.5 20.5l114.9 114.3c4.7 4.7 12.2 4.7 16.9 0l114.9-114.3c7.6-7.6 2.2-20.5-8.5-20.5H300V140c0-6.6-5.4-12-12-12h-64c-6.6 0-12 5.4-12 12z"></path></svg>',
  'icon_open' => '<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-alt-circle-up" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M8 256C8 119 119 8 256 8s248 111 248 248-111 248-248 248S8 393 8 256zm292 116V256h70.9c10.7 0 16.1-13 8.5-20.5L264.5 121.2c-4.7-4.7-12.2-4.7-16.9 0l-115 114.3c-7.6 7.6-2.2 20.5 8.5 20.5H212v116c0 6.6 5.4 12 12 12h64c6.6 0 12-5.4 12-12z"></path></svg>',
)); ?>				</div>
				</div>
		<div class="elementor-element elementor-element-4854c33 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('howitworks_faqs_image', $ftn_id)); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-1e87f6b9 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-42e5f477 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div>
						</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
