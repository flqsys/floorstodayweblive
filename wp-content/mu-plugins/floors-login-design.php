<?php
/**
 * Plugin Name: Floors Today login screen
 * Description: Branded design for wp-login.php (log in, lost password, reset password): a centred login form on a soft
 *              brand-colour background, with the Floors Today logo and the site's Montserrat font.
 *              The font lives in mu-plugins/ft-login/, so WordPress, theme and plugin updates never remove it.
 *              Design only: the login steps, limits and Turnstile in floors-security.php are unchanged.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FT_LOGIN_ASSETS', __DIR__ . '/ft-login/');

/** Brand values, from the Homepage settings when available. */
function ft_login_brand() {
    $s = function_exists('ft_next_homepage_settings') ? ft_next_homepage_settings() : [];
    $hex = function ($v, $fallback) {
        $v = trim((string) $v);
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : $fallback;
    };
    return [
        'primary' => $hex($s['primary_color'] ?? '', '#235bb8'),
        'secondary' => $hex($s['secondary_color'] ?? '', '#cc9c2e'),
        'logo' => (string) ($s['logo_image'] ?? ''),
        'name' => (string) (($s['logo_text'] ?? '') ?: get_bloginfo('name')),
        'favicon' => (string) ($s['favicon_image'] ?? ''),
    ];
}

function ft_login_asset($file) {
    $path = FT_LOGIN_ASSETS . $file;
    return content_url('mu-plugins/ft-login/' . $file) . '?v=' . (is_readable($path) ? filemtime($path) : '1');
}

add_filter('login_headerurl', function () {
    return home_url('/');
});
add_filter('login_headertext', function () {
    return ft_login_brand()['name'];
});
// English-only site: the language picker under the form is not needed.
add_filter('login_display_language_dropdown', '__return_false');

