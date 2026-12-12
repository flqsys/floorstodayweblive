<?php
/**
 * Appearance > Native Pages: switch each part from Elementor to the native template,
 * and copy the texts/images out of the Elementor templates into the new fields.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_theme_page('Native Pages', 'Native Pages', 'manage_options', 'ft-native-pages', 'ftn_admin_page');
});

function ftn_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $notice = '';
    if (!empty($_POST['ftn_action']) && check_admin_referer('ftn_native_pages')) {
        if ($_POST['ftn_action'] === 'save') {
            $on = [];
            foreach (array_keys(ft_native_parts()) as $part) {
                if (!empty($_POST['ftn_part'][$part])) {
                    $on[$part] = 1;
                }
            }
            $before = (array) get_option(FT_NATIVE_OPTION, []);
            update_option(FT_NATIVE_OPTION, $on, true);
            $notice = 'Saved.';
            if (array_diff_key($on, $before)) {
                // A part was just switched on: fill any empty fields from Elementor so the page is complete.
                $log = ftn_import_all(false);
                if ($log) {
                    $notice .= ' Empty fields were filled from Elementor: ' . implode('; ', $log) . '.';
                }
            }
        } elseif ($_POST['ftn_action'] === 'import') {
            $log = ftn_import_all(!empty($_POST['ftn_overwrite']));
            $notice = 'Copied from Elementor: ' . ($log ? implode('; ', $log) : 'nothing to copy (fields already filled)') . '.';
        }
    }
    $on = (array) get_option(FT_NATIVE_OPTION, []);
    $parts = ft_native_parts();
    $groups = ftn_admin_groups($parts);
    $count_on = count(array_intersect_key($on, $parts));
    $elementor_active = did_action('elementor/loaded') > 0;
    ?>
    <div class="wrap ftn-admin">
        <?php ftn_admin_styles(); ?>
        <div class="ftn-admin__head">
            <div>
                <h1>Native Pages</h1>
                <p>Switched-on parts are drawn by the FloorsToday theme instead of Elementor: faster, and the layout can't be broken by accident.
                    Switch a part off to go straight back to the Elementor version.</p>
            </div>
            <div class="ftn-admin__stat">
                <span class="ftn-admin__stat-num"><span data-ftn-count><?php echo (int) $count_on; ?></span><small>/<?php echo count($parts); ?></small></span>
                <span class="ftn-admin__stat-label">parts on native</span>
            </div>
        </div>

        <?php if ($notice) : ?>
            <div class="ftn-admin__notice"><span class="dashicons dashicons-yes-alt"></span><p><?php echo esc_html($notice); ?></p></div>
        <?php endif; ?>

        <?php if (!$elementor_active && $count_on < count($parts)) : ?>
            <div class="ftn-admin__notice ftn-admin__notice--warn"><span class="dashicons dashicons-warning"></span>
                <p><strong>Elementor is switched off</strong> and some parts are still set to Elementor. Those pages show a plain layout until you switch them on here, or activate Elementor again.</p></div>
        <?php endif; ?>

        <form method="post" class="ftn-admin__form">
            <?php wp_nonce_field('ftn_native_pages'); ?>
            <?php foreach ($groups as $group => $items) : ?>
                <section class="ftn-admin__group">
                    <h2><?php echo esc_html($group); ?></h2>
                    <div class="ftn-admin__grid">
                        <?php foreach ($items as $part => $item) : $is_on = !empty($on[$part]); ?>
                            <label class="ftn-card<?php echo $is_on ? ' is-on' : ''; ?>">
                                <span class="ftn-card__top">
                                    <span class="ftn-card__title"><?php echo esc_html($item['title']); ?></span>
                                    <span class="ftn-switch">
                                        <input type="checkbox" name="ftn_part[<?php echo esc_attr($part); ?>]" value="1" <?php checked($is_on); ?>>
                                        <span class="ftn-switch__track" aria-hidden="true"></span>
                                    </span>
                                </span>
                                <?php if ($item['desc'] !== '') : ?><span class="ftn-card__desc"><?php echo esc_html($item['desc']); ?></span><?php endif; ?>
                                <span class="ftn-card__foot">
                                    <span class="ftn-chip" data-on="Native" data-off="Elementor"><?php echo $is_on ? 'Native' : 'Elementor'; ?></span>
                                    <?php if ($item['url']) : ?>
                                        <span class="ftn-card__links">Preview:
                                            <a href="<?php echo esc_url(add_query_arg('ft_native', '1', $item['url'])); ?>" target="_blank" rel="noopener">native</a>
                                            <a href="<?php echo esc_url(add_query_arg('ft_native', '0', $item['url'])); ?>" target="_blank" rel="noopener">Elementor</a>
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>

            <div class="ftn-admin__bar">
                <span class="ftn-admin__bar-text"><span data-ftn-count><?php echo (int) $count_on; ?></span> of <?php echo count($parts); ?> parts on native</span>
                <button type="button" class="button" data-ftn-all="0">All to Elementor</button>
                <button type="button" class="button" data-ftn-all="1">All to native</button>
                <button class="button button-primary ftn-admin__save" name="ftn_action" value="save">Save changes</button>
            </div>
        </form>

        <section class="ftn-admin__group ftn-admin__copy">
            <div>
                <h2>Copy texts from Elementor</h2>
                <p>Fills <strong>Our Products &gt; Product Page Layout</strong>, each category's "Category page" and "Product pages" fields and the pages' own fields
                    with the texts, images and show/hide settings from the Elementor designs. It also runs by itself the first time a part is switched on.
                    Fields that already have a value are kept, unless you switch on "Overwrite".</p>
            </div>
            <form method="post" class="ftn-admin__copy-form">
                <?php wp_nonce_field('ftn_native_pages'); ?>
                <label class="ftn-inline">
                    <span class="ftn-switch"><input type="checkbox" name="ftn_overwrite" value="1"><span class="ftn-switch__track" aria-hidden="true"></span></span>
                    Overwrite fields that already have a value
                </label>
                <button class="button button-secondary ftn-admin__copy-btn" name="ftn_action" value="import"><span class="dashicons dashicons-download"></span> Copy from Elementor</button>
            </form>
        </section>
    </div>
    <script>
    (function () {
        var form = document.querySelector('.ftn-admin__form');
        if (!form) return;
        var boxes = form.querySelectorAll('.ftn-card input[type=checkbox]');
        function refresh() {
            var n = 0;
            boxes.forEach(function (b) {
                var card = b.closest('.ftn-card'), chip = card.querySelector('.ftn-chip');
                card.classList.toggle('is-on', b.checked);
                chip.textContent = b.checked ? chip.dataset.on : chip.dataset.off;
                if (b.checked) n++;
            });
            document.querySelectorAll('[data-ftn-count]').forEach(function (el) { el.textContent = n; });
        }
        boxes.forEach(function (b) { b.addEventListener('change', refresh); });
        form.querySelectorAll('[data-ftn-all]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var v = btn.getAttribute('data-ftn-all') === '1';
                boxes.forEach(function (b) { b.checked = v; });
                refresh();
            });
        });
        form.querySelectorAll('.ftn-card a').forEach(function (a) { a.addEventListener('click', function (e) { e.stopPropagation(); }); });
    })();
    </script>
    <?php
}

/** The parts grouped for the screen, each with a short title, a description and a page to preview. */
function ftn_admin_groups(array $parts) {
    $first = function ($args) {
        $p = get_posts($args + ['numberposts' => 1, 'post_status' => 'publish']);
        return $p ? get_permalink($p[0]) : '';
    };
    $terms = get_terms(['taxonomy' => 'categories', 'hide_empty' => false, 'number' => 1]);
    $privacy = get_page_by_path('privacy-policy');
    $known = [
        'product' => ['Products & categories', 'Product pages', 'Every product, all 5 categories', $first(['post_type' => 'our-products'])],
        'category' => ['Products & categories', 'Category pages', 'Solid Hardwood, Engineered Hardwood, Laminate, Vinyl, Carpet', (!is_wp_error($terms) && $terms) ? get_term_link($terms[0]) : ''],
        'products-archive' => ['Products & categories', 'All products list', '/our-products/', (string) get_post_type_archive_link('our-products')],
        'post' => ['Blog', 'Blog posts', 'Every blog post', $first(['post_type' => 'post'])],
        'blog-archive' => ['Blog', 'Blog archives & search', 'Categories, tags, authors, dates and search results', home_url('/?s=floor')],
        'home' => ['Pages', 'Homepage', 'The front page (/) - built by the theme instead of the separate homepage app', home_url('/')],
        'text' => ['Pages', 'Text pages', 'Pages with "Use the text page layout": Privacy Policy, Terms, Warranty, Product Care, 3-Year Warranty', $privacy ? get_permalink($privacy) : ''],
        'error404' => ['Pages', '404 page', 'Texts in Pages > 404 Page', home_url('/zz-page-not-found/')],
    ];
    $groups = ['Products & categories' => [], 'Pages' => [], 'Blog' => []];
    foreach ($parts as $part => $label) {
        if (isset($known[$part])) {
            [$group, $title, $desc, $url] = $known[$part];
        } elseif (strpos($part, 'page-') === 0) {
            $slug = substr($part, 5);
            $page = get_page_by_path($slug);
            $group = 'Pages';
            $title = $page ? $page->post_title : $slug;
            $desc = '/' . $slug . '/';
            $url = $page ? get_permalink($page) : '';
        } else {
            [$group, $title, $desc, $url] = ['Other', $label, '', ''];
        }
        $groups[$group][$part] = ['title' => $title, 'desc' => $desc, 'url' => $url];
    }
    return array_filter($groups);
}

