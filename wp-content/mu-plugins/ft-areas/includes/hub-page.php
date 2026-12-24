<?php
/**
 * The /areas/ hub as a normal page under Pages.
 *
 * - "Areas hub" page template (no theme file needed; the plugin template is used).
 * - The "Areas" page (slug areas) is created once, filled with the current hub text.
 * - While that page is published at /areas/, the post type archive is switched off so the page owns the address.
 *   City pages stay at /areas/{city}/. If the page is drafted or binned, the old archive hub comes back.
 * - Every section of the page is edited in its "Areas Page" field group. Empty boxes use the built-in text.
 */

if (!defined('ABSPATH')) {
    exit;
}

const FT_AREAS_HUB_TEMPLATE = 'ft-areas-hub.php';
const FT_AREAS_HUB_OPTION = 'ft_areas_hub_page';

/* The page id saved when the page was created; 0 when it is not a published Areas hub page. */
function ft_areas_hub_page_id() {
    static $id = null;
    if ($id !== null) {
        return $id;
    }
    $id = 0;
    $saved = (int) get_option(FT_AREAS_HUB_OPTION, 0);
    if ($saved) {
        $post = get_post($saved);
        if ($post && $post->post_type === 'page' && $post->post_status === 'publish' && get_page_template_slug($post) === FT_AREAS_HUB_TEMPLATE) {
            $id = (int) $post->ID;
        }
    }
    return $id;
}

/* True when the page sits at /areas/ itself, so the archive must step aside. */
function ft_areas_hub_page_owns_slug() {
    $id = ft_areas_hub_page_id();
    if (!$id) {
        return false;
    }
    $post = get_post($id);
    return $post && $post->post_name === 'areas' && (int) $post->post_parent === 0;
}

function ft_areas_is_hub_page() {
    if (!is_page()) {
        return false;
    }
    return get_page_template_slug(get_queried_object_id()) === FT_AREAS_HUB_TEMPLATE;
}

/* Page template list (Page Attributes > Template). */
add_filter('theme_page_templates', function ($templates) {
    $templates[FT_AREAS_HUB_TEMPLATE] = 'Areas hub';
    return $templates;
});

/* Pages list: label the page like "Front Page". */
add_filter('display_post_states', function ($states, $post) {
    if ($post->post_type === 'page' && get_page_template_slug($post) === FT_AREAS_HUB_TEMPLATE) {
        $states['ft_areas_hub'] = 'Areas Page';
    }
    return $states;
}, 10, 2);

/* Areas menu: a shortcut to the page's edit screen. */
add_action('admin_menu', function () {
    $id = ft_areas_hub_page_id();
    if ($id) {
        add_submenu_page('edit.php?post_type=' . FT_AREAS_CPT, 'Areas Page', 'Areas Page', 'edit_pages', 'post.php?post=' . $id . '&action=edit', '', 0);
    }
});

/* Create the page once. If it is binned later it is not made again. */
add_action('admin_init', function () {
    if (get_option(FT_AREAS_HUB_OPTION, null) !== null || !current_user_can('publish_pages') || wp_doing_ajax()) {
        return;
    }
    $existing = get_page_by_path('areas', OBJECT, 'page');
    if ($existing) {
        $id = (int) $existing->ID;
    } else {
        $id = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Areas',
            'post_name'    => 'areas',
            'post_content' => '',
            'post_author'  => get_current_user_id(),
        ], true);
        if (is_wp_error($id) || !$id) {
            return;
        }
    }
    update_post_meta($id, '_wp_page_template', FT_AREAS_HUB_TEMPLATE);
    ft_areas_hub_fill_page($id);
    update_option(FT_AREAS_HUB_OPTION, (int) $id, false);
});

/* Copy the current hub text into the new page so every box shows what the page says today. */
function ft_areas_hub_fill_page($id) {
    $values = ft_areas_hub_defaults();
    foreach ($values as $name => $value) {
        if (metadata_exists('post', $id, $name)) {
            continue;
        }
        if (function_exists('update_field')) {
            update_field('field_ftar_' . $name, $value, $id);
        } elseif (!is_array($value)) {
            update_post_meta($id, $name, $value);
        }
    }
    if (!get_post_meta($id, 'rank_math_title', true)) {
        update_post_meta($id, 'rank_math_title', ft_areas_setting('hub_seo_title'));
    }
    if (!get_post_meta($id, 'rank_math_description', true)) {
        update_post_meta($id, 'rank_math_description', ft_areas_setting('hub_meta'));
    }
}

