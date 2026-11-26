<?php
/**
 * Native "Lead Form Thankyou" page (/lead-form-thankyou/), same design as the old Elementor page: full screen, no site header or footer.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-lead-form-thankyou.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(8746);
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
<div class="elementor elementor-8746">
<div class="elementor-element elementor-element-a1e5c72 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-49b24bb elementor-view-default elementor-widget elementor-widget-icon">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z"></path></svg>			</div>
		</div>
						</div>
				<div class="elementor-element elementor-element-9ec3939 elementor-widget elementor-widget-heading">
					<h3 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('thankyou_heading', $ftn_id, []); ?></h3>				</div>
		<div class="elementor-element elementor-element-9106b97 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-f9987af elementor-widget elementor-widget-heading">
					<span class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('thankyou_body', $ftn_id, []); ?></span>				</div>
				<div class="elementor-element elementor-element-51246f0 elementor-widget elementor-widget-heading">
					<h3 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('thankyou_phone_line', $ftn_id, []); ?></h3>				</div>
		<div class="elementor-element elementor-element-f7b1208 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-e4f47c5 elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('thankyou_button_1_url', $ftn_id, []))); ?>">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('thankyou_button_1_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
				<div class="elementor-element elementor-element-fafb25c elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(ftn_url(ftn_dyn_text('thankyou_button_2_url', $ftn_id, []))); ?>">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('thankyou_button_2_label', $ftn_id, []); ?></span>
					</span>
					</a>
								</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-156bfe5 elementor-widget elementor-widget-html">
					<script>
(function () {
  function blockAccess() {
    window.location.replace('http://localhost/floortoday/');
  }
  // Direct URL / no referrer from this site
  var ref = document.referrer;
  var onSameSite = ref && ref.indexOf('floorstoday.ca') !== -1;
  if (!onSameSite) {
    blockAccess();
    return;
  }
  // Reappearing via Back/Forward (browser's bfcache restore)
  window.addEventListener('pageshow', function (event) {
    var nav = performance.getEntriesByType('navigation')[0];
    var isBackForward = event.persisted || (nav && nav.type === 'back_forward');
    if (isBackForward) {
      blockAccess();
    }
  });
})();
</script>
				</div>
				<div class="elementor-element elementor-element-bc800ba elementor-widget elementor-widget-html">
					<script>if (window.fbq) { fbq('track', 'Lead', {content_name: 'Free Estimate Form', currency: 'CAD'}); }</script>				</div>
					</div>
				</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
