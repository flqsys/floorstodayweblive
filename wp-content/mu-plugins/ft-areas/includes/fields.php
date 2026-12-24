<?php
/**
 * City page fields (ACF Pro, registered in code so they ship with git and can't be lost in the database).
 * One field group with seven tabs, in the same order as the page.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ft_areas_default_trust_points() {
    return ['Free In-Home Visit', 'Written All-In Quote', 'No Obligation to Buy'];
}

function ft_areas_default_steps() {
    return [
        ['title' => 'Free Consultation & Project Planning', 'text' => 'Tell us about your style, budget and the rooms you’re updating so we can recommend options for your home.'],
        ['title' => 'Explore Flooring Options', 'text' => 'Compare hardwood, laminate, vinyl and carpet samples in your own lighting, beside your furniture and trim.'],
        ['title' => 'Professional Measurement & Quote', 'text' => 'We measure your rooms and explain the costs for materials, installation and finishing details in your written quote.'],
    ];
}

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $k = function ($name) {
        return 'field_ftar_' . $name;
    };
    $tab = function ($name, $label) use ($k) {
        return ['key' => $k('tab_' . $name), 'label' => $label, 'type' => 'tab', 'placement' => 'top'];
    };
    $text = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'text'], $extra);
    };
    $area = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''], $extra);
    };
    $rich = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0, 'delay' => 1], $extra);
    };
    $image = function ($name, $label, $extra = []) use ($k) {
        return array_merge(['key' => $k($name), 'name' => $name, 'label' => $label, 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all'], $extra);
    };

    acf_add_local_field_group([
        'key'      => 'group_ft_areas_city',
        'title'    => 'City Page',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => FT_AREAS_CPT]]],
        'position' => 'acf_after_title',
        'style'    => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => ['the_content', 'excerpt', 'discussion', 'comments', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks'],
        'fields'   => [
            /* 1. City & SEO */
            $tab('city', '1. City & SEO'),
            $text('city_name', 'City name', ['instructions' => 'Shown in headings and the postal code checker. Leave empty to use the page title. The web address is set by the permalink (slug) under the title.', 'wrapper' => ['width' => 50]]),
            [
                'key' => $k('region'), 'name' => 'region', 'label' => 'Region', 'type' => 'select',
                'choices' => ft_areas_regions(), 'allow_null' => 1, 'ui' => 0, 'return_format' => 'value',
                'wrapper' => ['width' => 50],
            ],
            $text('seo_title', 'SEO title', ['instructions' => 'The browser tab and Google title. About 50–60 characters. Leave empty for "Flooring Installation in {City} | Floors Today".', 'maxlength' => 90]),
            $area('meta_description', 'Meta description', ['instructions' => 'The Google snippet. About 140–160 characters.', 'maxlength' => 300]),
            $text('phone_override', 'Phone number override', ['instructions' => 'Leave empty to use the main number from Areas > Postal Code Router & Settings.', 'placeholder' => '(888) 772-7848', 'wrapper' => ['width' => 34]]),
            [
                'key' => $k('is_active'), 'name' => 'is_active', 'label' => 'Active', 'type' => 'true_false',
                'instructions' => 'Off hides the city from the /areas/ list and the postal code router, and asks Google not to index the page.',
                'default_value' => 1, 'ui' => 1, 'wrapper' => ['width' => 33],
            ],
            [
                'key' => $k('is_featured'), 'name' => 'is_featured', 'label' => 'Featured', 'type' => 'true_false',
                'instructions' => 'Featured cities are listed first on /areas/.',
                'default_value' => 0, 'ui' => 1, 'wrapper' => ['width' => 33],
            ],

            /* 2. Hero */
            $tab('hero', '2. Hero'),
            $text('hero_h1', 'H1 title', ['instructions' => 'The main page heading. Leave empty for "Flooring Installation in {City}".']),
            $area('hero_lead', 'Lead paragraph'),
            $text('hero_support', 'Supporting line', ['instructions' => 'One short line under the lead paragraph.']),
            $text('hero_cta', 'Primary button label', ['placeholder' => 'Book a Free In-Home Estimate', 'wrapper' => ['width' => 50]]),
            $image('hero_photo', 'Hero photo', ['instructions' => 'Used as the full-width background image behind the hero, under a soft light veil so the dark text stays easy to read (as on the homepage). Leave empty for the plain light background. Landscape, at least 1920px wide; keep the busy part of the photo on the right, behind the form.', 'wrapper' => ['width' => 50]]),
            [
                'key' => $k('trust_points'), 'name' => 'trust_points', 'label' => 'Trust points', 'type' => 'repeater',
                'instructions' => 'Short plain lines under the buttons.', 'layout' => 'table', 'button_label' => 'Add point', 'max' => 5,
                'sub_fields' => [$text('trust_text', 'Point', ['key' => $k('trust_points_trust_text'), 'parent_repeater' => $k('trust_points')])],
            ],

            /* 3. Neighbourhoods & postal codes */
            $tab('codes', '3. Neighbourhoods & Postal Codes'),
            $text('fsa_prefixes', 'City-level postal code prefixes', [
                'instructions' => 'Comma-separated. Use 2 characters to cover a whole area (K1, K2, K4) or full 3-character codes (K1P, K2A). Ranges like L8A-L8Z work too. Every code listed here, and under neighbourhoods below, goes into the postal code router.',
                'placeholder'  => 'K1, K2, K4',
            ]),
            [
                'key' => $k('neighbourhoods'), 'name' => 'neighbourhoods', 'label' => 'Neighbourhoods', 'type' => 'repeater',
                'instructions' => 'Each neighbourhood with its 3-character postal codes. A postal code in a neighbourhood shows that neighbourhood by name in the checker.',
                'layout' => 'table', 'button_label' => 'Add neighbourhood',
                'sub_fields' => [
                    $text('name', 'Neighbourhood name', ['key' => $k('neighbourhoods_name'), 'parent_repeater' => $k('neighbourhoods'), 'wrapper' => ['width' => 40]]),
                    $text('fsas', 'Postal codes (3 characters, comma-separated)', ['key' => $k('neighbourhoods_fsas'), 'parent_repeater' => $k('neighbourhoods'), 'placeholder' => 'K1P, K1R, K2P']),
                ],
            ],

            /* 4. Process & samples */
            $tab('process', '4. Process Steps & Flooring Samples'),
            $text('process_heading', 'Process heading', ['placeholder' => 'How Our Flooring Installation Process Works']),
            $area('process_intro', 'Process intro'),
            [
                'key' => $k('process_steps'), 'name' => 'process_steps', 'label' => 'Process steps', 'type' => 'repeater',
                'layout' => 'block', 'button_label' => 'Add step', 'max' => 6,
                'instructions' => 'New city pages start with the standard 3 steps.',
                'sub_fields' => [
                    $text('title', 'Step title', ['key' => $k('process_steps_title'), 'parent_repeater' => $k('process_steps')]),
                    $area('text', 'Step description', ['key' => $k('process_steps_text'), 'parent_repeater' => $k('process_steps'), 'rows' => 2]),
                    $image('image', 'Step photo (optional)', ['key' => $k('process_steps_image'), 'parent_repeater' => $k('process_steps')]),
                ],
            ],
            $text('samples_heading', 'Samples heading', ['placeholder' => 'Which Flooring Samples Would You Like to See?']),
            $area('samples_intro', 'Samples intro'),
            [
                'key' => $k('samples'), 'name' => 'samples', 'label' => 'Flooring samples', 'type' => 'repeater',
                'layout' => 'block', 'button_label' => 'Add flooring sample',
                'sub_fields' => [
                    $text('name', 'Sample name', ['key' => $k('samples_name'), 'parent_repeater' => $k('samples'), 'wrapper' => ['width' => 50]]),
                    $text('link', 'Link (optional)', ['key' => $k('samples_link'), 'parent_repeater' => $k('samples'), 'placeholder' => '/categories/solid-hardwood/', 'wrapper' => ['width' => 50]]),
                    $area('text', 'Short description', ['key' => $k('samples_text'), 'parent_repeater' => $k('samples'), 'rows' => 2]),
                    $image('image', 'Image', ['key' => $k('samples_image'), 'parent_repeater' => $k('samples'), 'instructions' => 'Only used when the sample name does not match a homepage flooring card. Solid Hardwood, Engineered Hardwood, Laminate, Vinyl and Carpet always use the homepage photo (Homepage settings), so every page shows the right one.']),
                ],
            ],

            /* 5. Costs & local examples */
            $tab('costs', '5. Installation Costs & Local Examples'),
            $text('costs_heading', 'Costs section heading', ['instructions' => 'Leave empty for "How Much Does Flooring Installation Cost in {City}?"']),
            $area('costs_intro', 'Costs intro'),
            $rich('cost_price', 'What Shapes Your Price?'),
            $rich('cost_cover', 'What Does the Installed Price Cover?'),
            $rich('cost_differ', 'Why Can Two Quotes Differ?'),
            [
                'key' => $k('examples'), 'name' => 'examples', 'label' => 'Local project examples', 'type' => 'repeater',
                'layout' => 'block', 'button_label' => 'Add example',
                'sub_fields' => [
                    $text('title', 'Project title', ['key' => $k('examples_title'), 'parent_repeater' => $k('examples')]),
                    $area('summary', 'Summary', ['key' => $k('examples_summary'), 'parent_repeater' => $k('examples'), 'rows' => 4]),
                    $image('image', 'Photo (optional)', ['key' => $k('examples_image'), 'parent_repeater' => $k('examples')]),
                ],
            ],
            $rich('cost_timing', 'When Can My New Floors Be Installed?'),

            /* 6. FAQs */
            $tab('faq', '6. FAQs'),
            $text('faq_heading', 'FAQ heading', ['instructions' => 'Leave empty for "{City} Flooring Questions".']),
            [
                'key' => $k('faqs'), 'name' => 'faqs', 'label' => 'FAQs', 'type' => 'repeater',
                'instructions' => 'Shown as an accordion and added to Google as FAQ structured data.',
                'layout' => 'block', 'button_label' => 'Add question',
                'sub_fields' => [
                    $text('question', 'Question', ['key' => $k('faqs_question'), 'parent_repeater' => $k('faqs')]),
                    $area('answer', 'Answer', ['key' => $k('faqs_answer'), 'parent_repeater' => $k('faqs'), 'rows' => 3, 'instructions' => 'Plain text. Links can be written as HTML.']),
                ],
            ],

            /* 7. Bottom CTA & coupon */
            $tab('cta', '7. Bottom CTA & Coupon'),
            $text('cta_heading', 'Bottom CTA heading', ['instructions' => 'Leave empty for "Ready to see flooring samples in your {City} home?"']),
            $text('cta_button', 'Bottom CTA button label', ['placeholder' => 'Book a Free In-Home Estimate']),
            $text('coupon_headline', 'Coupon headline override', ['instructions' => 'Leave empty to use the coupon headline from Areas > Postal Code Router & Settings.']),
            $area('coupon_terms', 'Coupon terms override', ['instructions' => 'Leave empty to use the main coupon terms. Links can be written as HTML.']),
        ],
    ]);
});

/* New city pages start with the standard trust points and 3 process steps. */
add_filter('acf/load_value/key=field_ftar_trust_points', function ($value, $post_id) {
    if (empty($value) && get_post_status($post_id) === 'auto-draft') {
        return array_map(function ($t) {
            return ['field_ftar_trust_points_trust_text' => $t];
        }, ft_areas_default_trust_points());
    }
    return $value;
}, 10, 2);

add_filter('acf/load_value/key=field_ftar_process_steps', function ($value, $post_id) {
    if (empty($value) && get_post_status($post_id) === 'auto-draft') {
        return array_map(function ($s) {
            return ['field_ftar_process_steps_title' => $s['title'], 'field_ftar_process_steps_text' => $s['text']];
        }, ft_areas_default_steps());
    }
    return $value;
}, 10, 2);

/* Warn editors if ACF Pro gets switched off - the fields would disappear from this screen. */
add_action('admin_notices', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && $screen->post_type === FT_AREAS_CPT && !function_exists('acf_add_local_field_group')) {
        echo '<div class="notice notice-error"><p><strong>Areas:</strong> Advanced Custom Fields Pro is not active, so the city page fields are hidden. Pages keep showing their saved content. Turn ACF Pro back on to edit them.</p></div>';
    }
});
