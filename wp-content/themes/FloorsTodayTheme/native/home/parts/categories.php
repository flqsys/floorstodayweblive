<?php
/** Homepage category cards (app: categories-section.tsx). */
if (!defined('ABSPATH')) {
    exit;
}
$cats = is_array($s['categories'] ?? null) ? array_values($s['categories']) : [];
$bg = 'background:linear-gradient(' . ($s['category_bg_location'] ?? '') . ', ' . ($s['category_bg_color_1'] ?? '') . ', ' . ($s['category_bg_color_2'] ?? '') . ')';
$slug_id = function ($v) {
    $t = trim((string) $v);
    $path = explode('?', explode('#', $t)[0])[0];
    $parts = array_values(array_filter(explode('/', $path), 'strlen'));
    return $parts ? end($parts) : (ltrim($t, '#') ?: 'category');
};
$href = function ($v) {
    $t = trim((string) $v);
    if ($t === '') {
        return '#estimate';
    }
    if ($t[0] === '#' || preg_match('/^[a-z][a-z0-9+.-]*:/i', $t)) {
        return $t;
    }
    return $t[0] === '/' ? $t : '/categories/' . trim($t, '/') . '/';
};
?><section class="py-14 sm:py-16 lg:py-20" style="<?php echo esc_attr($bg); ?>" aria-labelledby="categories-heading"><div class="mx-auto max-w-[1340px] px-4"><div class="mb-8 text-center sm:mb-12"><h2 id="categories-heading" class="font-serif text-3xl font-bold text-foreground sm:text-4xl"><?php echo esc_html($s['category_title'] ?? ''); ?></h2><p class="mx-auto mt-4 max-w-2xl text-base text-muted-foreground sm:text-lg"><?php echo esc_html($s['category_text'] ?? ''); ?></p></div><div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-5"><?php
foreach ($cats as $c) :
    $id = $slug_id($c['slug'] ?? '');
    $legacy = str_replace('-hardwood', '', $id); ?><a href="<?php echo esc_url($href($c['slug'] ?? '')); ?>" id="<?php echo esc_attr($id); ?>" class="group relative aspect-[4/5] scroll-mt-28 overflow-hidden rounded-xl shadow-sm last:col-span-full last:aspect-[8/5] md:last:col-span-1 md:last:aspect-[4/5]"><?php if ($legacy !== $id) : ?><span id="<?php echo esc_attr($legacy); ?>" class="absolute inset-x-0 top-0 scroll-mt-28" aria-hidden="true"></span><?php endif; ?><img src="<?php echo esc_url($c['image'] ?? ''); ?>" alt="<?php echo esc_attr($c['name'] ?? ''); ?>" width="400" height="500" loading="lazy" decoding="async" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-300"/><div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div><div class="absolute bottom-0 left-0 right-0 p-3 text-white sm:p-4"><h3 class="text-sm font-semibold leading-tight sm:text-lg"><?php echo esc_html($c['name'] ?? ''); ?></h3><p class="mt-1 hidden text-sm text-white/80 sm:block"><?php echo esc_html($c['description'] ?? ''); ?></p></div></a><?php endforeach; ?></div><div class="mt-8 text-center sm:mt-12"><a href="/shop/" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-6 py-2.5 font-bold text-primary-foreground shadow-md transition-colors hover:bg-primary/90">Floors Today Products<?php echo ft_home_icon('arrow-right', 'h-4 w-4'); ?></a></div></div></section>
