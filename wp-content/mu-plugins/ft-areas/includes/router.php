<?php
/**
 * Master postal code router.
 *
 * Builds one lookup map from every published, active city page plus the extra
 * covered cities typed into Areas > Postal Code Router & Settings, then answers
 * lookups in PHP, over REST (/wp-json/ft-areas/v1/lookup?postal=L8P1A1) and in
 * the browser (the same map is printed on Areas pages for instant checks).
 *
 * Match order: any neighbourhood's exact 3-character code, then any city's exact
 * 3-character code, then a city's 2-character prefix. Inside the same level, when
 * two cities claim one code, the first (page Order, then extra cities) keeps it
 * and the clash is listed on the settings page.
 */

if (!defined('ABSPATH')) {
    exit;
}

const FT_AREAS_ROUTER_CACHE = 'ft_areas_router_' . FT_AREAS_VERSION;

function ft_areas_router_flush() {
    delete_transient(FT_AREAS_ROUTER_CACHE);
}

add_action('save_post_' . FT_AREAS_CPT, 'ft_areas_router_flush');
add_action('acf/save_post', function ($post_id) {
    if (is_numeric($post_id) && get_post_type($post_id) === FT_AREAS_CPT) {
        ft_areas_router_flush();
    }
}, 20);
add_action('transition_post_status', function ($new, $old, $post) {
    if ($post && $post->post_type === FT_AREAS_CPT) {
        ft_areas_router_flush();
    }
}, 10, 3);
add_action('deleted_post', 'ft_areas_router_flush');
add_action('update_option_' . FT_AREAS_OPTION, 'ft_areas_router_flush');
add_action('add_option_' . FT_AREAS_OPTION, 'ft_areas_router_flush');

/**
 * @return array{cities: array, fsa: array, prefix: array, conflicts: array, rows: array}
 */
function ft_areas_router_map($fresh = false) {
    if (!$fresh) {
        $cached = get_transient(FT_AREAS_ROUTER_CACHE);
        if (is_array($cached) && isset($cached['cities'])) {
            return $cached;
        }
    }

    $map = ['cities' => [], 'fsa' => [], 'prefix' => [], 'conflicts' => [], 'rows' => []];

    $claim = function ($kind, $code, $city_index, $hood, $source) use (&$map) {
        $bucket = $kind === 'prefix' ? 'prefix' : 'fsa';
        $entry = $kind === 'prefix' ? [$city_index, ''] : [$city_index, $hood];
        if (isset($map[$bucket][$code])) {
            $owner = $map[$bucket][$code];
            // Same city listing a code twice (city level + neighbourhood) is fine; keep the neighbourhood name.
            if ($owner[0] === $city_index) {
                if ($hood !== '' && $owner[1] === '') {
                    $map[$bucket][$code] = $entry;
                }
                return;
            }
            $map['conflicts'][] = [
                'code'  => $code,
                'kept'  => $map['cities'][$owner[0]]['name'],
                'other' => $map['cities'][$city_index]['name'],
            ];
            return;
        }
        $map[$bucket][$code] = $entry;
        $map['rows'][] = ['code' => $code, 'city' => $city_index, 'hood' => $hood, 'source' => $source];
    };

    // 0 = neighbourhood codes, 1 = city-level 3-character codes, 2 = 2-character prefixes.
    $queue = [[], [], []];

    $posts = get_posts([
        'post_type'      => FT_AREAS_CPT,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
        'no_found_rows'  => true,
    ]);

    foreach ($posts as $post) {
        if (!ft_areas_is_active($post->ID)) {
            continue;
        }
        $region = (string) ft_areas_field('region', $post->ID);
        $index = count($map['cities']);
        $map['cities'][] = [
            'name'     => ft_areas_city_name($post->ID),
            'slug'     => $post->post_name,
            'url'      => get_permalink($post),
            'page'     => true,
            'featured' => (bool) ft_areas_field('is_featured', $post->ID),
            'region'   => $region,
            'regionLabel' => ft_areas_region_label($region),
            'id'       => $post->ID,
        ];

        foreach (ft_areas_rows('neighbourhoods', ['name', 'fsas'], $post->ID) as $row) {
            foreach (ft_areas_split_codes($row['fsas'] ?? '') as $code) {
                $queue[0][] = ['fsa', $code, $index, trim((string) ($row['name'] ?? '')), 'page'];
            }
        }
        foreach (ft_areas_split_codes(ft_areas_field('fsa_prefixes', $post->ID), 'prefix') as $code) {
            $queue[strlen($code) === 2 ? 2 : 1][] = [strlen($code) === 2 ? 'prefix' : 'fsa', $code, $index, '', 'page'];
        }
    }

    // A community that already has its own published page is not listed twice.
    $page_names = array_map('strtolower', array_column($map['cities'], 'name'));
    foreach ((array) ft_areas_setting('extra_cities') as $extra) {
        $name = trim((string) ($extra['name'] ?? ''));
        if ($name === '' || in_array(strtolower($name), $page_names, true)) {
            continue;
        }
        $url = trim((string) ($extra['url'] ?? ''));
        $index = count($map['cities']);
        $map['cities'][] = [
            'name'     => $name,
            'slug'     => sanitize_title($name),
            'url'      => $url !== '' ? ft_areas_resolve_url($url) : '',
            'page'     => $url !== '',
            'featured' => false,
            'region'   => (string) ($extra['region'] ?? ''),
            'regionLabel' => ft_areas_region_label($extra['region'] ?? ''),
            'id'       => 0,
        ];
        foreach (ft_areas_split_codes($extra['codes'] ?? '', 'prefix') as $code) {
            $queue[strlen($code) === 2 ? 2 : 1][] = [strlen($code) === 2 ? 'prefix' : 'fsa', $code, $index, '', 'extra'];
        }
    }

    foreach ($queue as $claims) {
        foreach ($claims as $c) {
            $claim($c[0], $c[1], $c[2], $c[3], $c[4]);
        }
    }

    ksort($map['fsa']);
    ksort($map['prefix']);
    set_transient(FT_AREAS_ROUTER_CACHE, $map, DAY_IN_SECONDS);
    return $map;
}

