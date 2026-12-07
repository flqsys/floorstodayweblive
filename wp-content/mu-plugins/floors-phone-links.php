<?php
/**
 * Plugin Name: Floors Phone Links
 * Description: Every phone link on the site uses the full international form (tel:+18887727848), whether it is built
 *              from the Phone setting or typed into a page, field or button in the backend. Only the link changes;
 *              the number people see stays exactly as written. CallRail's number swap is unaffected (it matches digits).
 */

if (!defined('ABSPATH')) {
    exit;
}

/** "(888) 772-7848", "1-888-772-7848", "8887727848" -> "+18887727848". Other lengths come back as digits (+ kept). */
function ft_phone_e164($phone) {
    $raw = trim((string) $phone);
    $digits = preg_replace('/\D+/', '', $raw);
    if ($digits === '') {
        return '';
    }
    if (strlen($digits) === 10) {
        return '+1' . $digits;
    }
    if (strlen($digits) === 11 && $digits[0] === '1') {
        return '+' . $digits;
    }
    return ($raw[0] === '+' ? '+' : '') . $digits;
}

/** The full link for a phone number: "tel:+18887727848" ('' if there is no number). */
function ft_tel_href($phone) {
    $n = ft_phone_e164($phone);
    return $n === '' ? '' : 'tel:' . $n;
}

/*
 * Links typed by hand in the backend (page text, FAQ answers, button URL fields...) are fixed on the way out:
 * href="tel:18887727848" or href="tel:888-772-7848" becomes href="tel:+18887727848". Only href values that start
 * with tel: are touched, and only when they hold a 10-digit (or 1 + 10-digit) number.
 */
function ft_phone_links_fix_html($html) {
    if (!is_string($html) || stripos($html, 'tel:') === false) {
        return $html;
    }
    // A call link whose text is the site's number but which dials something else (a typo such as
    // tel:1887727848 under "1-888-772-7848", e.g. in page-builder content) dials the site's number.
    $site = ft_phone_e164(ft_site_phone());
    if ($site !== '') {
        $norm = function ($d) { return strlen($d) === 10 ? '1' . $d : $d; };
        $siteDigits = $norm(preg_replace('/\D+/', '', $site));
        $html = preg_replace_callback('#(<a\b[^>]*?\bhref\s*=\s*)(["\'])tel:([^"\']*)\2([^>]*>)(.*?)(</a>)#is', function ($m) use ($norm, $siteDigits, $site) {
            $text = trim(html_entity_decode(wp_strip_all_tags($m[5]), ENT_QUOTES));
            if ($text === '' || !preg_match('/^[\s+().\-\d]+$/', $text)) {
                return $m[0]; // not just a phone number (an icon, "Call us", ...)
            }
            $shown = $norm(preg_replace('/\D+/', '', $text));
            $dials = $norm(preg_replace('/\D+/', '', rawurldecode($m[3])));
            if ($shown !== $siteDigits || $dials === $siteDigits) {
                return $m[0];
            }
            return $m[1] . $m[2] . 'tel:' . $site . $m[2] . $m[4] . $m[5] . $m[6];
        }, $html);
    }
    return preg_replace_callback('/(\bhref\s*=\s*)(["\'])tel:([^"\']*)\2/i', function ($m) {
        $value = rawurldecode($m[3]);
        $digits = preg_replace('/\D+/', '', $value);
        if (!(strlen($digits) === 10 || (strlen($digits) === 11 && $digits[0] === '1'))) {
            return $m[0];
        }
        return $m[1] . $m[2] . 'tel:' . ft_phone_e164($digits) . $m[2];
    }, $html);
}

/* ---------- One phone number for the whole site: Settings (Next Homepage > Phone) ----------
 * In any page text, FAQ answer or field in the backend write:
 *   [ft_phone]       the number as set in the Phone setting, e.g. (888) 772-7848
 *   [ft_phone_link]  the same number as a call link: <a href="tel:+18887727848">(888) 772-7848</a>
 *   [ft_phone_tel]   only the link address, for URL fields (e.g. a button): tel:+18887727848
 * Change the Phone setting once and every page follows.
 */
