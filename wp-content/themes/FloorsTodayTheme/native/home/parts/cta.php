<?php
/** Homepage closing call to action (app: cta-section.tsx). */
if (!defined('ABSPATH')) {
    exit;
}
// Same blue as the comparison section (one setting for every blue block on the homepage).
$bg = 'background:linear-gradient(' . ($s['comparison_bg_location'] ?? '') . ', ' . ($s['comparison_bg_color_1'] ?? '') . ', ' . ($s['comparison_bg_color_2'] ?? '') . ')';
?><section class="py-12 text-primary-foreground sm:py-16 lg:py-20" style="<?php echo esc_attr($bg); ?>" aria-labelledby="cta-heading"><div class="mx-auto max-w-[1340px] px-4 text-center"><h2 id="cta-heading" class="mx-auto max-w-[900px] text-balance font-serif text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl"><?php echo esc_html($s['cta_title'] ?? ''); ?></h2><p class="mt-4 text-xl font-bold text-secondary sm:text-2xl"><?php echo esc_html($s['cta_subtitle'] ?? ''); ?></p><p class="mx-auto mt-2 max-w-2xl text-base opacity-80 sm:text-lg"><?php echo esc_html($s['cta_text'] ?? ''); ?></p><a href="#estimate" class="ft-cta-shine mt-7 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-md bg-secondary px-6 py-3 text-base font-bold text-secondary-foreground shadow-md transition-colors hover:bg-secondary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:mt-8 sm:w-auto"><span><?php echo esc_html($s['cta_button'] ?? ''); ?></span><?php echo ft_home_icon('arrow-right', 'h-4 w-4'); ?></a></div></section>
