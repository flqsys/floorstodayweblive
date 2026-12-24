<?php
/**
 * Hub: /areas/
 * Text comes from the Areas page (Pages > Areas, "Areas Page" boxes); empty boxes use the built-in text.
 * Without that page (the post type archive) the built-in text and Areas > Postal Code Router & Settings are used.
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

$pid = ft_areas_is_hub_page() ? (int) get_queried_object_id() : 0;
$t = function ($name) use ($pid) {
    return ft_areas_hub_text($name, $pid);
};
$on = function ($name) use ($pid) {
    return ft_areas_hub_on($name, $pid);
};
$extra_content = $pid ? trim((string) get_post_field('post_content', $pid)) : '';

$title = $t('hub_h1');
// Highlight the chosen last words, or the words after " in ", in the brand blue, as on the homepage hero.
$title_main = $title;
$title_hl = '';
$hl = $t('hub_highlight');
if ($hl !== '' && $hl !== $title && str_ends_with($title, $hl)) {
    $title_main = rtrim(substr($title, 0, -strlen($hl)));
    $title_hl = $hl;
} elseif (preg_match('/^(.*\sin)\s(.+)$/u', $title, $m)) {
    $title_main = $m[1];
    $title_hl = $m[2];
}
?>
<main id="content" class="ft-lp ft-lp--hub" data-ft-areas data-ft-city="">

  <?php
  // Background photo: the Areas page photo, or the homepage hero photo.
  $hero_photo_id = $pid ? (int) get_post_meta($pid, 'hub_hero_photo', true) : 0;
  $hero_photo_url = $hero_photo_id ? (string) wp_get_attachment_image_url($hero_photo_id, 'full') : '';
  if ($hero_photo_url === '') {
      $hero_photo_url = ft_areas_home_hero_image();
  }
  ?>
  <section class="ft-lp__hero ft-lp__hero--photo" aria-labelledby="ft-hub-h1">
    <div class="ft-lp__hero-bg" aria-hidden="true"><img src="<?php echo esc_url($hero_photo_url); ?>" alt="" decoding="async" fetchpriority="high"></div>
    <span class="ft-lp__hero-veil" aria-hidden="true"></span>
    <div class="ft-lp__wrap ft-lp__hero-grid">
      <div class="ft-lp__hero-copy">
        <h1 id="ft-hub-h1"><?php echo esc_html($title_main); ?><?php if ($title_hl !== '') : ?> <span class="ft-lp__hl"><?php echo esc_html($title_hl); ?></span><?php endif; ?></h1>
        <p class="ft-lp__hero-lead"><?php echo esc_html($t('hub_intro')); ?></p>

        <div class="ft-lp__hero-search" data-ft-checker>
          <form class="ft-lp__search" data-ft-checker-form novalidate>
            <label class="ft-lp__sr" for="ftar-check">Postal code</label>
            <input class="ft-lp__input" id="ftar-check" name="postal" type="text" maxlength="7" autocomplete="postal-code" placeholder="<?php echo esc_attr($t('hub_search_placeholder')); ?>">
            <button type="submit" class="ft-lp__btn ft-lp__btn--red"><?php echo esc_html($t('hub_search_button')); ?></button>
          </form>
          <div class="ft-lp__checker-result" data-ft-checker-result aria-live="polite"></div>
        </div>

        <ul class="ft-lp__trust">
          <?php foreach (ft_areas_hub_list('hub_trust', ['text'], $pid) as $tp) : ?><li><span class="ft-lp__tick" aria-hidden="true"></span><?php echo esc_html($tp['text']); ?></li><?php endforeach; ?>
        </ul>

        <?php if ($cards && $on('hub_show_stats')) : ?>
          <dl class="ft-lp__stats">
            <div><dt><?php echo esc_html((string) count($cards)); ?></dt><dd>Ontario communities</dd></div>
            <div><dt><?php echo esc_html((string) count($counts)); ?></dt><dd>Regions</dd></div>
            <?php if ($t('hub_stat_value') !== '') : ?><div><dt><?php echo esc_html($t('hub_stat_value')); ?></dt><dd><?php echo esc_html($t('hub_stat_label')); ?></dd></div><?php endif; ?>
          </dl>
        <?php endif; ?>
      </div>
      <div class="ft-lp__hero-form">
        <?php ft_areas_render_estimate_form('', $phone, $t('hub_form_title'), $t('hub_form_subtitle')); ?>
      </div>
    </div>
  </section>

  <section class="ft-lp__section" id="ft-areas-list" aria-labelledby="ft-dir-h">
    <div class="ft-lp__wrap">
      <div class="ft-lp__head">
        <div>
          <h2 class="ft-lp__h2" id="ft-dir-h"><?php echo esc_html($t('hub_dir_heading')); ?></h2>
          <?php if ($t('hub_dir_lead') !== '') : ?><p class="ft-lp__lead"><?php echo esc_html($t('hub_dir_lead')); ?></p><?php endif; ?>
        </div>
        <?php if ($cards) : ?>
          <div class="ft-lp__find">
            <label class="ft-lp__sr" for="ftar-find">Find your city</label>
            <input class="ft-lp__input" id="ftar-find" type="search" placeholder="<?php echo esc_attr($t('hub_find_placeholder')); ?>" autocomplete="off" data-ft-find>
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

      <p class="ft-lp__dir-note"><?php echo ft_areas_hub_phone_text($t('hub_dir_note'), $phone); // escaped inside ?></p>
    </div>
  </section>

  <?php if ($extra_content !== '') : ?>
    <section class="ft-lp__section ft-lp__section--white ft-lp__page-content">
      <div class="ft-lp__wrap ft-lp__rich">
        <?php echo apply_filters('the_content', $extra_content); // the page editor content, filtered like any page ?>
      </div>
    </section>
  <?php endif; ?>

  <?php $steps = ft_areas_hub_list('hub_steps', ['title', 'text'], $pid); ?>
  <?php if ($on('hub_show_steps') && $steps) : ?>
  <section class="ft-lp__section ft-lp__section--white" aria-labelledby="ft-steps-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2 ft-lp__center" id="ft-steps-h"><?php echo esc_html($t('hub_steps_heading')); ?></h2>
      <ol class="ft-lp__steps">
        <?php foreach ($steps as $i => $s) : ?>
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
  <?php endif; ?>

  <?php if ($on('hub_show_cta')) : ?>
  <section class="ft-lp__cta" aria-labelledby="ft-cta-h">
    <div class="ft-lp__wrap">
      <div class="ft-lp__cta-inner">
        <div>
          <h2 class="ft-lp__cta-title" id="ft-cta-h"><?php echo esc_html($t('hub_cta_heading')); ?></h2>
          <?php if ($t('hub_cta_text') !== '') : ?><p><?php echo ft_areas_hub_phone_text($t('hub_cta_text'), $phone); // escaped inside ?></p><?php endif; ?>
        </div>
        <div class="ft-lp__cta-actions">
          <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html($t('hub_cta_button')); ?></a>
          <?php if ($on('hub_show_call')) : ?><a class="ft-lp__btn ft-lp__btn--white" href="<?php echo esc_attr($tel); ?>">Call <?php echo esc_html($phone); ?></a><?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($on('hub_show_newsletter')) { ft_areas_render_coupon(); } ?>

  <div class="ft-lp__mobile-bar" data-ft-mobile-bar aria-hidden="true">
    <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form tabindex="-1">Free estimate</a>
    <a class="ft-lp__btn ft-lp__btn--line" href="<?php echo esc_attr($tel); ?>" tabindex="-1">Call</a>
  </div>
</main>
<?php
get_footer();
