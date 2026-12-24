<?php
/**
 * Plugin Name: Floors Today Holiday Greeting
 * Description: Seasonal "Happy Holidays" card in the homepage hero, with light snowfall over the top of every page.
 *              One switch (FT_HOLIDAY_GREETING below) and it switches itself off after January 5, 2027.
 */

if (!defined('ABSPATH')) {
    exit;
}

/* The one switch: set to false to turn the hero greeting and the snowfall off everywhere. */
if (!defined('FT_HOLIDAY_GREETING')) {
    define('FT_HOLIDAY_GREETING', true);
}

/* Last day shown: January 5, 2027 (Toronto time). From January 6 nothing is printed, and pages that a cache kept
   from before that date hide it themselves (the page script checks the same moment). */
const FT_HOLIDAY_GREETING_UNTIL = '2027-01-06 00:00:00';

function ft_holiday_greeting_until_ts() {
    try {
        return (new DateTimeImmutable(FT_HOLIDAY_GREETING_UNTIL, new DateTimeZone('America/Toronto')))->getTimestamp();
    } catch (Exception $e) {
        return 0;
    }
}

function ft_holiday_greeting_active() {
    if (!FT_HOLIDAY_GREETING || time() >= ft_holiday_greeting_until_ts()) {
        return false;
    }
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() || is_embed() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return false;
    }
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    if (strpos($uri, '/ft-embed/') !== false || strpos($uri, 'wp-login.php') !== false) {
        return false;
    }
    return (bool) apply_filters('ft_holiday_greeting_active', true);
}

/* Small gift box drawing for the hero card. */
function ft_holiday_greeting_gift_svg() {
    return '<svg class="ft-hg__gift" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
        . '<rect x="8" y="21" width="32" height="21" rx="3" fill="#c8352b"/>'
        . '<rect x="8" y="21" width="32" height="5" fill="#a9281f" opacity=".55"/>'
        . '<rect x="5.5" y="14.5" width="37" height="8" rx="2.5" fill="#e0453a"/>'
        . '<rect x="21" y="14.5" width="6" height="27.5" fill="#e9b949"/>'
        . '<path d="M24 15c-2.6-6.2-11-8.6-12.4-3.6C10.5 15.6 18.6 15.6 24 15z" fill="#f3c94f" stroke="#c99526" stroke-width="1.1" stroke-linejoin="round"/>'
        . '<path d="M24 15c2.6-6.2 11-8.6 12.4-3.6C37.5 15.6 29.4 15.6 24 15z" fill="#f3c94f" stroke="#c99526" stroke-width="1.1" stroke-linejoin="round"/>'
        . '<circle cx="24" cy="15" r="2.6" fill="#d4a02c"/>'
        . '<path class="ft-hg__spark" d="M41 6l1 2.6L44.6 9.6 42 10.6 41 13.2 40 10.6 37.4 9.6 40 8.6z" fill="#e9b949"/>'
        . '</svg>';
}

/* Animated "2027": the digits hop one after another with a gold shimmer, and small confetti bursts go off. */
function ft_holiday_greeting_year() {
    return '<span class="ft-hg__year" aria-hidden="true"><span class="ft-hg__d">2</span><span class="ft-hg__d">0</span><span class="ft-hg__d">2</span><span class="ft-hg__d">7</span><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>';
}

/* The hero card. Called from the homepage hero template ('desktop' or 'mobile'). */
function ft_holiday_greeting_hero($variant = 'desktop') {
    if (!ft_holiday_greeting_active()) {
        return '';
    }
    return '<div class="ft-hg ' . ($variant === 'mobile' ? 'ft-hg--mobile' : 'ft-hg--desktop') . '">' . ft_holiday_greeting_gift_svg()
        . '<p class="ft-hg__text"><strong class="ft-hg__title">Happy Holidays from everyone at Floors Today!</strong>'
        . '<span class="ft-hg__sub">Wishing you a warm, joyful holiday season and a wonderful New Year.</span></p>' . ft_holiday_greeting_year() . '</div>';
}

/* Head part: styles, and a tiny script that marks the page as "in season" before the first paint, unless the season
   is over or the page is shown inside another site's frame. The hero card only shows with that mark. */
