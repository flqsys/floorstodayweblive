<?php
/**
 * Native "Blogs" design (was the Elementor template #8691), generated once and now plain theme code.
 * Texts: the post itself and Posts > Blog Layout. Layout: assets/parts/loop-8691.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

// One card in a post list. Expects $ftn_id (the post) from ftn_loop_grid().
?>
<div class="elementor elementor-8691 e-loop-item e-loop-item-<?php echo (int) $ftn_id; ?> <?php echo esc_attr(implode(' ', get_post_class('', $ftn_id))); ?>">
<div class="elementor-element elementor-element-7d94cd3 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-955d3ea elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image">
															<?php echo get_the_post_thumbnail($ftn_id, 'medium_large'); ?>															</div>
				<div class="elementor-element elementor-element-8f7b24c elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><a href="<?php echo esc_url(get_permalink($ftn_id)); ?>"><?php echo esc_html(get_the_title($ftn_id)); ?></a></h2>				</div>
		<div class="elementor-element elementor-element-c502d25 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-06a9b5d elementor-align-left elementor-widget elementor-widget-button">
										<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php echo esc_url(get_permalink($ftn_id)); ?>">
						<span class="elementor-button-content-wrapper">
						<span class="elementor-button-icon">
				<svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path></svg>			</span>
									<span class="elementor-button-text"><?php echo ftn_dyn_html('loop_8691_06a9b5d_text', 'ft_blog_layout'); ?></span>
					</span>
					</a>
								</div>
				<div class="elementor-element elementor-element-8e6dd0e elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-far-lightbulb" viewBox="0 0 352 512" xmlns="http://www.w3.org/2000/svg"><path d="M176 80c-52.94 0-96 43.06-96 96 0 8.84 7.16 16 16 16s16-7.16 16-16c0-35.3 28.72-64 64-64 8.84 0 16-7.16 16-16s-7.16-16-16-16zM96.06 459.17c0 3.15.93 6.22 2.68 8.84l24.51 36.84c2.97 4.46 7.97 7.14 13.32 7.14h78.85c5.36 0 10.36-2.68 13.32-7.14l24.51-36.84c1.74-2.62 2.67-5.7 2.68-8.84l.05-43.18H96.02l.04 43.18zM176 0C73.72 0 0 82.97 0 176c0 44.37 16.45 84.85 43.56 115.78 16.64 18.99 42.74 58.8 52.42 92.16v.06h48v-.12c-.01-4.77-.72-9.51-2.15-14.07-5.59-17.81-22.82-64.77-62.17-109.67-20.54-23.43-31.52-53.15-31.61-84.14-.2-73.64 59.67-128 127.95-128 70.58 0 128 57.42 128 128 0 30.97-11.24 60.85-31.65 84.14-39.11 44.61-56.42 91.47-62.1 109.46a47.507 47.507 0 0 0-2.22 14.3v.1h48v-.05c9.68-33.37 35.78-73.18 52.42-92.16C335.55 260.85 352 220.37 352 176 352 78.8 273.2 0 176 0z"></path></svg>						</span>
										<span class="elementor-icon-list-text"><?php echo esc_html(implode(', ', wp_list_pluck((array) get_the_terms($ftn_id, 'category'), 'name'))); ?></span>
									</li>
						</ul>
						</div>
				</div>
					</div>
				</div>
</div>
