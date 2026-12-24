<?php
/**
 * Hub: /areas/
 * Title, intro and button text come from Areas > Postal Code Router & Settings.
 * Every community is a card: published city pages plus the extra cities from the settings page.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$phone = ft_areas_setting('phone');
$tel = ft_areas_tel($phone);
$map = ft_areas_router_map();
$prefixes = ft_areas_city_prefixes($map);
$all_codes = [];
foreach ($map['rows'] as $row) {
    $all_codes[$row['city']][] = $row['code'];
}
$regions = ft_areas_regions();

// Cards: featured city pages first, then other city pages, then the rest, each in router order.
$cards = [];
foreach ($map['cities'] as $i => $c) {
    $c['index'] = $i;
    $c['region'] = isset($regions[$c['region']]) ? $c['region'] : 'other';
    $cards[] = $c;
}
usort($cards, function ($a, $b) {
    return [(int) !$a['featured'], (int) !$a['page'], $a['index']] <=> [(int) !$b['featured'], (int) !$b['page'], $b['index']];
});

$counts = [];
foreach ($cards as $c) {
    $counts[$c['region']] = ($counts[$c['region']] ?? 0) + 1;
}
$region_labels = $regions + ['other' => 'Other Ontario Communities'];

$title = ft_areas_setting('hub_title');
// Highlight the last words after " in " in the brand blue, as on the homepage hero.
$title_main = $title;
$title_hl = '';
if (preg_match('/^(.*\sin)\s(.+)$/u', $title, $m)) {
    $title_main = $m[1];
    $title_hl = $m[2];
}
?>
<main id="content" class="ft-lp ft-lp--hub" data-ft-areas data-ft-city="">

  <section class="ft-lp__hero" aria-labelledby="ft-hub-h1">
    <div class="ft-lp__wrap ft-lp__hero-grid">
      <div class="ft-lp__hero-copy">
        <h1 id="ft-hub-h1"><?php echo esc_html($title_main); ?><?php if ($title_hl !== '') : ?> <span class="ft-lp__hl"><?php echo esc_html($title_hl); ?></span><?php endif; ?></h1>
        <p class="ft-lp__hero-lead"><?php echo esc_html(ft_areas_setting('hub_intro')); ?></p>

        <div class="ft-lp__hero-search" data-ft-checker>
          <form class="ft-lp__search" data-ft-checker-form novalidate>
            <label class="ft-lp__sr" for="ftar-check">Postal code</label>
            <input class="ft-lp__input" id="ftar-check" name="postal" type="text" maxlength="7" autocomplete="postal-code" placeholder="Enter your postal code, e.g. K2K 1A1">
            <button type="submit" class="ft-lp__btn ft-lp__btn--red">Check my area</button>
          </form>
          <div class="ft-lp__checker-result" data-ft-checker-result aria-live="polite"></div>
        </div>

        <ul class="ft-lp__trust">
          <?php foreach (ft_areas_default_trust_points() as $t) : ?><li><span class="ft-lp__tick" aria-hidden="true"></span><?php echo esc_html($t); ?></li><?php endforeach; ?>
        </ul>

        <?php if ($cards) : ?>
          <dl class="ft-lp__stats">
            <div><dt><?php echo esc_html((string) count($cards)); ?></dt><dd>Ontario communities</dd></div>
            <div><dt><?php echo esc_html((string) count($counts)); ?></dt><dd>Regions</dd></div>
            <div><dt>$0</dt><dd>In-home visit</dd></div>
          </dl>
        <?php endif; ?>
      </div>
      <div class="ft-lp__hero-form">
        <?php ft_areas_render_estimate_form('', $phone); ?>
      </div>
    </div>
  </section>

  <section class="ft-lp__section" id="ft-areas-list" aria-labelledby="ft-dir-h">
    <div class="ft-lp__wrap">
      <div class="ft-lp__head">
        <div>
          <h2 class="ft-lp__h2" id="ft-dir-h">Where We Visit</h2>
          <p class="ft-lp__lead">Choose your community for local flooring options, prices and answers, or book a free visit from any community we serve.</p>
        </div>
        <?php if ($cards) : ?>
          <div class="ft-lp__find">
            <label class="ft-lp__sr" for="ftar-find">Find your city</label>
            <input class="ft-lp__input" id="ftar-find" type="search" placeholder="Find your city" autocomplete="off" data-ft-find>
          </div>
        <?php endif; ?>
      </div>

      <?php if (!$cards) : ?>
        <p class="ft-lp__empty">Community pages are on their way. Check your postal code above, or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a> and we’ll tell you whether we visit your area.</p>
      <?php else : ?>
        <?php if (count($counts) > 1) : ?>
          <div class="ft-lp__tabs" role="group" aria-label="Filter by region" data-ft-tabs>
            <button type="button" class="ft-lp__tab is-active" data-ft-tab="all" aria-pressed="true">All areas <span><?php echo esc_html((string) count($cards)); ?></span></button>
            <?php foreach ($region_labels as $rkey => $rlabel) : if (empty($counts[$rkey])) { continue; } ?>
              <button type="button" class="ft-lp__tab" data-ft-tab="<?php echo esc_attr($rkey); ?>" aria-pressed="false"><?php echo esc_html($rlabel); ?> <span><?php echo esc_html((string) $counts[$rkey]); ?></span></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <ul class="ft-lp__cards" data-ft-cards>
          <?php foreach ($cards as $c) :
              $has_page = $c['page'] && $c['url'] !== '';
              $codes = $prefixes[$c['index']] ?? [];
              $shown = array_slice($codes, 0, 6);
              ?>
            <li class="ft-lp__card<?php echo $c['featured'] ? ' is-featured' : ''; ?>" data-ft-card data-region="<?php echo esc_attr($c['region']); ?>" data-name="<?php echo esc_attr(strtolower($c['name'])); ?>" data-codes="<?php echo esc_attr(implode(' ', $all_codes[$c['index']] ?? [])); ?>">
              <p class="ft-lp__card-region"><?php echo esc_html($region_labels[$c['region']]); ?></p>
              <h3 class="ft-lp__card-title">
                <?php if ($has_page) : ?>
                  <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a>
                <?php else : ?>
                  <?php echo esc_html($c['name']); ?>
                <?php endif; ?>
              </h3>
              <p class="ft-lp__card-text"><?php echo esc_html(ft_areas_card_text($c)); ?></p>
              <?php if ($shown) : ?>
                <p class="ft-lp__card-codes"><span class="ft-lp__sr">Postal codes starting with </span><?php foreach ($shown as $code) : ?><span><?php echo esc_html($code); ?></span><?php endforeach; ?><?php if (count($codes) > count($shown)) : ?><span>+<?php echo esc_html((string) (count($codes) - count($shown))); ?></span><?php endif; ?></p>
              <?php endif; ?>
              <div class="ft-lp__card-foot">
                <?php if ($has_page) : ?>
                  <span class="ft-lp__card-go" aria-hidden="true">View <?php echo esc_html($c['name']); ?> flooring <span class="ft-lp__arrow"></span></span>
                <?php else : ?>
                  <button type="button" class="ft-lp__card-book" data-ft-book-city="<?php echo esc_attr($c['name']); ?>">Book a visit in <?php echo esc_html($c['name']); ?> <span class="ft-lp__arrow" aria-hidden="true"></span></button>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
        <p class="ft-lp__empty" data-ft-cards-empty hidden>No community matches that search. Check your postal code above, or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a>.</p>
      <?php endif; ?>

      <p class="ft-lp__dir-note">Don’t see your community? Call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a> with your postal code.</p>
    </div>
  </section>

  <section class="ft-lp__section ft-lp__section--white" aria-labelledby="ft-steps-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2 ft-lp__center" id="ft-steps-h">How Shop-at-Home Flooring Works</h2>
      <ol class="ft-lp__steps">
        <?php foreach (ft_areas_default_steps() as $i => $s) : ?>
          <li class="ft-lp__step-card">
            <div class="ft-lp__step-body">
              <span class="ft-lp__step-num" aria-hidden="true"><?php echo esc_html((string) ($i + 1)); ?></span>
              <h3><?php echo esc_html($s['title']); ?></h3>
              <p><?php echo esc_html($s['text']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="ft-lp__cta" aria-labelledby="ft-cta-h">
    <div class="ft-lp__wrap">
      <div class="ft-lp__cta-inner">
        <div>
          <h2 class="ft-lp__cta-title" id="ft-cta-h"><?php echo esc_html(ft_areas_setting('hub_bottom_heading')); ?></h2>
          <p>Book online or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a>. We’ll confirm a time with you.</p>
        </div>
        <div class="ft-lp__cta-actions">
          <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html(ft_areas_setting('hub_cta')); ?></a>
          <a class="ft-lp__btn ft-lp__btn--white" href="<?php echo esc_attr($tel); ?>">Call <?php echo esc_html($phone); ?></a>
        </div>
      </div>
    </div>
  </section>

  <?php ft_areas_render_coupon(); ?>

  <div class="ft-lp__mobile-bar" data-ft-mobile-bar aria-hidden="true">
    <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form tabindex="-1">Free estimate</a>
    <a class="ft-lp__btn ft-lp__btn--line" href="<?php echo esc_attr($tel); ?>" tabindex="-1">Call</a>
  </div>
</main>
<?php
get_footer();
