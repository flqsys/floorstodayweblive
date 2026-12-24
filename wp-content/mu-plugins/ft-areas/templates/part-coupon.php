<?php
/**
 * Coupon band. Sends to the site's newsletter handler (Sendy + CRM subscriber list), which needs name, email and phone.
 *
 * @var string $headline, $text, $terms_html, $city, $uid
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="ft-lp__coupon" aria-labelledby="<?php echo esc_attr($uid); ?>-h">
  <div class="ft-lp__wrap ft-lp__coupon-grid">
    <div>
      <h2 class="ft-lp__coupon-title" id="<?php echo esc_attr($uid); ?>-h"><?php echo esc_html($headline); ?></h2>
      <?php if ($text !== '') : ?><p class="ft-lp__coupon-text"><?php echo esc_html($text); ?></p><?php endif; ?>
      <?php if (trim((string) $terms_html) !== '') : ?><p class="ft-lp__coupon-terms"><?php echo ft_areas_inline($terms_html); ?></p><?php endif; ?>
    </div>
    <form class="ft-lp__coupon-form" data-ft-coupon-form data-city="<?php echo esc_attr($city); ?>" novalidate>
      <div class="ft-lp__trap" aria-hidden="true"><label>Leave this field empty <input name="hp" type="text" tabindex="-1" autocomplete="new-password"></label></div>
      <div class="ft-lp__row">
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-name">Full name</label>
          <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-name" name="name" type="text" autocomplete="name" required>
        </div>
        <div class="ft-lp__group">
          <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-phone">Phone</label>
          <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-phone" name="phone" type="tel" autocomplete="tel-national" inputmode="tel" required>
        </div>
      </div>
      <div class="ft-lp__group">
        <label class="ft-lp__label" for="<?php echo esc_attr($uid); ?>-email">Email</label>
        <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>-email" name="email" type="email" autocomplete="email" required>
      </div>
      <label class="ft-lp__consent">
        <input type="checkbox" name="consent" required>
        <span>I agree to receive my coupon and updates from Floors Today, and I have read the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a> and <a href="<?php echo esc_url(home_url('/terms-of-use/')); ?>">Terms of Use</a>.</span>
      </label>
      <button type="submit" class="ft-lp__btn ft-lp__btn--red">Send my coupon</button>
      <p class="ft-lp__coupon-msg" data-ft-coupon-msg aria-live="polite"></p>
    </form>
  </div>
</section>
