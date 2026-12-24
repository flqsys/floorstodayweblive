<?php
/**
 * Postal code checker. Results are built by ft-areas.js from the router map (REST fallback).
 *
 * @var string $checker_title, $checker_text, $uid
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="ft-lp__checker" data-ft-checker>
  <h3 class="ft-lp__checker-title"><?php echo esc_html($checker_title); ?></h3>
  <p class="ft-lp__checker-text"><?php echo esc_html($checker_text); ?></p>
  <form class="ft-lp__checker-form" data-ft-checker-form novalidate>
    <label class="ft-lp__sr" for="<?php echo esc_attr($uid); ?>">Postal code</label>
    <input class="ft-lp__input" id="<?php echo esc_attr($uid); ?>" name="postal" type="text" maxlength="7" autocomplete="postal-code" placeholder="K2K 1A1">
    <button type="submit" class="ft-lp__btn ft-lp__btn--navy">Check</button>
  </form>
  <div class="ft-lp__checker-result" data-ft-checker-result aria-live="polite"></div>
</div>
