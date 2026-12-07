<?php
/** Homepage header (app: components/header.tsx + promo-bar.tsx). Phone menu opened by assets/home/home.js. */
if (!defined('ABSPATH')) {
    exit;
}

$phone = (string) ($s['phone'] ?? '');
$phone_href = function_exists('ft_tel_href') ? ft_tel_href($phone) : 'tel:' . preg_replace('/[^\d+]/', '', $phone); // +1 form
$slim = ($s['hero_variant'] ?? '') === 'estimate';
$nav = is_array($s['nav_items'] ?? null) ? $s['nav_items'] : [];
$utility = !empty($s['utility_links']) && is_array($s['utility_links']) ? $s['utility_links'] : [
    ['name' => 'Financing', 'href' => '/financing/'],
    ['name' => 'Contact', 'href' => '/contact/'],
    ['name' => 'FAQs', 'href' => '/faqs/'],
];
$new_badge = '<span class="ft-nav-badge-new rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-extrabold uppercase leading-none tracking-wide text-white">New</span>';

/* Pill icons for the phone menu, matched by link name (same set as the app and the inner-page menu). */
$pill = function ($name) {
    $icons = [
        'how' => '<path d="M3.5 5.5l1.5 1.5l2.5 -2.5" /><path d="M3.5 11.5l1.5 1.5l2.5 -2.5" /><path d="M3.5 17.5l1.5 1.5l2.5 -2.5" /><path d="M11 6h9" /><path d="M11 12h9" /><path d="M11 18h9" />',
        'financ' => '<rect x="3" y="5" width="18" height="14" rx="3" /><path d="M3 10h18" /><path d="M7 15h.01" /><path d="M11 15h2" />',
        'contact' => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />',
        'faq' => '<circle cx="12" cy="12" r="9" /><path d="M12 16v.01" /><path d="M12 13a2 2 0 0 0 .914 -3.782a1.98 1.98 0 0 0 -2.414 .483" />',
        'about' => '<circle cx="12" cy="12" r="9" /><path d="M12 9h.01" /><path d="M11 12h1v4h1" />',
        'product' => '<rect x="4" y="4" width="6" height="6" rx="1" /><rect x="14" y="4" width="6" height="6" rx="1" /><rect x="4" y="14" width="6" height="6" rx="1" /><rect x="14" y="14" width="6" height="6" rx="1" />',
        'shop' => '<rect x="4" y="4" width="6" height="6" rx="1" /><rect x="14" y="4" width="6" height="6" rx="1" /><rect x="4" y="14" width="6" height="6" rx="1" /><rect x="14" y="14" width="6" height="6" rx="1" />',
        'locat' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" /><circle cx="12" cy="10" r="2.5" />',
        'store' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" /><circle cx="12" cy="10" r="2.5" />',
        'blog' => '<path d="M5 4h11l3 3v13H5z" /><path d="M9 9h6" /><path d="M9 13h6" /><path d="M9 17h4" />',
        'review' => '<path d="m12 3 2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1-5.4 3.1 1.3-6-4.6-4.1 6.1-.6z" />',
    ];
    $inner = '<path d="M5 12h14" /><path d="m13 6 6 6-6 6" />';
    $n = strtolower((string) $name);
    foreach ($icons as $key => $svg) {
        if (strpos($n, $key) !== false) {
            $inner = $svg;
            break;
        }
    }
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-[18px] w-[18px] flex-none text-primary">' . $inner . '</svg>';
};

