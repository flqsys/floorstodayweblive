<?php
/**
 * Editable content for the native templates (ACF fields, registered in code so they are the same on every site).
 *  - Our Products > Product Page Layout: texts and cards shared by every product page.
 *  - Each product category (Our Products > Categories): its own intro heading, intro text and side image.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    if (function_exists('acf_add_options_sub_page')) {
        acf_add_options_sub_page([
            'page_title' => 'Product Page Layout',
            'menu_title' => 'Product Page Layout',
            'menu_slug' => 'ft-product-page',
            'parent_slug' => 'edit.php?post_type=our-products',
            'capability' => 'edit_posts',
            'post_id' => 'ft_product_page',
            'autoload' => false,
        ]);
    }

    acf_add_local_field_group([
        'key' => 'group_ftn_product_page',
        'title' => 'Product page (shared by all products)',
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'ft-product-page']]],
        'fields' => [
            ['key' => 'field_ftn_pp_tab_top', 'label' => 'Top of the page', 'type' => 'tab'],
            ['key' => 'field_ftn_pp_quote', 'label' => 'Quote box text (under the product photo)', 'name' => 'ftn_pp_quote_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_ftn_pp_natural_title', 'label' => 'Natural colour variation note: title', 'name' => 'ftn_pp_natural_title', 'type' => 'text', 'instructions' => 'Shown on products whose "Natural colour variation" field is Yes, in categories that have the note switched on.'],
            ['key' => 'field_ftn_pp_natural_text', 'label' => 'Natural colour variation note: text', 'name' => 'ftn_pp_natural_text', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_ftn_pp_tab_faq', 'label' => 'FAQ', 'type' => 'tab'],
            ['key' => 'field_ftn_pp_faq_title', 'label' => 'FAQ heading', 'name' => 'ftn_pp_faq_title', 'type' => 'text', 'instructions' => 'The questions come from each product\'s "FAQs Tabs" field.'],
            ['key' => 'field_ftn_pp_tab_related', 'label' => 'You may also love', 'type' => 'tab'],
            ['key' => 'field_ftn_pp_related_title', 'label' => 'Heading', 'name' => 'ftn_pp_related_title', 'type' => 'text'],
            ['key' => 'field_ftn_pp_related_text', 'label' => 'Text', 'name' => 'ftn_pp_related_text', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_ftn_pp_related_count', 'label' => 'Products shown before "Load More"', 'name' => 'ftn_pp_related_count', 'type' => 'number', 'default_value' => 6, 'min' => 3, 'max' => 24],
            ['key' => 'field_ftn_pp_tab_solutions', 'label' => 'Flooring solutions', 'type' => 'tab'],
            ['key' => 'field_ftn_pp_solutions_title', 'label' => 'Heading', 'name' => 'ftn_pp_solutions_title', 'type' => 'text'],
            ['key' => 'field_ftn_pp_solutions_text', 'label' => 'Text', 'name' => 'ftn_pp_solutions_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            [
                'key' => 'field_ftn_pp_cards', 'label' => 'Category cards', 'name' => 'ftn_pp_cards', 'type' => 'repeater',
                'layout' => 'block', 'button_label' => 'Add card',
                'sub_fields' => [
                    ['key' => 'field_ftn_pp_card_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text'],
                    ['key' => 'field_ftn_pp_card_text', 'label' => 'Text', 'name' => 'text', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
                    ['key' => 'field_ftn_pp_card_button', 'label' => 'Button label', 'name' => 'button', 'type' => 'text'],
                    ['key' => 'field_ftn_pp_card_link', 'label' => 'Link', 'name' => 'link', 'type' => 'text', 'instructions' => 'For example /categories/vinyl/'],
                    ['key' => 'field_ftn_pp_card_image', 'label' => 'Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
                ],
            ],
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_ftn_category_product_page',
        'title' => 'Product page section for this category',
        'location' => [[['param' => 'taxonomy', 'operator' => '==', 'value' => 'categories']]],
        'fields' => [
            ['key' => 'field_ftn_cat_intro_title', 'label' => 'Product page: intro heading', 'name' => 'ftn_pp_intro_title', 'type' => 'text', 'instructions' => 'Shown on every product in this category, above the specifications.'],
            ['key' => 'field_ftn_cat_intro_text', 'label' => 'Product page: intro text', 'name' => 'ftn_pp_intro_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_ftn_cat_intro_image', 'label' => 'Product page: image next to the specifications', 'name' => 'ftn_pp_intro_image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium'],
            ['key' => 'field_ftn_cat_natural', 'label' => 'Product page: show the natural colour variation note', 'name' => 'ftn_pp_natural_note', 'type' => 'true_false', 'ui' => 1, 'instructions' => 'Only on products whose "Natural colour variation" field is Yes.'],
            ['key' => 'field_ftn_cat_hero_image', 'label' => 'Category page: background image at the top', 'name' => 'ftn_cat_hero_image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'The big title is the "Category title" field; the text under it is this category\'s Description.'],
            ['key' => 'field_ftn_cat_find_title', 'label' => 'Category page: heading above the product filter', 'name' => 'ftn_cat_find_title', 'type' => 'text'],
            ['key' => 'field_ftn_cat_find_text', 'label' => 'Category page: text above the product filter', 'name' => 'ftn_cat_find_text', 'type' => 'textarea', 'rows' => 3, 'new_lines' => ''],
            ['key' => 'field_ftn_cat_newsletter', 'label' => 'Category page: show the newsletter band', 'name' => 'ftn_cat_newsletter', 'type' => 'true_false', 'ui' => 1, 'default_value' => 1],
        ],
    ]);
});
