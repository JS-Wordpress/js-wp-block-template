<?php

/**
 * jstemplate functions and definitions
 *
 * @package WordPress
 * @subpackage jstemplate
 * @since 1.0
 */

/**
 * Theme setup
 */
function jstemplate_setup()
{

    // Add support for block styles and patterns
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    add_editor_style('style.css');


    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    // Add support for block patterns
    add_theme_support('block-patterns');
}
add_action('after_setup_theme', 'jstemplate_setup');

function jstemplate_enqueue_styles()
{
    wp_enqueue_style(
        'jstemplate-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'jstemplate_enqueue_styles');

function jstemplate_pattern_categories()
{

    register_block_pattern_category(
        'jstemplate_page',
        array(
            'label'       => __('Pages', 'js-wp-block-template'),
            'description' => __('A collection of full page layouts.', 'js-wp-block-template'),
        )
    );

    register_block_pattern_category(
        'jstemplate_text',
        array(
            'label'       => __('Text', 'js-wp-block-template'),
            'description' => __('Text and text-image sections.', 'js-wp-block-template'),
        )
    );
}
add_action('init', 'jstemplate_pattern_categories');