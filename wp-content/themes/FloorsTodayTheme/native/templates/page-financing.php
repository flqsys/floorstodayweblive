<?php
/**
 * Native "Finance" page (/financing/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-financing.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(1465);
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-1465">
<div class="elementor-element elementor-element-4e423de4 e-flex e-con-boxed e-con e-parent"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-4c39e87d e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-7a1a8e92 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_hero_heading', $ftn_id, []); ?></h1>				</div>
		<div class="elementor-element elementor-element-5ecba58c e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-44743630 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('finance_hero_intro', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-2956bf6 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-4e24dba elementor-widget elementor-widget-image">
															<img width="400" height="120" src="https://floors-today-media.s3.amazonaws.com/wp-content/uploads/2026/09/11120826/fifnace-icons.png" class="attachment-large size-large wp-image-8865" alt="Floors Today representative points to an itemized quote while a smiling couple looks on at a small kitchen table" srcset="https://floors-today-media.s3.amazonaws.com/wp-content/uploads/2026/09/11120826/fifnace-icons.png 400w, https://floors-today-media.s3.amazonaws.com/wp-content/uploads/2026/09/11120826/fifnace-icons-300x90.png 300w" sizes="(max-width: 400px) 100vw, 400px" />															</div>
				</div>
				<div class="elementor-element elementor-element-422616fe elementor-mobile-align-justify elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('finance_hero_button_url', $ftn_id, []))); ?>" target="_blank">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text"><?php echo ftn_dyn_html('finance_hero_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-3c8a9b94 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-2c8510d7 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-69f40231 elementor-position-inline-start elementor-view-default elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-far-id-card" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M528 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h480c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zm0 400H303.2c.9-4.5.8 3.6.8-22.4 0-31.8-30.1-57.6-67.2-57.6-10.8 0-18.7 8-44.8 8-26.9 0-33.4-8-44.8-8-37.1 0-67.2 25.8-67.2 57.6 0 26-.2 17.9.8 22.4H48V144h480v288zm-168-80h112c4.4 0 8-3.6 8-8v-16c0-4.4-3.6-8-8-8H360c-4.4 0-8 3.6-8 8v16c0 4.4 3.6 8 8 8zm0-64h112c4.4 0 8-3.6 8-8v-16c0-4.4-3.6-8-8-8H360c-4.4 0-8 3.6-8 8v16c0 4.4 3.6 8 8 8zm0-64h112c4.4 0 8-3.6 8-8v-16c0-4.4-3.6-8-8-8H360c-4.4 0-8 3.6-8 8v16c0 4.4 3.6 8 8 8zm-168 96c35.3 0 64-28.7 64-64s-28.7-64-64-64-64 28.7-64 64 28.7 64 64 64z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_need_card_1_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_need_card_1_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-6ebf14a8 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-263bd755 elementor-position-inline-start elementor-view-default elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-user-tie" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0 96 57.3 96 128s57.3 128 128 128zm95.8 32.6L272 480l-32-136 32-56h-96l32 56-32 136-47.8-191.4C56.9 292 0 350.3 0 422.4V464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-41.6c0-72.1-56.9-130.4-128.2-133.8z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_need_card_2_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_need_card_2_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-11bbceea e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-1d89d039 elementor-position-inline-start elementor-view-default elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_need_card_3_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_need_card_3_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-5e9a0d2a e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-297d5249 elementor-position-inline-start elementor-view-default elementor-mobile-position-block-start elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-hourglass-start" viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M360 0H24C10.745 0 0 10.745 0 24v16c0 13.255 10.745 24 24 24 0 90.965 51.016 167.734 120.842 192C75.016 280.266 24 357.035 24 448c-13.255 0-24 10.745-24 24v16c0 13.255 10.745 24 24 24h336c13.255 0 24-10.745 24-24v-16c0-13.255-10.745-24-24-24 0-90.965-51.016-167.734-120.842-192C308.984 231.734 360 154.965 360 64c13.255 0 24-10.745 24-24V24c0-13.255-10.745-24-24-24zm-64 448H88c0-77.458 46.204-144 104-144 57.786 0 104 66.517 104 144z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_need_card_4_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_need_card_4_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-3c05739 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-2251f43e elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_need_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-3689a2fd elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_need_subheading', $ftn_id, []); ?></h2>				</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-9164059 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-97f3f0d e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-88bd688 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_plan_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-e622cbb elementor-widget elementor-widget-heading">
					<h3 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_plan_subheading', $ftn_id, []); ?></h3>				</div>
				<div class="elementor-element elementor-element-f68fb1c elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('finance_plan_body', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-5cacb36 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('finance_plan_item_1_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('finance_plan_item_2_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('finance_plan_item_3_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('finance_plan_item_4_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('finance_plan_item_5_text', $ftn_id, []); ?></span>
									</li>
						</ul>
						</div>
				<div class="elementor-element elementor-element-8c7fb11 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_plan_note', $ftn_id, []); ?></h2>				</div>
				</div>
		<div class="elementor-element elementor-element-11d97c2 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('finance_plan_image', $ftn_id)); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-7652012d e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-50633d79 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-6e67db3e elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_step_1_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_step_1_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-2f3d8e50 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-3be6c4ea elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_step_2_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_step_2_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-44a53967 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-66ddbee5 elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-content">
									<h3 class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('finance_step_3_title', $ftn_id, []); ?>						</span>
					</h3>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('finance_step_3_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-11a20da6 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-510bd048 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_steps_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-12b64203 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('finance_steps_subheading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-9ffe27b elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('finance_cta_body', $ftn_id, []); ?>								</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-988db21 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-6bb033e elementor-align-center elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('finance_cta_button_url', $ftn_id, []))); ?>" target="_blank">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text"><?php echo ftn_dyn_html('finance_cta_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-618c6ac1 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-7c1027d4 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div>
						</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
