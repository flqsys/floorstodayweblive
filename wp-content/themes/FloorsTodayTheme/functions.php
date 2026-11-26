<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// The theme's own stylesheet.
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array() );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// Theme basics (menus, logo, base styles, header/footer switch). FloorsToday stands on its own, no parent theme.
require_once get_stylesheet_directory() . '/inc/base.php';
require_once get_stylesheet_directory() . '/inc/mobile.php'; // phone comfort fixes

// Load Floors Today site-specific customizations.
$ft_custom_functions = get_stylesheet_directory() . '/sites-edit/custom-functions.php';
if (is_readable($ft_custom_functions)) {
    require_once $ft_custom_functions;
}

// Native (non-Elementor) templates, switched on per part in Appearance > Native Pages.
require_once get_stylesheet_directory() . '/native/bootstrap.php';

if (!function_exists('ft_theme_enqueue_custom_css')) :
    function ft_theme_enqueue_custom_css() {
        $custom_css = get_stylesheet_directory() . '/assets/css/custom.css';

        wp_enqueue_style(
            'ft-theme-custom',
            get_stylesheet_directory_uri() . '/assets/css/custom.css',
            ['chld_thm_cfg_child'],
            is_readable($custom_css) ? (string) filemtime($custom_css) : null
        );
    }
endif;
add_action('wp_enqueue_scripts', 'ft_theme_enqueue_custom_css', 20);

