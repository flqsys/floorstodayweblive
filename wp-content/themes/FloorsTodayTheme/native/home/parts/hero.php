<?php
/**
 * Homepage hero, "estimate form" layout (app: estimate-hero-section.tsx + mobile-showroom-hero.tsx).
 * The forms are the site's PHP booking forms ([floors_booking_form_light] and its phone sheet), which ask the same
 * questions and send the same lead details; they are given the homepage's own lead source names.
 */
if (!defined('ABSPATH')) {
    exit;
}

$img_base = (function_exists('ft_next_homepage_asset_url') ? ft_next_homepage_asset_url() : home_url('/public/')) . 'images/estimate-hero/';
$phone = (string) ($s['phone'] ?? '');
$phone_href = function_exists('ft_tel_href') ? ft_tel_href($phone) : 'tel:' . preg_replace('/[^\d+]/', '', $phone); // +1 form
$stars = function ($size) {
    $out = '';
    for ($i = 0; $i < 5; $i++) {
        $out .= ft_home_icon('star', $size . ' fill-current');
    }
    return $out;
};
$offer_line = function ($wrap_class) use ($s) {
    $note = (string) ($s['mobile_hero_offer_note'] ?? '');
    $link = ($s['deals_details_label'] ?? '') !== '' && ($s['hero_offer_link'] ?? '') !== '';
    if ($note === '' && !$link && $wrap_class !== 'mt-2 text-center text-xs font-medium text-muted-foreground') {
        return '';
    }
    $html = '<p class="' . esc_attr($wrap_class) . '">' . esc_html($note);
    if ($link) {
        $html .= ($note !== '' ? ' · ' : '') . '<button type="button" data-ft-open-offer class="inline border-0 bg-transparent p-0 align-baseline font-semibold text-primary underline underline-offset-2">' . esc_html($s['hero_offer_link']) . '</button>';
    }
    return $html . '</p>';
};

$mobile_image = (string) ($s['mobile_hero_image'] ?? '') ?: $img_base . 'phone-hero.webp';
$desktop_default = $img_base . 'hero-wood.webp';
$desktop_image = (string) ($s['estimate_hero_image'] ?? '') ?: $desktop_default;
/* Each hero photo is only downloaded on its own screen size: the other size gets an empty 1px image in its place
   (an <img> inside a hidden block is still downloaded otherwise). Same breakpoint as the sm: classes (640px). */
$blank_img = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
$points = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($s['hero_points'] ?? '')))));

/* The phone sheet (same form as the homepage phone hero), opened by the card button below. */
$sheet_html = function_exists('ft_bfl_mobile_sheet_html')
    ? ft_bfl_mobile_sheet_html('ft-home-hero', $s, ['button' => (string) ($s['mobile_hero_button'] ?? ''), 'source_mobile' => 'Homepage mobile consultation form'])
    : '';
