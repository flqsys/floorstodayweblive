<?php
/**
 * Editable content for the native templates. Every text, image and button label on these pages
 * comes from these fields; the theme only holds the layout. Registered in code so every site has the same fields.
 *  - Our Products > Product Page Layout: everything shared by all product pages.
 *  - Each category (Our Products > Categories): its category page, and its part of the product pages.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Field helpers in the same style as the site's other page field groups. */
function ftn_f_tab($key, $label) {
    return ['key' => 'field_ftn_' . $key, 'label' => $label, 'type' => 'tab', 'placement' => 'top'];
}
function ftn_f($type, $key, $name, $label, $width = 100, $extra = []) {
    $field = ['key' => 'field_ftn_' . $key, 'label' => $label, 'name' => $name, 'type' => $type, 'wrapper' => ['width' => (string) $width, 'class' => '', 'id' => '']];
    if ($type === 'textarea') {
        $field += ['rows' => 3, 'new_lines' => ''];
    }
    if ($type === 'image') {
        $field += ['return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all'];
    }
    if ($type === 'true_false') {
        $field += ['ui' => 1, 'ui_on_text' => 'Show', 'ui_off_text' => 'Hide'];
    }
    return array_merge($field, $extra);
}
function ftn_f_help($key, $text) {
    return ['key' => 'field_ftn_' . $key, 'label' => 'How to use these fields', 'name' => '', 'type' => 'message', 'message' => $text, 'new_lines' => 'wpautop', 'esc_html' => 0];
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
            'update_button' => 'Save changes',
            'updated_message' => 'Product page layout saved.',
        ]);
    }

    acf_add_local_field_group([
        'key' => 'group_ftn_product_page',
        'title' => 'Product Pages – shared by every product',
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'ft-product-page']]],
        'instruction_placement' => 'field',
        'fields' => [
            ftn_f_help('pp_help', 'These fields fill <strong>every product page</strong>, in all 5 categories. Each tab is one part of the page, from top to bottom.<br>'
                . 'The intro heading, text and image that change per category are on each category\'s edit screen (<em>Our Products &gt; Categories</em>). '
                . 'The product\'s own title, description, photo, specifications, key features and FAQs are on the product itself.<br>'
                . 'Leave a field empty, or switch a part to Hide, to take it off the page.'),

            ftn_f_tab('pp_tab_top', 'Top of the page'),
            ftn_f('textarea', 'pp_quote', 'ftn_pp_quote_text', 'Quote Box – Text', 100, ['instructions' => 'Shown under the product photo, next to the question-mark icon.']),
            ftn_f('text', 'pp_natural_title', 'ftn_pp_natural_title', 'Natural Colour Note – Title', 50, ['instructions' => 'Shown on products whose "Natural colour variation" is Yes, in categories that have the note switched on.']),
            ftn_f('textarea', 'pp_natural_text', 'ftn_pp_natural_text', 'Natural Colour Note – Text', 50),

            ftn_f_tab('pp_tab_specs', 'Specifications'),
            ftn_f('text', 'pp_specs_title', 'ftn_pp_specs_title', 'Specifications – Heading', 50, ['instructions' => 'The rows come from each product\'s Product Information fields.']),

            ftn_f_tab('pp_tab_features', 'Key Features & Booking Form'),
            ftn_f('true_false', 'pp_form_show', 'ftn_pp_form_show', 'Booking Form – Show next to the key features', 50, ['instructions' => 'The heading and text on the left are each product\'s "SEO Title" and "Key Features" fields.']),

            ftn_f_tab('pp_tab_faq', 'FAQ'),
            ftn_f('text', 'pp_faq_title', 'ftn_pp_faq_title', 'FAQ – Heading', 50, ['instructions' => 'The questions come from each product\'s "FAQs Tabs" field. Products without questions show no FAQ.']),

            ftn_f_tab('pp_tab_related', 'You May Also Love'),
            ftn_f('true_false', 'pp_related_show', 'ftn_pp_related_show', 'You May Also Love – Show this part', 50),
            ftn_f('number', 'pp_related_count', 'ftn_pp_related_count', 'You May Also Love – Products shown first', 50, ['min' => 3, 'max' => 24, 'instructions' => 'Products from the same category. More load in when the button is clicked.']),
            ftn_f('text', 'pp_related_title', 'ftn_pp_related_title', 'You May Also Love – Heading', 50),
            ftn_f('text', 'pp_more_label', 'ftn_pp_more_label', 'You May Also Love – Button label', 50),
            ftn_f('textarea', 'pp_related_text', 'ftn_pp_related_text', 'You May Also Love – Text', 100),

            ftn_f_tab('pp_tab_solutions', 'Flooring Solutions'),
            ftn_f('true_false', 'pp_solutions_show', 'ftn_pp_solutions_show', 'Flooring Solutions – Show this part', 50),
            ftn_f('text', 'pp_solutions_title', 'ftn_pp_solutions_title', 'Flooring Solutions – Heading', 50),
            ftn_f('textarea', 'pp_solutions_text', 'ftn_pp_solutions_text', 'Flooring Solutions – Text', 100),
            ftn_f('repeater', 'pp_cards', 'ftn_pp_cards', 'Flooring Solutions – Category cards', 100, [
                'layout' => 'block', 'button_label' => 'Add card', 'collapsed' => 'field_ftn_pp_card_title',
                'instructions' => 'One card per category, shown side by side. Drag to change the order.',
                'sub_fields' => [
                    ftn_f('text', 'pp_card_title', 'title', 'Title', 50),
                    ftn_f('text', 'pp_card_button', 'button', 'Button label', 25),
                    ftn_f('text', 'pp_card_link', 'link', 'Link', 25, ['placeholder' => '/categories/vinyl/']),
                    ftn_f('textarea', 'pp_card_text', 'text', 'Text', 50, ['rows' => 2]),
                    ftn_f('image', 'pp_card_image', 'image', 'Image', 50),
                ],
            ]),

            ftn_f_tab('pp_tab_newsletter', 'Newsletter'),
            ftn_f('true_false', 'pp_newsletter_show', 'ftn_pp_newsletter_show', 'Newsletter – Show the band at the bottom', 50, ['instructions' => 'The newsletter text and form are managed in the newsletter settings.']),
        ],
    ]);

    acf_add_local_field_group([
        'key' => 'group_ftn_category_product_page',
        'title' => 'Category Page & Product Pages – this category',
        'location' => [[['param' => 'taxonomy', 'operator' => '==', 'value' => 'categories']]],
        'instruction_placement' => 'field',
        'menu_order' => 10,
        'fields' => [
            ftn_f_help('cat_help', '<strong>Category page</strong>: the page that lists this category\'s products. Its big title is the "Category Title" field above, and the text under it is this category\'s Description.<br>'
                . '<strong>Product pages</strong>: the part of every product page in this category that changes per category. Everything shared by all products is under <em>Our Products &gt; Product Page Layout</em>.<br>'
                . 'Leave a field empty, or switch a part to Hide, to take it off the page.'),

            ftn_f_tab('cat_tab_page', 'Category page'),
            ftn_f('image', 'cat_hero_image', 'ftn_cat_hero_image', 'Top – Background image', 50),
            ftn_f('image', 'cat_arrow_image', 'ftn_cat_arrow_image', 'Top – Arrow image', 50, ['instructions' => 'Clicking it scrolls down to the products. Its alt text is the one set in the Media Library.']),
            ftn_f('text', 'cat_explore_title', 'ftn_cat_explore_title', 'Top – Heading above the arrow', 50, ['placeholder' => 'Explore Our Vinyl Collection']),
            ftn_f('true_false', 'cat_form_show', 'ftn_cat_form_show', 'Top – Show the booking form', 50),
            ftn_f('text', 'cat_find_title', 'ftn_cat_find_title', 'Above the Products – Heading', 100),
            ftn_f('textarea', 'cat_find_text', 'ftn_cat_find_text', 'Above the Products – Text', 100),
            ftn_f('true_false', 'cat_newsletter', 'ftn_cat_newsletter', 'Newsletter – Show the band at the bottom', 50),

            ftn_f_tab('cat_tab_product', 'Product pages'),
            ftn_f('text', 'cat_intro_title', 'ftn_pp_intro_title', 'Intro – Heading', 100, ['instructions' => 'Shown on every product in this category, above the specifications.']),
            ftn_f('textarea', 'cat_intro_text', 'ftn_pp_intro_text', 'Intro – Text', 100),
            ftn_f('image', 'cat_intro_image', 'ftn_pp_intro_image', 'Specifications – Image next to the list', 50),
            ftn_f('true_false', 'cat_natural', 'ftn_pp_natural_note', 'Natural Colour Note – Show on this category\'s products', 50, ['instructions' => 'Only on products whose "Natural colour variation" is Yes. The note\'s wording is in Product Page Layout.']),
        ],
    ]);

    /* Text pages (Privacy Policy, Terms, Warranty, ...): title + the page's own content + newsletter. */
    acf_add_local_field_group([
        'key' => 'group_ftn_text_page',
        'title' => 'Page Layout',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'page'], ['param' => 'page_type', 'operator' => '!=', 'value' => 'front_page']]],
        'position' => 'side',
        'instruction_placement' => 'field',
        'fields' => [
            ftn_f('true_false', 'text_layout', 'ftn_text_layout', 'Use the text page layout', 100, ['ui_on_text' => 'On', 'ui_off_text' => 'Off', 'instructions' => 'For pages that are just text: the page title at the top, then the content from the editor. Leave off for pages with their own design.']),
            ftn_f('true_false', 'text_newsletter', 'ftn_text_newsletter', 'Newsletter – Show the band at the bottom', 100, ['conditional_logic' => [[['field' => 'field_ftn_text_layout', 'operator' => '==', 'value' => '1']]]]),
        ],
    ]);

    /* 404 page ("page not found"). */
    if (function_exists('acf_add_options_sub_page')) {
        acf_add_options_sub_page([
            'page_title' => '404 Page',
            'menu_title' => '404 Page',
            'menu_slug' => 'ft-404-page',
            'parent_slug' => 'edit.php?post_type=page',
            'capability' => 'edit_pages',
            'post_id' => 'ft_404_page',
            'autoload' => false,
            'update_button' => 'Save changes',
            'updated_message' => '404 page saved.',
        ]);
    }
    acf_add_local_field_group([
        'key' => 'group_ftn_404',
        'title' => '404 Page – shown when a page is not found',
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'ft-404-page']]],
        'instruction_placement' => 'field',
        'fields' => [
            ftn_f_help('e404_help', 'This page shows when someone opens an address that does not exist on the site (an old link or a typo). Leave a field empty to take it off the page.'),
            ftn_f('text', 'e404_title', 'ftn_404_title', 'Heading', 50, ['instructions' => 'The big blue text.']),
            ftn_f('wysiwyg', 'e404_text', 'ftn_404_text', 'Text', 100, ['tabs' => 'all', 'toolbar' => 'full', 'media_upload' => 0, 'instructions' => 'Shown in the dashed box under the heading.']),
            ftn_f('text', 'e404_button', 'ftn_404_button', 'Button – Label', 50),
            ftn_f('text', 'e404_link', 'ftn_404_link', 'Button – Link', 50, ['placeholder' => '/', 'instructions' => 'A page on this site, for example / for the home page.']),
        ],
    ]);
});

