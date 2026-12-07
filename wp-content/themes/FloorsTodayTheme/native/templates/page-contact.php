<?php
/**
 * Native "Contact Us" page (/contact/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-contact.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(1314, array (
  0 => 'Montserrat',
));
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-1314">
<div class="elementor-element elementor-element-03569c4 e-flex e-con-boxed e-con e-parent"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-47b57c2 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-e904df4 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('contact_hero_heading', $ftn_id, []); ?></h1>				</div>
				<div class="elementor-element elementor-element-2586aea elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('contact_help_heading', $ftn_id, []); ?></h2>				</div>
				<div class="elementor-element elementor-element-26ba957 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('contact_help_intro', $ftn_id, []); ?>								</div>
				<div class="elementor-element elementor-element-6dc3066 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_1_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_2_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_3_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_4_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<a href="<?php echo esc_attr(function_exists('ft_tel_href') && function_exists('ft_next_homepage_settings') && ft_tel_href(ft_next_homepage_settings()['phone'] ?? '') !== '' ? ft_tel_href(ft_next_homepage_settings()['phone']) : 'tel:+18887727848'); /* from Settings > Phone */ ?>">
												<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-volume" viewBox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M97.333 506.966c-129.874-129.874-129.681-340.252 0-469.933 5.698-5.698 14.527-6.632 21.263-2.422l64.817 40.513a17.187 17.187 0 0 1 6.849 20.958l-32.408 81.021a17.188 17.188 0 0 1-17.669 10.719l-55.81-5.58c-21.051 58.261-20.612 122.471 0 179.515l55.811-5.581a17.188 17.188 0 0 1 17.669 10.719l32.408 81.022a17.188 17.188 0 0 1-6.849 20.958l-64.817 40.513a17.19 17.19 0 0 1-21.264-2.422zM247.126 95.473c11.832 20.047 11.832 45.008 0 65.055-3.95 6.693-13.108 7.959-18.718 2.581l-5.975-5.726c-3.911-3.748-4.793-9.622-2.261-14.41a32.063 32.063 0 0 0 0-29.945c-2.533-4.788-1.65-10.662 2.261-14.41l5.975-5.726c5.61-5.378 14.768-4.112 18.718 2.581zm91.787-91.187c60.14 71.604 60.092 175.882 0 247.428-4.474 5.327-12.53 5.746-17.552.933l-5.798-5.557c-4.56-4.371-4.977-11.529-.93-16.379 49.687-59.538 49.646-145.933 0-205.422-4.047-4.85-3.631-12.008.93-16.379l5.798-5.557c5.022-4.813 13.078-4.394 17.552.933zm-45.972 44.941c36.05 46.322 36.108 111.149 0 157.546-4.39 5.641-12.697 6.251-17.856 1.304l-5.818-5.579c-4.4-4.219-4.998-11.095-1.285-15.931 26.536-34.564 26.534-82.572 0-117.134-3.713-4.836-3.115-11.711 1.285-15.931l5.818-5.579c5.159-4.947 13.466-4.337 17.856 1.304z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_5_text', $ftn_id, []); ?></span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="mailto:info@floorstoday.ca">
												<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_help_item_6_text', $ftn_id, []); ?></span>
											</a>
									</li>
						</ul>
						</div>
				</div>
		<div class="elementor-element elementor-element-bd520c2 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-71b206a elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_booking_form_contact_sheet]'); ?></div>
						</div>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-cff5563 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-9747261 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('contact_care_heading', $ftn_id, []); ?></h2>				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-27c14f1 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-9681560 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-525567d elementor-position-inline-start elementor-mobile-position-inline-start elementor-view-default elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-tag" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M0 252.118V48C0 21.49 21.49 0 48 0h204.118a48 48 0 0 1 33.941 14.059l211.882 211.882c18.745 18.745 18.745 49.137 0 67.882L293.823 497.941c-18.745 18.745-49.137 18.745-67.882 0L14.059 286.059A48 48 0 0 1 0 252.118zM112 64c-26.51 0-48 21.49-48 48s21.49 48 48 48 48-21.49 48-48-21.49-48-48-48z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<p class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('contact_care_card_1_title', $ftn_id, []); ?>						</span>
					</p>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('contact_care_card_1_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-ba382f9 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('contact_care_card_1_image', $ftn_id)); ?>>
				</div>
		<div class="elementor-element elementor-element-83d3144 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-238b92f elementor-position-inline-start elementor-mobile-position-inline-start elementor-view-default elementor-widget elementor-widget-icon-box">
							<div class="elementor-icon-box-wrapper">
						<div class="elementor-icon-box-icon">
				<span  class="elementor-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-hands-wash" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M496,224a48,48,0,1,0-48-48A48,48,0,0,0,496,224ZM311.47,178.45A56.77,56.77,0,0,1,328,176a56,56,0,0,1,19,3.49l15.35-48.61A24,24,0,0,0,342,99.74c-11.53-1.35-22.21,6.44-25.71,17.51l-20.9,66.17ZM93.65,386.33c.8-.19,1.54-.54,2.35-.71V359.93a156,156,0,0,1,107.06-148l73.7-22.76L310.92,81.05a24,24,0,0,0-20.33-31.11c-11.53-1.34-22.22,6.45-25.72,17.52L231.42,173.88a8,8,0,0,1-15.26-4.83L259.53,31.26A24,24,0,0,0,239.2.15C227.67-1.19,217,6.6,213.49,17.66L165.56,169.37a8,8,0,1,1-15.26-4.82l38.56-122a24,24,0,0,0-20.33-31.11C157,10,146.32,17.83,142.82,28.9l-60,189.85L80.76,168.7A24,24,0,0,0,56.9,144.55c-13.23-.05-24.72,10.54-24.9,23.86V281.14A123.69,123.69,0,0,0,93.65,386.33ZM519.1,336H360a8,8,0,0,1,0-16H488a24,24,0,0,0,23.54-28.76C509.35,279.84,498.71,272,487.1,272H288l47.09-17.06a24,24,0,0,0-14.18-45.88L213.19,242.31A123.88,123.88,0,0,0,128,360v25.65a79.78,79.78,0,0,1,58,108.63A118.9,118.9,0,0,0,248,512H456a24,24,0,0,0,23.54-28.76C477.35,471.84,466.71,464,455.1,464H360a8,8,0,0,1,0-16H488a24,24,0,0,0,23.54-28.76C509.35,407.84,498.71,400,487.1,400H360a8,8,0,0,1,0-16H520a24,24,0,0,0,23.54-28.76C541.35,343.84,530.71,336,519.1,336ZM416,64a32,32,0,1,0-32-32A32,32,0,0,0,416,64ZM112,416a48,48,0,1,0,48,48A48,48,0,0,0,112,416Z"></path></svg>				</span>
			</div>
						<div class="elementor-icon-box-content">
									<p class="elementor-icon-box-title">
						<span  >
							<?php echo ftn_dyn_html('contact_care_card_2_title', $ftn_id, []); ?>						</span>
					</p>
									<p class="elementor-icon-box-description">
						<?php echo ftn_dyn_html('contact_care_card_2_text', $ftn_id, []); ?>					</p>
			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-85dc0a7 e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(ftn_dyn_image_url('contact_care_card_2_image', $ftn_id)); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-dddfc72 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-36e0140 elementor-widget elementor-widget-heading">
					<h3 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('contact_cta_subheading', $ftn_id, []); ?></h3>				</div>
				<div class="elementor-element elementor-element-a9f9431 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('contact_cta_heading', $ftn_id, []); ?></h2>				</div>
		<div class="elementor-element elementor-element-d7d9976 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-b51a087 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('contact_cta_body', $ftn_id, []); ?>								</div>
				</div>
		<div class="elementor-element elementor-element-a5dda2f e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-bc3c756 elementor-align-start elementor-mobile-align-start elementor-tablet-align-start elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_1_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_2_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_3_text', $ftn_id, []); ?></span>
									</li>
						</ul>
						</div>
				<div class="elementor-element elementor-element-192cbc1 elementor-align-start elementor-mobile-align-start elementor-tablet-align-start elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_4_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_5_text', $ftn_id, []); ?></span>
									</li>
								<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo ftn_dyn_html('contact_cta_item_6_text', $ftn_id, []); ?></span>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-4af5c0c elementor-align-center elementor-mobile-align-left elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('contact_cta_button_url', $ftn_id, []))); ?>">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('contact_cta_button_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-1cd64f4 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-35752487 elementor-widget elementor-widget-shortcode">
							<div class="elementor-shortcode"><?php echo do_shortcode('[floors_newsletter_cta]'); ?></div>
						</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
