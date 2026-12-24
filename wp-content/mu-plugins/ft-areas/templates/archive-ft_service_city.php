<?php
/**
 * Hub: /areas/
 * Title, intro and button text come from Areas > Postal Code Router & Settings.
 * The city list is built from the postal code router (published city pages + extra covered cities).
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$phone = ft_areas_setting('phone');
$tel = ft_areas_tel($phone);
$map = ft_areas_router_map();

// Group the directory by region; featured city pages first inside each region.
$groups = [];
foreach ($map['cities'] as $c) {
    $key = ft_areas_region_label($c['region']) !== '' ? $c['region'] : 'other';
    $groups[$key][] = $c;
}
foreach ($groups as &$list) {
    usort($list, function ($a, $b) {
        return [(int) !$a['featured'], (int) !$a['page']] <=> [(int) !$b['featured'], (int) !$b['page']];
    });
}
unset($list);
$region_order = array_merge(array_keys(ft_areas_regions()), ['other']);
?>
<main id="content" class="ft-lp ft-lp--hub" data-ft-areas data-ft-city="">

  <section class="ft-lp__hero" aria-labelledby="ft-hub-h1">
    <div class="ft-lp__wrap ft-lp__hero-grid">
      <div class="ft-lp__hero-copy">
        <h1 id="ft-hub-h1"><?php echo esc_html(ft_areas_setting('hub_title')); ?></h1>
        <p class="ft-lp__hero-lead"><?php echo esc_html(ft_areas_setting('hub_intro')); ?></p>
        <div class="ft-lp__hero-actions">
          <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html(ft_areas_setting('hub_cta')); ?></a>
          <a class="ft-lp__btn ft-lp__btn--ghost" href="<?php echo esc_attr($tel); ?>">Call <?php echo esc_html($phone); ?></a>
        </div>
        <ul class="ft-lp__trust">
          <?php foreach (ft_areas_default_trust_points() as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?>
        </ul>
        <?php
        $checker_title = 'Check your postal code';
        $checker_text = 'Enter the postal code of the home where you want new floors.';
        $uid = 'ftar-check';
        echo '<div class="ft-lp__hero-checker">';
        include FT_AREAS_DIR . '/templates/part-checker.php';
        echo '</div>';
        ?>
      </div>
      <div class="ft-lp__hero-form">
        <?php ft_areas_render_estimate_form('', $phone); ?>
      </div>
    </div>
  </section>

  <section class="ft-lp__section" aria-labelledby="ft-dir-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2" id="ft-dir-h">Where We Visit</h2>
      <p class="ft-lp__lead">Choose your community for local flooring options, prices and answers, or book a free visit from any community we serve.</p>

      <?php if (!$map['cities']) : ?>
        <p class="ft-lp__empty">Community pages are on their way. Check your postal code above, or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a> and we’ll tell you whether we visit your area.</p>
      <?php else : ?>
        <div class="ft-lp__dir">
          <?php foreach ($region_order as $rkey) :
              if (empty($groups[$rkey])) {
                  continue;
              }
              ?>
            <div class="ft-lp__dir-group">
              <h3><?php echo esc_html($rkey === 'other' ? 'Other Ontario Communities' : ft_areas_region_label($rkey)); ?></h3>
              <ul class="ft-lp__dir-list">
                <?php foreach ($groups[$rkey] as $c) : ?>
                  <li>
                    <?php if ($c['page'] && $c['url'] !== '') : ?>
                      <a class="ft-lp__dir-link" href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a>
                    <?php else : ?>
                      <button type="button" class="ft-lp__dir-book" data-ft-book-city="<?php echo esc_attr($c['name']); ?>"><?php echo esc_html($c['name']); ?></button>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <p class="ft-lp__dir-note">Don’t see your community? Call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a> with your postal code.</p>
    </div>
  </section>

  <section class="ft-lp__section ft-lp__section--white" aria-labelledby="ft-steps-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2" id="ft-steps-h">How Shop-at-Home Flooring Works</h2>
      <ol class="ft-lp__steps">
        <?php foreach (ft_areas_default_steps() as $i => $s) : ?>
          <li class="ft-lp__step-card">
            <div class="ft-lp__step-body">
              <span class="ft-lp__step-num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
              <h3><?php echo esc_html($s['title']); ?></h3>
              <p><?php echo esc_html($s['text']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="ft-lp__cta" aria-labelledby="ft-cta-h">
    <div class="ft-lp__wrap ft-lp__cta-inner">
      <div>
        <h2 class="ft-lp__cta-title" id="ft-cta-h"><?php echo esc_html(ft_areas_setting('hub_bottom_heading')); ?></h2>
        <p>Book online or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a>. We’ll confirm a time with you.</p>
      </div>
      <div class="ft-lp__cta-actions">
        <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html(ft_areas_setting('hub_cta')); ?></a>
      </div>
    </div>
  </section>

  <?php ft_areas_render_coupon(); ?>

  <div class="ft-lp__mobile-bar" data-ft-mobile-bar aria-hidden="true">
    <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form tabindex="-1">Free estimate</a>
    <a class="ft-lp__btn ft-lp__btn--ghost" href="<?php echo esc_attr($tel); ?>" tabindex="-1">Call</a>
  </div>
</main>
<?php
get_footer();
