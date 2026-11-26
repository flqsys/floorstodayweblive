<?php
/**
 * Plugin Name: Floors Today Tracking Codes
 * Description: Prints the site's tracking codes (Google Tag Manager, Google tag, Meta Pixel, CallRail...) that were set up in
 * Elementor Pro's "Custom Code", so they keep working without Elementor. Edit them in Settings > Tracking Codes.
 * The codes stay where they were saved (the "elementor_snippet" records); while Elementor Pro is active it prints them itself.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Published tracking codes: [id, title, location, priority, code]. */
function ft_tracking_codes($with_drafts = false) {
    $posts = get_posts([
        'post_type' => 'elementor_snippet',
        'post_status' => $with_drafts ? ['publish', 'draft'] : 'publish',
        'numberposts' => -1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'suppress_filters' => true,
    ]);
    $codes = [];
    foreach ($posts as $p) {
        $codes[] = [
            'id' => $p->ID,
            'title' => $p->post_title,
            'status' => $p->post_status,
            'location' => (string) get_post_meta($p->ID, '_elementor_location', true) ?: 'elementor_head',
            'priority' => (int) get_post_meta($p->ID, '_elementor_priority', true) ?: 1,
            'code' => (string) get_post_meta($p->ID, '_elementor_code', true),
        ];
    }
    usort($codes, function ($a, $b) { return $a['priority'] <=> $b['priority'] ?: $a['id'] <=> $b['id']; });
    return $codes;
}

/** Elementor Pro prints the codes itself while it is active. */
function ft_tracking_codes_handled_by_elementor() {
    return class_exists('\ElementorPro\Plugin');
}

function ft_tracking_codes_print($location) {
    if (ft_tracking_codes_handled_by_elementor() || is_admin()) {
        return;
    }
    foreach (ft_tracking_codes() as $c) {
        if ($c['location'] === $location && trim($c['code']) !== '') {
            echo "\n" . $c['code'] . "\n"; // trusted admin-entered code, printed as-is like before
        }
    }
}
add_action('wp_head', function () { ft_tracking_codes_print('elementor_head'); }, 10);
add_action('wp_body_open', function () { ft_tracking_codes_print('elementor_body_start'); }, 10);
add_action('wp_footer', function () { ft_tracking_codes_print('elementor_body_end'); }, 10);

/* The custom-code records need a registered post type to be read and saved once Elementor Pro is gone. */
add_action('init', function () {
    if (!post_type_exists('elementor_snippet')) {
        register_post_type('elementor_snippet', ['public' => false, 'show_ui' => false, 'label' => 'Tracking Codes', 'supports' => ['title']]);
    }
}, 20);

/* Settings > Tracking Codes */
add_action('admin_menu', function () {
    add_options_page('Tracking Codes', 'Tracking Codes', 'unfiltered_html', 'ft-tracking-codes', 'ft_tracking_codes_page');
});

function ft_tracking_codes_page() {
    if (!current_user_can('unfiltered_html')) {
        return;
    }
    $places = ['elementor_head' => 'In the <head>', 'elementor_body_start' => 'Start of <body>', 'elementor_body_end' => 'End of <body>'];
    $notice = '';
    if (!empty($_POST['ft_tc']) && check_admin_referer('ft_tracking_codes')) {
        foreach ((array) $_POST['ft_tc'] as $id => $row) {
            $id = (int) $id;
            if (get_post_type($id) !== 'elementor_snippet') {
                continue;
            }
            wp_update_post(['ID' => $id, 'post_title' => sanitize_text_field(wp_unslash($row['title'] ?? '')), 'post_status' => !empty($row['on']) ? 'publish' : 'draft']);
            update_post_meta($id, '_elementor_code', wp_unslash($row['code'] ?? ''));
            if (isset($places[$row['location'] ?? ''])) {
                update_post_meta($id, '_elementor_location', $row['location']);
            }
            update_post_meta($id, '_elementor_priority', max(1, (int) ($row['priority'] ?? 1)));
        }
        $notice = 'Saved.';
    }
    ?>
    <div class="wrap">
        <h1>Tracking Codes</h1>
        <p>Codes added to every page of the website (except the home page, which has its own settings under Homepage).
            <?php if (ft_tracking_codes_handled_by_elementor()) : ?><br><strong>Elementor Pro is active, so it prints these codes right now.</strong> They keep working the same way once Elementor is switched off.<?php endif; ?></p>
        <?php if ($notice) : ?><div class="notice notice-success"><p><?php echo esc_html($notice); ?></p></div><?php endif; ?>
        <form method="post">
            <?php wp_nonce_field('ft_tracking_codes'); ?>
            <?php foreach (ft_tracking_codes(true) as $c) : $n = 'ft_tc[' . (int) $c['id'] . ']'; ?>
                <div class="postbox" style="padding:12px 16px;margin-top:16px">
                    <p style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-top:0">
                        <input type="text" name="<?php echo esc_attr($n); ?>[title]" value="<?php echo esc_attr($c['title']); ?>" class="regular-text" aria-label="Name">
                        <label><input type="checkbox" name="<?php echo esc_attr($n); ?>[on]" value="1" <?php checked($c['status'], 'publish'); ?>> On</label>
                        <label>Where <select name="<?php echo esc_attr($n); ?>[location]">
                            <?php foreach ($places as $k => $label) : ?><option value="<?php echo esc_attr($k); ?>" <?php selected($c['location'], $k); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?>
                        </select></label>
                        <label>Order <input type="number" min="1" name="<?php echo esc_attr($n); ?>[priority]" value="<?php echo (int) $c['priority']; ?>" style="width:70px"></label>
                    </p>
                    <textarea name="<?php echo esc_attr($n); ?>[code]" rows="6" class="large-text code" aria-label="Code"><?php echo esc_textarea($c['code']); ?></textarea>
                </div>
            <?php endforeach; ?>
            <p><button class="button button-primary">Save</button></p>
        </form>
    </div>
    <?php
}
