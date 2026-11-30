<?php
/**
 * Plugin Name: Floors Today Integrations
 * Description: Settings > Integrations - the site-wide API keys and embed codes (Google Places, Meta Pixel, Google Tag
 *              Manager, reCAPTCHA, chat widget, OpenAI ads, Google Ads, CRM estimate form). They used to sit in the
 *              Homepage settings; they are stored in the same place, so everything that reads them is unchanged.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** The integration fields: key => [title, type, help, placeholder, icon]. */
function ft_integration_fields() {
    return [
        'google_places_api_key' => ['Google Places API key', 'text', 'Address suggestions in the booking forms. Needs the Places API switched on in the Google Cloud project.', 'AIza...', 'fa-brands fa-google'],
        'gtm_container_id' => ['Google Tag Manager container ID', 'text', 'Loads Google Tag Manager on every page.', 'GTM-XXXXXXX', 'fa-brands fa-google'],
        'fb_pixel_id' => ['Meta (Facebook) Pixel ID', 'text', 'Starts the Meta Pixel and records page views on every page.', '1234567890123456', 'fa-brands fa-facebook'],
        'recaptcha_site_key' => ['reCAPTCHA site key', 'text', 'Spam protection on the forms (public site key only).', '6Lc...', 'fa-brands fa-google'],
        'google_ads_embed_code' => ['Google Ads code', 'code', 'The Google Ads tag (gtag.js) and conversion code, pasted as given by Google Ads.', '<script async src="https://www.googletagmanager.com/gtag/js?id=AW-XXXXXXXXX"></script>', 'fa-brands fa-google'],
        'chat_embed_code' => ['Chat widget embed code', 'code', 'The chat widget script, pasted as given.', '<script id="..." src="https://..." defer></script>', 'fa-solid fa-comments'],
        'openai_ads_embed_code' => ['OpenAI ads code', 'code', 'The OpenAI ads tracking code, pasted as given.', '<script>...</script>', 'fa-solid fa-wand-magic-sparkles'],
        'estimate_form_embed_code' => ['CRM estimate form embed code', 'code', 'The CRM estimate form embed code (iframe + resize script). Used where the homepage hero is set to show the CRM form.', '<iframe id="..." src="https://..."></iframe>', 'fa-solid fa-file-invoice'],
        'estimate_form_shortcode' => ['Estimate form shortcode', 'code', 'A WordPress shortcode for the estimate form, if one is used instead of the embed code.', '[my_estimate_form]', 'fa-solid fa-file-invoice'],
    ];
}

function ft_integrations_option_name() {
    return defined('FT_NEXT_HOME_OPTION') ? FT_NEXT_HOME_OPTION : 'ft_next_homepage_settings';
}

add_action('admin_menu', function () {
    add_options_page('Integrations', 'Integrations', 'manage_options', 'ft-integrations', 'ft_integrations_page');
});

add_action('admin_post_ft_integrations_save', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    check_admin_referer('ft_integrations_save');
    $option = ft_integrations_option_name();
    $saved = get_option($option, []);
    $saved = is_array($saved) ? $saved : [];
    foreach (ft_integration_fields() as $key => $field) {
        if (!isset($_POST[$key])) {
            continue;
        }
        $value = wp_unslash($_POST[$key]);
        if ($field[1] === 'text') {
            $value = function_exists('ft_next_clean_text') ? ft_next_clean_text($_POST[$key]) : sanitize_text_field($value);
        } elseif (!current_user_can('unfiltered_html')) {
            continue; // embed codes are scripts: only users allowed to add raw HTML may change them
        }
        $saved[$key] = $value;
    }
    update_option($option, $saved);
    wp_safe_redirect(admin_url('options-general.php?page=ft-integrations&updated=1'));
    exit;
});

