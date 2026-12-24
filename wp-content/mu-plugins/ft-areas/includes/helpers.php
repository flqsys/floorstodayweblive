<?php
/**
 * Shared helpers: settings, regions, field reading, postal code parsing.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ft_areas_regions() {
    return [
        'ottawa-east'   => 'Ottawa & Eastern Ontario',
        'gta'           => 'Greater Toronto Area',
        'hamilton'      => 'Hamilton & Niagara',
        'southwestern'  => 'Southwestern Ontario',
        'central'       => 'Central Ontario',
    ];
}

function ft_areas_region_label($key) {
    $regions = ft_areas_regions();
    return $regions[$key] ?? '';
}

function ft_areas_default_settings() {
    return [
        'phone'               => '(888) 772-7848',
        'coupon_headline'     => 'Subscribe and Get a $300* Flooring Coupon',
        'coupon_text'         => 'Receive your $300* installation savings voucher plus flooring care tips and seasonal promotions.',
        'coupon_terms'        => '*Minimum project terms apply. See our <a href="/terms-of-use/">Terms of Use</a> for details.',
        'hub_seo_title'       => 'Flooring Service Areas in Ontario | Floors Today',
        'hub_meta'            => 'Find out where Floors Today offers shop-at-home flooring in Ontario. Check your postal code and book a free in-home estimate for flooring and installation.',
        'hub_title'           => 'Flooring Service Areas in Ontario',
        'hub_intro'           => 'Floors Today brings flooring samples to your home. Enter the postal code of the home where you want new floors to see if we visit your area, then book a free in-home estimate.',
        'hub_cta'             => 'Book a Free In-Home Estimate',
        'hub_bottom_heading'  => 'Ready to see flooring samples in your home?',
        'lead_endpoint'       => '',
        'newsletter_endpoint' => '',
        'lead_source'         => 'Areas page estimate form',
        'coupon_source'       => 'Areas page coupon form',
        'extra_cities'        => ft_areas_builtin_cities(),
    ];
}

function ft_areas_settings() {
    static $cache = null;
    if ($cache === null) {
        $saved = get_option(FT_AREAS_OPTION, []);
        $cache = wp_parse_args(is_array($saved) ? $saved : [], ft_areas_default_settings());
    }
    return $cache;
}

function ft_areas_setting($key) {
    $s = ft_areas_settings();
    return $s[$key] ?? '';
}

/* Empty endpoint settings fall back to the site's own lead inbox and newsletter routes. */
function ft_areas_lead_endpoint() {
    $url = trim((string) ft_areas_setting('lead_endpoint'));
    return $url !== '' ? ft_areas_resolve_url($url) : rest_url('floors-today/v1/inbox-leads');
}

function ft_areas_newsletter_endpoint() {
    $url = trim((string) ft_areas_setting('newsletter_endpoint'));
    return $url !== '' ? ft_areas_resolve_url($url) : rest_url('floors-integrations/v1/newsletter');
}

function ft_areas_resolve_url($url) {
    return str_starts_with($url, '/') ? home_url($url) : $url;
}

function ft_areas_hub_url() {
    $page = function_exists('ft_areas_hub_page_id') ? ft_areas_hub_page_id() : 0;
    if ($page) {
        return get_permalink($page);
    }
    return get_post_type_archive_link(FT_AREAS_CPT) ?: home_url('/areas/');
}

function ft_areas_tel($phone) {
    $digits = preg_replace('/\D/', '', (string) $phone);
    if (strlen($digits) === 10) {
        $digits = '1' . $digits;
    }
    return 'tel:+' . $digits;
}

/**
 * Field reader. Uses ACF when it is active; otherwise reads the same values
 * straight from post meta (ACF keeps repeaters as name_0_sub rows), so pages
 * keep rendering if ACF is ever switched off.
 */
function ft_areas_field($name, $post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    if (function_exists('get_field')) {
        return get_field($name, $post_id);
    }
    return get_post_meta($post_id, $name, true);
}

function ft_areas_rows($name, array $subs, $post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $rows = [];
    if (function_exists('get_field')) {
        $value = get_field($name, $post_id);
        $rows = is_array($value) ? $value : [];
    } else {
        $count = (int) get_post_meta($post_id, $name, true);
        for ($i = 0; $i < $count; $i++) {
            $row = [];
            foreach ($subs as $sub) {
                $row[$sub] = get_post_meta($post_id, $name . '_' . $i . '_' . $sub, true);
            }
            $rows[] = $row;
        }
    }
    // Drop rows where every text value is empty.
    return array_values(array_filter($rows, function ($row) {
        foreach ((array) $row as $v) {
            if (is_string($v) && trim(wp_strip_all_tags($v)) !== '') {
                return true;
            }
        }
        return false;
    }));
}

function ft_areas_city_name($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $name = trim((string) ft_areas_field('city_name', $post_id));
    return $name !== '' ? $name : get_the_title($post_id);
}