$promo = ft_home_on($s['promo_bar_show'] ?? '') && (($s['promo_bar_text'] ?? '') !== '' || ($s['promo_bar_title'] ?? '') !== '');
?><header class="sticky top-0 z-50 bg-card shadow-sm" data-ft-home-header<?php echo $slim ? ' data-slim' : ''; ?>><div<?php echo $slim ? ' class="hidden sm:block"' : ''; ?>><?php if ($promo) :
    $mobile_text = (string) ($s['promo_bar_mobile_text'] ?? ''); ?><div class="ft-promo-bar bg-accent text-accent-foreground" data-ft-promo-bar style="<?php echo esc_attr(trim((($s['promo_bar_bg_color'] ?? '') !== '' ? 'background-color:' . $s['promo_bar_bg_color'] . ';' : '') . (($s['promo_bar_text_color'] ?? '') !== '' ? 'color:' . $s['promo_bar_text_color'] : ''))); ?>"><div class="mx-auto max-w-[1340px] px-4 py-2 text-center text-xs leading-snug sm:text-sm"><?php
    if (($s['promo_bar_title'] ?? '') !== '') : ?><strong class="<?php echo $mobile_text !== '' ? 'hidden font-bold sm:inline' : 'font-bold'; ?>"><?php echo esc_html($s['promo_bar_title']); ?>: </strong><?php endif; ?><span<?php echo $mobile_text !== '' ? ' class="hidden sm:inline"' : ''; ?>><?php echo esc_html($s['promo_bar_text'] ?? ''); ?> </span><?php
    if ($mobile_text !== '') : ?><span class="sm:hidden"><?php echo esc_html($mobile_text); ?> </span><?php endif;
    if (($s['promo_bar_ends'] ?? '') !== '') : ?><span class="whitespace-nowrap font-semibold"><?php echo esc_html($s['promo_bar_ends']); ?> </span><?php endif;
    if (($s['deals_details_label'] ?? '') !== '') : ?><button type="button" data-ft-open-offer class="inline-flex items-center gap-1 whitespace-nowrap border-0 bg-transparent p-0 align-baseline font-semibold leading-[inherit] text-inherit underline underline-offset-2 hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-current"><?php echo esc_html($s['deals_details_label']); ?><?php echo ft_home_icon('arrow-right', 'size-3.5'); ?></button><?php endif; ?></div></div><?php endif; ?></div><div class="bg-primary text-primary-foreground<?php echo $slim ? ' hidden sm:block' : ''; ?>"><div class="mx-auto max-w-[1340px] px-4"><div class="flex min-h-10 items-center justify-between py-2 text-xs sm:text-sm"><div class="flex min-w-0 items-center gap-2"><?php echo ft_home_icon('map-pin', 'h-4 w-4 flex-none'); ?><span class="truncate"><?php echo esc_html($s['service_area'] ?? ''); ?></span></div><div class="hidden sm:flex items-center gap-6"><?php