/* Built-in text for every section. Used to fill the page and when a box is left empty. */
function ft_areas_hub_defaults() {
    return [
        'hub_h1'                 => ft_areas_setting('hub_title'),
        'hub_highlight'          => '',
        'hub_intro'              => ft_areas_setting('hub_intro'),
        'hub_search_placeholder' => 'Enter your postal code, e.g. K2K 1A1',
        'hub_search_button'      => 'Check my area',
        'hub_trust'              => array_map(function ($t) { return ['text' => $t]; }, ft_areas_default_trust_points()),
        'hub_show_stats'         => 1,
        'hub_stat_value'         => '$0',
        'hub_stat_label'         => 'In-home visit',
        'hub_form_title'         => 'Book a Free In-Home Estimate',
        'hub_form_subtitle'      => 'Lock in sale pricing today. No obligation.',
        'hub_dir_heading'        => 'Where We Visit',
        'hub_dir_lead'           => 'Choose your community for local flooring options, prices and answers, or book a free visit from any community we serve.',
        'hub_find_placeholder'   => 'Find your city',
        'hub_dir_note'           => 'Don’t see your community? Call {phone} with your postal code.',
        'hub_show_steps'         => 1,
        'hub_steps_heading'      => 'How Shop-at-Home Flooring Works',
        'hub_steps'              => ft_areas_default_steps(),
        'hub_show_cta'           => 1,
        'hub_cta_heading'        => ft_areas_setting('hub_bottom_heading'),
        'hub_cta_text'           => 'Book online or call {phone}. We’ll confirm a time with you.',
        'hub_cta_button'         => ft_areas_setting('hub_cta'),
        'hub_show_call'          => 1,
        'hub_show_newsletter'    => 1,
    ];
}

/* A page value, or the built-in text when the box is empty. */
function ft_areas_hub_text($name, $post_id = 0) {
    $defaults = ft_areas_hub_defaults();
    $default = $defaults[$name] ?? '';
    if (!$post_id) {
        return $default;
    }
    $value = get_post_meta($post_id, $name, true);
    return (is_string($value) && trim($value) !== '') ? trim($value) : $default;
}

/* A Yes/No switch; on until it has been saved as off. */
function ft_areas_hub_on($name, $post_id = 0) {
    if (!$post_id || !metadata_exists('post', $post_id, $name)) {
        return !empty(ft_areas_hub_defaults()[$name]);
    }
    return (bool) get_post_meta($post_id, $name, true);
}

/* Trust points and steps; the built-in list when the page has none. */
function ft_areas_hub_list($name, array $subs, $post_id = 0) {
    $rows = $post_id ? ft_areas_rows($name, $subs, $post_id) : [];
    return $rows ?: ft_areas_hub_defaults()[$name];
}

/* "{phone}" in a text becomes the phone link. Returns escaped HTML. */
function ft_areas_hub_phone_text($text, $phone) {
    $link = '<a href="' . esc_attr(ft_areas_tel($phone)) . '">' . esc_html($phone) . '</a>';
    return str_replace('{phone}', $link, esc_html($text));
}

