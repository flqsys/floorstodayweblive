<?php
/**
 * Plugin Name: Custom Functions
 * Description: Site-specific snippets loaded automatically by WordPress.
 * Version: 1.0.0
 * Author: Faris
 */

if (!defined('ABSPATH')) {
    exit;
}

// Hide Astra fallback header.
add_action('wp', function () {
    if (!is_admin()) {
        remove_all_actions('astra_header');
    }
}, 100);

// Load admin-only custom CSS.
function ft_enqueue_custom_styles() {
    $custom_css = get_stylesheet_directory() . '/assets/css/custom.css';

    wp_enqueue_style(
        'ft-site-custom',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        [],
        is_readable($custom_css) ? filemtime($custom_css) : null
    );
}

add_action('admin_enqueue_scripts', 'ft_enqueue_custom_styles');

// Keep public WordPress pages readable without loading admin cleanup CSS on the frontend.
function ft_enqueue_frontend_styles() {
    $css = '
        body .site-header,
        body .site-footer {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            width: 100%;
            background: #fff;
            color: #111827;
        }

        body .site-header {
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 0 rgba(17, 24, 39, 0.04);
        }

        body .site-footer {
            border-top: 1px solid #e5e7eb;
        }

        body .site-header .header-inner,
        body .site-footer .footer-inner {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            max-width: 1180px;
            margin: 0 auto;
            padding: 18px 24px;
            gap: 24px;
        }

        body .site-header .custom-logo,
        body .site-footer .custom-logo {
            display: block;
            width: auto;
            max-width: 220px;
            height: auto;
            max-height: 62px;
            object-fit: contain;
        }

        body .site-footer .copyright p {
            margin: 0;
            color: #4b5563;
            font-size: 15px;
        }

        body .site-main,
        .page-content {
            width: 100%;
        }

body.ft-full-width .site-main {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

body:not(.ft-full-width) .site-main {
    max-width: 1180px;
    margin: 0 auto;
    padding: 48px 24px 72px;
}

        .page-header {
            margin-bottom: 24px;
        }

        .entry-title {
            margin: 0;
            color: #111827;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(32px, 5vw, 54px);
            line-height: 1.05;
        }

        @media (min-width: 768px) {
            html,
            html body.admin-bar {
                margin-top: 0 !important;
            }

            body.admin-bar .ft-sh-header {
                top: 0 !important;
            }

            body.admin-bar #wpadminbar {
                display: none !important;
            }
        }
        @media (max-width: 767px) {
            body .site-header .header-inner,
            body .site-footer .footer-inner {
                padding: 14px 16px;
            }

            body .site-header .custom-logo,
            body .site-footer .custom-logo {
                max-width: 180px;
                max-height: 52px;
            }

            body .site-main {
                padding: 32px 16px 56px;
            }
        }
    ';

    wp_register_style('ft-frontend-fixes', false, [], null);
    wp_enqueue_style('ft-frontend-fixes');
    wp_add_inline_style('ft-frontend-fixes', $css);
}

add_action('wp_enqueue_scripts', 'ft_enqueue_frontend_styles');

// Pages built full width (the old builder pages) get the ft-full-width class, so .site-main spans the screen.
add_filter('body_class', function ($classes) {
    if (is_singular() && get_post_meta(get_queried_object_id(), '_elementor_edit_mode', true) === 'builder') {
        $classes[] = 'ft-full-width';
    }

    return $classes;
});

// Full-screen pages (Booking, Newsletter, Thank-you...): no site header or footer.
// The template names are the values saved on those pages.
function ft_is_full_screen_page() {
    if (!is_singular()) {
        return false;
    }

    $template = get_page_template_slug(get_queried_object_id());

    return in_array($template, [
        'elementor_canvas',
        'elementor_canvas.php',
        'templates/canvas.php',
    ], true);
}

// Use the same theme header/footer across the frontend, except the homepage, 404 and full-screen pages.
function ft_should_show_global_header_footer() {
    if (is_admin() || wp_doing_ajax() || is_404() || ft_is_full_screen_page()) {
        return false;
    }

    if (function_exists('is_front_page') && is_front_page()) {
        return false;
    }

    if (defined('REST_REQUEST') && REST_REQUEST) {
        return false;
    }

    return (bool) apply_filters('ft_show_global_header_footer', true);
}

