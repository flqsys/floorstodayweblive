<?php
/**
 * Phone comfort fixes for every page (see assets/css/mobile.css).
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', function () {
    $file = get_stylesheet_directory() . '/assets/css/mobile.css';
    wp_enqueue_style('ft-mobile', get_stylesheet_directory_uri() . '/assets/css/mobile.css', [], (string) filemtime($file));
}, 40);

/* Tables in page and post text get a box that scrolls sideways on small screens (no change when they fit). */
add_filter('the_content', function ($content) {
    if (is_admin() || stripos($content, '<table') === false || strpos($content, 'ft-table-scroll') !== false) {
        return $content;
    }
    return preg_replace('#<table\b.*?</table>#is', '<div class="ft-table-scroll">$0</div>', $content);
}, 20);
