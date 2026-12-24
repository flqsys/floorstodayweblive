<?php
/**
 * Areas > Postal Code Router & Settings
 * Main phone, coupon wording, /areas/ hub text, form endpoints, extra covered cities, and the live router table.
 */

if (!defined('ABSPATH')) {
    exit;
}

const FT_AREAS_SETTINGS_SLUG = 'ft-areas-settings';

add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=' . FT_AREAS_CPT,
        'Postal Code Router & Settings',
        'Postal Code Router & Settings',
        'manage_options',
        FT_AREAS_SETTINGS_SLUG,
        'ft_areas_settings_page'
    );
});

add_action('admin_init', function () {
    register_setting('ft_areas_settings_group', FT_AREAS_OPTION, [
        'type'              => 'array',
        'sanitize_callback' => 'ft_areas_sanitize_settings',
        'default'           => [],
    ]);
});

function ft_areas_sanitize_settings($input) {
    $input = is_array($input) ? $input : [];
    $defaults = ft_areas_default_settings();
    $out = [];

    foreach (['phone', 'coupon_headline', 'hub_seo_title', 'hub_title', 'hub_cta', 'hub_bottom_heading', 'lead_source', 'coupon_source'] as $key) {
        $value = sanitize_text_field(wp_unslash($input[$key] ?? ''));
        $out[$key] = $value !== '' ? $value : $defaults[$key];
    }
    foreach (['hub_meta', 'hub_intro', 'coupon_text'] as $key) {
        $value = sanitize_textarea_field(wp_unslash($input[$key] ?? ''));
        $out[$key] = $value !== '' ? $value : $defaults[$key];
    }
    $out['coupon_terms'] = wp_kses(wp_unslash($input['coupon_terms'] ?? ''), ['a' => ['href' => true, 'target' => true, 'rel' => true], 'strong' => [], 'em' => []]);

    foreach (['lead_endpoint', 'newsletter_endpoint'] as $key) {
        $value = trim(wp_unslash($input[$key] ?? ''));
        // A site path (/wp-json/...) or a full https address.
        $out[$key] = $value === '' ? '' : (str_starts_with($value, '/') ? '/' . ltrim(sanitize_text_field($value), '/') : esc_url_raw($value, ['https', 'http']));
    }

    $out['extra_cities'] = [];
    $regions = ft_areas_regions();
    foreach ((array) ($input['extra_cities'] ?? []) as $row) {
        $name = sanitize_text_field(wp_unslash($row['name'] ?? ''));
        if ($name === '') {
            continue;
        }
        $region = sanitize_key($row['region'] ?? '');
        $url = trim(wp_unslash($row['url'] ?? ''));
        $out['extra_cities'][] = [
            'name'   => $name,
            'region' => isset($regions[$region]) ? $region : '',
            'codes'  => implode(', ', ft_areas_split_codes(wp_unslash($row['codes'] ?? ''), 'prefix')),
            'url'    => $url === '' ? '' : (str_starts_with($url, '/') ? '/' . ltrim(sanitize_text_field($url), '/') : esc_url_raw($url)),
        ];
    }

    ft_areas_router_flush();
    return $out;
}

