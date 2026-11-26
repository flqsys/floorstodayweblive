<?php
/**
 * Theme basics. FloorsToday used to be a child of Hello Elementor; these are the parts of that theme the site
 * still uses, kept under the same function names, hooks and style handles so everything renders as before.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FT_THEME_BASE_VERSION', '3.5.2'); // version of the base styles (same files Hello Elementor 3.5.2 shipped)

/* WordPress still thinks Hello Elementor is the parent until the "template" setting says otherwise.
 * Fix it once (also on the live site right after the update is pulled). */
if (get_option('stylesheet') === 'FloorsTodayTheme' && get_option('template') !== 'FloorsTodayTheme') {
    update_option('template', 'FloorsTodayTheme');
}

if (!isset($content_width)) {
    $content_width = 800;
}

if (!function_exists('hello_elementor_setup')) {
    function hello_elementor_setup() {
        if (apply_filters('hello_elementor_register_menus', true)) {
            register_nav_menus(['menu-1' => esc_html__('Header', 'hello-elementor')]);
            register_nav_menus(['menu-2' => esc_html__('Footer', 'hello-elementor')]);
        }

        if (apply_filters('hello_elementor_post_type_support', true)) {
            add_post_type_support('page', 'excerpt');
        }

        if (apply_filters('hello_elementor_add_theme_support', true)) {
            add_theme_support('post-thumbnails');
            add_theme_support('automatic-feed-links');
            add_theme_support('title-tag');
            add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets']);
            add_theme_support('custom-logo', ['height' => 100, 'width' => 350, 'flex-height' => true, 'flex-width' => true]);
            add_theme_support('align-wide');
            add_theme_support('responsive-embeds');
            add_theme_support('editor-styles');
            add_editor_style('assets/base/editor-styles.css');

            if (apply_filters('hello_elementor_add_woocommerce_support', true)) {
                add_theme_support('woocommerce');
                add_theme_support('wc-product-gallery-zoom');
                add_theme_support('wc-product-gallery-lightbox');
                add_theme_support('wc-product-gallery-slider');
            }
        }
    }
}
add_action('after_setup_theme', 'hello_elementor_setup');

if (!function_exists('hello_elementor_content_width')) {
    function hello_elementor_content_width() {
        $GLOBALS['content_width'] = apply_filters('hello_elementor_content_width', 800);
    }
}
add_action('after_setup_theme', 'hello_elementor_content_width', 0);

if (!function_exists('hello_elementor_display_header_footer')) {
    /** Whether the theme's header and footer show (sites-edit/custom-functions.php decides through this filter). */
    function hello_elementor_display_header_footer() {
        return apply_filters('hello_elementor_header_footer', true);
    }
}

if (!function_exists('hello_elementor_scripts_styles')) {
    function hello_elementor_scripts_styles() {
        $url = get_stylesheet_directory_uri() . '/assets/base/';
        if (apply_filters('hello_elementor_enqueue_style', true)) {
            wp_enqueue_style('hello-elementor', $url . 'reset.css', [], FT_THEME_BASE_VERSION);
        }
        if (apply_filters('hello_elementor_enqueue_theme_style', true)) {
            wp_enqueue_style('hello-elementor-theme-style', $url . 'theme.css', [], FT_THEME_BASE_VERSION);
        }
        if (hello_elementor_display_header_footer()) {
            wp_enqueue_style('hello-elementor-header-footer', $url . 'header-footer.css', [], FT_THEME_BASE_VERSION);
        }
    }
}
add_action('wp_enqueue_scripts', 'hello_elementor_scripts_styles');

if (!function_exists('hello_elementor_register_elementor_locations')) {
    /** While Elementor Pro is still active, its theme builder keeps the same locations. */
    function hello_elementor_register_elementor_locations($elementor_theme_manager) {
        if (apply_filters('hello_elementor_register_elementor_locations', true)) {
            $elementor_theme_manager->register_all_core_location();
        }
    }
}
add_action('elementor/theme/register_locations', 'hello_elementor_register_elementor_locations');

if (!function_exists('hello_elementor_add_description_meta_tag')) {
    function hello_elementor_add_description_meta_tag() {
        if (!apply_filters('hello_elementor_description_meta_tag', true) || !is_singular()) {
            return;
        }
        $post = get_queried_object();
        if (empty($post->post_excerpt)) {
            return;
        }
        echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($post->post_excerpt)) . '">' . "\n";
    }
}
add_action('wp_head', 'hello_elementor_add_description_meta_tag');

if (!function_exists('hello_elementor_check_hide_title')) {
    /** Pages that had "Hide title" set in Elementor keep it hidden while Elementor is active. */
    function hello_elementor_check_hide_title($val) {
        if (defined('ELEMENTOR_VERSION')) {
            $current_doc = Elementor\Plugin::instance()->documents->get(get_the_ID());
            if ($current_doc && 'yes' === $current_doc->get_settings('hide_title')) {
                $val = false;
            }
        }
        return $val;
    }
}
add_filter('hello_elementor_page_title', 'hello_elementor_check_hide_title');

if (!function_exists('hello_elementor_body_open')) {
    function hello_elementor_body_open() {
        wp_body_open();
    }
}
