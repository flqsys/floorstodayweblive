<?php
/**
 * Native "Blog Archive Style" design (was the Elementor template #8429), generated once and now plain theme code.
 * Texts: the post itself and Posts > Blog Layout. Layout: assets/parts/blog-archive.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(8429);
get_header();
$ftn_id = 0;
?>
<div class="elementor elementor-8429 elementor-location-archive">
<div class="elementor-element elementor-element-d211ce4 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-8af7b50 elementor-grid-4 elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-posts--thumbnail-top elementor-card-shadow-yes elementor-posts__hover-gradient elementor-widget elementor-widget-posts">
				<div class="elementor-widget-container">
<?php echo ftn_posts_cards(6, 'medium_large', ftn_field('ftn_blog_card_read_more', 'ft_blog_layout'), 0.54); ?>
</div>
				</div>
					</div>
				</div>
</div>
<?php
get_footer();