function ft_holiday_greeting_head() {
    $until_ms = ft_holiday_greeting_until_ts() * 1000;
    $css = '.ft-hg{display:none}'
        . 'html.ft-hb-on .ft-hg{display:flex}'
        . '.ft-hg{position:relative;overflow:hidden;align-items:center;gap:12px;width:100%;max-width:36rem;margin:0;box-sizing:border-box;text-shadow:none;'
        . 'background:rgba(255,255,255,.88);border:1px solid rgba(204,156,46,.5);border-radius:14px;'
        . 'box-shadow:0 8px 24px -12px rgba(11,58,130,.35);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}'
        . '.ft-hg--desktop{padding:10px 18px 10px 12px}'
        . '.ft-hg__gift{flex:0 0 auto;width:44px;height:44px;transform-origin:50% 90%;animation:ft-hg-bob 3.4s ease-in-out infinite}'
        . '.ft-hg__spark{transform-origin:41px 9.6px;animation:ft-hg-spark 2.6s ease-in-out infinite}'
        . '@keyframes ft-hg-bob{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-3px) rotate(-3deg)}}'
        . '@keyframes ft-hg-spark{0%,100%{opacity:.25;transform:scale(.7)}50%{opacity:1;transform:scale(1.1)}}'
        . '.ft-hg__text{margin:0;display:flex;flex-direction:column;gap:2px;min-width:0;text-align:left}'
        . '.ft-hg__title{font-size:15px;font-weight:700;line-height:1.3;color:#1d56b3}'
        . '.ft-hg__sub{font-size:13.5px;line-height:1.35;color:#3d4757}'
        . '.ft-hg--mobile{gap:10px;padding:9px 10px 9px 10px;margin:0 0 10px}'
        . '.ft-hg--mobile .ft-hg__gift{width:32px;height:32px}'
        . '.ft-hg--mobile .ft-hg__title{font-size:13.5px;line-height:1.25}.ft-hg--mobile .ft-hg__sub{font-size:12.5px;line-height:1.3}'
        . ''
        . '.ft-hg__year{position:relative;flex:0 0 auto;margin-left:auto;display:inline-flex;align-items:center;padding:0 4px;font-family:var(--font-serif,Georgia,serif);font-size:36px;font-weight:800;line-height:1;letter-spacing:.02em;filter:drop-shadow(0 1px 0 rgba(140,95,15,.35))}'
        . '.ft-hg__d{display:inline-block;background:linear-gradient(110deg,#a8741a 0%,#d9a334 30%,#fff1bf 45%,#d9a334 60%,#a8741a 100%);background-size:260% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent;'
        . 'animation:ft-hg-hop 3.6s ease-in-out infinite,ft-hg-shine 3s linear infinite}'
        . '.ft-hg__d:nth-child(2){animation-delay:.12s,0s}.ft-hg__d:nth-child(3){animation-delay:.24s,0s}.ft-hg__d:nth-child(4){animation-delay:.36s,0s}'
        . '@keyframes ft-hg-hop{0%,55%,100%{transform:translateY(0) scale(1)}8%{transform:translateY(-7px) scale(1.14)}16%{transform:translateY(1px) scale(.97)}22%{transform:translateY(0) scale(1)}}'
        . '@keyframes ft-hg-shine{0%{background-position:100% 0}100%{background-position:-160% 0}}'
        . '.ft-hg__year i{position:absolute;left:50%;top:50%;width:6px;height:6px;margin:-3px 0 0 -3px;border-radius:1.5px;opacity:0;pointer-events:none;animation:ft-hg-pop 3.6s ease-out infinite .5s}'
        . '.ft-hg__year i:nth-child(5){--x:-34px;--y:-20px;background:#e0453a}.ft-hg__year i:nth-child(6){--x:30px;--y:-22px;background:#1d56b3}'
        . '.ft-hg__year i:nth-child(7){--x:40px;--y:6px;background:#e9b949;border-radius:50%}.ft-hg__year i:nth-child(8){--x:-42px;--y:8px;background:#2fa36b}'
        . '.ft-hg__year i:nth-child(9){--x:-14px;--y:-26px;background:#e9b949}.ft-hg__year i:nth-child(10){--x:14px;--y:24px;background:#e0453a;border-radius:50%}'
        . '.ft-hg__year i:nth-child(11){--x:-22px;--y:22px;background:#1d56b3;border-radius:50%}.ft-hg__year i:nth-child(12){--x:22px;--y:-8px;background:#2fa36b}'
        . '@keyframes ft-hg-pop{0%{opacity:0;transform:translate(0,0) scale(.2) rotate(0)}6%{opacity:1}30%{opacity:1;transform:translate(var(--x),var(--y)) scale(1) rotate(160deg)}42%,100%{opacity:0;transform:translate(calc(var(--x)*1.15),calc(var(--y) + 10px)) scale(.6) rotate(240deg)}}'
        . '.ft-hg--mobile .ft-hg__year{font-size:23px;padding:0}.ft-hg--mobile .ft-hg__year i{width:4px;height:4px;margin:-2px 0 0 -2px}'
        . '.ft-hb-snow{position:absolute;left:0;top:0;width:100%;max-width:100%;height:min(100vh,780px);pointer-events:none;z-index:45;opacity:0;transition:opacity 1.4s ease}'
        . '.ft-hb-snow.is-on{opacity:1}'
        . '@media (max-width:640px){.ft-hb-snow{height:min(100vh,620px)}}'
        . '@media (prefers-reduced-motion:reduce){.ft-hg__gift,.ft-hg__spark,.ft-hg__d{animation:none}.ft-hg__year i{display:none}.ft-hb-snow{display:none}}';

    echo '<style id="ft-holiday-greeting-css">' . $css . '</style>'
        . '<script id="ft-holiday-greeting-head">(function(){try{if(window.self!==window.top)return;}catch(e){return;}'
        . 'if(Date.now()>=' . (int) $until_ms . ')return;'
        . 'document.documentElement.classList.add("ft-hb-on");})();</script>' . "\n";
}

