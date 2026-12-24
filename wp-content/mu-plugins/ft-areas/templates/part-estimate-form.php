<?php
/**
 * 3-step estimate form: 1 project, 2 contact details, 3 confirmation.
 * Sends to the site's lead inbox (same endpoint and fields as the other booking forms).
 *
 * @var string $city  City name ('' on the hub)
 * @var string $phone Display phone number
 * @var string $privacy, $terms URLs
 * @var array  $map   Router map (hub community list)
 * @var string $uid   Unique id prefix
 */
if (!defined('ABSPATH')) {
    exit;
}
$consents = [
    'privacyConsent' => 'I agree to receive promotional emails from Floors Today and have read the <a href="' . esc_url($privacy) . '">Privacy Policy</a> and <a href="' . esc_url($terms) . '">Terms &amp; Conditions</a>.',
    'smsConsent'     => 'I agree to receive SMS marketing and informational messages from Floors Today at the contact information provided above. Message frequency may vary. Message &amp; data rates may apply. Reply STOP to unsubscribe or HELP for assistance.',
    'emailConsent'   => 'I agree to receive email marketing communications from Floors Today at the email address provided above. I understand Floors Today may respond to any messages or emails I send.',
];
$home_types = ['Detached / Semi-Detached', 'Townhouse', 'Condo / Apartment', 'New Move-In / Renovation'];
$windows = ['As soon as possible', 'Within 2 weeks', 'Within 1–2 months', 'Planning around a move-in date'];
?>
<div class="ft-lp__form-card" id="ft-estimate" data-ft-estimate>
  <div class="ft-lp__form-top">
    <h2 class="ft-lp__form-title"><?php echo esc_html($city !== '' ? 'Book Your Free ' . $city . ' Estimate' : 'Book a Free In-Home Estimate'); ?></h2>
    <p class="ft-lp__form-step-label" data-ft-step-label aria-live="polite">Step 1 of 3</p>
  </div>

  <form class="ft-lp__form" data-ft-estimate-form novalidate>
    <input type="hidden" name="city" value="<?php echo esc_attr($city); ?>" data-ft-city-fixed="<?php echo $city !== '' ? '1' : '0'; ?>">
    <input type="hidden" name="flooringType" value="Not sure yet">
    <div class="ft-lp__trap" aria-hidden="true">
      <label>Leave this field empty <input name="ftInboxTrap" type="text" tabindex="-1" autocomplete="new-password"></label>
    </div>

    <fieldset class="ft-lp__step is-active" data-ft-step="1">
      <legend class="ft-lp__label">Which flooring would you like to see?</legend>
      <div class="ft-lp__choices" role="group">
        <?php foreach (ft_areas_flooring_choices() as $choice) : ?>
          <button type="button" class="ft-lp__choice<?php echo $choice === 'Not sure yet' ? ' is-active' : ''; ?>" data-ft-choice="<?php echo esc_attr($choice); ?>" aria-pressed="<?php echo $choice === 'Not sure yet' ? 'true' : 'false'; ?>"><?php echo esc_html($choice); ?></button>
        <?php endforeach; ?>
      </div>

      <div class="ft-lp__row">
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-postal">Postal code *</label>
          <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-postal" name="postalCode" type="text" inputmode="text" autocomplete="postal-code" maxlength="7" placeholder="K1P 5G4" required>
        </div>
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-home">Home type</label>
          <select class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-home" name="propertyType">
            <?php foreach ($home_types as $t) : ?><option><?php echo esc_html($t); ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>

      <?php if ($city === '') : ?>
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-community">Community</label>
          <select class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-community" name="community" data-ft-community>
            <option value="">Choose your community</option>
            <?php
            foreach (ft_areas_regions() as $rkey => $rlabel) {
                $names = [];
                foreach ($map['cities'] as $c) {
                    if ($c['region'] === $rkey) {
                        $names[] = $c['name'];
                    }
                }
                if ($names) {
                    echo '<optgroup label="' . esc_attr($rlabel) . '">';
                    foreach (array_unique($names) as $n) {
                        echo '<option value="' . esc_attr($n) . '">' . esc_html($n) . '</option>';
                    }
                    echo '</optgroup>';
                }
            }
            foreach ($map['cities'] as $c) {
                if ($c['region'] === '' || ft_areas_region_label($c['region']) === '') {
                    echo '<option value="' . esc_attr($c['name']) . '">' . esc_html($c['name']) . '</option>';
                }
            }
            ?>
            <option value="Other Ontario">Other Ontario community</option>
          </select>
        </div>
      <?php endif; ?>

      <div class="ft-lp__group">
        <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-window">Preferred visit window</label>
        <select class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-window" name="startTime">
          <?php foreach ($windows as $w) : ?><option><?php echo esc_html($w); ?></option><?php endforeach; ?>
        </select>
      </div>

      <p class="ft-lp__field-error" data-ft-step1-error hidden></p>
      <button type="button" class="ft-lp__btn ft-lp__btn--red ft-lp__btn--block" data-ft-next>Continue to contact details</button>
    </fieldset>

    <fieldset class="ft-lp__step" data-ft-step="2" hidden>
      <legend class="ft-lp__sr">Your contact details</legend>
      <div class="ft-lp__group">
        <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-name">Full name *</label>
        <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-name" name="fullName" type="text" autocomplete="name" required>
      </div>
      <div class="ft-lp__row">
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-phone">Phone *</label>
          <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-phone" name="phone" type="tel" autocomplete="tel-national" inputmode="tel" placeholder="(613) 555-0199" required>
        </div>
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-email">Email *</label>
          <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-email" name="email" type="email" autocomplete="email" required>
        </div>
      </div>
      <div class="ft-lp__group">
        <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-notes">Rooms or project notes (optional)</label>
        <textarea class="ft-lp__input ft-lp__textarea" id="<?php echo esc_attr($uid); ?>-notes" name="message" rows="2" placeholder="Living room and front hall, keeping the oak stairs"></textarea>
      </div>
      <div class="ft-lp__consents">
        <?php foreach ($consents as $key => $label) : ?>
          <label class="ft-lp__consent"><input type="checkbox" name="<?php echo esc_attr($key); ?>" required> <span><?php echo wp_kses($label, ['a' => ['href' => true]]); ?></span></label>
        <?php endforeach; ?>
      </div>
      <p class="ft-lp__field-error" data-ft-form-error hidden></p>
      <div class="ft-lp__form-actions">
        <button type="button" class="ft-lp__btn ft-lp__btn--outline" data-ft-back>Back</button>
        <button type="submit" class="ft-lp__btn ft-lp__btn--red" data-ft-submit>Request my free visit</button>
      </div>
    </fieldset>
  </form>

  <div class="ft-lp__step ft-lp__done" data-ft-step="3" hidden tabindex="-1">
    <h3 class="ft-lp__done-title" data-ft-done-title>Thank you, your request is in.</h3>
    <p>A Floors Today specialist will call you shortly to confirm a visit time and the samples you’d like to see.</p>
    <p>Need us sooner? Call <a href="<?php echo esc_attr(ft_areas_tel($phone)); ?>"><?php echo esc_html($phone); ?></a>.</p>
  </div>

  <p class="ft-lp__form-note">No showroom trip needed. Prefer to talk? Call <a href="<?php echo esc_attr(ft_areas_tel($phone)); ?>"><?php echo esc_html($phone); ?></a>.</p>
</div>
