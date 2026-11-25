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
            update_option(FT_NATIVE_OPTION, $on, true);
            $notice = 'Saved.';
        } elseif ($_POST['ftn_action'] === 'import') {
            $log = array_merge(ftn_import_product_from_elementor(!empty($_POST['ftn_overwrite'])), ftn_import_categories_from_elementor(!empty($_POST['ftn_overwrite'])));
            $notice = 'Copied from Elementor: ' . ($log ? implode('; ', $log) : 'nothing to copy (fields already filled)') . '.';
        }
    }
    $on = get_option(FT_NATIVE_OPTION, []);
    $sample = get_posts(['post_type' => 'our-products', 'numberposts' => 1, 'post_status' => 'publish']);
    ?>
    <div class="wrap">
        <h1>Native Pages</h1>
        <p>Pages switched on here are built by the theme's own templates instead of Elementor: faster, and the layout can't be broken by accident.
            Switch a part off again to go straight back to the Elementor version.</p>
        <?php if ($notice) : ?><div class="notice notice-success"><p><?php echo esc_html($notice); ?></p></div><?php endif; ?>

        <form method="post">
            <?php wp_nonce_field('ftn_native_pages'); ?>
            <table class="form-table" role="presentation">
                <?php foreach (ft_native_parts() as $part => $label) : ?>
                    <tr>
                        <th scope="row"><?php echo esc_html($label); ?></th>
                        <td>
                            <label><input type="checkbox" name="ftn_part[<?php echo esc_attr($part); ?>]" value="1" <?php checked(!empty($on[$part])); ?>> Use the native template</label>
                            <?php if ($part === 'product' && $sample) : ?>
                                <p class="description">Preview before switching on:
                                    <a href="<?php echo esc_url(add_query_arg('ft_native', '1', get_permalink($sample[0]))); ?>" target="_blank">native</a> ·
                                    <a href="<?php echo esc_url(add_query_arg('ft_native', '0', get_permalink($sample[0]))); ?>" target="_blank">Elementor</a></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p><button class="button button-primary" name="ftn_action" value="save">Save</button></p>
        </form>

        <hr>
        <h2>Copy texts from Elementor</h2>
        <p>Fills <strong>Our Products &gt; Product Page Layout</strong> and each category's "Product page" fields with the texts and images
            from the Elementor product templates. Fields that already have a value are kept unless you tick the box.</p>
        <form method="post">
            <?php wp_nonce_field('ftn_native_pages'); ?>
            <label><input type="checkbox" name="ftn_overwrite" value="1"> Overwrite fields that already have a value</label>
            <p><button class="button" name="ftn_action" value="import">Copy from Elementor</button></p>
        </form>
    </div>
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
            if ($value === '' || ($field !== 'ftn_pp_natural_note' && !$overwrite && get_field($field, $acf_term, false))) {
                continue;
            }
            update_field($field, $value, $acf_term);
            $log[] = $term->name . ': ' . $field;
        }
        if ($has_alert) {
            ftn_import_set('ftn_pp_natural_title', trim((string) ($alert['alert_title'] ?? '')), $overwrite, $log);
            ftn_import_set('ftn_pp_natural_text', trim((string) ($alert['alert_description'] ?? '')), $overwrite, $log);
        }

        // Shared blocks: take them once, from the first template.
        if (!$shared_done) {
            $shared_done = true;
            $quote = $related_title = $related_text = $sol_title = $sol_text = $faq_title = '';
            $cards = [];
            $headings = [];
            ftn_elementor_walk($data, function ($el) use (&$quote, &$cards, &$headings, &$faq_title) {
                $w = $el['widgetType'] ?? '';
                $s = $el['settings'] ?? [];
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
            ftn_import_set('ftn_pp_faq_title', $faq_title, $overwrite, $log);
            ftn_import_set('ftn_pp_related_title', $related_title, $overwrite, $log);
            ftn_import_set('ftn_pp_related_text', $related_text, $overwrite, $log);
            ftn_import_set('ftn_pp_solutions_title', $sol_title, $overwrite, $log);
            ftn_import_set('ftn_pp_solutions_text', $sol_text, $overwrite, $log);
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
        $values = [
            'ftn_cat_hero_image' => (int) ($data[0]['settings']['background_image']['id'] ?? 0) ?: '',
            'ftn_cat_find_title' => $find_title,
            'ftn_cat_find_text' => $find_text,
            'ftn_cat_newsletter' => strpos(wp_json_encode($data), 'floors_newsletter_cta') !== false ? 1 : 0,
        ];
        $acf_term = 'categories_' . $term->term_id;
        foreach ($values as $field => $value) {
            $current = get_field($field, $acf_term, false);
            if ($value === '' || (!$overwrite && $current !== null && $current !== '' && $current !== false)) {
                continue;
            }
            update_field($field, $value, $acf_term);
            $log[] = $term->name . ': ' . $field;
        }
    }
    return $log;
}

function ftn_import_set($field, $value, $overwrite, array &$log) {
    if ($value === '' || (!$overwrite && get_field($field, FTN_PP_OPTIONS, false))) {
        return;
    }
    update_field($field, $value, FTN_PP_OPTIONS);
    $log[] = $field;
}
