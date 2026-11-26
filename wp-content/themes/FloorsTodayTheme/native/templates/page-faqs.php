<?php
/**
 * Native "FAQs" page (/faqs/), same design as the old Elementor page.
 * Every text and image comes from this page's own fields (edit the page). Layout: assets/parts/page-faqs.css.
 */

if (!defined('ABSPATH')) {
    exit;
}

ftn_elementor_layout(1472);
get_header();
$ftn_id = get_queried_object_id();
?>
<main id="content" <?php post_class('site-main', $ftn_id); ?>>
<div class="page-content">
<div class="elementor elementor-1472">
<div class="elementor-element elementor-element-b1ed9af e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-25840f9 elementor-widget elementor-widget-heading">
					<h1 class="elementor-heading-title elementor-size-default"><?php echo esc_html(get_the_title($ftn_id)); ?></h1>				</div>
				<div class="elementor-element elementor-element-8d63437 elementor-widget elementor-widget-text-editor">
									<?php echo ftn_dyn_editor('faqs_8d63437_editor', $ftn_id); ?>								</div>
					</div>
				</div>
		<div class="elementor-element elementor-element-65188b5 e-flex e-con-boxed e-con e-parent">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-e61c038 e-con-full e-flex e-con e-child">
				<div class="elementor-element elementor-element-22c95ae elementor-widget elementor-widget-html">
					<?php echo ft_acf_faq_markup('ft-acf-faq-22c95ae', ft_acf_faq_rows($ftn_id, 'faqs', 'question-fq', 'answer-fq'), array (
  'main_title' => '',
  'description' => '',
  'first_open' => false,
)); ?>				</div>
				</div>
					</div>
				</div>
</div>
</div>
</main>
<?php
get_footer();
