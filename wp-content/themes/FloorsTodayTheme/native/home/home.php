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
    ];
    if (!isset($paths[$name])) {
        return '';
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-' . esc_attr($name) . ($class !== '' ? ' ' . esc_attr($class) : '') . '" aria-hidden="true"' . $extra . '>' . $paths[$name] . '</svg>';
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
<link rel="stylesheet" href="<?php echo esc_url($base . 'home.css?ver=' . $ver($css)); ?>"/>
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
    ?></div><script type="text/javascript" src="//cdn.callrail.com/companies/658737536/fbd71403ba8790455742/12/swap.js"></script>
<script src="<?php echo esc_url($base . 'home.js?ver=' . $ver($js)); ?>" defer></script>
</body></html><?php
    return (string) ob_get_clean();
}