function ftn_admin_styles() {
    ?>
    <style>
        .ftn-admin { --ftn-blue: #2563eb; --ftn-line: #e5e7eb; --ftn-text: #111827; --ftn-muted: #6b7280; max-width: 1180px; color: var(--ftn-text); }
        .ftn-admin * { box-sizing: border-box; }
        .ftn-admin__head { display: flex; gap: 24px; align-items: center; justify-content: space-between; margin: 18px 0 20px; padding: 24px 28px; background: linear-gradient(135deg, #1e3a8a, #2563eb); border-radius: 16px; color: #fff; box-shadow: 0 10px 30px rgba(37, 99, 235, .25); }
        .ftn-admin__head h1 { margin: 0 0 6px; padding: 0; color: #fff; font-size: 26px; font-weight: 700; line-height: 1.2; }
        .ftn-admin__head p { margin: 0; max-width: 680px; color: rgba(255, 255, 255, .85); font-size: 14px; line-height: 1.55; }
        .ftn-admin__stat { flex: 0 0 auto; text-align: center; padding: 14px 22px; background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25); border-radius: 14px; }
        .ftn-admin__stat-num { display: block; font-size: 34px; font-weight: 700; line-height: 1; }
        .ftn-admin__stat-num small { font-size: 16px; font-weight: 500; opacity: .75; }
        .ftn-admin__stat-label { display: block; margin-top: 6px; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; opacity: .85; }
        .ftn-admin__notice { display: flex; gap: 10px; align-items: flex-start; margin: 0 0 18px; padding: 14px 18px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; color: #065f46; }
        .ftn-admin__notice p { margin: 0; font-size: 14px; line-height: 1.5; }
        .ftn-admin__notice .dashicons { flex: 0 0 auto; margin-top: 1px; }
        .ftn-admin__notice--warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .ftn-admin__group { margin: 0 0 18px; padding: 22px 24px; background: #fff; border: 1px solid var(--ftn-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(17, 24, 39, .04); }
        .ftn-admin__group h2 { margin: 0 0 16px; font-size: 16px; font-weight: 700; }
        .ftn-admin__grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px; }
        .ftn-card { display: flex; flex-direction: column; gap: 8px; padding: 16px; border: 1px solid var(--ftn-line); border-radius: 12px; background: #f9fafb; cursor: pointer; transition: border-color .15s, background .15s, box-shadow .15s; }
        .ftn-card:hover { border-color: #c7d2fe; box-shadow: 0 4px 14px rgba(17, 24, 39, .06); }
        .ftn-card.is-on { background: #eff6ff; border-color: #93c5fd; }
        .ftn-card__top { display: flex; gap: 12px; align-items: flex-start; justify-content: space-between; }
        .ftn-card__title { font-size: 14px; font-weight: 600; line-height: 1.35; }
        .ftn-card__desc { color: var(--ftn-muted); font-size: 12.5px; line-height: 1.45; }
        .ftn-card__foot { display: flex; flex-wrap: wrap; gap: 8px 12px; align-items: center; justify-content: space-between; margin-top: auto; padding-top: 4px; }
        .ftn-card__links { color: var(--ftn-muted); font-size: 12px; }
        .ftn-card__links a { margin-left: 4px; color: var(--ftn-blue); text-decoration: none; font-weight: 500; }
        .ftn-card__links a:hover { text-decoration: underline; }
        .ftn-chip { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #f3e8ff; color: #6b21a8; font-size: 11.5px; font-weight: 600; }
        .ftn-card.is-on .ftn-chip { background: #dbeafe; color: #1d4ed8; }
        .ftn-switch { position: relative; flex: 0 0 auto; display: inline-block; width: 40px; height: 22px; }
        .ftn-switch input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; z-index: 1; }
        .ftn-switch__track { position: absolute; inset: 0; border-radius: 999px; background: #d1d5db; transition: background .15s; }
        .ftn-switch__track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .25); transition: transform .15s; }
        .ftn-switch input:checked + .ftn-switch__track { background: var(--ftn-blue); }
        .ftn-switch input:checked + .ftn-switch__track::after { transform: translateX(18px); }
        .ftn-switch input:focus-visible + .ftn-switch__track { outline: 2px solid var(--ftn-blue); outline-offset: 2px; }
        .ftn-admin__bar { position: sticky; bottom: 0; z-index: 10; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: flex-end; margin: 0 0 18px; padding: 14px 18px; background: rgba(255, 255, 255, .96); border: 1px solid var(--ftn-line); border-radius: 14px; box-shadow: 0 -6px 24px rgba(17, 24, 39, .08); backdrop-filter: blur(6px); }
        .ftn-admin__bar-text { margin-right: auto; color: var(--ftn-muted); font-size: 13px; }
        .ftn-admin .button { border-radius: 8px; min-height: 36px; padding: 0 14px; }
        .ftn-admin .ftn-admin__save { background: var(--ftn-blue); border-color: var(--ftn-blue); font-weight: 600; }
        .ftn-admin__copy { display: flex; flex-wrap: wrap; gap: 18px 28px; align-items: center; justify-content: space-between; }
        .ftn-admin__copy > div { flex: 1 1 460px; }
        .ftn-admin__copy h2 { margin-bottom: 8px; }
        .ftn-admin__copy p { margin: 0; color: var(--ftn-muted); font-size: 13px; line-height: 1.55; }
        .ftn-admin__copy-form { display: flex; flex-direction: column; gap: 12px; align-items: flex-start; }
        .ftn-inline { display: inline-flex; gap: 10px; align-items: center; font-size: 13px; cursor: pointer; }
        .ftn-admin .ftn-admin__copy-btn { display: inline-flex; gap: 6px; align-items: center; }
        .ftn-admin .ftn-admin__copy-btn .dashicons { font-size: 17px; width: 17px; height: 17px; }
        @media (max-width: 782px) {
            .ftn-admin__head { flex-direction: column; align-items: flex-start; padding: 20px; }
            .ftn-admin__group { padding: 18px 16px; }
            .ftn-admin__bar { justify-content: stretch; }
            .ftn-admin__bar-text { width: 100%; }
        }
    </style>
    <?php
}

/** Walk Elementor element data, calling $fn on every element. */
function ftn_elementor_walk(array $elements, callable $fn) {
    foreach ($elements as $el) {
        $fn($el);
        if (!empty($el['elements']) && is_array($el['elements'])) {
            ftn_elementor_walk($el['elements'], $fn);
        }
    }
}

/**
 * Copy product-page texts from the Elementor "Product Template - <category>" templates.
 * Returns a list of what was filled.
 */
function ftn_import_product_from_elementor($overwrite = false) {
    if (!function_exists('update_field')) {
        return ['ACF is not active'];
    }
    $log = [];
    $templates = get_posts(['post_type' => 'elementor_library', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_elementor_template_type', 'meta_value' => 'single-post']);
    $shared_done = false;
    foreach ($templates as $tpl) {
        $conditions = (array) get_post_meta($tpl->ID, '_elementor_conditions', true);
        $term_id = 0;
        foreach ($conditions as $c) {
            if (preg_match('#^include/singular/in_categories/(\d+)$#', (string) $c, $m)) {
                $term_id = (int) $m[1];
            }
        }
        $term = $term_id ? get_term($term_id, 'categories') : null;
        if (!$term || is_wp_error($term)) {
            continue;
        }
        $data = json_decode((string) get_post_meta($tpl->ID, '_elementor_data', true), true);
        if (!is_array($data) || count($data) < 3) {
            continue;
        }

        // Top-level blocks: [0] title/photo/quote, [1] intro heading+text, [2] specs + image, ...
        $intro_title = $intro_text = '';
        ftn_elementor_walk([$data[1]], function ($el) use (&$intro_title, &$intro_text) {
            if (($el['widgetType'] ?? '') === 'heading' && $intro_title === '') $intro_title = trim((string) ($el['settings']['title'] ?? ''));
            if (($el['widgetType'] ?? '') === 'text-editor' && $intro_text === '') $intro_text = trim(wp_strip_all_tags((string) ($el['settings']['editor'] ?? '')));
        });
        $image_id = (int) ($data[2]['elements'][1]['settings']['background_image']['id'] ?? 0);
        $has_alert = false;
        $alert = [];
        ftn_elementor_walk([$data[0]], function ($el) use (&$has_alert, &$alert) {
            if (($el['widgetType'] ?? '') === 'alert') { $has_alert = true; $alert = $el['settings']; }
        });

        $acf_term = 'categories_' . $term->term_id;
        foreach (['ftn_pp_intro_title' => $intro_title, 'ftn_pp_intro_text' => $intro_text, 'ftn_pp_intro_image' => $image_id ?: '', 'ftn_pp_natural_note' => $has_alert ? 1 : 0] as $field => $value) {
            ftn_import_set($field, $value, $overwrite, $log, $acf_term, $term->name);
        }
        if ($has_alert) {
            ftn_import_set('ftn_pp_natural_title', trim((string) ($alert['alert_title'] ?? '')), $overwrite, $log);
            ftn_import_set('ftn_pp_natural_text', trim((string) ($alert['alert_description'] ?? '')), $overwrite, $log);
        }

        // Shared blocks: take them once, from the first template.
        if (!$shared_done) {
            $shared_done = true;
            $quote = $related_title = $related_text = $sol_title = $sol_text = $faq_title = $specs_title = $more_label = '';
            $related_count = 0;
            $has_grid = $has_form = $has_news = false;
            $cards = [];
            $headings = [];
            ftn_elementor_walk($data, function ($el) use (&$quote, &$cards, &$headings, &$faq_title, &$specs_title, &$more_label, &$related_count, &$has_grid, &$has_form, &$has_news) {
                $w = $el['widgetType'] ?? '';
                $s = $el['settings'] ?? [];
                if ($w === 'shortcode') {
                    $code = (string) ($s['shortcode'] ?? '');
                    if (preg_match('#\[product_specifications[^\]]*title="([^"]*)"#', $code, $m)) $specs_title = trim($m[1]);
                    if (strpos($code, 'floors_booking_form_light') !== false) $has_form = true;
                    if (strpos($code, 'floors_newsletter_cta') !== false) $has_news = true;
                }
                if ($w === 'loop-grid') {
                    $has_grid = true;
                    $more_label = trim((string) ($s['text'] ?? ''));
                    $related_count = (int) ($s['posts_per_page'] ?? 0) ?: 6; // 6 = Elementor's own default for this grid
                }
                if ($w === 'icon-box' && $quote === '') $quote = trim((string) ($s['description_text'] ?? ''));
                if ($w === 'ft_acf_faq_toggle' && $faq_title === '') $faq_title = trim((string) ($s['main_title'] ?? ''));
                if ($w === 'call-to-action') {
                    $cards[] = ['title' => (string) ($s['title'] ?? ''), 'text' => (string) ($s['description'] ?? ''), 'button' => (string) ($s['button'] ?? ''), 'link' => (string) ($s['link']['url'] ?? ''), 'image' => (int) ($s['bg_image']['id'] ?? 0)];
                }
                if ($w === 'heading' || $w === 'text-editor') $headings[] = [$w, trim(wp_strip_all_tags((string) ($s['title'] ?? $s['editor'] ?? '')))];
            });
            // Heading/text pairs after the intro: "You May Also Love" + text, then "Flooring Solutions..." + text.
            foreach ($headings as $i => $h) {
                if ($h[0] === 'heading' && stripos($h[1], 'also love') !== false) { $related_title = $h[1]; $related_text = $headings[$i + 1][1] ?? ''; }
                if ($h[0] === 'heading' && stripos($h[1], 'flooring solutions') !== false) { $sol_title = $h[1]; $sol_text = $headings[$i + 1][1] ?? ''; }
            }
            ftn_import_set('ftn_pp_quote_text', $quote, $overwrite, $log);
            ftn_import_set('ftn_pp_specs_title', $specs_title, $overwrite, $log);
            ftn_import_set('ftn_pp_form_show', $has_form ? 1 : 0, $overwrite, $log);
            ftn_import_set('ftn_pp_faq_title', $faq_title, $overwrite, $log);
            ftn_import_set('ftn_pp_related_show', $has_grid ? 1 : 0, $overwrite, $log);
            ftn_import_set('ftn_pp_related_count', $related_count ?: '', $overwrite, $log);
            ftn_import_set('ftn_pp_related_title', $related_title, $overwrite, $log);
            ftn_import_set('ftn_pp_related_text', $related_text, $overwrite, $log);
            ftn_import_set('ftn_pp_more_label', $more_label, $overwrite, $log);
            ftn_import_set('ftn_pp_solutions_show', $cards ? 1 : 0, $overwrite, $log);
            ftn_import_set('ftn_pp_solutions_title', $sol_title, $overwrite, $log);
            ftn_import_set('ftn_pp_solutions_text', $sol_text, $overwrite, $log);
            ftn_import_set('ftn_pp_newsletter_show', $has_news ? 1 : 0, $overwrite, $log);
            if ($cards && ($overwrite || !get_field('ftn_pp_cards', FTN_PP_OPTIONS))) {
                update_field('ftn_pp_cards', $cards, FTN_PP_OPTIONS);
                $log[] = count($cards) . ' category cards';
            }
        }
    }
    return $log;
}

/**
 * Copy category-page texts from the Elementor "Product Category Style - <category>" templates.
 */
function ftn_import_categories_from_elementor($overwrite = false) {
    if (!function_exists('update_field')) {
        return ['ACF is not active'];
    }
    $log = [];
    $templates = get_posts(['post_type' => 'elementor_library', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_elementor_template_type', 'meta_value' => 'archive']);
    foreach ($templates as $tpl) {
        $term_id = 0;
        foreach ((array) get_post_meta($tpl->ID, '_elementor_conditions', true) as $c) {
            if (preg_match('#^include/archive/categories/(\d+)$#', (string) $c, $m)) {
                $term_id = (int) $m[1];
            }
        }
        $term = $term_id ? get_term($term_id, 'categories') : null;
        $data = json_decode((string) get_post_meta($tpl->ID, '_elementor_data', true), true);
        if (!$term || is_wp_error($term) || !is_array($data) || count($data) < 2) {
            continue;
        }
        $find_title = $find_text = '';
        ftn_elementor_walk([$data[1]], function ($el) use (&$find_title, &$find_text) {
            if (($el['widgetType'] ?? '') === 'heading' && $find_title === '') $find_title = trim((string) ($el['settings']['title'] ?? ''));
            if (($el['widgetType'] ?? '') === 'text-editor' && $find_text === '') $find_text = trim(wp_strip_all_tags((string) ($el['settings']['editor'] ?? '')));
        });
        $explore = $arrow = '';
        $has_form = false;
        ftn_elementor_walk([$data[0]], function ($el) use (&$explore, &$arrow, &$has_form, $term) {
            $w = $el['widgetType'] ?? '';
            $s = $el['settings'] ?? [];
            if ($w === 'hotspot' && !$arrow) $arrow = (int) ($s['image']['id'] ?? 0);
            if ($w === 'shortcode' && strpos((string) ($s['shortcode'] ?? ''), 'floors_booking_form_light') !== false) $has_form = true;
            // "Explore Our <category> Collection": Elementor builds it from the category name plus text before/after.
            $tag = (string) ($s['__dynamic__']['title'] ?? '');
            if ($w === 'heading' && $explore === '' && strpos($tag, 'archive-title') !== false && preg_match('#settings="([^"]*)"#', $tag, $m)) {
                $opt = json_decode(urldecode($m[1]), true) ?: [];
                $explore = trim(preg_replace('/\s+/', ' ', ($opt['before'] ?? '') . $term->name . ($opt['after'] ?? '')));
            }
        });
        $values = [
            'ftn_cat_hero_image' => (int) ($data[0]['settings']['background_image']['id'] ?? 0) ?: '',
            'ftn_cat_arrow_image' => $arrow ?: '',
            'ftn_cat_explore_title' => $explore,
            'ftn_cat_form_show' => $has_form ? 1 : 0,
            'ftn_cat_find_title' => $find_title,
            'ftn_cat_find_text' => $find_text,
            'ftn_cat_newsletter' => strpos(wp_json_encode($data), 'floors_newsletter_cta') !== false ? 1 : 0,
        ];
        foreach ($values as $field => $value) {
            ftn_import_set($field, $value, $overwrite, $log, 'categories_' . $term->term_id, $term->name);
        }
    }
    return $log;
}

/** Fill one field from Elementor. A field already saved (even as Hide / 0) is kept unless $overwrite. */
function ftn_import_set($field, $value, $overwrite, array &$log, $where = FTN_PP_OPTIONS, $label = '') {
    if ($value === '' || $value === null) {
        return;
    }
    $current = get_field($field, $where, false);
    if (!$overwrite && $current !== null && $current !== '' && $current !== false && $current !== []) {
        return;
    }
    update_field($field, $value, $where);
    $log[] = ($label !== '' ? $label . ': ' : '') . $field;
}

/** Every "copy from Elementor" step, in one go. */
function ftn_import_all($overwrite = false) {
    return array_merge(
        ftn_import_product_from_elementor($overwrite),
        ftn_import_categories_from_elementor($overwrite),
        ftn_import_text_pages_from_elementor($overwrite),
        ftn_import_404_from_elementor($overwrite),
        ftn_import_generated_fields_from_elementor($overwrite),
        ftn_import_blog_from_elementor($overwrite)
    );
}

/** Published Elementor templates of one type. */
function ftn_elementor_templates($type) {
    return get_posts(['post_type' => 'elementor_library', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_elementor_template_type', 'meta_value' => $type]);
}

/** A link from Elementor as a path on this site (/contact/), so it keeps working on every copy of the site. */
function ftn_local_path($url) {
    $url = trim((string) $url);
    if ($url === '' || $url[0] === '/' || $url[0] === '#') {
        return $url;
    }
    $p = wp_parse_url($url);
    if (!empty($p['host']) && !in_array($p['host'], ['localhost', wp_parse_url(home_url(), PHP_URL_HOST), 'floorstoday.ca', 'www.floorstoday.ca'], true)) {
        return $url; // another site: keep as is
    }
    $path = $p['path'] ?? '/';
    $home = rtrim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
    foreach (array_filter([$home, '/floortoday']) as $prefix) {
        if ($prefix !== '' && strpos($path, $prefix . '/') === 0) {
            $path = substr($path, strlen($prefix));
            break;
        }
    }
    return ($path ?: '/') . (isset($p['query']) ? '?' . $p['query'] : '') . (isset($p['fragment']) ? '#' . $p['fragment'] : '');
}

/** Text pages: the pages the Elementor "Standard Pages" template is used on get "Use the text page layout". */
function ftn_import_text_pages_from_elementor($overwrite = false) {
    $log = [];
    foreach (ftn_elementor_templates('single-page') as $tpl) {
        $has_news = strpos((string) get_post_meta($tpl->ID, '_elementor_data', true), 'floors_newsletter_cta') !== false;
        foreach ((array) get_post_meta($tpl->ID, '_elementor_conditions', true) as $c) {
            if (!preg_match('#^include/singular/page/(\d+)$#', (string) $c, $m)) {
                continue;
            }
            $page = get_post((int) $m[1]);
            if (!$page || $page->post_type !== 'page' || get_post_meta($page->ID, '_elementor_edit_mode', true) === 'builder') {
                continue; // missing page, or one with its own Elementor design
            }
            ftn_import_set('ftn_text_layout', 1, $overwrite, $log, $page->ID, $page->post_title);
            ftn_import_set('ftn_text_newsletter', $has_news ? 1 : 0, $overwrite, $log, $page->ID, $page->post_title);
        }
    }
    return $log;
}

/** 404 page: heading, text and button from the Elementor "404 Template". */
function ftn_import_404_from_elementor($overwrite = false) {
    $log = [];
    foreach (ftn_elementor_templates('error-404') as $tpl) {
        $data = json_decode((string) get_post_meta($tpl->ID, '_elementor_data', true), true);
        if (!is_array($data)) {
            continue;
        }
        $v = ['ftn_404_title' => '', 'ftn_404_text' => '', 'ftn_404_button' => '', 'ftn_404_link' => ''];
        ftn_elementor_walk($data, function ($el) use (&$v) {
            $w = $el['widgetType'] ?? '';
            $s = $el['settings'] ?? [];
            if ($w === 'heading' && $v['ftn_404_title'] === '') $v['ftn_404_title'] = trim((string) ($s['title'] ?? ''));
            if ($w === 'text-editor' && $v['ftn_404_text'] === '') $v['ftn_404_text'] = trim((string) ($s['editor'] ?? ''));
            if ($w === 'button' && $v['ftn_404_button'] === '') {
                $v['ftn_404_button'] = trim((string) ($s['text'] ?? ''));
                $v['ftn_404_link'] = ftn_local_path($s['link']['url'] ?? '');
            }
        });
        foreach ($v as $field => $value) {
            ftn_import_set($field, $value, $overwrite, $log, 'ft_404_page', '404');
        }
        break; // one 404 page
    }
    return $log;
}

/** Page fields made from texts typed into a page's Elementor design: copy that wording in (see generated-fields.php). */
function ftn_import_generated_fields_from_elementor($overwrite = false) {
    $log = [];
    if (!is_readable(FT_NATIVE_DIR . '/generated-fields.php')) {
        return $log;
    }
    foreach ((array) include FT_NATIVE_DIR . '/generated-fields.php' as $page) {
        $data = json_decode((string) get_post_meta((int) $page['page'], '_elementor_data', true), true);
        if (!is_array($data)) {
            continue;
        }
        $by_id = [];
        ftn_elementor_walk($data, function ($el) use (&$by_id) { $by_id[$el['id'] ?? ''] = $el['settings'] ?? []; });
        foreach ($page['fields'] as $f) {
            $value = $by_id[$f['element']][$f['setting']] ?? '';
            ftn_import_set($f['name'], is_string($value) ? trim($value) : '', $overwrite, $log, !empty($page['options']) ? $page['options'] : (int) $page['page'], $page['title']);
        }
    }
    return $log;
}

/** Posts > Blog Layout: the "Read more" label of the post cards and the "Load more" button of the post grid. */
function ftn_import_blog_from_elementor($overwrite = false) {
    $log = [];
    $read_more = $load_more = '';
    $docs = array_merge(ftn_elementor_templates('archive'), ftn_elementor_templates('single-post'), get_posts(['post_type' => 'page', 'name' => 'blog', 'numberposts' => 1]));
    foreach ($docs as $doc) {
        $data = json_decode((string) get_post_meta($doc->ID, '_elementor_data', true), true);
        if (!is_array($data)) {
            continue;
        }
        ftn_elementor_walk($data, function ($el) use (&$read_more, &$load_more) {
            $w = $el['widgetType'] ?? '';
            $s = $el['settings'] ?? [];
            if ($w === 'posts' && $read_more === '') $read_more = trim((string) ($s['cards_read_more_text'] ?? ''));
            if ($w === 'loop-grid' && $load_more === '' && ($s['pagination_type'] ?? '') !== '') $load_more = trim((string) ($s['text'] ?? ''));
        });
    }
    ftn_import_set('ftn_blog_card_read_more', $read_more, $overwrite, $log, 'ft_blog_layout', 'Blog');
    ftn_import_set('ftn_blog_load_more', $load_more, $overwrite, $log, 'ft_blog_layout', 'Blog');
    return $log;
}

/**
 * Pages with their own native template never print the big editor's text (it is the old
 * Elementor copy). Hide the editor there so nobody edits text that never shows on the page.
 * The stored text is kept, not deleted.
 */
add_action('load-post.php', function () {
    $page = get_post((int) ($_GET['post'] ?? 0));
    if (!$page || $page->post_type !== 'page') {
        return;
    }
    $part = 'page-' . $page->post_name;
    if (!is_readable(FT_NATIVE_DIR . '/templates/' . $part . '.php') || !ft_native_is_on($part)) {
        return;
    }
    remove_post_type_support('page', 'editor');
    add_action('edit_form_after_title', function () {
        echo '<div class="notice notice-info inline" style="margin:15px 0"><p><strong>This page uses its own layout.</strong> '
            . 'Edit its text, FAQs and images in the sections below (Hero, Process, FAQs and the other tabs). '
            . 'The old text editor is hidden because nothing in it shows on the page.</p></div>';
    });
});