$sheet_id = 'ft-home-hero-m';
?><div data-ft-hero-variant="estimate"><div class="sm:hidden"><section aria-labelledby="ft-mobile-hero-heading" class="bg-background"><div class="relative isolate overflow-hidden px-4 pb-6 pt-4 [text-shadow:0_0_10px_rgb(255_255_255/0.9)]"><picture><source media="(min-width: 640px)" srcset="<?php echo esc_attr($blank_img); ?>"/><img src="<?php echo esc_url($mobile_image); ?>" alt="" decoding="async" fetchPriority="high" class="ft-floor-drift absolute inset-0 -z-20 size-full object-cover object-[50%_35%]"/></picture><span aria-hidden="true" class="absolute inset-0 -z-10 block bg-background/70"></span><span aria-hidden="true" class="ft-floor-light pointer-events-none absolute inset-x-0 bottom-0 -z-10 block h-3/5 overflow-hidden"></span><span aria-hidden="true" class="absolute inset-x-0 bottom-0 -z-10 block h-10 bg-gradient-to-t from-background to-transparent"></span><?php
echo function_exists("ft_holiday_greeting_hero") ? ft_holiday_greeting_hero("mobile") : "";
if (($s['mobile_hero_tag'] ?? '') !== '') : ?><p class="inline-flex rounded-full bg-primary/10 px-4 py-1.5 text-sm font-extrabold uppercase tracking-normal leading-tight text-primary"><?php echo esc_html($s['mobile_hero_tag']); ?></p><?php endif;
if (($s['hero_badge'] ?? '') !== '') : ?><p class="ft-offer-card font-serif relative mt-3 overflow-hidden rounded-lg text-center font-extrabold leading-none shadow-md shadow-[#d6a934]/30"><?php echo esc_html($s['hero_badge']); ?></p><?php endif;
echo $offer_line('mt-2 text-center text-xs font-medium text-muted-foreground'); ?><h2 id="ft-mobile-hero-heading" class="ft-hero-title mt-4 font-serif font-bold leading-[1.1] tracking-tight"><?php echo esc_html($s['mobile_hero_title'] ?? ''); ?> <span class="block text-primary"><?php echo esc_html($s['mobile_hero_highlight'] ?? ''); ?></span></h2><p class="mt-3 text-[15px] font-medium leading-relaxed text-foreground/85"><?php echo esc_html($s['mobile_hero_text'] ?? ''); ?></p></div><div class="relative z-10 flex flex-col gap-3 px-4 pb-[calc(var(--ft-mobile-section-gap,30px)/2)]"><div class="rounded-2xl border border-border bg-card p-4 shadow-xl"><p class="font-serif text-xl font-bold"><?php echo esc_html($s['mobile_form_title'] ?? ''); ?></p><p class="mt-0.5 text-xs text-muted-foreground"><?php echo esc_html($s['mobile_form_subtitle'] ?? ''); ?></p><button type="button" data-bflm-open data-ft-home-sheet-open aria-controls="<?php echo esc_attr($sheet_id); ?>" aria-haspopup="dialog" aria-expanded="false" class="mt-4 flex h-13 w-full items-center justify-center gap-2 ft-form-button rounded-lg text-base font-bold shadow-lg active:scale-[0.99]"><?php echo esc_html($s['mobile_hero_button'] ?? ''); ?><?php echo ft_home_icon('arrow-right', 'size-5'); ?></button></div><a href="<?php echo esc_attr($phone_href); ?>" class="flex h-13 items-center justify-center gap-2 rounded-lg border border-primary bg-card text-base font-bold text-primary"><?php echo ft_home_icon('phone', 'size-4'); ?><?php echo esc_html((($s['mobile_hero_call_label'] ?? '') !== '' ? $s['mobile_hero_call_label'] . ' ' : '') . $phone); ?></a><?php
if (($s['mobile_hero_trust'] ?? '') !== '') : ?><div class="flex items-center gap-3 rounded-xl border border-border bg-card p-3"><span class="flex shrink-0 text-secondary" aria-hidden="true"><?php echo $stars('size-3.5'); ?></span><p class="text-xs leading-snug text-foreground/80"><?php echo esc_html($s['mobile_hero_trust']); ?></p></div><?php endif; ?></div><div class="ft-home-sheet"><?php echo $sheet_html; // the PHP phone sheet; its own open button is hidden (the card button above opens it) ?></div></section></div><section aria-labelledby="estimate-hero-heading" class="relative isolate hidden overflow-hidden sm:block"><picture><source media="(max-width: 639px)" srcset="<?php echo esc_attr($blank_img); ?>"/><img alt="" decoding="async" data-nimg="fill" class="<?php echo $desktop_image === $desktop_default ? '-z-20 object-cover object-bottom' : '-z-20 object-cover object-[50%_45%]'; ?>" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?php echo esc_url($desktop_image); ?>" fetchpriority="high"/></picture><span aria-hidden="true" class="absolute inset-0 -z-10 block bg-gradient-to-r from-[oklch(0.975_0.006_250/0.9)] via-[oklch(0.975_0.006_250/0.7)] to-[oklch(0.975_0.006_250/0.2)]"></span><div class="mx-auto grid max-w-[1340px] items-center gap-8 px-4 py-16 lg:py-20 lg:grid-cols-[1fr_620px] lg:gap-16 xl:gap-24"><div class="flex flex-col gap-5"><?php
echo function_exists("ft_holiday_greeting_hero") ? ft_holiday_greeting_hero("desktop") : "";
if (($s['hero_rating_score'] ?? '') !== '') : ?><div class="flex items-center gap-2 text-sm"><span class="flex text-accent" aria-hidden="true"><?php echo $stars('size-4'); ?></span><span class="font-semibold"><?php echo esc_html($s['hero_rating_score']); ?></span><?php if (($s['hero_rating_text'] ?? '') !== '') : ?><span class="font-medium text-foreground"><?php echo esc_html($s['hero_rating_text']); ?></span><?php endif; ?></div><?php endif;
if (($s['hero_badge'] ?? '') !== '') : ?><div class="flex max-w-xl flex-col gap-1.5"><p class="ft-offer-card font-serif relative w-full overflow-hidden rounded-lg text-center font-extrabold leading-none shadow-md shadow-[#d6a934]/30"><?php echo esc_html($s['hero_badge']); ?></p><?php echo $offer_line('text-sm font-medium text-muted-foreground'); ?></div><?php endif; ?><h1 id="estimate-hero-heading" class="ft-hero-title font-serif font-bold leading-tight tracking-tight text-balance"><?php echo esc_html($s['hero_title'] ?? ''); ?> <span class="text-primary"><?php echo esc_html($s['hero_highlight'] ?? ''); ?></span></h1><?php
if (($s['hero_text'] ?? '') !== '') : ?><p class="max-w-xl text-lg font-medium leading-relaxed text-foreground text-pretty"><?php echo esc_html($s['hero_text']); ?></p><?php endif;
if ($points) : ?><ul class="hidden flex-col gap-2.5 md:flex"><?php foreach ($points as $p) : ?><li class="flex items-center gap-3 font-medium"><span class="flex size-6 items-center justify-center rounded-full bg-primary text-primary-foreground"><?php echo ft_home_icon('check', 'size-3.5'); ?></span><?php echo esc_html($p); ?></li><?php endforeach; ?></ul><?php endif; ?></div><div id="estimate" class="scroll-mt-32"><div class="overflow-hidden rounded-2xl border border-border bg-card shadow-xl shadow-primary/10"><div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 bg-primary px-6 py-3.5 text-primary-foreground"><h2 class="text-xl font-bold"><?php echo esc_html($s['form_title'] ?? ''); ?></h2><?php if (($s['form_subtitle'] ?? '') !== '') : ?><p class="text-sm opacity-85"><?php echo esc_html($s['form_subtitle']); ?></p><?php endif; ?></div><?php
echo function_exists('ft_next_booking_form_light_shortcode') ? ft_next_booking_form_light_shortcode(['header' => 'no', 'mobile' => 'inline', 'start_label' => 'Book Now', 'source' => 'Homepage hero estimate form']) : ''; ?></div></div></div></section></div>
