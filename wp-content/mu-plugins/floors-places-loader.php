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

/*
 * Third-party script gate (speed).
 * Tag managers, pixels, the chat widget and other outside services load their heavy files on the visitor's first
 * scroll, tap, click or key press, or 8 seconds after the page has loaded, whichever comes first. The small inline
 * tracking stubs (dataLayer, gtag(), fbq()) still run straight away and queue every event, so nothing is lost; only
 * visitors who leave within ~8 seconds without scrolling or touching the page are not counted. CallRail is NOT delayed
 * (it swaps the phone number). Printed as the first thing in <head> on every page.
 */
function ft_third_party_gate_hosts() {
    return 'googletagmanager\.com|google-analytics\.com|connect\.facebook\.net|app\.floorstoday\.ca/modules/chatbot|connectxmedia\.com|moregoodreviews\.com|openai\.com';
}

function ft_third_party_gate_js() {
    return '(function(){if(window.__ftGate)return;window.__ftGate=1;'
        . 'var re=new RegExp(' . wp_json_encode(ft_third_party_gate_hosts()) . '),q=[],go=false;'
        . 'var ap=Node.prototype.appendChild,ib=Node.prototype.insertBefore,ev=["pointerdown","keydown","touchstart","scroll","wheel","mousemove"];'
        . 'function hold(el){return !go&&el&&el.tagName==="SCRIPT"&&el.src&&re.test(el.src);}'
        // Keep a same-id placeholder so "is it already on the page?" checks still see it (no second copy).
        . 'function park(parent,el,ref){var p=null;if(el.id){p=document.createElement("script");p.type="text/ft-held";p.id=el.id;ib.call(parent,p,ref&&ref.parentNode===parent?ref:null);}q.push({parent:parent,el:el,ref:ref,p:p});return el;}'
        . 'Node.prototype.appendChild=function(el){return hold(el)?park(this,el,null):ap.apply(this,arguments);};'
        . 'Node.prototype.insertBefore=function(el,ref){return hold(el)?park(this,el,ref):ib.apply(this,arguments);};'
        . 'function release(){if(go)return;go=true;ev.forEach(function(e){window.removeEventListener(e,release,true);});'
        . 'q.forEach(function(it){var r=it.ref&&it.ref.parentNode===it.parent?it.ref:null;if(it.p&&it.p.parentNode){r=it.p;}ib.call(it.parent,it.el,r);if(it.p&&it.p.parentNode)it.p.parentNode.removeChild(it.p);});q=[];'
        . 'document.querySelectorAll("script[type=\\"text/ft-delayed\\"]").forEach(function(o){var s=document.createElement("script");'
        . 'for(var i=0;i<o.attributes.length;i++){var a=o.attributes[i];if(a.name!=="type"&&a.name!=="data-ft-src")s.setAttribute(a.name,a.value);}'
        . 's.src=o.getAttribute("data-ft-src");if(!o.hasAttribute("defer")&&!o.hasAttribute("async"))s.async=false;o.parentNode.replaceChild(s,o);});}'
        . 'window.ftReleaseScripts=release;'
        . 'ev.forEach(function(e){window.addEventListener(e,release,{capture:true,passive:true});});'
        . 'function timer(){setTimeout(release,8000);}if(document.readyState==="complete")timer();else window.addEventListener("load",timer);'
        . '})();';
}

/* WordPress pages: the gate first in <head>. */
add_action('wp_head', function () {
    if (is_admin()) {
        return;
    }
    echo '<script id="ft-gate">' . ft_third_party_gate_js() . "</script>\n";
}, -10000);

/* Static <script src> tags from those services in the page HTML wait for the gate too (CallRail excluded). */
function ft_third_party_gate_html($html) {
    $re = '#<script\b([^>]*?)\bsrc=(["\'])((?:https?:)?//[^"\']*(?:' . ft_third_party_gate_hosts() . ')[^"\']*)\2([^>]*)>\s*</script>#i';
    return preg_replace_callback($re, function ($m) {
        $attrs = $m[1] . $m[4];
        if (preg_match('#\btype=(["\'])(?!text/javascript|module|application/javascript)#i', $attrs)) {
            return $m[0];
        }
        $attrs = preg_replace('#\btype=(["\'])[^"\']*\1#i', '', $attrs);
        return '<script type="text/ft-delayed" data-ft-src=' . $m[2] . $m[3] . $m[2] . $attrs . '></script>';
    }, $html);
}