function ft_site_phone() {
    $s = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
    return trim((string) ($s['phone'] ?? ''));
}

function ft_phone_tokens_expand($value) {
    if (!is_string($value) || strpos($value, '[ft_phone') === false) {
        return $value;
    }
    $phone = ft_site_phone();
    $tel = ft_tel_href($phone);
    return strtr($value, [
        '[ft_phone_link]' => $tel !== '' ? '<a href="' . esc_attr($tel) . '">' . esc_html($phone) . '</a>' : esc_html($phone),
        '[ft_phone_tel]' => $tel,
        '[ft_phone]' => esc_html($phone),
    ]);
}

add_shortcode('ft_phone', function () { return esc_html(ft_site_phone()); });
add_shortcode('ft_phone_tel', function () { return ft_tel_href(ft_site_phone()); });
add_shortcode('ft_phone_link', function () { return ft_phone_tokens_expand('[ft_phone_link]'); });
// Fields (ACF, including repeater rows such as FAQ answers) and page text, before anything escapes them;
// this is also what makes [ft_phone_tel] work inside href="..." and in URL fields.
add_filter('acf/format_value', 'ft_phone_tokens_expand', 5);
add_filter('the_content', 'ft_phone_tokens_expand', 5);
add_filter('widget_text', 'ft_phone_tokens_expand', 5);

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax() || wp_is_json_request() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    // Last pass on the finished page: any code still left, then every tel: link to the +1 form.
    ob_start(function ($html) { return ft_phone_links_fix_html(ft_phone_tokens_expand($html)); });
}, -100000); // before the homepage handler (which prints the page and exits), so its output is covered too

/* ---------- One-time switch: numbers typed in the backend -> the codes above ----------
 * Runs once (on the first wp-admin visit after deploy). Only the site's own number (888) 772-7848, written any way
 * (1-888-772-7848, +18887727848, tel:18887727848...), is replaced; other numbers are left alone. Page builder data
 * (_elementor_*), revisions and ACF field definitions are not touched. Every old value is kept in the option
 * ft_phone_tokens_backup, so ft_phone_tokens_restore() puts everything back exactly.
 */
const FT_PHONE_TOKENS_VERSION = 1;

function ft_phone_tokens_convert($text) {
    $num = '(?:\+?1[\s.\-]?)?\(?888\)?[\s.\-]?772[\s.\-]?7848';
    // A whole call link around our number (or around nothing/an icon) -> the link code / a link with the code.
    // A call link that shows our number but dials something else (a typo such as tel:1887727848 on the
    // Warranty page) is fixed the same way.
    $text = preg_replace_callback('#<a\b([^>]*?)\bhref=(["\'])tel:([^"\']*)\2([^>]*)>(.*?)</a>#is', function ($m) use ($num) {
        $inner = trim(wp_strip_all_tags($m[5]));
        $ours = (bool) preg_match('#^\s*' . $num . '\s*$#', rawurldecode($m[3]));
        if (!$ours && !preg_match('#^' . $num . '$#', $inner)) {
            return $m[0]; // somebody else's number: left alone
        }
        $m = [$m[0], $m[1], $m[2], $m[4], $m[5]]; // same shape as before: attrs, quote, attrs after, inner
        if ($inner === '' || preg_match('#^' . $num . '$#', $inner)) {
            return $inner === '' ? '<a' . $m[1] . 'href="[ft_phone_tel]"' . $m[3] . '>' . $m[4] . '</a>' : '[ft_phone_link]';
        }
        return '<a' . $m[1] . 'href="[ft_phone_tel]"' . $m[3] . '>' . preg_replace('#' . $num . '#', '[ft_phone]', $m[4]) . '</a>';
    }, $text);
    // A URL field holding only the call link.
    if (preg_match('#^\s*tel:' . $num . '\s*$#', $text)) {
        return '[ft_phone_tel]';
    }
    // The number written as plain text.
    return preg_replace('#(?<![\d\[])' . $num . '(?!\d)#', '[ft_phone]', $text);
}

