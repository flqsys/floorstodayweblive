<?php
/**
 * Plugin Name: Floors Places Loader
 * Description: Loads Google's address suggestions (Maps Places) only after the visitor's first tap, click or key press,
 *              so the ~325 KB of Maps code stays out of the first page load. Every form waits for the same
 *              "ft:places:ready" event, so nothing else changes.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** The inline script (without <script> tags) that sets up the delayed Maps load for this key. */
function ft_places_loader_js($key) {
    $src = 'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode((string) $key) . '&libraries=places&loading=async&callback=__ftPlacesReady';
    return '(function(){'
        . 'if(window.__ftPlacesScript||(window.google&&window.google.maps&&window.google.maps.places))return;'
        . 'window.__ftPlacesScript=true;'
        . 'window.__ftPlacesReady=function(){window.__ftPlacesLoaded=true;document.dispatchEvent(new CustomEvent("ft:places:ready"));};'
        . 'var ev=["pointerdown","keydown","touchstart","focusin"];'
        . 'function go(){if(window.__ftPlacesGo)return;window.__ftPlacesGo=true;'
        . 'ev.forEach(function(e){window.removeEventListener(e,go,true);});'
        . 'var s=document.createElement("script");s.async=true;s.src=' . wp_json_encode($src) . ';document.head.appendChild(s);}'
        . 'ev.forEach(function(e){window.addEventListener(e,go,{capture:true,passive:true});});'
        . '})();';
}

/** Dark text or white text, whichever reads better on this background colour (WCAG contrast). */
function ft_readable_text_on($hex, $dark = '#1e1311', $light = '#ffffff') {
    $lum = function ($h) {
        $h = ltrim(trim((string) $h), '#');
        if (strlen($h) === 3) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        if (!preg_match('/^[0-9a-f]{6}$/i', $h)) {
            return null;
        }
        $c = array_map(function ($v) {
            $v = hexdec($v) / 255;
            return $v <= 0.03928 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
        }, str_split($h, 2));
        return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
    };
    $bg = $lum($hex);
    if ($bg === null) {
        return $light;
    }
    $ratio = function ($a, $b) { return (max($a, $b) + 0.05) / (min($a, $b) + 0.05); };
    return $ratio($bg, $lum($dark)) >= $ratio($bg, $lum($light)) ? $dark : $light;
}
