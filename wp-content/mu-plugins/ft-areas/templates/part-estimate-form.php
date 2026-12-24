<?php
/**
 * Estimate form: the site's booking form ([floors_booking_form_light]), the same form as the homepage.
 * It sends to the lead inbox itself; the Areas script only fills City and Postal code from the checker.
 *
 * @var string $city  City name ('' on the hub)
 * @var string $phone Display phone number
 */
if (!defined('ABSPATH')) {
    exit;
}
$source = trim((string) ft_areas_setting('lead_source')) ?: 'Areas page estimate form';
$source .= $city !== '' ? ' (' . $city . ')' : ' (Areas hub)';
$atts = [
    'title'       => ($form_title ?? '') !== '' ? $form_title : ($city !== '' ? 'Book Your Free ' . $city . ' Estimate' : 'Book a Free In-Home Estimate'),
    'subtitle'    => ($form_subtitle ?? '') !== '' ? $form_subtitle : 'Lock in sale pricing today. No obligation.',
    'header'      => 'yes',
    // Phones: the homepage phone form slides up from a button, as on the homepage.
    'mobile'      => 'sheet',
    'source_mobile' => $source . ' - mobile',
    'start_label' => 'Book Now',
    'source'      => $source,
];
?>
<div class="ft-lp__form-embed" id="ft-estimate" data-ft-estimate>
  <?php
  if (function_exists('ft_next_booking_form_light_shortcode')) {
      echo ft_next_booking_form_light_shortcode($atts); // the shortcode escapes its own output
  } else {
      echo do_shortcode('[floors_booking_form_light title="' . esc_attr($atts['title']) . '" mobile="inline" start_label="Book Now" source="' . esc_attr($source) . '"]');
  }
  ?>
  <p class="ft-lp__form-note">No showroom trip needed. Prefer to talk? Call <a href="<?php echo esc_attr(ft_areas_tel($phone)); ?>"><?php echo esc_html($phone); ?></a>.</p>
</div>
