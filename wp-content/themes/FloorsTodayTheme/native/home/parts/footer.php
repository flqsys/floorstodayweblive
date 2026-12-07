<?php
/** Homepage footer + the newsletter block above it (app: footer.tsx). */
if (!defined('ABSPATH')) {
    exit;
}
$links = function ($v) {
    if (is_array($v)) {
        return array_values(array_filter($v, function ($i) { return !empty($i['label']) && !empty($i['url']); }));
    }
    $out = [];
    foreach (preg_split('/\r?\n/', (string) $v) as $line) {
        $parts = explode('|', $line);
        $label = trim((string) array_shift($parts));
        $url = trim(implode('|', $parts));
        if ($label !== '' && $url !== '') {
            $out[] = ['label' => $label, 'url' => $url];
        }
    }
    return $out;
};
$social_svg = [
    'Facebook' => 'M13.5 22v-9h3l.5-3.5h-3.5V7.3c0-1 .3-1.8 1.8-1.8H17V2.4c-.3 0-1.4-.1-2.7-.1-2.7 0-4.6 1.7-4.6 4.8v2.4H7V13h2.7v9h3.8Z',
    'Instagram' => 'M7.2 2h9.6A5.2 5.2 0 0 1 22 7.2v9.6a5.2 5.2 0 0 1-5.2 5.2H7.2A5.2 5.2 0 0 1 2 16.8V7.2A5.2 5.2 0 0 1 7.2 2Zm-.2 2A3 3 0 0 0 4 7v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm10.3 1.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z',
    'LinkedIn' => 'M5.3 7.8A2.3 2.3 0 1 1 5.3 3a2.3 2.3 0 0 1 0 4.7ZM3.3 9.5h4V21h-4V9.5Zm6.5 0h3.8v1.6h.1c.5-1 1.8-2.1 3.8-2.1 4 0 4.8 2.7 4.8 6.1V21h-4v-5.2c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21h-4V9.5Z',
    'YouTube' => 'M23 7.1a3 3 0 0 0-2.1-2.2C19 4.4 12 4.4 12 4.4s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9 3 3 0 0 0 2.1 2.2c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.2 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9ZM9.7 15.3V8.7L15.5 12l-5.8 3.3Z',
    'TikTok' => 'M16.7 2c.3 2.2 1.6 3.6 3.8 3.8v3.7a9.2 9.2 0 0 1-3.8-1.1v7.1a6.6 6.6 0 1 1-5.7-6.6v3.8a2.9 2.9 0 1 0 2 2.8V2h3.7Z',
];
$social = array_filter([
    'Facebook' => (string) ($s['facebook_url'] ?? ''),
    'Instagram' => (string) ($s['instagram_url'] ?? ''),
    'LinkedIn' => (string) ($s['linkedin_url'] ?? ''),
    'YouTube' => (string) ($s['youtube_url'] ?? ''),
    'TikTok' => (string) ($s['tiktok_url'] ?? ''),
]);
$phone = (string) ($s['phone'] ?? '');
$copyright = str_replace('{year}', gmdate('Y'), (string) ($s['footer_copyright'] ?? ''));
$credit_url = trim((string) ($s['footer_credit_url'] ?? ''));
$by_at = $credit_url !== '' ? strripos($copyright, ' by ') : false;
$credit_name = $by_at !== false ? substr($copyright, $by_at + 4) : '';
$bg = 'background:linear-gradient(' . ($s['footer_bg_location'] ?? '') . ', ' . ($s['footer_bg_color_1'] ?? '') . ', ' . ($s['footer_bg_color_2'] ?? '') . ')';
$col = function ($title, $items, $extra = '') {
    $h = '<div class="hidden lg:block' . $extra . '"><h3 class="font-semibold mb-4">' . esc_html($title) . '</h3><ul class="space-y-3">';
    foreach ($items as $l) {
        $h .= '<li><a href="' . esc_url($l['url']) . '" class="text-sm text-background/70 hover:text-background lg:whitespace-nowrap">' . esc_html($l['label']) . '</a></li>';
    }
    return $h . '</ul></div>';
};
$nav = array_map(function ($i) {
    return ['label' => $i['name'] ?? '', 'url' => $i['href'] ?? ''];
}, is_array($s['nav_items'] ?? null) ? $s['nav_items'] : []);