/* Fields for texts that were typed straight into a page's old Elementor design (see generated-fields.php). */
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group') || !is_readable(FT_NATIVE_DIR . '/generated-fields.php')) {
        return;
    }
    foreach ((array) include FT_NATIVE_DIR . '/generated-fields.php' as $slug => $page) {
        $fields = [ftn_f_help('gen_help_' . $slug, 'More texts shown on this page. They were typed into the old page design; edit them here. Leave a field empty to take it off the page.')];
        foreach ($page['fields'] as $f) {
            $extra = $f['type'] === 'wysiwyg' ? ['tabs' => 'all', 'toolbar' => 'full', 'media_upload' => 0] : [];
            $fields[] = ftn_f($f['type'], 'gen_' . $f['name'], $f['name'], $f['label'], 100, $extra);
        }
        acf_add_local_field_group([
            'key' => 'group_ftn_gen_' . $slug,
            'title' => 'Page – ' . $page['title'] . ' (more texts)',
            'location' => !empty($page['options']) ? [[['param' => 'options_page', 'operator' => '==', 'value' => 'ft-blog-layout']]] : [[['param' => 'page', 'operator' => '==', 'value' => (string) $page['page']]]],
            'instruction_placement' => 'field',
            'menu_order' => 50,
            'fields' => $fields,
        ]);
    }
});

