<?php
/**
 * Native "About" page (/about/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-about.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(1879, array (
  0 => 'Montserrat',
));
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-1879">
<div class="elementor-element elementor-element-7bd87c0 e-flex e-con-boxed e-con e-parent"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-41c552f e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-583cd81 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_hero_heading', $ftn_id, []); ?></h1>				</div>
				<div class="elementor-element elementor-element-69142ea elementor-widget-divider--view-line elementor-widget elementor-widget-divider">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				<div class="elementor-element elementor-element-b8210e5 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('about_hero_intro', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-e6de0d4 elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_approach_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_approach_intro', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				<div class="elementor-element elementor-element-15d5d12 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('about_approach_body', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-9adaa94 e-con-full elementor-hidden-tablet elementor-hidden-mobile e-flex e-con e-child">
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-e2b40b6 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-43a823e e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-5a55238 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_why_heading', $ftn_id, []); ?></h2>				</div>
				</div>
		<div class="elementor-element elementor-element-e1a729a e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-cbcd708 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-far-building" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M128 148v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12zm140 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-128 96h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm128 0h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-76 84v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm76 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm180 124v36H0v-36c0-6.6 5.4-12 12-12h19.5V24c0-13.3 10.7-24 24-24h337c13.3 0 24 10.7 24 24v440H436c6.6 0 12 5.4 12 12zM79.5 463H192v-67c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v67h112.5V49L80 48l-.5 415z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_card_1_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_card_1_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-3ed4e16 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-f58ff68 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-far-lightbulb" viewBox="0 0 352 512" xmlns="http://www.w3.org/2000/svg"><path d="M176 80c-52.94 0-96 43.06-96 96 0 8.84 7.16 16 16 16s16-7.16 16-16c0-35.3 28.72-64 64-64 8.84 0 16-7.16 16-16s-7.16-16-16-16zM96.06 459.17c0 3.15.93 6.22 2.68 8.84l24.51 36.84c2.97 4.46 7.97 7.14 13.32 7.14h78.85c5.36 0 10.36-2.68 13.32-7.14l24.51-36.84c1.74-2.62 2.67-5.7 2.68-8.84l.05-43.18H96.02l.04 43.18zM176 0C73.72 0 0 82.97 0 176c0 44.37 16.45 84.85 43.56 115.78 16.64 18.99 42.74 58.8 52.42 92.16v.06h48v-.12c-.01-4.77-.72-9.51-2.15-14.07-5.59-17.81-22.82-64.77-62.17-109.67-20.54-23.43-31.52-53.15-31.61-84.14-.2-73.64 59.67-128 127.95-128 70.58 0 128 57.42 128 128 0 30.97-11.24 60.85-31.65 84.14-39.11 44.61-56.42 91.47-62.1 109.46a47.507 47.507 0 0 0-2.22 14.3v.1h48v-.05c9.68-33.37 35.78-73.18 52.42-92.16C335.55 260.85 352 220.37 352 176 352 78.8 273.2 0 176 0z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_card_2_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_card_2_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-6e5221f e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-b25018a elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-drafting-compass" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M457.01 344.42c-25.05 20.33-52.63 37.18-82.54 49.05l54.38 94.19 53.95 23.04c9.81 4.19 20.89-2.21 22.17-12.8l7.02-58.25-54.98-95.23zm42.49-94.56c4.86-7.67 1.89-17.99-6.05-22.39l-28.07-15.57c-7.48-4.15-16.61-1.46-21.26 5.72C403.01 281.15 332.25 320 256 320c-23.93 0-47.23-4.25-69.41-11.53l67.36-116.68c.7.02 1.34.21 2.04.21s1.35-.19 2.04-.21l51.09 88.5c31.23-8.96 59.56-25.75 82.61-48.92l-51.79-89.71C347.39 128.03 352 112.63 352 96c0-53.02-42.98-96-96-96s-96 42.98-96 96c0 16.63 4.61 32.03 12.05 45.66l-68.3 118.31c-12.55-11.61-23.96-24.59-33.68-39-4.79-7.1-13.97-9.62-21.38-5.33l-27.75 16.07c-7.85 4.54-10.63 14.9-5.64 22.47 15.57 23.64 34.69 44.21 55.98 62.02L0 439.66l7.02 58.25c1.28 10.59 12.36 16.99 22.17 12.8l53.95-23.04 70.8-122.63C186.13 377.28 220.62 384 256 384c99.05 0 190.88-51.01 243.5-134.14zM256 64c17.67 0 32 14.33 32 32s-14.33 32-32 32-32-14.33-32-32 14.33-32 32-32z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_card_3_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_card_3_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-a63edcf e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-d166b87 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-search-dollar" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M505.04 442.66l-99.71-99.69c-4.5-4.5-10.6-7-17-7h-16.3c27.6-35.3 44-79.69 44-127.99C416.03 93.09 322.92 0 208.02 0S0 93.09 0 207.98s93.11 207.98 208.02 207.98c48.3 0 92.71-16.4 128.01-44v16.3c0 6.4 2.5 12.5 7 17l99.71 99.69c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.59.1-33.99zm-297.02-90.7c-79.54 0-144-64.34-144-143.98 0-79.53 64.35-143.98 144-143.98 79.54 0 144 64.34 144 143.98 0 79.53-64.35 143.98-144 143.98zm27.11-152.54l-45.01-13.5c-5.16-1.55-8.77-6.78-8.77-12.73 0-7.27 5.3-13.19 11.8-13.19h28.11c4.56 0 8.96 1.29 12.82 3.72 3.24 2.03 7.36 1.91 10.13-.73l11.75-11.21c3.53-3.37 3.33-9.21-.57-12.14-9.1-6.83-20.08-10.77-31.37-11.35V112c0-4.42-3.58-8-8-8h-16c-4.42 0-8 3.58-8 8v16.12c-23.63.63-42.68 20.55-42.68 45.07 0 19.97 12.99 37.81 31.58 43.39l45.01 13.5c5.16 1.55 8.77 6.78 8.77 12.73 0 7.27-5.3 13.19-11.8 13.19h-28.1c-4.56 0-8.96-1.29-12.82-3.72-3.24-2.03-7.36-1.91-10.13.73l-11.75 11.21c-3.53 3.37-3.33 9.21.57 12.14 9.1 6.83 20.08 10.77 31.37 11.35V304c0 4.42 3.58 8 8 8h16c4.42 0 8-3.58 8-8v-16.12c23.63-.63 42.68-20.54 42.68-45.07 0-19.97-12.99-37.81-31.59-43.39z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_card_4_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_card_4_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-52ac85d e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-e9c7285 elementor-view-default elementor-position-block-start elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-toolbox" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.63 214.63l-45.25-45.25c-6-6-14.14-9.37-22.63-9.37H384V80c0-26.51-21.49-48-48-48H176c-26.51 0-48 21.49-48 48v80H77.25c-8.49 0-16.62 3.37-22.63 9.37L9.37 214.63c-6 6-9.37 14.14-9.37 22.63V320h128v-16c0-8.84 7.16-16 16-16h32c8.84 0 16 7.16 16 16v16h128v-16c0-8.84 7.16-16 16-16h32c8.84 0 16 7.16 16 16v16h128v-82.75c0-8.48-3.37-16.62-9.37-22.62zM320 160H192V96h128v64zm64 208c0 8.84-7.16 16-16 16h-32c-8.84 0-16-7.16-16-16v-16H192v16c0 8.84-7.16 16-16 16h-32c-8.84 0-16-7.16-16-16v-16H0v96c0 17.67 14.33 32 32 32h448c17.67 0 32-14.33 32-32v-96H384v16z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('about_card_5_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('about_card_5_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-e8086cc e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-ecf8819 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-b8c3f19 elementor-widget elementor-widget-counter">
							<div class="elementor-counter">
			<div class="elementor-counter-title"><?php echo ftn_dyn_html('about_stat_1_label', $ftn_id, []); ?></div>			<div class="elementor-counter-number-wrapper">
				<span class="elementor-counter-number-prefix"></span>
				<span class="elementor-counter-number" data-duration="2000" data-to-value="<?php echo esc_html(ftn_dyn_text('about_stat_1_number', $ftn_id, [])); ?>" data-from-value="10000" data-delimiter=",">10000</span>
				<span class="elementor-counter-number-suffix"><?php echo ftn_dyn_html('about_stat_1_suffix', $ftn_id, []); ?></span>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-3375eb5 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-84b0e80 elementor-widget elementor-widget-counter">
							<div class="elementor-counter">
			<div class="elementor-counter-title"><?php echo ftn_dyn_html('about_stat_2_label', $ftn_id, []); ?></div>			<div class="elementor-counter-number-wrapper">
				<span class="elementor-counter-number-prefix"></span>
				<span class="elementor-counter-number" data-duration="2000" data-to-value="<?php echo esc_html(ftn_dyn_text('about_stat_2_number', $ftn_id, [])); ?>" data-from-value="15" data-delimiter=",">15</span>
				<span class="elementor-counter-number-suffix"><?php echo ftn_dyn_html('about_stat_2_suffix', $ftn_id, []); ?></span>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-3b356de e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-33e900c elementor-widget elementor-widget-counter">
							<div class="elementor-counter">
			<div class="elementor-counter-title"><?php echo ftn_dyn_html('about_stat_3_label', $ftn_id, []); ?></div>			<div class="elementor-counter-number-wrapper">
				<span class="elementor-counter-number-prefix"></span>
				<span class="elementor-counter-number" data-duration="2000" data-to-value="<?php echo esc_html(ftn_dyn_text('about_stat_3_number', $ftn_id, [])); ?>" data-from-value="5" data-delimiter=",">5</span>
				<span class="elementor-counter-number-suffix"><?php echo ftn_dyn_html('about_stat_3_suffix', $ftn_id, []); ?></span>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-b704596 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-a548617 elementor-widget elementor-widget-image">
															<?php echo ftn_dyn_img('about_stats_badge', $ftn_id, 'large'); ?>															</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-3fd5b4a e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-3340c88 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-e805ced elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_more_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-c9b0f87 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('about_more_body', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-bf30979 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('about_more_image', $ftn_id)); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-ea755db e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-725eda2 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_promise_heading', $ftn_id, []); ?></h2>				</div>
		<div class="elementor-element elementor-element-6cd5fe5 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-5d314d0 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('about_promise_body', $ftn_id, []); ?>								</div>
				</div>
				<div class="elementor-element elementor-element-bb115eb elementor-widget elementor-widget-heading">
					<h5 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_estimate_heading', $ftn_id, []); ?></h5>				</div>
				<div class="elementor-element elementor-element-52850e7 elementor-widget elementor-widget-heading">
					<h3 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('about_estimate_subheading', $ftn_id, []); ?></h3>				</div>
		<div class="elementor-element elementor-element-bd9aff1 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-a1825c2 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_booking_form_light]'); ?></div>
						</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-2c1a3cd0 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-4d521e7 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div>
						</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