function ft_areas_city_phone($post_id = null) {
    $override = trim((string) ft_areas_field('phone_override', $post_id));
    return $override !== '' ? $override : ft_areas_setting('phone');
}

function ft_areas_is_active($post_id) {
    $v = ft_areas_field('is_active', $post_id);
    // New field with no saved value yet counts as active.
    return $v === null || $v === '' || (bool) $v;
}

/* ---------------- Postal codes ---------------- */

/* Canada Post: no D, F, I, O, Q, U anywhere; no W or Z as the first letter. */
const FT_AREAS_FSA_RE = '/^[ABCEGHJ-NPRSTVXY][0-9][ABCEGHJ-NPRSTV-Z]$/';
const FT_AREAS_FULL_RE = '/^([ABCEGHJ-NPRSTVXY][0-9][ABCEGHJ-NPRSTV-Z])[0-9][ABCEGHJ-NPRSTV-Z][0-9]$/';

/**
 * Returns ['status' => 'empty'|'invalid'|'valid', 'fsa' => 'K1P', 'display' => 'K1P 5G4'].
 */
function ft_areas_parse_postal($raw) {
    $clean = strtoupper(preg_replace('/[\s\-]+/', '', (string) $raw));
    if ($clean === '') {
        return ['status' => 'empty'];
    }
    if (strlen($clean) === 3 && preg_match(FT_AREAS_FSA_RE, $clean)) {
        return ['status' => 'valid', 'fsa' => $clean, 'display' => $clean, 'full' => false];
    }
    if (preg_match(FT_AREAS_FULL_RE, $clean, $m)) {
        return ['status' => 'valid', 'fsa' => $m[1], 'display' => substr($clean, 0, 3) . ' ' . substr($clean, 3), 'full' => true];
    }
    return ['status' => 'invalid'];
}

/**
 * Splits staff input like "K1P, K1R; k2a" or ranges "L8A-L8Z" into clean codes.
 * $mode: 'fsa' keeps only 3-character FSAs; 'prefix' keeps 2-character prefixes (K1)
 * and full FSAs; ranges expand within the same 2-character prefix.
 */
function ft_areas_split_codes($raw, $mode = 'fsa') {
    $parts = preg_split('/[\s,;\/]+/', strtoupper((string) $raw), -1, PREG_SPLIT_NO_EMPTY);
    $out = [];
    foreach ($parts as $part) {
        if (preg_match('/^([A-Z][0-9])([A-Z])\-([A-Z][0-9])?([A-Z])$/', $part, $m)) {
            $prefix = $m[1];
            if (!empty($m[3]) && $m[3] !== $prefix) {
                continue; // ranges across prefixes are ambiguous; list them separately
            }
            foreach (range($m[2], $m[4]) as $letter) {
                $code = $prefix . $letter;
                if (preg_match(FT_AREAS_FSA_RE, $code)) {
                    $out[] = $code;
                }
            }
            continue;
        }
        if (strlen($part) === 3 && preg_match(FT_AREAS_FSA_RE, $part)) {
            $out[] = $part;
        } elseif ($mode === 'prefix' && preg_match('/^[ABCEGHJ-NPRSTVXY][0-9]$/', $part)) {
            $out[] = $part;
        }
    }
    return array_values(array_unique($out));
}

function ft_areas_is_ontario_fsa($fsa) {
    return (bool) preg_match('/^[KLMNP]/', (string) $fsa);
}

/* "K1, K2 & K4" */
function ft_areas_join_list(array $items) {
    $items = array_values($items);
    if (count($items) < 2) {
        return implode('', $items);
    }
    $last = array_pop($items);
    return implode(', ', $items) . ' & ' . $last;
}

/**
 * Short description for a city card on the hub: the city page's meta description (or hero lead),
 * else the built-in text for that community, else a general line.
 */
function ft_areas_card_text(array $city) {
    if (!empty($city['id'])) {
        $text = trim((string) ft_areas_field('meta_description', $city['id'])) ?: trim((string) ft_areas_field('hero_lead', $city['id']));
        if ($text !== '') {
            return $text;
        }
    }
    $builtin = function_exists('ft_areas_builtin_descriptions') ? ft_areas_builtin_descriptions() : [];
    $key = strtolower((string) ($city['name'] ?? ''));
    if (!empty($builtin[$key])) {
        return $builtin[$key];
    }
    return 'Free in-home flooring estimates in ' . ($city['name'] ?? 'your area') . ' — we bring hardwood, vinyl plank, laminate and carpet samples to your door.';
}

/* 2-character postal prefixes each city covers, from the router map: [city index => ['K1', 'K2']]. */
function ft_areas_city_prefixes(array $map) {
    $out = [];
    foreach ($map['rows'] as $row) {
        $out[$row['city']][substr($row['code'], 0, 2)] = true;
    }
    foreach ($out as $i => $set) {
        $list = array_keys($set);
        sort($list);
        $out[$i] = $list;
    }
    return $out;
}