/* ---------------- Fields ---------------- */

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    $k = function ($name) {
        return 'field_ftar_' . $name;
    };
    $tab = function ($name, $label) use ($k) {
        return ['key' => $k('hubtab_' . $name), 'label' => $label, 'type' => 'tab', 'placement' => 'top'];
    };
    $text = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'text'], $extra);
    };
    $area = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''], $extra);
    };
    $switch = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'true_false', 'ui' => 1, 'default_value' => 1, 'ui_on_text' => 'Show', 'ui_off_text' => 'Hide'], $extra);
    };
    $note = function ($name, $message) use ($k) {
        return ['key' => $k($name), 'label' => '', 'name' => '', 'type' => 'message', 'message' => $message, 'new_lines' => 'wpautop', 'esc_html' => 0];
    };
    $empty = 'Leave a box empty to use the built-in text.';
    $phone_help = 'Write {phone} where the phone number link should go.';

    acf_add_local_field_group([
        'key'      => 'group_ft_areas_hub',
        'title'    => 'Areas Page',
        'location' => [[['param' => 'page_template', 'operator' => '==', 'value' => FT_AREAS_HUB_TEMPLATE]]],
        'position' => 'acf_after_title',
        'style'    => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => ['excerpt', 'discussion', 'comments', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks'],
        'fields'   => [
            $tab('hero', '1. Top of page'),
            $note('hub_note_hero', 'The community cards, the region tabs, the postal code checker and the phone number come from <strong>Areas &gt; Postal Code Router &amp; Settings</strong> and the city pages. ' . $empty),
            $text('hub_h1', 'Page heading (H1)', ['instructions' => 'By default the words after “in” show in the brand blue.', 'wrapper' => ['width' => 60]]),
            $text('hub_highlight', 'Words in blue (optional)', ['instructions' => 'The last words of the heading. Empty = the words after “in”.', 'wrapper' => ['width' => 40]]),
            $area('hub_intro', 'Intro text', ['rows' => 2]),
            ['key' => $k('hub_hero_photo'), 'name' => 'hub_hero_photo', 'label' => 'Hero background photo', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'instructions' => 'Full-width photo behind the top of the page, under a soft light veil. Leave empty to use the homepage hero photo. Landscape, at least 1920px wide.'],
            $text('hub_search_placeholder', 'Postal code box hint', ['wrapper' => ['width' => 50]]),
            $text('hub_search_button', 'Postal code button', ['wrapper' => ['width' => 50]]),
            $text('hub_form_title', 'Form heading', ['wrapper' => ['width' => 50]]),
            $text('hub_form_subtitle', 'Form subheading', ['wrapper' => ['width' => 50]]),
            [
                'key' => $k('hub_trust'), 'name' => 'hub_trust', 'label' => 'Trust points (with ticks)', 'type' => 'repeater',
                'layout' => 'table', 'button_label' => 'Add point', 'collapsed' => '', 'wrapper' => ['width' => 50],
                'sub_fields' => [$text('text', 'Point', ['key' => $k('hub_trust_text'), 'parent_repeater' => $k('hub_trust')])],
            ],
            $switch('hub_show_stats', 'Numbers row', ['instructions' => 'Counts are added for you.', 'wrapper' => ['width' => 16]]),
            $text('hub_stat_value', 'Third number', ['placeholder' => '$0', 'wrapper' => ['width' => 17]]),
            $text('hub_stat_label', 'Third number label', ['placeholder' => 'In-home visit', 'wrapper' => ['width' => 17]]),

            $tab('dir', '2. Community cards'),
            $text('hub_dir_heading', 'Section heading', ['wrapper' => ['width' => 50]]),
            $area('hub_dir_lead', 'Text under the heading', ['rows' => 2, 'wrapper' => ['width' => 50]]),
            $text('hub_find_placeholder', 'Search box hint', ['wrapper' => ['width' => 50]]),
            $text('hub_dir_note', 'Note under the cards', ['instructions' => $phone_help, 'wrapper' => ['width' => 50]]),
            $note('hub_note_dir', 'To add, remove or change a community card, edit the city pages (Areas &gt; All Cities) or the “Communities we visit” table in Areas &gt; Postal Code Router &amp; Settings.'),

            $tab('steps', '3. How it works'),
            $switch('hub_show_steps', 'Show this section', ['wrapper' => ['width' => 25]]),
            $text('hub_steps_heading', 'Section heading', ['wrapper' => ['width' => 75]]),
            [
                'key' => $k('hub_steps'), 'name' => 'hub_steps', 'label' => 'Steps', 'type' => 'repeater',
                'layout' => 'table', 'button_label' => 'Add step', 'collapsed' => '',
                'sub_fields' => [
                    $text('title', 'Step title', ['key' => $k('hub_steps_title'), 'parent_repeater' => $k('hub_steps'), 'wrapper' => ['width' => 35]]),
                    $area('text', 'Step text', ['key' => $k('hub_steps_text'), 'parent_repeater' => $k('hub_steps'), 'rows' => 2, 'wrapper' => ['width' => 65]]),
                ],
            ],

            $tab('cta', '4. Blue call to action'),
            $switch('hub_show_cta', 'Show this section', ['wrapper' => ['width' => 25]]),
            $text('hub_cta_heading', 'Heading', ['wrapper' => ['width' => 75]]),
            $area('hub_cta_text', 'Text', ['instructions' => $phone_help, 'rows' => 2, 'wrapper' => ['width' => 50]]),
            $text('hub_cta_button', 'Button text', ['instructions' => 'The button scrolls to the booking form.', 'wrapper' => ['width' => 25]]),
            $switch('hub_show_call', 'Call button', ['wrapper' => ['width' => 25]]),

            $tab('more', '5. Coupon & extra content'),
            $switch('hub_show_newsletter', 'Coupon sign-up section', ['instructions' => 'The same sign-up as the rest of the site.']),
            $note('hub_note_more', 'Anything written in the page editor below shows as an extra section between the community cards and “How it works”. Leave it empty to show nothing. The SEO title and description are set in the Rank Math box.'),
        ],
    ]);
});