foreach ($utility as $item) : ?><a href="<?php echo esc_url($item['href'] ?? ''); ?>" class="hover:underline"><?php echo esc_html($item['name'] ?? ''); ?></a><?php endforeach; ?></div></div></div></div><nav class="mx-auto max-w-[1340px] px-4"><div class="flex min-h-16 items-center justify-between gap-3 py-1" data-ft-menu-bar><a href="/" class="flex min-w-0 items-center text-2xl font-bold text-primary"><?php
if (($s['logo_image'] ?? '') !== '') : ?><img src="<?php echo esc_url($s['logo_image']); ?>" alt="<?php echo esc_attr($s['logo_text'] ?? ''); ?>" width="250" height="80" class="block h-auto object-contain sm:max-h-16 sm:max-w-[250px] <?php echo $slim ? 'max-h-[60px] max-w-[210px]' : 'max-h-14 max-w-[180px]'; ?>" style="width:<?php echo esc_attr($s['logo_size'] ?? ''); ?>" loading="eager" fetchPriority="high" decoding="sync"/><?php
else : ?><span><?php echo esc_html($s['logo_text'] ?? ''); ?></span><?php endif; ?></a><div class="hidden lg:flex lg:items-center lg:gap-6"><?php
foreach ($nav as $item) : ?><a href="<?php echo esc_url($item['href'] ?? ''); ?>" class="flex items-center gap-1.5 text-base font-medium text-foreground hover:text-primary transition-colors"><?php echo esc_html($item['name'] ?? ''); ?><?php echo ($item['badge'] ?? '') === 'new' ? $new_badge : ''; ?></a><?php endforeach; ?></div><div class="flex flex-none items-center justify-end gap-3 sm:gap-4"><a href="<?php echo esc_attr($phone_href); ?>" class="hidden sm:flex items-center gap-2.5 text-lg font-bold text-foreground whitespace-nowrap"><span class="ft-phone-icon flex h-[28px] w-[28px] flex-none items-center justify-center rounded-full text-white" style="-webkit-tap-highlight-color:transparent"><?php echo ft_home_icon('phone', 'h-3 w-3'); ?></span><?php echo esc_html($phone); ?></a><a href="<?php echo esc_attr($phone_href); ?>" aria-label="<?php echo esc_attr('Call ' . $phone); ?>" class="ft-phone-icon flex h-10 w-10 flex-none items-center justify-center rounded-full text-white sm:hidden" style="-webkit-tap-highlight-color:transparent"><?php echo ft_home_icon('phone', 'h-[18px] w-[18px]'); ?></a><?php
if ($slim) : ?><button type="button" aria-expanded="false" aria-controls="ft-mobile-menu" data-ft-menu-toggle class="flex h-9 w-9 flex-none items-center justify-center rounded-full border transition-colors duration-200 lg:hidden border-gray-300 bg-card text-gray-700 hover:border-gray-400" style="-webkit-tap-highlight-color:transparent;padding:0;border-width:1px;border-style:solid;border-color:#d1d5db;border-radius:9999px;min-height:0"><span class="sr-only" data-open-label="Open menu" data-close-label="Close menu">Open menu</span><span class="animate-in fade-in zoom-in-75 duration-200" data-ft-menu-icon><?php echo ft_home_icon('menu', 'h-[18px] w-[18px]'); ?></span><span class="animate-in fade-in zoom-in-75 duration-200" data-ft-menu-icon-x hidden><?php echo ft_home_icon('x', 'h-[18px] w-[18px]'); ?></span></button><?php
else : ?><button type="button" aria-expanded="false" aria-controls="ft-mobile-menu" data-ft-menu-toggle class="flex h-11 w-11 items-center justify-center rounded-md p-0 text-foreground lg:hidden" style="-webkit-tap-highlight-color:transparent"><span class="sr-only">Open menu</span><span data-ft-menu-icon><?php echo ft_home_icon('menu', 'h-6 w-6'); ?></span><span data-ft-menu-icon-x hidden><?php echo ft_home_icon('x', 'h-6 w-6'); ?></span></button><?php endif; ?></div></div><?php
if ($slim) : ?><div id="ft-mobile-menu" hidden class="fixed inset-x-0 bottom-0 z-50 overflow-y-auto overscroll-contain bg-card px-4 animate-in fade-in slide-in-from-top-2 duration-200 lg:hidden"><div class="border-t border-border pb-5 pt-3"><ul class="flex flex-col gap-1"><?php
    foreach (array_values($nav) as $i => $item) : ?><li class="animate-in fade-in slide-in-from-top-1 fill-mode-both duration-300" style="animation-delay:<?php echo (int) ($i * 40); ?>ms"><a href="<?php echo esc_url($item['href'] ?? ''); ?>" data-ft-menu-close class="group flex min-h-[52px] items-center justify-between gap-3 rounded-xl px-3 text-[17px] font-semibold text-foreground transition-colors hover:bg-muted hover:text-primary active:bg-muted"><span class="flex items-center gap-2"><?php echo esc_html($item['name'] ?? ''); ?><?php echo ($item['badge'] ?? '') === 'new' ? $new_badge : ''; ?></span><span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-muted text-muted-foreground transition-colors group-hover:bg-primary group-hover:text-primary-foreground"><?php echo ft_home_icon('chevron-right', 'h-4 w-4 transition-transform group-hover:translate-x-0.5'); ?></span></a></li><?php endforeach; ?></ul><div class="mt-4 grid grid-cols-2 gap-2 border-t border-border pt-4 text-[16px] font-bold animate-in fade-in fill-mode-both duration-300 [animation-delay:200ms]"><?php
    foreach ($utility as $item) : ?><a href="<?php echo esc_url($item['href'] ?? ''); ?>" data-ft-menu-close class="flex min-h-[46px] items-center justify-start gap-2 whitespace-nowrap rounded-full border border-border bg-background px-4 text-left text-foreground hover:border-primary hover:text-primary active:border-primary active:text-primary"><?php echo $pill($item['name'] ?? ''); ?><span class="overflow-hidden text-ellipsis"><?php echo esc_html($item['name'] ?? ''); ?></span></a><?php endforeach; ?></div><a href="<?php echo esc_attr($phone_href); ?>" class="mt-3 flex h-14 items-center justify-center gap-3 text-[22px] font-extrabold tracking-tight text-foreground animate-in fade-in fill-mode-both duration-300 [animation-delay:250ms]"><span class="ft-phone-icon flex h-10 w-10 flex-none items-center justify-center rounded-full text-white"><?php echo ft_home_icon('phone', 'h-[18px] w-[18px]'); ?></span><?php echo esc_html($phone); ?></a></div></div><?php
else : ?><div id="ft-mobile-menu" hidden class="lg:hidden border-t border-border py-4"><div class="flex flex-col gap-4"><?php
    foreach ($nav as $item) : ?><a href="<?php echo esc_url($item['href'] ?? ''); ?>" data-ft-menu-close class="flex items-center gap-1.5 text-base font-medium text-foreground hover:text-primary"><?php echo esc_html($item['name'] ?? ''); ?><?php echo ($item['badge'] ?? '') === 'new' ? $new_badge : ''; ?></a><?php endforeach; ?><div class="pt-4 border-t border-border flex flex-col gap-3"><a href="<?php echo esc_attr($phone_href); ?>" class="flex items-center gap-2.5 text-lg font-bold"><span class="ft-phone-icon flex h-[28px] w-[28px] flex-none items-center justify-center rounded-full text-white" style="-webkit-tap-highlight-color:transparent"><?php echo ft_home_icon('phone', 'h-3 w-3'); ?></span><?php echo esc_html($phone); ?></a></div></div></div><?php endif; ?></nav></header>