/* Same admin look as the Homepage settings page. */
add_action('admin_enqueue_scripts', function ($hook) {
    if (!str_contains((string) $hook, FT_AREAS_SETTINGS_SLUG)) {
        return;
    }
    $css = FT_AREAS_DIR . '/assets/ft-areas-admin.css';
    wp_enqueue_style('ft-areas-admin', FT_AREAS_URL . '/assets/ft-areas-admin.css', [], (string) @filemtime($css));
    wp_add_inline_style('ft-areas-admin', '
        .ftar-admin .ftar-extra { table-layout: fixed; width: 100%; }
        .ftar-admin .ftar-extra th, .ftar-admin .ftar-extra td { padding: 10px 8px; vertical-align: top; }
        .ftar-admin .ftar-extra input, .ftar-admin .ftar-extra select, .ftar-admin .ftar-extra textarea { width: 100% !important; min-width: 0 !important; max-width: 100% !important; box-sizing: border-box; }
        .ftar-admin .ftar-extra textarea.ftar-codes { display: block; min-height: 40px !important; height: auto; padding: 9px 12px; line-height: 1.5; resize: vertical; overflow: hidden; font-family: inherit; }
        .ftar-admin .ftar-extra .ftar-count { display: block; margin-top: 4px; font-size: 12px; color: #5b6b7c; }
        .ftar-admin .ftar-extra td:last-child { text-align: right; }
        .ftar-admin .ftar-extra .button-link-delete { margin-top: 10px; padding: 0; color: #b32d2e; white-space: nowrap; }
        .ftar-admin .ftar-test-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }
        .ftar-admin .ftar-test-out { margin: 12px 0 0; padding: 12px 14px; border-radius: 8px; background: #f8fafc; border: 1px solid #d9e2ea; font-size: 13px; white-space: pre-wrap; }
        .ftar-admin .ftar-test-out.is-ok { background: #f0fdf4; border-color: #bbf7d0; }
        .ftar-admin .ftar-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .ftar-admin .ftar-stats div { padding: 14px; border: 1px solid #d9e2ea; border-radius: 8px; background: #f8fafc; }
        .ftar-admin .ftar-stats strong { display: block; font-size: 22px; line-height: 1.2; color: #155f99; }
        .ftar-admin .ftar-stats span { font-size: 12.5px; color: #5b6b7c; }
        .ftar-admin .ftar-router { max-height: 520px; overflow: auto; border: 1px solid #d9e2ea; border-radius: 8px; }
        .ftar-admin .ftar-router table { border: 0; }
        .ftar-admin .ftar-router thead th { position: sticky; top: 0; background: #fff; z-index: 1; }
    ');
});

function ft_areas_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $s = ft_areas_settings();
    $opt = FT_AREAS_OPTION;
    $regions = ft_areas_regions();
    $map = ft_areas_router_map(true);
    $extra = $s['extra_cities'] ?: [];
    $extra[] = ['name' => '', 'region' => '', 'codes' => '', 'url' => '']; // one empty row to add a city
    $hub = ft_areas_hub_url();
    $card_open = function ($title, $desc = '') {
        if (function_exists('ft_next_homepage_card_open')) {
            ft_next_homepage_card_open($title, $desc);
            return;
        }
        echo '<section class="ft-next-card"><div class="ft-next-card__head"><h2>' . esc_html($title) . '</h2>' . ($desc !== '' ? '<p class="description" style="margin:4px 0 0;">' . esc_html($desc) . '</p>' : '') . '</div><div class="ft-next-card__body">';
    };
    $card_close = function () {
        echo '</div></section>';
    };
    $input = function ($key, $label, $help = '', $type = 'text') use ($s, $opt) {
        echo '<label>' . esc_html($label);
        if ($type === 'textarea') {
            echo '<textarea rows="3" name="' . esc_attr($opt . '[' . $key . ']') . '">' . esc_textarea($s[$key]) . '</textarea>';
        } else {
            echo '<input type="text" name="' . esc_attr($opt . '[' . $key . ']') . '" value="' . esc_attr($s[$key]) . '">';
        }
        if ($help !== '') {
            echo '<small>' . esc_html($help) . '</small>';
        }
        echo '</label>';
    };
    // Keep values that no longer have a box on this page (saved as they are).
    $keep = ['coupon_headline', 'coupon_text', 'coupon_terms', 'lead_endpoint', 'newsletter_endpoint', 'coupon_source'];
    // Once the Areas page exists, its text and SEO are edited on the page itself (Pages > Areas).
    $hub_page = function_exists('ft_areas_hub_page_id') ? ft_areas_hub_page_id() : 0;
    $hub_edit = $hub_page ? get_edit_post_link($hub_page, 'raw') : '';
    if ($hub_page) {
        $keep = array_merge($keep, ['hub_title', 'hub_intro', 'hub_cta', 'hub_bottom_heading', 'hub_seo_title', 'hub_meta']);
    }
    ?>
    <div class="wrap ft-next-admin ftar-admin">
        <?php if (isset($_GET['settings-updated'])) : ?>
            <div class="notice notice-success is-dismissible"><p>Areas settings saved.</p></div>
        <?php endif; ?>

        <div class="ft-next-hero">
            <div>
                <h1>Areas</h1>
                <p class="ft-next-muted">The /areas/ page, the communities we visit, and the postal code router used on every Areas page.</p>
                <nav class="ft-next-quicknav" aria-label="Areas links">
                    <a href="<?php echo esc_url($hub); ?>" target="_blank" rel="noopener" style="background:#155f99;color:#fff;border-color:#155f99;">&#x1F441; View Areas page</a>
                    <?php if ($hub_edit) : ?><a href="<?php echo esc_url($hub_edit); ?>">&#x270E; Edit Areas page</a><?php endif; ?>
                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=' . FT_AREAS_CPT)); ?>">+ Add a city page</a>
                    <a href="<?php echo esc_url(admin_url('edit.php?post_type=' . FT_AREAS_CPT)); ?>">All city pages</a>
                </nav>
            </div>
        </div>

        <form method="post" action="options.php">
            <?php settings_fields('ft_areas_settings_group'); ?>
            <?php foreach ($keep as $k) : ?>
                <input type="hidden" name="<?php echo esc_attr($opt . '[' . $k . ']'); ?>" value="<?php echo esc_attr($s[$k]); ?>">
            <?php endforeach; ?>

            <div class="ft-next-grid">
                <div>
                    <?php if ($hub_page) : ?>
                        <?php $card_open('Areas page', '/areas/ is now a page under Pages. Every section of it is edited there.'); ?>
                            <p style="margin-top:0">Headings, text, trust points, steps, buttons, the coupon section and the SEO title and description are all on the page edit screen.</p>
                            <p><a class="button button-primary" href="<?php echo esc_url($hub_edit); ?>">Edit the Areas page</a> <a class="button" href="<?php echo esc_url($hub); ?>" target="_blank" rel="noopener">View it</a></p>
                        <?php $card_close(); ?>
                    <?php else : ?>
                    <?php $card_open('Areas page', 'Heading, text and buttons on /areas/.'); ?>
                        <div class="ft-next-field-stack">
                            <?php
                            $input('hub_title', 'Page heading (H1)', 'The words after “in” show in the brand blue.');
                            $input('hub_intro', 'Intro text', '', 'textarea');
                            $input('hub_cta', 'Button text');
                            $input('hub_bottom_heading', 'Bottom section heading');
                            ?>
                        </div>
                    <?php $card_close(); ?>
                    <?php endif; ?>

                    <?php $card_open('Communities we visit', 'Each row is a card on /areas/ and its postal codes go into the router. Cities with their own page are added under Areas > Add a city page.'); ?>
                        <p class="description" style="margin-top:0">Postal codes: 2 characters for a whole area (L8), 3 characters (L8P) or a range (L8A-L8Z), comma-separated. Add a page address only if the city has a page somewhere else; otherwise the card books from /areas/.</p>
                        <table class="widefat striped ft-next-table ftar-extra">
                            <colgroup><col style="width:17%"><col style="width:19%"><col><col style="width:17%"><col style="width:64px"></colgroup>
                            <thead><tr><th>City</th><th>Region</th><th>Postal codes</th><th>Page address (optional)</th><th></th></tr></thead>
                            <tbody data-ftar-rows>
                                <?php foreach ($extra as $i => $row) : ?>
                                    <tr>
                                        <td><input type="text" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][name]'); ?>" value="<?php echo esc_attr($row['name']); ?>" placeholder="Hamilton"></td>
                                        <td>
                                            <select name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][region]'); ?>">
                                                <option value="">—</option>
                                                <?php foreach ($regions as $rk => $rl) : ?>
                                                    <option value="<?php echo esc_attr($rk); ?>"<?php selected($row['region'], $rk); ?>><?php echo esc_html($rl); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td><textarea class="ftar-codes" rows="1" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][codes]'); ?>" placeholder="L8, L9A-L9C"><?php echo esc_textarea($row['codes']); ?></textarea><span class="ftar-count" data-ftar-count></span></td>
                                        <td><input type="text" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][url]'); ?>" value="<?php echo esc_attr($row['url']); ?>" placeholder="(books on /areas/)"></td>
                                        <td><button type="button" class="button-link-delete" data-ftar-remove>Remove</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <p style="margin-bottom:0"><button type="button" class="button" data-ftar-add>+ Add a community</button></p>
                    <?php $card_close(); ?>

                    <?php $card_open('Postal code router', 'Every postal code the website knows, and where it sends the visitor. City pages come first (in their Order), then the communities above.'); ?>
                        <div class="ftar-stats">
                            <div><strong><?php echo esc_html((string) count($map['cities'])); ?></strong><span>Communities</span></div>
                            <div><strong><?php echo esc_html((string) count($map['fsa'])); ?></strong><span>3-character postal codes</span></div>
                            <div><strong><?php echo esc_html((string) count($map['prefix'])); ?></strong><span>2-character areas</span></div>
                        </div>
                        <?php if ($map['conflicts']) : ?>
                            <div class="notice notice-warning inline" style="margin:16px 0 0"><p><strong>Postal codes listed by more than one city.</strong> The first city keeps the code. Remove it from the other city to clear this.</p>
                                <ul style="list-style:disc;margin-left:20px">
                                    <?php foreach ($map['conflicts'] as $c) : ?>
                                        <li><?php echo esc_html($c['code'] . ': kept by ' . $c['kept'] . ', also listed by ' . $c['other']); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="ftar-router" style="margin-top:16px">
                            <table class="widefat striped ft-next-table">
                                <thead><tr><th>Code</th><th>City</th><th>Neighbourhood</th><th>Region</th><th>Goes to</th></tr></thead>
                                <tbody>
                                    <?php if (!$map['rows']) : ?>
                                        <tr><td colspan="5">No postal codes yet. Add codes to a city page or to the communities above.</td></tr>
                                    <?php endif; ?>
                                    <?php
                                    $rows = $map['rows'];
                                    usort($rows, function ($a, $b) { return strcmp($a['code'], $b['code']); });
                                    foreach ($rows as $r) :
                                        $c = $map['cities'][$r['city']];
                                        ?>
                                        <tr>
                                            <td><code><?php echo esc_html($r['code']); ?></code><?php echo strlen($r['code']) === 2 ? ' <span class="description">(all ' . esc_html($r['code']) . '_)</span>' : ''; ?></td>
                                            <td><?php echo $c['id'] ? '<a href="' . esc_url(get_edit_post_link($c['id'])) . '">' . esc_html($c['name']) . '</a>' : esc_html($c['name']); ?></td>
                                            <td><?php echo esc_html($r['hood'] ?: '—'); ?></td>
                                            <td><?php echo esc_html($c['regionLabel'] ?: '—'); ?></td>
                                            <td><?php echo $c['url'] ? '<a href="' . esc_url($c['url']) . '" target="_blank" rel="noopener">' . esc_html(wp_make_link_relative($c['url'])) . '</a>' : 'Booking form on the page'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php $card_close(); ?>
                </div>

                <aside class="ft-next-sidebar">
                    <?php if (!$hub_page) : ?>
                    <?php $card_open('Areas SEO'); ?>
                        <div class="ft-next-field-stack">
                            <?php
                            $input('hub_seo_title', 'SEO title', 'Recommended: 50-60 characters.');
                            $input('hub_meta', 'Meta description', 'Recommended: 140-160 characters.', 'textarea');
                            ?>
                        </div>
                    <?php $card_close(); ?>
                    <?php endif; ?>

                    <?php $card_open('Phone & leads'); ?>
                        <div class="ft-next-field-stack">
                            <?php
                            $input('phone', 'Main phone number', 'Used on every Areas page unless a city sets its own.');
                            $input('lead_source', 'Lead source name', 'Source shown in the inbox and CRM. The city is added after it, e.g. “Areas page estimate form (Ottawa)”.');
                            ?>
                            <p class="description" style="margin:0">The estimate form is the homepage booking form and the coupon is the site newsletter form, so they follow the Homepage settings.</p>
                        </div>
                    <?php $card_close(); ?>

                    <?php $card_open('Test a postal code', 'Uses the same router as the website.'); ?>
                        <div class="ft-next-field-stack">
                            <div class="ftar-test-row">
                                <input type="text" id="ftar-test" placeholder="L8P 1A1" aria-label="Postal code">
                                <button type="button" class="button" id="ftar-test-btn">Check</button>
                            </div>
                            <label>Checked from
                                <select id="ftar-test-city">
                                    <option value="">the /areas/ page</option>
                                    <?php foreach ($map['cities'] as $c) : if ($c['id']) : ?>
                                        <option value="<?php echo esc_attr($c['slug']); ?>">the <?php echo esc_html($c['name']); ?> page</option>
                                    <?php endif; endforeach; ?>
                                </select>
                            </label>
                        </div>
                        <div id="ftar-test-out" class="ftar-test-out" hidden></div>
                    <?php $card_close(); ?>
                </aside>
            </div>

            <div class="ft-next-actions">
                <a class="button" href="<?php echo esc_url($hub); ?>" target="_blank" rel="noopener">View Areas page</a>
                <?php submit_button('Save Settings', 'primary', 'submit', false); ?>
            </div>
        </form>
    </div>

    <script>
    (function () {
      var body = document.querySelector('[data-ftar-rows]');
      /* Postal codes box: grows to show every code, with a count under it. */
      var fitCodes = function (ta) {
        if (!ta) return;
        ta.style.height = 'auto';
        ta.style.height = (ta.scrollHeight + 2) + 'px';
        var count = ta.parentNode.querySelector('[data-ftar-count]');
        if (count) {
          var n = ta.value.split(/[\s,]+/).filter(function (c) { return c !== ''; }).length;
          count.textContent = n ? n + (n === 1 ? ' code' : ' codes') : '';
        }
      };
      body.querySelectorAll('.ftar-codes').forEach(fitCodes);
      body.addEventListener('input', function (e) { if (e.target.classList.contains('ftar-codes')) fitCodes(e.target); });
      window.addEventListener('resize', function () { body.querySelectorAll('.ftar-codes').forEach(fitCodes); });
      document.querySelector('[data-ftar-add]').addEventListener('click', function () {
        var rows = body.querySelectorAll('tr');
        var clone = rows[rows.length - 1].cloneNode(true);
        var n = rows.length;
        clone.querySelectorAll('input, select, textarea').forEach(function (el) {
          el.name = el.name.replace(/\[extra_cities\]\[\d+\]/, '[extra_cities][' + n + ']');
          el.value = '';
        });
        body.appendChild(clone);
        fitCodes(clone.querySelector('.ftar-codes'));
        clone.querySelector('input').focus();
      });
      body.addEventListener('click', function (e) {
        if (!e.target.matches('[data-ftar-remove]')) return;
        var tr = e.target.closest('tr');
        if (body.querySelectorAll('tr').length > 1) { tr.remove(); } else { tr.querySelectorAll('input, select, textarea').forEach(function (el) { el.value = ''; }); fitCodes(tr.querySelector('.ftar-codes')); }
      });
      var out = document.getElementById('ftar-test-out');
      var input = document.getElementById('ftar-test');
      var run = function () {
        var url = <?php echo wp_json_encode(rest_url('ft-areas/v1/lookup')); ?> + '?postal=' + encodeURIComponent(input.value) + '&city=' + encodeURIComponent(document.getElementById('ftar-test-city').value);
        fetch(url).then(function (r) { return r.json(); }).then(function (d) {
          out.hidden = false;
          out.classList.toggle('is-ok', !!d.covered);
          var where = d.match ? '\n\nCity: ' + d.match.city + (d.match.neighbourhood ? ' (' + d.match.neighbourhood + ')' : '') + '\nResult: ' + d.relation : '';
          out.textContent = (d.message || '') + where;
        });
      };
      document.getElementById('ftar-test-btn').addEventListener('click', run);
      input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); run(); } });
    })();
    </script>
    <?php
}
