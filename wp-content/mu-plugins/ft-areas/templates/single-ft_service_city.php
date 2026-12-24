<?php
/**
 * City page: /areas/{city-slug}/
 * Every section comes from the City Page fields; a section with nothing filled in is left out.
 * The theme prints the site header and footer.
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $city = ft_areas_city_name($id);
    $phone = ft_areas_city_phone($id);
    $tel = ft_areas_tel($phone);

    $h1 = trim((string) ft_areas_field('hero_h1', $id)) ?: 'Flooring Installation in ' . $city;
    $lead = trim((string) ft_areas_field('hero_lead', $id));
    $support = trim((string) ft_areas_field('hero_support', $id));
    $cta = trim((string) ft_areas_field('hero_cta', $id)) ?: 'Book a Free In-Home Estimate';
    $photo = (int) ft_areas_field('hero_photo', $id);
    $trust = array_column(ft_areas_rows('trust_points', ['trust_text'], $id), 'trust_text');
    if (!$trust) {
        $trust = ft_areas_default_trust_points();
    }

    $hoods = ft_areas_rows('neighbourhoods', ['name', 'fsas'], $id);
    $prefixes = ft_areas_split_codes(ft_areas_field('fsa_prefixes', $id), 'prefix');

    $steps = ft_areas_rows('process_steps', ['title', 'text', 'image'], $id) ?: ft_areas_default_steps();
    $samples = ft_areas_rows('samples', ['name', 'link', 'text', 'image'], $id);
    $examples = ft_areas_rows('examples', ['title', 'summary', 'image'], $id);
    $faqs = ft_areas_rows('faqs', ['question', 'answer'], $id);

    $cost_blocks = array_filter([
        'What Shapes Your Price?' => ft_areas_rich(ft_areas_field('cost_price', $id)),
        'What Does the Installed Price Cover?' => ft_areas_rich(ft_areas_field('cost_cover', $id)),
        'Why Can Two Quotes Differ?' => ft_areas_rich(ft_areas_field('cost_differ', $id)),
    ]);
    $timing = ft_areas_rich(ft_areas_field('cost_timing', $id));
    $costs_intro = trim((string) ft_areas_field('costs_intro', $id));
    $has_costs = $cost_blocks || $timing || $examples || $costs_intro !== '';

    $cta_heading = trim((string) ft_areas_field('cta_heading', $id)) ?: 'Ready to see flooring samples in your ' . $city . ' home?';
    $cta_button = trim((string) ft_areas_field('cta_button', $id)) ?: 'Book a Free In-Home Estimate';
    ?>
<main id="content" class="ft-lp ft-lp--city" data-ft-areas data-ft-city="<?php echo esc_attr($city); ?>">

  <section class="ft-lp__hero<?php echo $photo ? ' ft-lp__hero--photo' : ''; ?>" aria-labelledby="ft-city-h1">
    <?php if ($photo) : ?>
      <?php /* Full-width background photo under a soft light veil, as on the homepage hero. */ ?>
      <div class="ft-lp__hero-bg" aria-hidden="true">
        <?php echo ft_areas_img($photo, 'full', ['alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw']); ?>
      </div>
      <span class="ft-lp__hero-veil" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="ft-lp__wrap ft-lp__hero-grid">
      <div class="ft-lp__hero-copy">
        <h1 id="ft-city-h1"><?php echo str_replace(esc_html($city), '<span class="ft-lp__hl">' . esc_html($city) . '</span>', esc_html($h1)); ?></h1>
        <?php if ($lead !== '') : ?><p class="ft-lp__hero-lead"><?php echo esc_html($lead); ?></p><?php endif; ?>
        <?php if ($support !== '') : ?><p class="ft-lp__hero-support"><?php echo esc_html($support); ?></p><?php endif; ?>
        <div class="ft-lp__hero-actions">
          <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html($cta); ?></a>
          <a class="ft-lp__btn ft-lp__btn--ghost" href="<?php echo esc_attr($tel); ?>">Call <?php echo esc_html($phone); ?></a>
        </div>
        <ul class="ft-lp__trust">
          <?php foreach ($trust as $t) : ?><li><span class="ft-lp__tick" aria-hidden="true"></span><?php echo esc_html($t); ?></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="ft-lp__hero-form">
        <?php ft_areas_render_estimate_form($city, $phone); ?>
      </div>
    </div>
  </section>

  <section class="ft-lp__section" aria-labelledby="ft-cover-h">
    <div class="ft-lp__wrap ft-lp__cover-grid">
      <div>
        <h2 class="ft-lp__h2" id="ft-cover-h">Where We Visit in <?php echo esc_html($city); ?></h2>
        <p class="ft-lp__lead">Our specialists bring samples to condos, townhomes and houses across <?php echo esc_html($city); ?> by appointment. Check your postal code to confirm.</p>
        <?php if ($hoods) : ?>
          <ul class="ft-lp__hoods" data-ft-hoods>
            <?php foreach ($hoods as $h) : $codes = ft_areas_split_codes($h['fsas'] ?? ''); ?>
              <li><button type="button" class="ft-lp__hood" data-ft-hood="<?php echo esc_attr(trim((string) $h['name'])); ?>" data-ft-hood-codes="<?php echo esc_attr(implode(', ', $codes)); ?>"><?php echo esc_html(trim((string) $h['name'])); ?></button></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <div class="ft-lp__cover-foot">
          <?php if ($prefixes) : ?>
            <p class="ft-lp__codes-line"><span class="ft-lp__codes-label">Postal codes starting with</span><?php foreach ($prefixes as $pc) : ?><span class="ft-lp__chip"><?php echo esc_html($pc); ?></span><?php endforeach; ?></p>
          <?php endif; ?>
          <a class="ft-lp__more" href="<?php echo esc_url(ft_areas_hub_url()); ?>">See all Ontario service areas <span class="ft-lp__arrow" aria-hidden="true"></span></a>
        </div>
      </div>
      <?php
      $checker_title = 'Is your home in our ' . $city . ' area?';
      $checker_text = 'Enter the postal code of the home where you want new floors.';
      $uid = 'ftar-check';
      include FT_AREAS_DIR . '/templates/part-checker.php';
      ?>
    </div>
  </section>

  <section class="ft-lp__section ft-lp__section--white" aria-labelledby="ft-steps-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2" id="ft-steps-h"><?php echo esc_html(trim((string) ft_areas_field('process_heading', $id)) ?: 'How Our Flooring Installation Process Works'); ?></h2>
      <?php $pi = trim((string) ft_areas_field('process_intro', $id)); if ($pi !== '') : ?><p class="ft-lp__lead"><?php echo esc_html($pi); ?></p><?php endif; ?>
      <ol class="ft-lp__steps">
        <?php foreach ($steps as $i => $s) : ?>
          <li class="ft-lp__step-card">
            <?php if (!empty($s['image'])) : ?><div class="ft-lp__step-media"><?php echo ft_areas_img($s['image'], 'medium_large', ['sizes' => '(max-width: 1024px) 100vw, 420px']); ?></div><?php endif; ?>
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

  <?php if ($samples) : ?>
  <section class="ft-lp__section" id="ft-samples" aria-labelledby="ft-samples-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2" id="ft-samples-h"><?php echo esc_html(trim((string) ft_areas_field('samples_heading', $id)) ?: 'Which Flooring Samples Would You Like to See?'); ?></h2>
      <?php $si = trim((string) ft_areas_field('samples_intro', $id)); if ($si !== '') : ?><p class="ft-lp__lead"><?php echo esc_html($si); ?></p><?php endif; ?>
      <div class="ft-lp__samples">
        <?php foreach ($samples as $s) :
            $link = trim((string) ($s['link'] ?? ''));
            $tag = $link !== '' ? 'a' : 'div';
            ?>
          <<?php echo $tag; ?> class="ft-lp__sample"<?php echo $link !== '' ? ' href="' . esc_url(ft_areas_resolve_url($link)) . '"' : ''; ?>>
            <?php $photo_url = ft_areas_sample_photo($s['name']); // the homepage photo for this floor type ?>
            <?php if ($photo_url !== '') : ?><div class="ft-lp__sample-media"><img src="<?php echo esc_url($photo_url); ?>" alt="<?php echo esc_attr($s['name']); ?>" width="400" height="500" loading="lazy" decoding="async"></div>
            <?php elseif (!empty($s['image'])) : ?><div class="ft-lp__sample-media"><?php echo ft_areas_img($s['image'], 'medium_large', ['alt' => $s['name'], 'sizes' => '(max-width: 767px) 50vw, (max-width: 1024px) 33vw, 300px']); ?></div><?php endif; ?>
            <div class="ft-lp__sample-body">
              <h3><?php echo esc_html($s['name']); ?></h3>
              <?php if (trim((string) $s['text']) !== '') : ?><p><?php echo esc_html($s['text']); ?></p><?php endif; ?>
            </div>
          </<?php echo $tag; ?>>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($has_costs) : ?>
  <section class="ft-lp__section ft-lp__section--white" aria-labelledby="ft-costs-h">
    <div class="ft-lp__wrap">
      <h2 class="ft-lp__h2" id="ft-costs-h"><?php echo esc_html(trim((string) ft_areas_field('costs_heading', $id)) ?: 'How Much Does Flooring Installation Cost in ' . $city . '?'); ?></h2>
      <?php if ($costs_intro !== '') : ?><p class="ft-lp__lead"><?php echo esc_html($costs_intro); ?></p><?php endif; ?>

      <?php if ($cost_blocks) : ?>
        <div class="ft-lp__cost-grid">
          <?php foreach ($cost_blocks as $heading => $html) : ?>
            <article class="ft-lp__cost-card">
              <h3><?php echo esc_html($heading); ?></h3>
              <div class="ft-lp__rich"><?php echo $html; ?></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($examples) : ?>
        <h3 class="ft-lp__h3">Local Project Examples</h3>
        <div class="ft-lp__examples">
          <?php foreach ($examples as $e) : ?>
            <article class="ft-lp__example">
              <?php if (!empty($e['image'])) : ?><div class="ft-lp__example-media"><?php echo ft_areas_img($e['image'], 'medium_large', ['sizes' => '(max-width: 1024px) 100vw, 600px']); ?></div><?php endif; ?>
              <div class="ft-lp__example-body">
                <h4><?php echo esc_html($e['title']); ?></h4>
                <?php echo ft_areas_rich(esc_html((string) $e['summary'])); ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($timing) : ?>
        <article class="ft-lp__timing">
          <h3>When Can My New Floors Be Installed?</h3>
          <div class="ft-lp__rich"><?php echo $timing; ?></div>
        </article>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($faqs) : ?>
  <section class="ft-lp__section" aria-labelledby="ft-faq-h">
    <div class="ft-lp__wrap ft-lp__faq-grid">
      <div>
        <h2 class="ft-lp__h2" id="ft-faq-h"><?php echo esc_html(trim((string) ft_areas_field('faq_heading', $id)) ?: $city . ' Flooring Questions'); ?></h2>
        <p class="ft-lp__lead">Still have a question? Call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a>.</p>
      </div>
      <div class="ft-lp__faqs" data-ft-accordion>
        <?php foreach ($faqs as $i => $f) : $qid = 'ft-faq-' . $i; ?>
          <div class="ft-lp__faq<?php echo $i === 0 ? ' is-open' : ''; ?>">
            <h3 class="ft-lp__faq-h">
              <button type="button" class="ft-lp__faq-q" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($qid); ?>"><?php echo esc_html($f['question']); ?><span class="ft-lp__faq-mark" aria-hidden="true"></span></button>
            </h3>
            <div class="ft-lp__faq-a" id="<?php echo esc_attr($qid); ?>"<?php echo $i === 0 ? '' : ' hidden'; ?>><?php echo ft_areas_rich(ft_areas_inline($f['answer'])); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="ft-lp__cta" aria-labelledby="ft-cta-h">
    <div class="ft-lp__wrap ft-lp__cta-inner">
      <div>
        <h2 class="ft-lp__cta-title" id="ft-cta-h"><?php echo esc_html($cta_heading); ?></h2>
        <p>Book online or call <a href="<?php echo esc_attr($tel); ?>"><?php echo esc_html($phone); ?></a>. We’ll confirm a time with you.</p>
      </div>
      <div class="ft-lp__cta-actions">
        <a class="ft-lp__btn ft-lp__btn--red" href="#ft-estimate" data-ft-to-form><?php echo esc_html($cta_button); ?></a>
        <a class="ft-lp__btn ft-lp__btn--outline" href="<?php echo esc_url(ft_areas_hub_url()); ?>">All Ontario service areas</a>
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
endwhile;

get_footer();
