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
        <p>Fills <strong>Our Products &gt; Product Page Layout</strong> and each category's "Category page" and "Product pages" fields with the texts,
            images and show/hide settings from the Elementor templates. This also runs by itself the first time a part is switched on.
            Fields that already have a value are kept unless you tick the box.</p>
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
