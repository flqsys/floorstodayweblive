<?php
/**
 * Native "Blog" design (was the Elementor template #8400), generated once and now plain theme code.
 * Texts: the post itself and Posts > Blog Layout. Layout: assets/parts/post.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(8400);
get_header();
while (have_posts()) :
    the_post();
    $ftn_id = get_the_ID();
    $ftn_cats = get_the_category($ftn_id);
    $ftn_mins = max(1, (int) ceil(str_word_count(wp_strip_all_tags(get_post_field('post_content', $ftn_id))) / 200));
    ?>
<div class="elementor elementor-8400 elementor-location-single <?php echo esc_attr(implode(' ', get_post_class())); ?>">
<div class="elementor-element elementor-element-debbed0 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-0b913fc e-con-full e-flex e-con e-child">
				<?php if ($ftn_cats) : ?>
				<a class="ftn-post-cat" href="<?php echo esc_url(get_category_link($ftn_cats[0])); ?>"><?php echo esc_html($ftn_cats[0]->name); ?></a>
				<?php endif; ?>
				<div class="elementor-element elementor-element-e63a0e7 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo esc_html(get_the_title($ftn_id)); ?></h1>				</div>
				<div class="ftn-post-meta">
					<time datetime="<?php echo esc_attr(get_the_date('c', $ftn_id)); ?>"><?php echo esc_html(get_the_date('', $ftn_id)); ?></time>
					<span aria-hidden="true">&middot;</span>
					<span><?php echo (int) $ftn_mins; ?> min read</span>
				</div>
				</div>
		<div class="elementor-element elementor-element-80655bf e-con-full e-flex e-con e-child"<?php ftn_dyn_bg_attr(get_the_post_thumbnail_url($ftn_id, 'full')); ?>>
				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-aff0a28 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-42e3e78 elementor-widget elementor-widget-theme-post-content">
					<?php the_content(); ?>				</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-45979ee e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-5dffd67 elementor-widget elementor-widget-heading">
					<h2 class="elementor-heading-title elementor-size-default"><?php echo ftn_dyn_html('post_5dffd67_title', 'ft_blog_layout'); ?></h2>				</div>
				<div class="elementor-element elementor-element-26c898d elementor-grid-3 animated-slow elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-widget elementor-widget-loop-grid">
				<div class="elementor-widget-container">
<?php echo ftn_loop_grid(8691, 3, ftn_field('ftn_blog_load_more', 'ft_blog_layout')); ?>
</div>
				</div>
					</div>
				</div>
</div>
<?php
endwhile;
get_footer();
