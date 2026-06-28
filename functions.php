<?php
/**
 * Meridian Theme Functions
 * 
 * Core theme functionality including enqueuing scripts/styles
 * and setting up WordPress theme support
 */

/**
 * Enqueue theme styles and scripts
 */
function meridian_theme_scripts() {
    $theme_version = wp_get_theme()->get('Version');

    // Enqueue Google Fonts
    wp_enqueue_style(
        'meridian-fonts',
        'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap',
        array(),
        null
    );

    // Enqueue main stylesheet
    wp_enqueue_style(
        'meridian-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    // Enqueue theme JavaScript
    wp_enqueue_script(
        'meridian-theme',
        get_template_directory_uri() . '/js/theme.js',
        array(),
        $theme_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'meridian_theme_scripts');

/**
 * Set up theme supports and register menus
 */
function meridian_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));
    add_theme_support('responsive-embeds');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'meridian'),
    ));
}
add_action('after_setup_theme', 'meridian_theme_setup');
?>