/* Snowfall: a single canvas over the top of the page (header and hero), drawn only while it is on screen and the tab
   is visible, started after the page has loaded. Never runs for visitors who prefer reduced motion. */
function ft_holiday_greeting_snow_script() {
    echo '<script id="ft-holiday-greeting-js">(function(){'
        . 'var root=document.documentElement;'
        . 'function startSnow(){if(!root.classList.contains("ft-hb-on")||window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;'
        . 'var c=document.createElement("canvas");c.className="ft-hb-snow";c.setAttribute("aria-hidden","true");document.body.appendChild(c);'
        . 'var x=c.getContext("2d");if(!x){c.remove();return;}'
        . 'var dpr=Math.min(window.devicePixelRatio||1,1.5),W=0,H=0,flakes=[],run=true,seen=true,raf=0,last=0;'
        . 'function size(){W=c.clientWidth;H=c.clientHeight;c.width=Math.round(W*dpr);c.height=Math.round(H*dpr);x.setTransform(dpr,0,0,dpr,0,0);'
        . 'var n=Math.round(Math.min(64,Math.max(18,W/24)));while(flakes.length<n)flakes.push(make(true));flakes.length=n;}'
        . 'function make(any){var r=1+Math.random()*2;return{x:Math.random()*W,y:any?Math.random()*H:-6,r:r,v:14+r*11,a:.35+Math.random()*.5,p:Math.random()*6.3,s:.4+Math.random()*.8};}'
        . 'function frame(t){raf=0;if(!run||!seen)return;var dt=Math.min(.05,(t-(last||t))/1000);last=t;x.clearRect(0,0,W,H);'
        . 'x.fillStyle="#ffffff";x.strokeStyle="rgba(20,62,130,.35)";x.lineWidth=.7;'
        . 'for(var i=0;i<flakes.length;i++){var f=flakes[i];f.y+=f.v*dt;f.p+=f.s*dt;var fx=f.x+Math.sin(f.p)*9;'
        . 'if(f.y>H+6){flakes[i]=make(false);continue;}'
        . 'var fade=f.y>H*.72?Math.max(0,(H-f.y)/(H*.28)):1;x.globalAlpha=f.a*fade;x.beginPath();x.arc(fx,f.y,f.r,0,6.2832);x.fill();x.stroke();}'
        . 'x.globalAlpha=1;raf=requestAnimationFrame(frame);}'
        . 'function go(){if(!raf&&run&&seen){last=0;raf=requestAnimationFrame(frame);}}'
        . 'size();go();requestAnimationFrame(function(){c.classList.add("is-on");});'
        . 'if("IntersectionObserver" in window)new IntersectionObserver(function(e){seen=e[0].isIntersecting;go();}).observe(c);'
        . 'document.addEventListener("visibilitychange",function(){run=!document.hidden;go();});'
        . 'var st;window.addEventListener("resize",function(){clearTimeout(st);st=setTimeout(size,200);});}'
        . 'function later(){(window.requestIdleCallback||function(f){setTimeout(f,200);})(startSnow,{timeout:2500});}'
        . 'if(document.readyState==="complete")setTimeout(later,600);else window.addEventListener("load",function(){setTimeout(later,600);});'
        . '})();</script>' . "\n";
}

/* Theme pages: through the normal WordPress head and footer. */
add_action('wp_head', function () {
    if (ft_holiday_greeting_active()) {
        ft_holiday_greeting_head();
    }
}, 2);

add_action('wp_footer', function () {
    if (ft_holiday_greeting_active()) {
        ft_holiday_greeting_snow_script();
    }
}, 5);

/* Homepage: its page is built without the WordPress head/footer, so the same parts go into its HTML directly. */
add_filter('ft_homepage_html', function ($html) {
    if (!is_string($html) || !ft_holiday_greeting_active()) {
        return $html;
    }
    ob_start();
    ft_holiday_greeting_head();
    $head = (string) ob_get_clean();
    ob_start();
    ft_holiday_greeting_snow_script();
    $foot = (string) ob_get_clean();

    $html = preg_replace('/<\/head>/i', str_replace('$', '\\$', $head) . '</head>', $html, 1);
    return preg_replace('/<\/body>/i', str_replace('$', '\\$', $foot) . '</body>', $html, 1);
});
