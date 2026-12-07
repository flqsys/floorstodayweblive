<?php
/**
 * Native homepage: the same page as the Next.js homepage app, built by the theme in PHP.
 * Switched on in Appearance > Native Pages > Homepage. The markup and class names follow the homepage app's components
 * exactly and use the same compiled stylesheet (assets/home/home.css), so it looks the same; every text, link and image
 * comes from the Homepage settings (ft_next_homepage_settings()). The page then goes through the same server step as the
 * Next export (floors-next-homepage-backend.php): SEO tags, schema, tracking, the settings bridge and the speed scripts.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FT_HOME_DIR', __DIR__);

/** Lucide icons used by the homepage (same SVG the app renders). */
function ft_home_icon($name, $class = '', $extra = '') {
    static $paths = [
        'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle>',
        'phone' => '<path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path>',
        'menu' => '<path d="M4 5h16"></path><path d="M4 12h16"></path><path d="M4 19h16"></path>',
        'x' => '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"></path>',
        'arrow-right' => '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>',
        'star' => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>',
        'check' => '<path d="M20 6 9 17l-5-5"></path>',
        'circle-question-mark' => '<circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path>',
        'calendar' => '<path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path>',
        'file-text' => '<path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"></path><path d="M14 2v5a1 1 0 0 0 1 1h5"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path>',
        'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.106-3.105c.32-.322.863-.22.983.218a6 6 0 0 1-8.259 7.057l-7.91 7.91a1 1 0 0 1-2.999-3l7.91-7.91a6 6 0 0 1 7.057-8.259c.438.12.54.662.219.984z"></path>',
        'shield' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>',
        'gift' => '<path d="M12 7v14"></path><path d="M20 11v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8"></path><path d="M7.5 7a1 1 0 0 1 0-5A4.8 8 0 0 1 12 7a4.8 8 0 0 1 4.5-5 1 1 0 0 1 0 5"></path><rect x="3" y="7" width="18" height="4" rx="1"></rect>',
        'mail' => '<path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect>',
        'lock' => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
    ];
    if (!isset($paths[$name])) {
        return '';
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-' . esc_attr($name) . ($class !== '' ? ' ' . esc_attr($class) : '') . '" aria-hidden="true"' . $extra . '>' . $paths[$name] . '</svg>';
}

/**
 * srcset for a photo/logo when smaller WebP copies of it sit next to it on S3, named "<name>-<width>w.webp"
 * (e.g. inhome-estimate-1-1.jpg -> inhome-estimate-1-1-480w.webp and inhome-estimate-1-1-800w.webp).
 * Returns '' (the image stays exactly as before) until every listed copy exists, so a missing upload never shows a
 * broken image. The check is remembered: a week when found, 1 hour when not (so a fresh upload shows up within the hour).
 */
function ft_home_srcset($url, array $widths) {
    if (!preg_match('#^(https://[^?\#"\s]+)\.(?:jpe?g|png)$#i', (string) $url, $m)) {
        return '';
    }
    $key = 'ft_srcset_' . md5($url . '|' . implode(',', $widths));
    $hit = get_transient($key);
    if (is_array($hit) && isset($hit['set'])) {
        return (string) $hit['set'];
    }
    $parts = [];
    foreach ($widths as $w) {
        $variant = $m[1] . '-' . (int) $w . 'w.webp';
        $r = wp_remote_head($variant, ['timeout' => 2, 'redirection' => 0]);
        if (is_wp_error($r) || (int) wp_remote_retrieve_response_code($r) !== 200) {
            $parts = [];
            break;
        }
        $parts[] = $variant . ' ' . (int) $w . 'w';
    }
    $set = implode(', ', $parts);
    set_transient($key, ['set' => $set], $set !== '' ? WEEK_IN_SECONDS : HOUR_IN_SECONDS);
    return $set;
}

/** ' srcset="..." sizes="..."' for an <img>, or '' when the smaller copies are not on S3 (see ft_home_srcset()). */
function ft_home_srcset_attrs($url, array $widths, $sizes) {
    $set = ft_home_srcset($url, $widths);
    return $set === '' ? '' : ' srcset="' . esc_attr($set) . '" sizes="' . esc_attr($sizes) . '"';
}

/** Same truthy test as the app's isEnabled(). */
function ft_home_on($value) {
    return $value === true || $value === '1' || $value === 'true' || $value === 1;
}

/** The page (head + body) before the shared homepage server step adds its tags and scripts. */
function ft_native_home_html() {
    $s = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
    $base = get_stylesheet_directory_uri() . '/native/assets/home/';
    $css = FT_HOME_DIR . '/../assets/home/home.css';
    $js = FT_HOME_DIR . '/../assets/home/home.js';
    $ver = function ($f) { return is_readable($f) ? (string) filemtime($f) : '1'; };
    $shell = function_exists('ft_next_homepage_shell_style_vars') ? ft_next_homepage_shell_style_vars($s) : '';

    ob_start();
    ?><!DOCTYPE html><html lang="en" class="TUV0iq_variable"><head><meta charSet="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1"/>
<link rel="preload" href="<?php echo esc_url($base . 'fonts/65341aea9fb91af5-s.p.1dqa_6e_ad4sj.woff2'); ?>" as="font" crossorigin="" type="font/woff2"/>
<?php
    /* Hero photos: each screen size preloads only its own, at high priority (it is the page's largest paint).
       Before the stylesheet below, so the browser asks for the photo straight away. */
    $img_base = (function_exists('ft_next_homepage_asset_url') ? ft_next_homepage_asset_url() : home_url('/public/')) . 'images/estimate-hero/';
    if (($s['hero_variant'] ?? '') === 'estimate') {
        echo '<link rel="preload" as="image" href="' . esc_url((string) ($s['mobile_hero_image'] ?? '') ?: $img_base . 'phone-hero.webp') . '" fetchPriority="high" media="(max-width: 639px)"/>';
        echo '<link rel="preload" as="image" href="' . esc_url((string) ($s['estimate_hero_image'] ?? '') ?: $img_base . 'hero-wood.webp') . '" fetchPriority="high" media="(min-width: 640px)"/>' . "\n";
    }
    /* The page's stylesheet is written into the page itself (about 17 KB compressed) instead of linked: the first paint,
       including the hero photo, no longer waits for a second download. Font paths are made absolute. */
    $css_text = is_readable($css) ? (string) file_get_contents($css) : '';
    if ($css_text !== '') {
        $css_text = str_replace('url(fonts/', 'url(' . $base . 'fonts/', $css_text);
        echo '<style id="ft-home-css">' . str_ireplace('</style', '<\/style', $css_text) . '</style>' . "\n";
    } else {
        echo '<link rel="stylesheet" href="' . esc_url($base . 'home.css?ver=' . $ver($css)) . '"/>' . "\n";
    }
    /* Hero photo drift: the photo is shown still (at the animation's first frame, so nothing jumps) until the page has
       loaded, then starts drifting. Visitors who prefer reduced motion never get the drift. */
    echo '<style id="ft-hero-drift">.ft-floor-drift{animation:none;will-change:auto;transform:scale(1.03) translate(-1%)}'
        . 'html.ft-loaded .ft-floor-drift{will-change:transform;animation:30s ease-in-out infinite alternate ft-floor-drift}'
        . '@media (prefers-reduced-motion:reduce){html.ft-loaded .ft-floor-drift{animation:none;will-change:auto}}</style>' . "\n";
    echo '<script id="ft-hero-drift-js">(function(){function go(){setTimeout(function(){document.documentElement.classList.add("ft-loaded");},300);}'
        . 'if(document.readyState==="complete")go();else window.addEventListener("load",go);})();</script>' . "\n";
?>
<?php
    /* What the homepage app added after loading: favicon, Meta Pixel and Google Analytics 4 (settings / Integrations). */
    if (($s['favicon_image'] ?? '') !== '') {
        foreach (['icon', 'shortcut icon', 'apple-touch-icon'] as $rel) {
            echo '<link rel="' . esc_attr($rel) . '" href="' . esc_url($s['favicon_image']) . '"/>';
        }
    }
    $pixel = preg_replace('/\D/', '', (string) ($s['fb_pixel_id'] ?? ''));
    if ($pixel !== '') {
        echo "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','" . esc_js($pixel) . "');fbq('track','PageView');</script>";
    }
    $ga4 = preg_replace('/[^A-Za-z0-9-]/', '', (string) ($s['ga4_measurement_id'] ?? ''));
    if ($ga4 !== '') {
        echo '<script async id="ft-ga4-script" src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr($ga4) . '"></script>'
            . "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js($ga4) . "');</script>";
    }
?>
</head><body class="font-sans antialiased bg-background"><div class="ft-homepage-shell" data-ready="true" style="<?php echo esc_attr($shell); ?>"><?php
    if (ft_home_on($s['show_header'] ?? '1')) {
        include FT_HOME_DIR . '/parts/header.php';
    }
    ?><main><?php
    foreach (['hero', 'process', 'comparison', 'categories', 'guarantee', 'deals', 'testimonials', 'cta'] as $part) {
        $file = FT_HOME_DIR . '/parts/' . $part . '.php';
        if (is_readable($file)) {
            include $file;
        }
    }
    ?></main><?php
    if (ft_home_on($s['show_footer'] ?? '1') && is_readable(FT_HOME_DIR . '/parts/footer.php')) {
        include FT_HOME_DIR . '/parts/footer.php';
    }
    ?></div><?php
    /* Chat widget (Settings > Integrations > chat embed code), same as on the other pages. */
    if (($s['chat_script_src'] ?? '') !== '') {
        echo '<script' . (($s['chat_script_id'] ?? '') !== '' ? ' id="' . esc_attr($s['chat_script_id']) . '"' : ' id="ft-chat-widget"') . ' src="' . esc_url($s['chat_script_src']) . '" defer></script>';
    }
    ?><script defer type="text/javascript" src="https://cdn.callrail.com/companies/658737536/fbd71403ba8790455742/12/swap.js"></script>
<script src="<?php echo esc_url($base . 'home.js?ver=' . $ver($js)); ?>" defer></script>
</body></html><?php
    return (string) ob_get_clean();
}