add_filter('hello_elementor_header_footer', 'ft_should_show_global_header_footer', 20); // the theme's own header/footer switch

/*
 * Only while the Elementor plugin is still active (live still uses it for pages).
 * Does nothing once Elementor is deactivated; delete this block then.
 */
add_action('wp', function () {
    if (!did_action('elementor/loaded')) {
        return;
    }

    // No site header/footer inside the Elementor editor and its templates.
    add_filter('ft_show_global_header_footer', function ($show) {
        if (isset($_GET['elementor-preview']) || is_singular('elementor_library')) {
            return false;
        }
        if (class_exists('\Elementor\Plugin') && isset(\Elementor\Plugin::$instance->editor) && \Elementor\Plugin::$instance->editor->is_edit_mode()) {
            return false;
        }

        return $show;
    });

    // Keep the theme's header/footer instead of Elementor's header/footer templates.
    if (ft_should_show_global_header_footer()) {
        add_filter('elementor/theme/get_location_templates/template_id', function ($template_id, $location) {
            return in_array($location, ['header', 'footer'], true) ? 0 : $template_id;
        }, 20, 2);
    }
});

// Disable comments support in admin.
add_action('admin_init', function () {
    foreach (get_post_types([], 'names') as $post_type) {
        remove_post_type_support($post_type, 'comments');
        remove_post_type_support($post_type, 'trackbacks');
    }
});

// Remove comments menu.
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
}, 999);

// Remove comments from admin bar.
add_action('admin_bar_menu', function ($wp_admin_bar) {
    if ($wp_admin_bar) {
        $wp_admin_bar->remove_node('comments');
    }
}, 999);

// Redirect comment feeds.
add_action('template_redirect', function () {
    if (is_comment_feed()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});

// Change admin-bar account greeting.
add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;

    if (!$wp_admin_bar) {
        return;
    }

    $account = $wp_admin_bar->get_node('my-account');

    if (!$account) {
        return;
    }

    $wp_admin_bar->add_node([
        'id'    => 'my-account',
        'title' => preg_replace('/Howdy,?\s*/i', 'Hey! ', $account->title, 1),
    ]);
}, 999);

// Add copyright below Lara Analytics menu.
add_action('admin_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var menuLinks = document.querySelectorAll('#adminmenu a');
        var laraLink = Array.from(menuLinks).find(function (link) {
            return /lara|analytics/i.test(link.textContent || '');
        });

        if (!laraLink || document.getElementById('ft-admin-sidebar-copyright')) {
            return;
        }

        var menuItem = laraLink.closest('li');

        if (!menuItem || !menuItem.parentNode) {
            return;
        }

        var copyright = document.createElement('li');
        copyright.id = 'ft-admin-sidebar-copyright';
        copyright.className = 'wp-not-current-submenu';
        copyright.innerHTML =
            '<a class="ft-admin-sidebar-copyright" href="https://xdeye.com" target="_blank" rel="noopener noreferrer">' +
            '&copy; ' + new Date().getFullYear() +
            ' XDEYE Digital. All rights reserved.</a>';

        menuItem.parentNode.insertBefore(copyright, menuItem.nextSibling);
    });
    </script>
    <?php
});

// Format active theme description.
add_action('admin_footer-themes.php', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        function formatThemeDescription() {
            document.querySelectorAll('.theme-overlay .theme-description').forEach(function (description) {
                var marker = 'About XDEYE:';
                var text = description.textContent || '';

                if (description.dataset.ftXdeyeFormatted || text.indexOf(marker) === -1) {
                    return;
                }

                var parts = text.split(marker);
                var intro = parts.shift().trim();
                var about = parts.join(marker).trim();

                description.textContent = '';
                description.appendChild(document.createTextNode(intro));
                description.appendChild(document.createElement('br'));
                description.appendChild(document.createElement('br'));

                var label = document.createElement('strong');
                label.textContent = marker;

                description.appendChild(label);
                description.appendChild(document.createTextNode(' ' + about));
                description.dataset.ftXdeyeFormatted = '1';
            });
        }

        formatThemeDescription();

        new MutationObserver(formatThemeDescription).observe(document.body, {
            childList: true,
            subtree: true
        });
    });
    </script>
    <?php
});

