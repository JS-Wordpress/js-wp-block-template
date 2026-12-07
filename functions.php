<?php
/**
 * Theme setup and assets.
 *
 * @package js-wp-block-template
 */

function jstemplate_setup()
{
	load_theme_textdomain('js-wp-block-template', get_template_directory() . '/languages');
	add_theme_support('wp-block-styles');
	add_theme_support('editor-styles');
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_editor_style(array('style.css', 'assets/css/controls.css', 'assets/css/editor-style.css'));
}
add_action('after_setup_theme', 'jstemplate_setup');

function jstemplate_enqueue_styles()
{
	$version = wp_get_theme(get_template())->get('Version');
	wp_enqueue_style(
		'jstemplate-style',
		get_theme_file_uri('style.css'),
		array(),
		$version
	);
	wp_enqueue_style('jstemplate-controls', get_theme_file_uri('assets/css/controls.css'), array('jstemplate-style'), $version);
	wp_enqueue_script('jstemplate-navigation', get_theme_file_uri('assets/js/navigation.js'), array(), $version, true);
}
add_action('wp_enqueue_scripts', 'jstemplate_enqueue_styles');

function jstemplate_control_styles()
{
	$styles = array(
		'secondary' => __('Secondary', 'js-wp-block-template'),
		'ghost' => __('Subtle', 'js-wp-block-template'),
		'destructive' => __('Destructive', 'js-wp-block-template'),
		'link' => __('Text link', 'js-wp-block-template'),
	);
	foreach ($styles as $name => $label) {
		register_block_style('core/button', array('name' => $name, 'label' => $label));
	}
}
add_action('init', 'jstemplate_control_styles');

function jstemplate_pattern_categories()
{
	register_block_pattern_category(
		'jstemplate_page',
		array('label' => __('Jungschar pages', 'js-wp-block-template'))
	);
	register_block_pattern_category(
		'jstemplate_text',
		array('label' => __('Jungschar sections', 'js-wp-block-template'))
	);
}
add_action('init', 'jstemplate_pattern_categories');
/** Keep mobile submenus independently expandable using the native navigation state. */
function jstemplate_navigation_submenus($content, $block)
{
	if (!str_contains(' ' . ($block['attrs']['className'] ?? '') . ' ', ' jstemplate-primary-navigation ')) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor($content);
	while ($tags->next_tag('BUTTON')) {
		if (str_contains(' ' . $tags->get_attribute('class') . ' ', ' wp-block-navigation-submenu__toggle ')) {
			$tags->set_attribute('data-wp-bind--aria-expanded', 'state.isMenuOpen');
		}
	}
	return $tags->get_updated_html();
}
add_filter('render_block_core/navigation', 'jstemplate_navigation_submenus', 10, 2);

function jstemplate_more_posts_query($block)
{
	if (($block['blockName'] ?? '') === 'core/query' && ($block['attrs']['namespace'] ?? '') === 'jstemplate/more-posts' && is_singular('post')) {
		$block['attrs']['query']['exclude'][] = get_queried_object_id();
	}
	return $block;
}
add_filter('render_block_data', 'jstemplate_more_posts_query');

function jstemplate_carousel_focus($content, $block)
{
	if (!str_contains(' ' . ($block['attrs']['className'] ?? '') . ' ', ' jstemplate-carousel ')) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor($content);
	if ($tags->next_tag('UL')) {
		$tags->set_attribute('tabindex', '0');
		$tags->set_attribute('aria-label', __('More stories', 'js-wp-block-template'));
	}
	return $tags->get_updated_html();
}
add_filter('render_block_core/post-template', 'jstemplate_carousel_focus', 10, 2);