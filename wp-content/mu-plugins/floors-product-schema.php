<?php
/**
 * Plugin Name: Floors Product Schema
 * Description: Products are quote-based (no price), but Rank Math still adds an "offers" block with only the URL and
 *              availability, which Search Console reports as a critical error ("Either 'price' or
 *              'priceSpecification.price' should be specified"). On every page, a Product without a price loses only
 *              its "offers"; name, description, brand, SKU, images and the rest stay. A product that does have a price
 *              keeps its offers as they are.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** True when one Offer / AggregateOffer (or a list of them) carries a price. */
function ft_schema_offer_has_price($offer) {
    if (!is_array($offer)) {
        return false;
    }
    if (isset($offer[0])) { // a list of offers
        foreach ($offer as $o) {
            if (ft_schema_offer_has_price($o)) {
                return true;
            }
        }
        return false;
    }
    foreach (['price', 'lowPrice', 'highPrice'] as $k) {
        if (isset($offer[$k]) && trim((string) $offer[$k]) !== '') {
            return true;
        }
    }
    $spec = $offer['priceSpecification'] ?? null;
    if (is_array($spec)) {
        foreach (isset($spec[0]) ? $spec : [$spec] as $s) {
            if (is_array($s) && isset($s['price']) && trim((string) $s['price']) !== '') {
                return true;
            }
        }
    }
    return false;
}

/** Product (also ["Product", ...]) without a price: drop "offers". Walks the whole schema, @graph included. */
function ft_schema_strip_priceless_offers($node) {
    if (!is_array($node)) {
        return $node;
    }
    $types = isset($node['@type']) ? (array) $node['@type'] : [];
    $isProduct = (bool) array_intersect($types, ['Product', 'ProductGroup', 'IndividualProduct']);
    if ($isProduct && array_key_exists('offers', $node) && !ft_schema_offer_has_price($node['offers'])) {
        unset($node['offers']);
    }
    foreach ($node as $k => $v) {
        if (is_array($v)) {
            $node[$k] = ft_schema_strip_priceless_offers($v);
        }
    }
    return $node;
}

// Last, after Rank Math (and anything else) has built the page's schema.
add_filter('rank_math/json_ld', function ($data) {
    return is_array($data) ? ft_schema_strip_priceless_offers($data) : $data;
}, 99999);