// Change toolbar site-name link.
add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;

    if (!$wp_admin_bar) {
        return;
    }

    $site_node = $wp_admin_bar->get_node('site-name');

    if (!$site_node) {
        return;
    }

    $wp_admin_bar->add_node([
        'id'    => 'site-name',
        'title' => '<span class="ab-icon dashicons dashicons-visibility" aria-hidden="true"></span><span class="ab-label">Visit Floors Today</span>',
        'href'  => home_url('/'),
        'meta'  => $site_node->meta,
    ]);
}, 999);

// Keep the front-end header flush to the top for logged-in users.
add_action('after_setup_theme', function () {
    if (!is_admin()) {
        remove_action('wp_head', '_admin_bar_bump_cb');
    }
}, 20);

add_action('wp_head', function () {
    if (is_admin()) {
        return;
    }
    ?>
    <style id="ft-front-header-gap-guard">
        html,
        html body,
        html body.admin-bar {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        body {
            padding-top: 0 !important;
        }
        body.admin-bar #wpadminbar {
            display: none !important;
        }
        body.admin-bar .ft-sh-header,
        body.admin-bar .ft-homepage-shell > header,
        .ft-sh-header,
        .ft-homepage-shell > header {
            top: 0 !important;
            margin-top: 0 !important;
        }
        @media (max-width: 640px) {
            /* "body.admin-bar" too: the html body.admin-bar rule above would otherwise win for
               logged-in users and hide the top of every page under the fixed phone header. */
            body:has(.ft-sh-header),
            html body.admin-bar:has(.ft-sh-header) {
                padding-top: 101px !important;
            }
            body:has(.ft-homepage-shell > header),
            html body.admin-bar:has(.ft-homepage-shell > header) {
                padding-top: 104px !important;
            }
        }
    </style>
    <?php
}, 9999);

/**
 * Remove empty, N/A, and "-" values from an ACF Group.
 */
function itech_clean_acf_group($group_name)
{
    $group = get_field($group_name);

    if (!$group || !is_array($group)) {
        return [];
    }

    foreach ($group as $key => $value) {

        // Handle arrays (checkboxes, repeaters, etc.)
        if (is_array($value)) {
            if (empty($value)) {
                unset($group[$key]);
            }
            continue;
        }

        $value = trim((string)$value);

        if (
            $value === '' ||
            strtoupper($value) === 'N/A' ||
            $value === '-'
        ) {
            unset($group[$key]);
        }
    }

    return $group;
}

/**
 * Display product specifications for a single Our Products entry.
 *
 * Pulls from the "Product Information" ACF field group, but only the fields
 * below - that group also has FAQs/Key Features/FAQs Tabs fields, which
 * belong to other sections of the product page, not this spec list.
 *
 * Usage:
 * [product_specifications]
 * [product_specifications title="Specifications"]
 */