function ft_integrations_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $settings = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : (array) get_option(ft_integrations_option_name(), []);
    $can_code = current_user_can('unfiltered_html');
    wp_enqueue_style('ft-integrations-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', [], null);
    $fields = ft_integration_fields();
    $set = 0;
    foreach ($fields as $key => $f) {
        if (trim((string) ($settings[$key] ?? '')) !== '') {
            $set++;
        }
    }
    ?>
    <div class="wrap ftint">
        <style>
            .ftint { --b: #2563eb; --line: #e5e7eb; --muted: #6b7280; max-width: 1180px; color: #111827; }
            .ftint * { box-sizing: border-box; }
            .ftint__head { display: flex; gap: 24px; align-items: center; justify-content: space-between; margin: 18px 0 20px; padding: 24px 28px; border-radius: 16px; color: #fff; background: linear-gradient(135deg, #1e3a8a, #2563eb); box-shadow: 0 10px 30px rgba(37, 99, 235, .25); }
            .ftint__head h1 { margin: 0 0 6px; padding: 0; color: #fff; font-size: 26px; font-weight: 700; }
            .ftint__head p { margin: 0; max-width: 680px; color: rgba(255, 255, 255, .85); font-size: 14px; line-height: 1.55; }
            .ftint__stat { flex: 0 0 auto; padding: 14px 22px; text-align: center; border-radius: 14px; background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25); }
            .ftint__stat b { display: block; font-size: 34px; line-height: 1; }
            .ftint__stat span { display: block; margin-top: 6px; font-size: 12px; letter-spacing: .06em; text-transform: uppercase; opacity: .85; }
            .ftint__notice { display: flex; gap: 10px; align-items: center; margin: 0 0 18px; padding: 14px 18px; border-radius: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
            .ftint__notice--warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
            .ftint__notice p { margin: 0; }
            .ftint__grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 16px; }
            .ftint__card { display: flex; flex-direction: column; gap: 10px; padding: 18px; border-radius: 14px; background: #fff; border: 1px solid var(--line); box-shadow: 0 1px 2px rgba(17, 24, 39, .04); }
            .ftint__card--wide { grid-column: 1 / -1; }
            .ftint__title { display: flex; gap: 10px; align-items: center; justify-content: space-between; font-size: 14px; font-weight: 600; }
            .ftint__title span { display: flex; gap: 10px; align-items: center; }
            .ftint__title i { width: 18px; text-align: center; color: var(--b); font-size: 16px; }
            .ftint__chip { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; background: #f3f4f6; color: var(--muted); }
            .ftint__chip.is-set { background: #dcfce7; color: #166534; }
            .ftint__card p { margin: 0; color: var(--muted); font-size: 12.5px; line-height: 1.5; }
            .ftint input[type=text], .ftint textarea { width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #d1d5db; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 13px; }
            .ftint textarea { min-height: 110px; resize: vertical; }
            .ftint input:focus, .ftint textarea:focus { border-color: var(--b); box-shadow: 0 0 0 3px rgba(37, 99, 235, .15); outline: none; }
            .ftint__bar { position: sticky; bottom: 0; z-index: 5; display: flex; gap: 10px; align-items: center; justify-content: flex-end; margin: 18px 0; padding: 14px 18px; border-radius: 14px; background: rgba(255, 255, 255, .96); border: 1px solid var(--line); box-shadow: 0 -6px 24px rgba(17, 24, 39, .08); }
            .ftint__bar span { margin-right: auto; color: var(--muted); font-size: 13px; }
            .ftint .button-primary { min-height: 36px; padding: 0 16px; border-radius: 8px; background: var(--b); border-color: var(--b); font-weight: 600; }
            @media (max-width: 782px) { .ftint__head { flex-direction: column; align-items: flex-start; } }
        </style>
        <div class="ftint__head">
            <div>
                <h1>Integrations</h1>
                <p>API keys and embed codes used across the whole website: address suggestions, tracking, ads, chat and the CRM estimate form.</p>
            </div>
            <div class="ftint__stat"><b><?php echo (int) $set; ?><small style="font-size:16px;opacity:.75">/<?php echo count($fields); ?></small></b><span>set up</span></div>
        </div>
        <?php if (!empty($_GET['updated'])) : ?>
            <div class="ftint__notice"><span class="dashicons dashicons-yes-alt"></span><p>Integrations saved.</p></div>
        <?php endif; ?>
        <?php if (!$can_code) : ?>
            <div class="ftint__notice ftint__notice--warn"><span class="dashicons dashicons-lock"></span><p>Embed codes contain scripts, so only users allowed to add raw HTML can change them. They are shown read-only.</p></div>
        <?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('ft_integrations_save'); ?>
            <input type="hidden" name="action" value="ft_integrations_save">
            <div class="ftint__grid">
                <?php foreach ($fields as $key => [$title, $type, $help, $placeholder, $icon]) :
                    $value = (string) ($settings[$key] ?? '');
                    $is_set = trim($value) !== ''; ?>
                    <label class="ftint__card<?php echo $type === 'code' ? ' ftint__card--wide' : ''; ?>">
                        <span class="ftint__title"><span><i class="<?php echo esc_attr($icon); ?>" aria-hidden="true"></i><?php echo esc_html($title); ?></span>
                            <span class="ftint__chip<?php echo $is_set ? ' is-set' : ''; ?>"><?php echo $is_set ? 'Set' : 'Not set'; ?></span></span>
                        <?php if ($type === 'text') : ?>
                            <input type="text" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>" placeholder="<?php echo esc_attr($placeholder); ?>" autocomplete="off" spellcheck="false">
                        <?php else : ?>
                            <textarea name="<?php echo esc_attr($key); ?>" placeholder="<?php echo esc_attr($placeholder); ?>" spellcheck="false" <?php disabled(!$can_code); ?>><?php echo esc_textarea($value); ?></textarea>
                        <?php endif; ?>
                        <p><?php echo esc_html($help); ?></p>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="ftint__bar"><span>Changes apply to every page as soon as you save.</span><button class="button button-primary">Save integrations</button></div>
        </form>
    </div>
    <?php
}
