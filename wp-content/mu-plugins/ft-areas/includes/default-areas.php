<?php
/**
 * Built-in list of the communities Floors Today visits, used until the Extra cities table in
 * Areas > Postal Code Router & Settings is saved. After a save, that table is the list.
 */
if (!defined('ABSPATH')) {
    exit;
}

function ft_areas_builtin_cities() {
    return [
        ['name' => 'Ottawa', 'region' => 'ottawa-east', 'codes' => 'K1A, K1B, K1C, K1E, K1G, K1H, K1J, K1K, K1L, K1M, K1N, K1P, K1R, K1S, K1T, K1V, K1W, K1X, K1Y, K1Z, K2A, K2B, K2C, K2E, K2G, K2H, K2J, K2K, K2L, K2M, K2N, K2P, K2R, K2S, K2T, K2V, K2W, K2X, K2Y, K2Z, K4A, K4B, K4C, K4E, K4G, K4H, K4J, K4K, K4L, K4M, K4N, K4P, K4R, K4S, K4T, K4V, K4W, K4X, K4Y, K4Z', 'url' => ''],
        ['name' => 'Kingston', 'region' => 'ottawa-east', 'codes' => 'K7K, K7L, K7M, K7N, K7P', 'url' => ''],
        ['name' => 'Toronto', 'region' => 'gta', 'codes' => 'M1A, M1B, M1C, M1E, M1G, M1H, M1J, M1K, M1L, M1M, M1N, M1P, M1R, M1S, M1T, M1V, M1W, M1X, M1Y, M1Z, M2A, M2B, M2C, M2E, M2G, M2H, M2J, M2K, M2L, M2M, M2N, M2P, M2R, M2S, M2T, M2V, M2W, M2X, M2Y, M2Z, M3A, M3B, M3C, M3E, M3G, M3H, M3J, M3K, M3L, M3M, M3N, M3P, M3R, M3S, M3T, M3V, M3W, M3X, M3Y, M3Z, M4A, M4B, M4C, M4E, M4G, M4H, M4J, M4K, M4L, M4M, M4N, M4P, M4R, M4S, M4T, M4V, M4W, M4X, M4Y, M4Z, M5A, M5B, M5C, M5E, M5G, M5H, M5J, M5K, M5L, M5M, M5N, M5P, M5R, M5S, M5T, M5V, M5W, M5X, M5Y, M5Z, M6A, M6B, M6C, M6E, M6G, M6H, M6J, M6K, M6L, M6M, M6N, M6P, M6R, M6S, M6T, M6V, M6W, M6X, M6Y, M6Z, M7A, M7B, M7C, M7E, M7G, M7H, M7J, M7K, M7L, M7M, M7N, M7P, M7R, M7S, M7T, M7V, M7W, M7X, M7Y, M7Z, M8A, M8B, M8C, M8E, M8G, M8H, M8J, M8K, M8L, M8M, M8N, M8P, M8R, M8S, M8T, M8V, M8W, M8X, M8Y, M8Z, M9A, M9B, M9C, M9E, M9G, M9H, M9J, M9K, M9L, M9M, M9N, M9P, M9R, M9S, M9T, M9V, M9W, M9X, M9Y, M9Z', 'url' => ''],
        ['name' => 'Mississauga', 'region' => 'gta', 'codes' => 'L4T, L4V, L4W, L4X, L4Y, L4Z, L5A, L5B, L5C, L5E, L5G, L5H, L5J, L5K, L5L, L5M, L5N, L5P, L5R, L5S, L5T, L5V, L5W', 'url' => ''],
        ['name' => 'Brampton', 'region' => 'gta', 'codes' => 'L6P, L6R, L6S, L6T, L6V, L6W, L6X, L6Y, L6Z, L7A', 'url' => ''],
        ['name' => 'Markham', 'region' => 'gta', 'codes' => 'L3P, L3R, L3S, L6B, L6C, L6E, L6G', 'url' => ''],
        ['name' => 'Vaughan', 'region' => 'gta', 'codes' => 'L4H, L4J, L4K, L4L, L6A', 'url' => ''],
        ['name' => 'Richmond Hill', 'region' => 'gta', 'codes' => 'L4B, L4C, L4E, L4S', 'url' => ''],
        ['name' => 'Oakville', 'region' => 'gta', 'codes' => 'L6H, L6J, L6K, L6L, L6M', 'url' => ''],
        ['name' => 'Burlington', 'region' => 'gta', 'codes' => 'L7L, L7M, L7N, L7P, L7R, L7S, L7T', 'url' => ''],
        ['name' => 'Pickering', 'region' => 'gta', 'codes' => 'L1V, L1W, L1X, L1Y', 'url' => ''],
        ['name' => 'Ajax', 'region' => 'gta', 'codes' => 'L1S, L1T, L1Z', 'url' => ''],
        ['name' => 'Whitby', 'region' => 'gta', 'codes' => 'L1M, L1N, L1P, L1R', 'url' => ''],
        ['name' => 'Newmarket', 'region' => 'gta', 'codes' => 'L3X, L3Y', 'url' => ''],
        ['name' => 'Oshawa', 'region' => 'gta', 'codes' => 'L1G, L1H, L1J, L1K, L1L', 'url' => ''],
        ['name' => 'St. Catharines', 'region' => 'hamilton', 'codes' => 'L2M, L2N, L2P, L2R, L2S, L2T, L2W', 'url' => ''],
        ['name' => 'Niagara Falls', 'region' => 'hamilton', 'codes' => 'L2E, L2G, L2H, L2J', 'url' => ''],
        ['name' => 'Hamilton', 'region' => 'hamilton', 'codes' => 'L8A, L8B, L8C, L8E, L8G, L8H, L8J, L8K, L8L, L8M, L8N, L8P, L8R, L8S, L8T, L8V, L8W, L8X, L8Y, L8Z, L9A, L9B, L9C, L9G, L9H, L9K', 'url' => ''],
        ['name' => 'Barrie', 'region' => 'central', 'codes' => 'L4M, L4N, L9J', 'url' => ''],
        ['name' => 'Kitchener', 'region' => 'southwestern', 'codes' => 'N2A, N2B, N2C, N2E, N2G, N2H, N2M, N2N, N2P, N2R', 'url' => ''],
        ['name' => 'Waterloo', 'region' => 'southwestern', 'codes' => 'N2J, N2K, N2L, N2T, N2V', 'url' => ''],
        ['name' => 'Guelph', 'region' => 'southwestern', 'codes' => 'N1C, N1E, N1G, N1H, N1J, N1K, N1L', 'url' => ''],
        ['name' => 'Cambridge', 'region' => 'southwestern', 'codes' => 'N1P, N1R, N1S, N1T, N3C, N3E, N3H', 'url' => ''],
        ['name' => 'Brantford', 'region' => 'southwestern', 'codes' => 'N3P, N3R, N3S, N3T, N3V', 'url' => ''],
        ['name' => 'London', 'region' => 'southwestern', 'codes' => 'N5V, N5W, N5X, N5Y, N5Z, N6A, N6B, N6C, N6E, N6G, N6H, N6J, N6K, N6L, N6M, N6N, N6P', 'url' => ''],
    ];
}

