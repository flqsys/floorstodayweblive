<?php
/** Homepage reviews (app: testimonials-section.tsx). With an embed code the reviews widget fills #ft-reviews-embed. */
if (!defined('ABSPATH')) {
    exit;
}
if (!ft_home_on($s['show_testimonials'] ?? '1')) {
    return;
}
$embed = trim((string) ($s['testimonials_embed_code'] ?? ''));
$src = preg_match('/\bsrc=["\']([^"\']+)["\']/', $embed, $m) ? esc_url_raw($m[1]) : '';
$sid = preg_match('/\bid=["\']([^"\']+)["\']/', $embed, $m) ? sanitize_text_field($m[1]) : '';
$bg = 'background:linear-gradient(' . ($s['testimonials_bg_location'] ?? '') . ', ' . ($s['testimonials_bg_color_1'] ?? '') . ', ' . ($s['testimonials_bg_color_2'] ?? '') . ')';
$items = is_array($s['testimonials'] ?? null) ? $s['testimonials'] : [];
$quote = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote absolute top-4 right-4 h-8 w-8 text-secondary/20" aria-hidden="true"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path></svg>';
?><section class="py-14 sm:py-16 lg:py-20" style="<?php echo esc_attr($bg); ?>" aria-labelledby="testimonials-heading"><div class="mx-auto max-w-[1340px] px-4"><div class="mb-8 text-center sm:mb-12"><h2 id="testimonials-heading" class="font-serif text-3xl font-bold text-foreground sm:text-4xl"><?php echo esc_html($s['testimonials_title'] ?? ''); ?></h2><p class="mx-auto mt-4 max-w-2xl text-base text-muted-foreground sm:text-lg"><?php echo esc_html($s['testimonials_text'] ?? ''); ?></p></div><?php
if ($src !== '') : ?><div id="ft-reviews-embed" class="w-full" data-ft-embed-src="<?php echo esc_url($src); ?>" data-ft-embed-id="<?php echo esc_attr($sid !== '' ? $sid : 'ft-embed-widget'); ?>"></div><?php
else : ?><div class="grid gap-5 md:grid-cols-3 lg:gap-8"><?php
    foreach ($items as $t) : ?><div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 border py-6 relative rounded-xl shadow-sm"><div data-slot="card-content" class="px-6 p-5 pt-8 sm:p-6 sm:pt-8"><?php echo $quote; ?><div class="flex gap-1 mb-4"><?php for ($i = 0; $i < 5; $i++) { echo ft_home_icon('star', 'h-5 w-5 fill-secondary text-secondary'); } ?></div><p class="text-muted-foreground leading-relaxed mb-6">&ldquo;<?php echo esc_html($t['text'] ?? ''); ?>&rdquo;</p><div class="border-t border-border pt-4"><p class="font-semibold text-foreground"><?php echo esc_html($t['name'] ?? ''); ?></p><p class="text-sm text-muted-foreground"><?php echo esc_html($t['location'] ?? ''); ?></p><p class="text-sm text-secondary mt-1"><?php echo esc_html($t['floorType'] ?? ''); ?></p></div></div></div><?php
    endforeach; ?></div><?php
endif; ?></div></section>