/* Newsletter block (the app inserts it right above the footer). */
echo function_exists('ft_next_newsletter_cta_shortcode') ? ft_next_newsletter_cta_shortcode(['title_color' => '#000000', 'subtitle_color' => '#334155']) : '';
?><footer class="text-background" style="<?php echo esc_attr($bg); ?>" role="contentinfo"><div class="mx-auto max-w-[1340px] px-4 py-10 sm:py-12"><div class="grid grid-cols-2 gap-x-6 gap-y-9 lg:grid-cols-[minmax(320px,1.7fr)_repeat(4,minmax(max-content,1fr))] lg:gap-x-8"><div class="col-span-2 flex flex-col items-center text-center lg:col-span-1 lg:items-start lg:text-left"><a href="/" class="inline-flex items-center text-2xl font-bold"><?php
if (($s['logo_image'] ?? '') !== '') : ?><img src="<?php echo esc_url($s['logo_image']); ?>" alt="<?php echo esc_attr($s['logo_text'] ?? ''); ?>"<?php echo ft_home_srcset_attrs($s['logo_image'] ?? '', [250, 500], preg_match('/^\d+px$/', (string) ($s['logo_size'] ?? '')) ? $s['logo_size'] : '250px'); ?> width="250" height="63" class="h-auto object-contain" style="width:<?php echo esc_attr($s['logo_size'] ?? ''); ?>;max-width:100%" loading="lazy" decoding="async"/><?php
else : ?><span><?php echo esc_html($s['logo_text'] ?? ''); ?></span><?php endif; ?></a><p class="mt-4 text-sm text-background/70 leading-relaxed"><?php echo esc_html($s['footer_about'] ?? ''); ?></p><?php
if ($social) : ?><div class="mt-6 flex items-center justify-center gap-3 lg:justify-start"><?php
    foreach ($social as $label => $url) : ?><a href="<?php echo esc_url($url); ?>" class="flex h-10 w-10 min-w-10 max-w-10 shrink-0 basis-10 aspect-square items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition-colors hover:border-secondary hover:bg-secondary hover:text-secondary-foreground sm:h-8 sm:w-8 sm:min-w-8 sm:max-w-8 sm:basis-8" aria-label="<?php echo esc_attr($label); ?>" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" class="h-4 w-4" aria-hidden="true"><path fill="currentColor" d="<?php echo esc_attr($social_svg[$label]); ?>"></path></svg></a><?php
    endforeach; ?></div><?php
endif; ?></div><?php
echo $col($s['footer_about_title'] ?? '', $links($s['footer_about_links'] ?? []));
echo $col($s['footer_categories_title'] ?? '', $nav);
echo $col($s['footer_help_title'] ?? '', $links($s['footer_help_links'] ?? []));
echo $col($s['footer_policies_title'] ?? '', $links($s['footer_policy_links'] ?? []), ' lg:justify-self-end');
?></div><div class="mt-10 border-t border-background/10 pt-7 sm:mt-12 sm:pt-8"><div class="flex flex-col items-center gap-4 text-sm text-background/70 lg:flex-row lg:items-center lg:justify-between"><div class="flex flex-col items-center gap-3 sm:flex-row sm:flex-wrap sm:gap-6"><a href="<?php echo esc_attr(function_exists('ft_tel_href') ? ft_tel_href($phone) : 'tel:' . preg_replace('/[^\d+]/', '', $phone)); ?>" class="flex items-center gap-2 hover:text-background"><?php echo ft_home_icon('phone', 'h-4 w-4'); ?><span><?php echo esc_html($phone); ?></span></a><a href="<?php echo esc_attr('mailto:' . ($s['email'] ?? '')); ?>" class="flex items-center gap-2 hover:text-background"><?php echo ft_home_icon('mail', 'h-4 w-4'); ?><span><?php echo esc_html($s['email'] ?? ''); ?></span></a></div><p class="text-center lg:text-right"><?php
if (trim($credit_name) !== '') {
    echo esc_html(substr($copyright, 0, $by_at + 4)) . '<a href="' . esc_url($credit_url) . '" target="_blank" rel="noopener" class="hover:text-background">' . esc_html($credit_name) . '</a>';
} else {
    echo esc_html($copyright);
}
?></p></div></div></div></footer>