function ft_areas_builtin_descriptions() {
    return [
        'ottawa' => 'Planning a flooring project in Ottawa? See which samples we can bring to your home, compare planks beside your cabinets and trim, and get a free written quote including installation.',
        'kingston' => 'Mobile shop-at-home flooring visits in Kingston — compare hardwood, vinyl plank, laminate and carpet samples in your own rooms and receive a free written estimate.',
        'toronto' => 'Shop-at-home flooring consultations across Toronto condos, semis and detached homes — we bring full-size hardwood, vinyl plank, laminate and carpet samples right to your door.',
        'mississauga' => 'Compare flooring colours in your Mississauga home’s natural light and receive a free written quote covering materials, installation, trim and cleanup.',
        'brampton' => 'Our specialists visit Brampton homes by appointment with durable hardwood, laminate, vinyl plank and carpet samples tailored to busy family spaces.',
        'markham' => 'See solid and engineered hardwood grains beside your existing stairs and cabinetry in Markham with a free, no-obligation in-home measurement and written estimate.',
        'vaughan' => 'Free in-home flooring consultations in Vaughan — see samples beside your cabinetry, stairs and trim, then get a clear written quote including installation.',
        'richmond hill' => 'Mobile flooring consultations in Richmond Hill — compare hardwood, vinyl, laminate and carpet in your own lighting before you decide.',
        'oakville' => 'We bring curated flooring samples to Oakville homes so you can compare finishes next to your existing floors and get a room-by-room written estimate.',
        'burlington' => 'Shop-at-home flooring visits in Burlington — compare samples in the rooms you plan to update and receive a free written quote including installation.',
        'pickering' => 'Free in-home flooring estimates in Pickering, with real samples, exact room measurements and transparent written pricing.',
        'ajax' => 'Mobile shop-at-home flooring consultations in Ajax — compare hardwood, vinyl plank, laminate and carpet at home with no obligation.',
        'whitby' => 'We bring flooring samples to Whitby homes by appointment and prepare a written quote covering materials, installation, trim and cleanup.',
        'newmarket' => 'Mobile flooring consultations in Newmarket — compare multiple options for the same rooms so you know the exact installed price before you decide.',
        'oshawa' => 'We bring curated flooring samples directly to Oshawa homeowners with clear, room-by-room written quotes and professional installation.',
        'st. catharines' => 'Shop for flooring at home in St. Catharines — a Floors Today specialist brings samples, measures your rooms and gives you a free written quote including installation.',
        'niagara falls' => 'Mobile flooring consultations in Niagara Falls — compare hardwood, vinyl, laminate and carpet samples in your own home and lighting.',
        'hamilton' => 'Free in-home flooring estimates across Hamilton — from century-home hardwood updates to basement vinyl plank over concrete.',
        'barrie' => 'Floors Today brings real samples to Barrie homes so you can compare finishes in your own lighting and schedule installation around your timeline.',
        'kitchener' => 'Shop for hardwood, vinyl, laminate or carpet at home in Kitchener with free room measurements and transparent written pricing.',
        'waterloo' => 'Free in-home flooring consultations in Waterloo — compare samples beside your cabinets and trim and get a written quote including installation.',
        'guelph' => 'Mobile shop-at-home flooring visits in Guelph — see samples in every room you plan to update and get a written estimate with zero obligation.',
        'cambridge' => 'Shop for hardwood, vinyl, laminate or carpet at home in Cambridge with free room measurements and transparent all-inclusive written pricing.',
        'brantford' => 'Free in-home flooring estimates in Brantford, with real samples, exact measurements and a written quote covering flooring and installation.',
        'london' => 'Mobile shop-at-home flooring visits in London — see samples in every room you plan to update and get a written estimate with zero obligation.',
    ];
}