/* Posts > Blog Layout: labels used by the blog lists (and any text from the old blog designs). */
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    if (function_exists('acf_add_options_sub_page')) {
        acf_add_options_sub_page([
            'page_title' => 'Blog Layout',
            'menu_title' => 'Blog Layout',
            'menu_slug' => 'ft-blog-layout',
            'parent_slug' => 'edit.php',
            'capability' => 'edit_posts',
            'post_id' => 'ft_blog_layout',
            'autoload' => false,
            'update_button' => 'Save changes',
            'updated_message' => 'Blog layout saved.',
        ]);
    }
    acf_add_local_field_group([
        'key' => 'group_ftn_blog_layout',
        'title' => 'Blog lists',
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'ft-blog-layout']]],
        'instruction_placement' => 'field',
        'fields' => [
            ftn_f_help('blog_help', 'Labels used by the lists of blog posts: on the Blog page, the blog archives and under each post. The posts themselves (title, image, text, category) are edited in Posts.'),
            ftn_f('text', 'blog_card_read_more', 'ftn_blog_card_read_more', 'Post cards – "Read more" link', 50, ['instructions' => 'On the Blog page and the archives.']),
            ftn_f('text', 'blog_load_more', 'ftn_blog_load_more', '"More Blog Posts" – Load more button', 50, ['instructions' => 'Under each post. Leave empty to hide the button.']),
        ],
    ]);
});