function ft_phone_tokens_targets() {
    global $wpdb;
    $like = "(%s LIKE '%%7727848%%' OR %s LIKE '%%772-7848%%' OR %s LIKE '%%772.7848%%' OR %s LIKE '%%772 7848%%')";
    $posts = $wpdb->get_results("SELECT ID, post_content FROM {$wpdb->posts} WHERE post_status IN ('publish','private','draft','future','pending') AND post_type NOT IN ('revision','acf-field','acf-field-group','nav_menu_item') AND " . sprintf($like, 'post_content', 'post_content', 'post_content', 'post_content'));
    // Fields of real pages/posts only (not of revisions, which keep their own copies of every field).
    $meta = $wpdb->get_results("SELECT m.meta_id, m.post_id, m.meta_key, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_status IN ('publish','private','draft','future','pending') AND p.post_type NOT IN ('revision','acf-field','acf-field-group','nav_menu_item') WHERE m.meta_key NOT LIKE '\\_%' AND " . sprintf($like, 'm.meta_value', 'm.meta_value', 'm.meta_value', 'm.meta_value'));
    return [$posts, $meta];
}

function ft_phone_tokens_migrate() {
    global $wpdb;
    if ((int) get_option('ft_phone_tokens_done', 0) >= FT_PHONE_TOKENS_VERSION || get_transient('ft_phone_tokens_lock')) {
        return;
    }
    set_transient('ft_phone_tokens_lock', 1, 300);
    [$posts, $meta] = ft_phone_tokens_targets();
    $backup = get_option('ft_phone_tokens_backup', []);
    $changed = 0;
    foreach ($posts as $p) {
        $new = ft_phone_tokens_convert($p->post_content);
        if ($new !== $p->post_content) {
            $backup[] = ['post', (int) $p->ID, 'post_content', $p->post_content];
            $wpdb->update($wpdb->posts, ['post_content' => $new], ['ID' => $p->ID]);
            clean_post_cache((int) $p->ID);
            $changed++;
        }
    }
    foreach ($meta as $m) {
        if (is_serialized($m->meta_value)) {
            continue; // structured values are left alone
        }
        $new = ft_phone_tokens_convert($m->meta_value);
        if ($new !== $m->meta_value) {
            $backup[] = ['meta', (int) $m->meta_id, (int) $m->post_id, $m->meta_value];
            $wpdb->update($wpdb->postmeta, ['meta_value' => $new], ['meta_id' => $m->meta_id]);
            wp_cache_delete((int) $m->post_id, 'post_meta');
            $changed++;
        }
    }
    update_option('ft_phone_tokens_backup', $backup, false);
    update_option('ft_phone_tokens_done', FT_PHONE_TOKENS_VERSION, false);
    update_option('ft_phone_tokens_log', gmdate('c') . ' - ' . $changed . ' values switched to the Phone setting codes', false);
    delete_transient('ft_phone_tokens_lock');
}
add_action('admin_init', 'ft_phone_tokens_migrate');

/** Undo the switch exactly (wp eval 'ft_phone_tokens_restore();'). */
function ft_phone_tokens_restore() {
    global $wpdb;
    foreach (array_reverse((array) get_option('ft_phone_tokens_backup', [])) as $b) {
        if ($b[0] === 'post') {
            $wpdb->update($wpdb->posts, ['post_content' => $b[3]], ['ID' => $b[1]]);
            clean_post_cache($b[1]);
        } else {
            $wpdb->update($wpdb->postmeta, ['meta_value' => $b[3]], ['meta_id' => $b[1]]);
            wp_cache_delete($b[2], 'post_meta');
        }
    }
    delete_option('ft_phone_tokens_backup'); // stays marked as done, so the switch does not run again by itself
}
