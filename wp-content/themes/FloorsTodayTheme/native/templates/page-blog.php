<?php
/**
 * Native "Blog" page (/blog/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-blog.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(8435);
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-8435">
<div class="elementor-element elementor-element-130bcf8 e-flex e-con-boxed e-con e-parent"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-d0477db elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('blog_hero_heading', $ftn_id, []); ?></h1>				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-f5e2dc2 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-264d802 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('blog_latest_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-d549b99 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('blog_latest_intro', $ftn_id, []); ?>								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-b1d74af e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-782ac85 elementor-grid-4 elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-posts--thumbnail-top elementor-card-shadow-yes elementor-posts__hover-gradient elementor-widget elementor-widget-posts">
				<div class="elementor-widget-container">
<?php echo ftn_posts_cards(6, 'medium_large', ftn_field('ftn_blog_card_read_more', 'ft_blog_layout'), 0.54); ?>
</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-877dc9e e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-3b2c2d8 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('blog_advice_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-c343a53 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('blog_advice_body', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-e239e22 elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('blog_advice_button_url', $ftn_id, []))); ?>" target="_blank">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('blog_advice_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-ec1e1c0 e-flex e-con-boxed e-con e-parent"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('blog_estimate_bg', $ftn_id)); ?>>
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-31426fa e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-34be2cd elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('blog_estimate_body', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-20229cc elementor-mobile-align-justify elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('blog_estimate_button_url', $ftn_id, []))); ?>" target="_blank">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('blog_estimate_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
				</div>
		<div class="elementor-element elementor-element-44df07b e-con-full e-flex e-con e-child">
		<div class="elementor-element elementor-element-3baaf55 e-con-full e-grid e-con e-child">
				<div class="elementor-element elementor-element-c4117de elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('blog_estimate_badge_1_image', $ftn_id, 'large'); ?>															</div>
				<div class="elementor-element elementor-element-b7e0517 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('blog_estimate_badge_2_image', $ftn_id, 'large'); ?>															</div>
				<div class="elementor-element elementor-element-5bb8fe8 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('blog_estimate_badge_3_image', $ftn_id, 'large'); ?>															</div>
				<div class="elementor-element elementor-element-7219b22 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('blog_estimate_badge_4_image', $ftn_id, 'large'); ?>															</div>
				</div>
				</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