/**
 * Looks up a postal code. $current_slug is the city page the visitor is on (or '' on the hub).
 *
 * relation:
 *   same       - the code belongs to the city page being viewed
 *   other_page - another city with its own page covers it
 *   no_page    - covered by an extra city that has no page yet (book from the current page)
 *   none       - valid Ontario/Canadian code we do not list
 */
function ft_areas_lookup($postal, $current_slug = '') {
    $parsed = ft_areas_parse_postal($postal);
    $phone = ft_areas_setting('phone');
    $hub = ft_areas_hub_url();

    if ($parsed['status'] !== 'valid') {
        return [
            'status'  => $parsed['status'],
            'covered' => false,
            'message' => $parsed['status'] === 'empty'
                ? 'Please enter your postal code (for example K1P 5G4, or just K1P).'
                : 'That doesn’t look like a Canadian postal code. Use the format A1A 1A1, or the first 3 characters.',
        ];
    }

    $map = ft_areas_router_map();
    $fsa = $parsed['fsa'];
    $hit = $map['fsa'][$fsa] ?? $map['prefix'][substr($fsa, 0, 2)] ?? null;

    $out = [
        'status'  => 'valid',
        'postal'  => $parsed['display'],
        'fsa'     => $fsa,
        'ontario' => ft_areas_is_ontario_fsa($fsa),
        'covered' => false,
        'match'   => null,
        'relation' => 'none',
        'phone'   => $phone,
        'hubUrl'  => $hub,
    ];

    if (!$hit) {
        $out['message'] = $out['ontario']
            ? sprintf('%s is outside the areas we list. Call %s with your postal code and we’ll check whether we can visit.', $parsed['display'], $phone)
            : sprintf('%s is outside Ontario. Floors Today visits homes in Ontario only.', $parsed['display']);
        return $out;
    }

    $city = $map['cities'][$hit[0]];
    $out['covered'] = true;
    $out['match'] = [
        'city'         => $city['name'],
        'slug'         => $city['slug'],
        'url'          => $city['url'],
        'hasPage'      => (bool) $city['page'],
        'neighbourhood' => $hit[1],
        'region'       => $city['region'],
        'regionLabel'  => $city['regionLabel'],
    ];

    if ($current_slug !== '' && $city['slug'] === $current_slug && $city['page']) {
        $out['relation'] = 'same';
        $out['message'] = sprintf('%s is in %s. We visit homes there by appointment.', $parsed['display'], $hit[1] !== '' ? $hit[1] . ', ' . $city['name'] : $city['name']);
    } elseif ($city['page'] && $city['url'] !== '') {
        $out['relation'] = 'other_page';
        $out['message'] = sprintf('%s is in %s, and we visit homes there.', $parsed['display'], $city['name']);
    } else {
        $out['relation'] = 'no_page';
        $out['message'] = sprintf('%s is in %s, and we visit homes there. Book your free estimate below.', $parsed['display'], $city['name']);
    }

    return $out;
}

/* Compact map for the browser: same data the REST route uses. */
function ft_areas_router_client_data() {
    $map = ft_areas_router_map();
    return [
        'cities' => array_map(function ($c) {
            return [
                'name' => $c['name'], 'slug' => $c['slug'], 'url' => $c['url'], 'page' => (bool) $c['page'],
                'region' => $c['region'], 'regionLabel' => $c['regionLabel'],
            ];
        }, $map['cities']),
        'fsa'    => $map['fsa'] ?: new stdClass(),
        'prefix' => $map['prefix'] ?: new stdClass(),
    ];
}

add_action('rest_api_init', function () {
    register_rest_route('ft-areas/v1', '/lookup', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'args'                => [
            // Wrapped so only the value is passed (REST also passes the request, which sanitize_title() would treat as text).
            'postal' => ['type' => 'string', 'required' => true, 'sanitize_callback' => function ($value) { return sanitize_text_field((string) $value); }],
            'city'   => ['type' => 'string', 'required' => false, 'sanitize_callback' => function ($value) { return sanitize_title((string) $value); }],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $result = ft_areas_lookup((string) $request->get_param('postal'), (string) $request->get_param('city'));
            $response = rest_ensure_response($result);
            $response->header('Cache-Control', 'public, max-age=300');
            return $response;
        },
    ]);
});