/* Edit screen look for the Areas Page and City Page boxes: tidy two-column rows, rounded inputs, brand blue. */
add_action('admin_head', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->base !== 'post' || !in_array($screen->post_type, ['page', FT_AREAS_CPT], true)) {
        return;
    }
    $g = '#acf-group_ft_areas_hub, #acf-group_ft_areas_city';
    $sel = function ($rule) use ($g) {
        return implode(', ', array_map(function ($id) use ($rule) {
            return trim($id) . ' ' . $rule;
        }, explode(',', $g)));
    };
    $css = [
        $sel('.inside') => 'padding:0!important;',
        $sel('.acf-tab-wrap') => 'background:#f6f8fb;padding:14px 18px 0;border-bottom:1px solid #e3e8ef;',
        $sel('.acf-tab-group') => 'border:0;padding:0;margin:0;',
        $sel('.acf-tab-group li a') => 'border:1px solid transparent;border-bottom:0;border-radius:8px 8px 0 0;background:transparent;color:#4a5a6b;font-weight:600;padding:10px 16px;',
        $sel('.acf-tab-group li a:hover') => 'background:#fff;color:#235bb8;',
        $sel('.acf-tab-group li.active a') => 'background:#fff;color:#235bb8;border-color:#e3e8ef;box-shadow:inset 0 2px 0 #235bb8;',
        $sel('.acf-fields > .acf-field') => 'padding:16px 20px;border-top-color:#eef1f5;',
        $sel('.acf-fields > .acf-field[data-width] + .acf-field[data-width]') => 'border-left-color:#eef1f5;',
        $sel('.acf-label label') => 'font-size:13px;font-weight:600;color:#1d2b3a;margin-bottom:2px;',
        $sel('.acf-label .description') => 'font-size:12px;color:#6b7a8a;margin:2px 0 0;',
        $sel('.acf-input input[type="text"], .acf-input input[type="url"], .acf-input textarea') => 'min-height:40px;padding:8px 12px;border:1px solid #d5dde6;border-radius:8px;box-shadow:none;font-size:14px;',
        $sel('.acf-input textarea') => 'line-height:1.5;resize:vertical;',
        $sel('.acf-input input[type="text"]:focus, .acf-input input[type="url"]:focus, .acf-input textarea:focus') => 'border-color:#235bb8;box-shadow:0 0 0 3px rgba(35,91,184,.15);outline:0;',
        $sel('.acf-input select') => 'width:100%;max-width:100%;min-height:40px;padding:8px 36px 8px 12px;border:1px solid #d5dde6;border-radius:8px;box-shadow:none;font-size:14px;line-height:1.4;color:#1d2b3a;background-color:#fff;',
        $sel('.acf-input select:hover') => 'color:#1d2b3a;border-color:#b9c5d3;',
        $sel('.acf-input select:focus') => 'border-color:#235bb8;box-shadow:0 0 0 3px rgba(35,91,184,.15);outline:0;color:#1d2b3a;',
        $sel('.acf-input .select2-container .select2-selection') => 'min-height:40px;border:1px solid #d5dde6;border-radius:8px;',
        $sel('.acf-input .select2-container--focus .select2-selection, .acf-input .select2-container--open .select2-selection') => 'border-color:#235bb8;box-shadow:0 0 0 3px rgba(35,91,184,.15);',
        $sel('.acf-field-message .acf-input') => 'background:#eef4fd;border:1px solid #cfe0f7;border-radius:8px;padding:10px 14px;color:#1e3a5f;font-size:13px;',
        $sel('.acf-field-message .acf-input p') => 'margin:0;',
        $sel('.acf-table') => 'border:1px solid #dfe5ec;border-radius:8px;border-collapse:separate;overflow:hidden;',
        $sel('.acf-table > thead > tr > th') => 'background:#f6f8fb;color:#4a5a6b;font-weight:600;font-size:12px;border-color:#e3e8ef;',
        $sel('.acf-table > tbody > tr > td') => 'border-color:#eef1f5;',
        $sel('.acf-row-handle') => 'background:#f9fafc;color:#8a97a5;',
        $sel('.acf-repeater .acf-actions .acf-button') => 'border-radius:8px;',
        $sel('.acf-switch.-on') => 'background:#235bb8;border-color:#235bb8;',
        $sel('.acf-switch.-on .acf-switch-slider') => 'border-color:#235bb8;',
    ];
    echo "<style id=\"ft-areas-edit-boxes\">\n";
    foreach ($css as $selector => $rules) {
        echo $selector . '{' . $rules . "}\n";
    }
    echo "</style>\n";
});
