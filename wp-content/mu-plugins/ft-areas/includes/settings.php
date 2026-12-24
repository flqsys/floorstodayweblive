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

    $field = function ($key, $label, $help = '', $type = 'text') use ($s, $opt) {
        $id = 'ftar-' . $key;
        echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
        if ($type === 'textarea') {
            echo '<textarea class="large-text" rows="3" id="' . esc_attr($id) . '" name="' . esc_attr($opt . '[' . $key . ']') . '">' . esc_textarea($s[$key]) . '</textarea>';
        } else {
            echo '<input class="regular-text" type="text" id="' . esc_attr($id) . '" name="' . esc_attr($opt . '[' . $key . ']') . '" value="' . esc_attr($s[$key]) . '">';
        }
        if ($help !== '') {
            echo '<p class="description">' . wp_kses($help, ['code' => [], 'a' => ['href' => true]]) . '</p>';
        }
        echo '</td></tr>';
    };
    ?>
    <div class="wrap ftar-admin">
      <h1>Postal Code Router &amp; Settings</h1>
      <p>These settings apply to <a href="<?php echo esc_url(ft_areas_hub_url()); ?>" target="_blank" rel="noopener">/areas/</a> and every city page. City pages are added under <a href="<?php echo esc_url(admin_url('post-new.php?post_type=' . FT_AREAS_CPT)); ?>">Areas &gt; Add City</a>.</p>

      <form method="post" action="options.php">
        <?php settings_fields('ft_areas_settings_group'); ?>

        <h2>Main defaults</h2>
        <table class="form-table" role="presentation">
          <?php
          $field('phone', 'Main phone number', 'Used on every Areas page unless a city sets its own.');
          $field('coupon_headline', 'Coupon headline');
          $field('coupon_text', 'Coupon text', '', 'textarea');
          $field('coupon_terms', 'Coupon terms', 'Short terms under the coupon text. Links can be written as HTML, for example <code>&lt;a href="/terms-of-use/"&gt;Terms of Use&lt;/a&gt;</code>.', 'textarea');
          ?>
        </table>

        <h2>/areas/ hub page</h2>
        <table class="form-table" role="presentation">
          <?php
          $field('hub_title', 'Page heading (H1)');
          $field('hub_intro', 'Intro text', '', 'textarea');
          $field('hub_cta', 'Button text');
          $field('hub_bottom_heading', 'Bottom section heading');
          $field('hub_seo_title', 'SEO title');
          $field('hub_meta', 'Meta description', '', 'textarea');
          ?>
        </table>

        <h2>Form endpoints</h2>
        <table class="form-table" role="presentation">
          <?php
          $field('lead_endpoint', 'Estimate form sends to', 'Leave empty to use the site’s lead inbox: <code>' . esc_html(rest_url('floors-today/v1/inbox-leads')) . '</code> (leads then follow the normal email notification and CRM sync).');
          $field('lead_source', 'Lead source name', 'Shown as the lead’s Source in the inbox and CRM. The city is added after it, for example “Areas page estimate form (Ottawa)”.');
          $field('newsletter_endpoint', 'Coupon form sends to', 'Leave empty to use the site’s newsletter sign-up: <code>' . esc_html(rest_url('floors-integrations/v1/newsletter')) . '</code> (Sendy list and CRM subscribers).');
          $field('coupon_source', 'Coupon source name');
          ?>
        </table>

        <h2>Extra covered cities</h2>
        <p class="description" style="max-width:820px">Cities we visit that don’t have their own page yet. Their postal codes go into the router: visitors are told we cover them and can book from the page they’re on. Add a web address only if the city has a page somewhere else. Postal codes: 2 characters for a whole area (<code>L8</code>), 3 characters (<code>L8P</code>) or a range (<code>L8A-L8Z</code>), comma-separated.</p>
        <table class="widefat striped ftar-extra" style="max-width:1100px">
          <thead><tr><th style="width:22%">City</th><th style="width:20%">Region</th><th>Postal codes</th><th style="width:22%">Page address (optional)</th><th style="width:70px"></th></tr></thead>
          <tbody data-ftar-rows>
            <?php foreach ($extra as $i => $row) : ?>
              <tr>
                <td><input type="text" class="widefat" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][name]'); ?>" value="<?php echo esc_attr($row['name']); ?>" placeholder="Hamilton"></td>
                <td>
                  <select class="widefat" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][region]'); ?>">
                    <option value="">—</option>
                    <?php foreach ($regions as $rk => $rl) : ?>
                      <option value="<?php echo esc_attr($rk); ?>"<?php selected($row['region'], $rk); ?>><?php echo esc_html($rl); ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td><input type="text" class="widefat" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][codes]'); ?>" value="<?php echo esc_attr($row['codes']); ?>" placeholder="L8, L9A-L9C"></td>
                <td><input type="text" class="widefat" name="<?php echo esc_attr($opt . '[extra_cities][' . $i . '][url]'); ?>" value="<?php echo esc_attr($row['url']); ?>" placeholder="(books on the current page)"></td>
                <td><button type="button" class="button-link-delete" data-ftar-remove>Remove</button></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p><button type="button" class="button" data-ftar-add>Add a city</button></p>

        <?php submit_button('Save settings'); ?>
      </form>

      <hr>
      <h2>Test a postal code</h2>
      <p>Checks the same router the website uses (<code><?php echo esc_html(rest_url('ft-areas/v1/lookup')); ?>?postal=…</code>).</p>
      <p>
        <input type="text" id="ftar-test" class="regular-text" placeholder="L8P 1A1" style="max-width:160px">
        <select id="ftar-test-city">
          <option value="">from the /areas/ hub</option>
          <?php foreach ($map['cities'] as $c) : if ($c['id']) : ?>
            <option value="<?php echo esc_attr($c['slug']); ?>">from the <?php echo esc_html($c['name']); ?> page</option>
          <?php endif; endforeach; ?>
        </select>
        <button type="button" class="button" id="ftar-test-btn">Check</button>
      </p>
      <pre id="ftar-test-out" style="max-width:820px;white-space:pre-wrap;background:#fff;border:1px solid #dcdcde;padding:12px;display:none"></pre>

      <h2>Master router table</h2>
      <p><?php echo esc_html(sprintf('%d cities, %d postal codes, %d 2-character prefixes. Built from published, active city pages first (in their Order), then the extra cities above.', count($map['cities']), count($map['fsa']), count($map['prefix']))); ?></p>

      <?php if ($map['conflicts']) : ?>
        <div class="notice notice-warning inline"><p><strong>Postal codes claimed by more than one city.</strong> The first city keeps the code. Remove it from the other city to clear this.</p>
          <ul style="list-style:disc;margin-left:20px">
            <?php foreach ($map['conflicts'] as $c) : ?>
              <li><?php echo esc_html($c['code'] . ': kept by ' . $c['kept'] . ', also listed by ' . $c['other']); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <table class="widefat striped" style="max-width:1100px">
        <thead><tr><th>Code</th><th>City</th><th>Neighbourhood</th><th>Region</th><th>Goes to</th><th>From</th></tr></thead>
        <tbody>
          <?php if (!$map['rows']) : ?>
            <tr><td colspan="6">No postal codes yet. Add codes to a published city page or to the extra cities above.</td></tr>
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
              <td><?php echo $c['url'] ? '<a href="' . esc_url($c['url']) . '" target="_blank" rel="noopener">' . esc_html(wp_make_link_relative($c['url'])) . '</a>' : 'Booking form on the current page'; ?></td>
              <td><?php echo esc_html($r['source'] === 'page' ? 'City page' : 'Extra city'); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <script>
    (function () {
      var body = document.querySelector('[data-ftar-rows]');
      document.querySelector('[data-ftar-add]').addEventListener('click', function () {
        var rows = body.querySelectorAll('tr');
        var clone = rows[rows.length - 1].cloneNode(true);
        var n = rows.length;
        clone.querySelectorAll('input, select').forEach(function (el) {
          el.name = el.name.replace(/\[extra_cities\]\[\d+\]/, '[extra_cities][' + n + ']');
          el.value = '';
        });
        body.appendChild(clone);
        clone.querySelector('input').focus();
      });
      body.addEventListener('click', function (e) {
        if (!e.target.matches('[data-ftar-remove]')) return;
        var tr = e.target.closest('tr');
        if (body.querySelectorAll('tr').length > 1) { tr.remove(); } else { tr.querySelectorAll('input, select').forEach(function (el) { el.value = ''; }); }
      });
      var btn = document.getElementById('ftar-test-btn');
      var out = document.getElementById('ftar-test-out');
      var run = function () {
        var url = <?php echo wp_json_encode(rest_url('ft-areas/v1/lookup')); ?> + '?postal=' + encodeURIComponent(document.getElementById('ftar-test').value) + '&city=' + encodeURIComponent(document.getElementById('ftar-test-city').value);
        fetch(url).then(function (r) { return r.json(); }).then(function (d) {
          out.style.display = 'block';
          out.textContent = (d.message || '') + '\n\n' + JSON.stringify(d, null, 2);
        });
      };
      btn.addEventListener('click', run);
      document.getElementById('ftar-test').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); run(); } });
    })();
    </script>
    <?php
}