add_action('login_head', function () {
    $b = ft_login_brand();
    if ($b['favicon'] !== '') {
        echo '<link rel="icon" href="' . esc_url($b['favicon']) . '">' . "\n";
    }
    $logo = $b['logo'] !== '' ? 'url(' . esc_url($b['logo']) . ')' : 'none';
    ?>
<style id="ft-login-design">
@font-face{font-family:"FT Montserrat";font-style:normal;font-weight:100 900;font-display:swap;src:url(<?php echo esc_url(ft_login_asset('montserrat.woff2')); ?>) format("woff2")}
:root{--ftl-primary:<?php echo esc_html($b['primary']); ?>;--ftl-secondary:<?php echo esc_html($b['secondary']); ?>;--ftl-text:#0f172a;--ftl-muted:#64748b;--ftl-field:#f1f5f9}
html,body.login{height:auto;min-height:100%}
body.login{font-family:"FT Montserrat",Montserrat,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ftl-text);margin:0;min-height:100vh;box-sizing:border-box;padding:40px 20px;display:flex;flex-direction:column;align-items:center;justify-content:center;
  background:radial-gradient(60vw 60vh at 0% 0%,color-mix(in srgb,var(--ftl-primary) 55%,#fff) 0%,transparent 65%),radial-gradient(55vw 60vh at 100% 100%,color-mix(in srgb,var(--ftl-secondary) 70%,transparent) 0%,transparent 65%),radial-gradient(40vw 40vh at 100% 0%,color-mix(in srgb,var(--ftl-primary) 40%,#fff) 0%,transparent 70%),linear-gradient(150deg,color-mix(in srgb,var(--ftl-primary) 92%,#000) 0%,var(--ftl-primary) 45%,color-mix(in srgb,var(--ftl-primary) 70%,#000) 100%);background-attachment:fixed;position:relative;overflow-x:hidden}
/* Light dot pattern + two soft floating shapes */
body.login::before{content:"";position:fixed;inset:0;pointer-events:none;background-image:radial-gradient(rgba(255,255,255,.16) 1px,transparent 1.6px);background-size:22px 22px;-webkit-mask-image:radial-gradient(ellipse at center,transparent 20%,#000 75%);mask-image:radial-gradient(ellipse at center,transparent 20%,#000 75%)}
body.login::after{content:"";position:fixed;width:520px;height:520px;right:-160px;top:-180px;border-radius:50%;pointer-events:none;border:70px solid rgba(255,255,255,.06);box-shadow:-900px 820px 0 -40px rgba(255,255,255,.05)}
body.login #login{position:relative;z-index:1}
/* Login form */
body.login #login{width:100%;max-width:440px;margin:0;box-sizing:border-box;background:#fff;border:1px solid #e5e7eb;border-radius:28px;box-shadow:0 2px 6px rgba(0,0,0,.06),0 40px 90px -24px rgba(0,0,0,.45);padding:36px 32px 28px}
body.login h1{margin:0 0 22px}
body.login h1 a{background-image:<?php echo $logo; ?>;background-size:contain;background-position:center;background-repeat:no-repeat;width:220px;height:66px;margin:0 auto;padding:0}
<?php if ($b['logo'] === '') : ?>body.login h1 a{text-indent:0;width:auto;height:auto;font-size:28px;font-weight:800;color:var(--ftl-primary);text-decoration:none}<?php endif; ?>
body.login h1 a:focus{box-shadow:none;outline:2px solid var(--ftl-primary);outline-offset:6px;border-radius:10px}
body.login form{background:transparent;border:0;border-radius:0;box-shadow:none;padding:0;margin:0;overflow:visible}
body.login #loginform::before,body.login #lostpasswordform::before,body.login #resetpassform::before{display:block;font-size:28px;font-weight:800;letter-spacing:-.02em;line-height:1.15;margin:0 0 8px;color:var(--ftl-text);text-align:center}
body.login #loginform::before{content:"Welcome back"}
body.login #lostpasswordform::before{content:"Reset your password"}
body.login #resetpassform::before{content:"Choose a new password"}
body.login #loginform::after{content:"";display:table;clear:both}
body.login form p:first-of-type{margin-top:26px}
body.login label{font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;display:inline-block}
body.login form .input,body.login input[type=text],body.login input[type=password],body.login input[type=email]{font-family:inherit;font-size:16px;line-height:1.4;min-height:52px;padding:12px 20px;margin:0 0 18px;border:1.5px solid #e2e8f0;border-radius:999px;background:#f8fafc;box-shadow:0 1px 2px rgba(15,23,42,.04);color:var(--ftl-text);transition:border-color .15s,box-shadow .15s}
body.login form .input:hover{border-color:#cbd5e1}
body.login form .input:focus{background:#fff}
body.login form .input:focus,body.login input[type=text]:focus,body.login input[type=password]:focus{border-color:var(--ftl-primary);box-shadow:0 0 0 5px color-mix(in srgb,var(--ftl-primary) 14%,transparent);outline:0}
body.login input:-webkit-autofill{-webkit-box-shadow:0 0 0 40px #f8fafc inset;-webkit-text-fill-color:var(--ftl-text)}
body.login .wp-pwd{margin-bottom:0}
body.login .wp-pwd .input{padding-right:56px}
body.login .button.wp-hide-pw{height:52px;width:52px;min-width:0;top:0;right:2px;border-radius:999px;color:var(--ftl-muted);background:transparent;border:0}
body.login .button.wp-hide-pw:focus{box-shadow:none;color:var(--ftl-primary)}
body.login .button.wp-hide-pw .dashicons{top:.8rem}
/* Remember me: a switch instead of a square box */
body.login form .forgetmenot{float:none;margin:6px 0 30px;display:flex;align-items:center}
body.login .forgetmenot label{font-weight:500;color:#475569;margin:0;display:flex;align-items:center;gap:10px;font-size:14px;cursor:pointer}
body.login .forgetmenot input[type=checkbox]{appearance:none;-webkit-appearance:none;position:relative;width:40px;height:22px;min-width:40px;margin:0;border:0;border-radius:999px;background:#cbd5e1;box-shadow:none;cursor:pointer;transition:background .2s}
body.login .forgetmenot input[type=checkbox]::before{content:"";position:absolute;top:3px;left:3px;width:16px;height:16px;margin:0;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:transform .2s;float:none}
body.login .forgetmenot input[type=checkbox]:checked{background:var(--ftl-primary)}
body.login .forgetmenot input[type=checkbox]:checked::before{content:"";transform:translateX(18px)}
body.login .forgetmenot input[type=checkbox]:focus-visible{outline:2px solid var(--ftl-primary);outline-offset:3px}
body.login .submit{float:none;clear:both;padding:0;margin:0}
body.login #loginform p.submit{margin-top:26px}
body.login .button-primary,body.login .button.button-primary.button-large{float:none;display:block;width:100%;min-height:54px;font-family:inherit;font-size:16px;font-weight:700;letter-spacing:.01em;border-radius:999px;border:0;background:linear-gradient(135deg,var(--ftl-primary),color-mix(in srgb,var(--ftl-primary) 72%,#0b1b3a));color:#fff;text-shadow:none;box-shadow:0 12px 26px -10px color-mix(in srgb,var(--ftl-primary) 75%,transparent);transition:filter .15s,transform .05s,box-shadow .15s}
body.login .button-primary:hover{filter:brightness(1.08)}
body.login .button-primary:active{transform:translateY(1px)}
body.login .button-primary:focus{box-shadow:0 0 0 5px color-mix(in srgb,var(--ftl-primary) 25%,transparent)}
body.login .reset-pass-submit{display:flex;flex-direction:column;gap:10px}
body.login .reset-pass-submit .button{width:100%;min-height:50px;border-radius:999px;font-family:inherit}
body.login .reset-pass-submit .button:not(.button-primary){background:#fff;border:1.5px solid #cbd5e1;color:#334155}
body.login #pass-strength-result{border-radius:999px;margin:0 0 16px;padding:8px 14px}
body.login .pw-weak{margin-bottom:14px}
body.login .cf-turnstile{margin:0 0 18px}
/* Messages */
body.login .message,body.login .notice,body.login #login_error,body.login .success{border:0;border-radius:16px;box-shadow:none;background:color-mix(in srgb,var(--ftl-primary) 8%,#fff);padding:14px 18px;margin:0 0 22px;font-size:14px;line-height:1.5;color:#334155}
body.login #login_error,body.login .notice-error{background:#fef2f2;color:#991b1b}
body.login .success,body.login .notice-success{background:#f0fdf4;color:#166534}
body.login .message a,body.login #login_error a{color:var(--ftl-primary);font-weight:600}
/* Links */
body.login #nav,body.login #backtoblog{text-align:center;margin:16px 0 0;padding:0;font-size:14px}
body.login #nav{margin-top:26px}
body.login #nav a{color:var(--ftl-primary);text-decoration:none;font-weight:600}
body.login #backtoblog a{color:#64748b;text-decoration:none;font-weight:500}
body.login #nav a:hover,body.login #backtoblog a:hover{text-decoration:underline}
body.login #nav a:focus,body.login #backtoblog a:focus{box-shadow:none;outline:2px solid var(--ftl-primary);outline-offset:3px;border-radius:6px}
body.login .privacy-policy-page-link{margin:18px 0 0}
body.login .language-switcher{display:none}
@media (max-width:480px){
  body.login{justify-content:flex-start;padding-top:32px}
  body.login h1{margin-bottom:26px}
  body.login #login{padding:28px 20px 22px;border-radius:24px}
  body.login h1 a{width:190px;height:58px}
  body.login #loginform::before,body.login #lostpasswordform::before,body.login #resetpassform::before{font-size:26px}
}
@media (prefers-reduced-motion:reduce){body.login *{transition:none!important}}
</style>
    <?php
});