function itech_product_specifications_shortcode($atts)
{
    static $tooltip_assets_printed = false;

    $atts = shortcode_atts(
        [
            'title' => 'Specifications',
        ],
        $atts,
        'product_specifications'
    );

    // Only display on the Our Products post type.
    if (get_post_type() !== 'our-products') {
        return '';
    }

    if (!function_exists('get_field_object')) {
        return '';
    }

    // Field names, in display order. Labels are pulled live from ACF below,
    // not hardcoded here, so renaming a field's label in ACF updates the
    // output automatically.
    $spec_fields = [
        'dimensions',
        'color',
        'color_shade',
        'flooring_look',
        'flooring_types',
        'gloss_level',
        'species',
        'surface_texture',
        'sku',
    ];

    $invalid_values = [
        '',
        'n/a',
        'na',
        'not applicable',
        '-',
    ];

    // Same field/condition as the "Natural Colour Variation" alert
    // uses (#natural, see floors-natural-colour-variation.php) - the "!"
    // icon next to Species is the same notice surfaced inline here, so it
    // should only appear under the same condition. Matched by first letter
    // so it works with the "YSE" typo currently saved in ACF as well as a
    // corrected "YES".
    $ncv_value = strtolower(trim((string) get_post_meta(get_the_ID(), 'natural_colour_variation', true)));
    $show_species_tooltip = $ncv_value !== '' && $ncv_value[0] === 'y';
    $species_tooltip_text = 'This species is photosensitive and may naturally darken or change color when exposed to sunlight over time.';

    $rows = [];

    foreach ($spec_fields as $field_name) {
        $field_object = get_field_object($field_name);

        if (empty($field_object)) {
            continue;
        }

        $value = $field_object['value'];

        // Support arrays such as checkbox or multi-select fields.
        if (is_array($value)) {
            $value = array_filter(
                array_map('trim', array_map('strval', $value)),
                static function ($item) {
                    return $item !== '';
                }
            );

            $value = implode(', ', $value);
        }

        $value = trim((string) $value);

        if (in_array(strtolower($value), $invalid_values, true)) {
            continue;
        }

        $rows[] = [
            'label' => $field_object['label'] ?? $field_name,
            'value' => $value,
            'tooltip' => ($field_name === 'species' && $show_species_tooltip) ? $species_tooltip_text : '',
        ];
    }

    // Hide the entire specification section when no valid rows exist.
    if (empty($rows)) {
        return '';
    }

    if (!$tooltip_assets_printed) {
        $tooltip_assets_printed = true;
        ?>
        <style id="itech-specification-tooltip-styles">
            .itech-specification-tooltip {
                position: relative;
                z-index: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 16px;
                height: 16px;
                margin-left: 6px;
                border-radius: 50%;
                background: #CC9C2E;
                color: #000;
                font-size: 11px;
                font-weight: 700;
                line-height: 1;
                cursor: help;
                vertical-align: middle;
            }
            .itech-specification-tooltip::before {
                content: "";
                position: absolute;
                inset: 0;
                z-index: -1;
                border-radius: 50%;
                background: #CC9C2E;
                animation: itech-spec-wave 1.8s ease-out infinite;
            }
            @keyframes itech-spec-wave {
                0% { transform: scale(1); opacity: .55; }
                100% { transform: scale(2.4); opacity: 0; }
            }
            @media (prefers-reduced-motion: reduce) {
                .itech-specification-tooltip::before {
                    animation: none;
                    display: none;
                }
            }
            .itech-specification-tooltip__bubble {
                position: absolute;
                bottom: calc(100% + 8px);
                left: 50%;
                z-index: 20;
                width: 220px;
                transform: translateX(-50%) translateY(4px);
                background: #1f2937;
                color: #fff;
                font-size: 12px;
                font-weight: 400;
                line-height: 1.45;
                text-align: left;
                border-radius: 6px;
                padding: 10px 12px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity .15s ease, transform .15s ease;
            }
            .itech-specification-tooltip__bubble::after {
                content: "";
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translateX(-50%);
                border: 6px solid transparent;
                border-top-color: #1f2937;
            }
            .itech-specification-tooltip:hover .itech-specification-tooltip__bubble,
            .itech-specification-tooltip:focus .itech-specification-tooltip__bubble,
            .itech-specification-tooltip:focus-visible .itech-specification-tooltip__bubble {
                opacity: 1;
                visibility: visible;
                transform: translateX(-50%) translateY(0);
            }
        </style>
        <?php
    }

    ob_start();
    ?>
    <div class="itech-product-specifications">
        <?php if ($atts['title'] !== '') : ?>
            <div class="itech-specifications-title">
                <?php echo esc_html($atts['title']); ?>
            </div>
        <?php endif; ?>

        <div class="itech-specifications-list">
            <?php foreach ($rows as $row) : ?>
                <div class="itech-specification-row">
                    <strong class="itech-specification-label">
                        <?php echo esc_html($row['label']); ?>:
                    </strong>

                    <span class="itech-specification-value">
                        <?php echo esc_html($row['value']); ?>
                        <?php if ($row['tooltip'] !== '') : ?>
                            <span class="itech-specification-tooltip" tabindex="0" aria-label="<?php echo esc_attr($row['tooltip']); ?>">
                                !
                                <span class="itech-specification-tooltip__bubble"><?php echo esc_html($row['tooltip']); ?></span>
                            </span>
                        <?php endif; ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php

    return ob_get_clean();
}
add_shortcode('product_specifications', 'itech_product_specifications_shortcode');
