<?php
/**
 * Divi Blackstar Child theme functions.
 *
 * Mantiene Divi come parent theme e carica gli asset custom solo
 * quando viene usato il template homepage dedicato.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once get_stylesheet_directory() . '/inc/bs-home-fields.php';

function bs_child_enqueue_parent_style() {
    wp_enqueue_style(
        'divi-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme('Divi')->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'bs_child_enqueue_parent_style');

function bs_child_is_blackstar_home_template() {
    return is_page_template('page-home-blackstar.php');
}

function bs_child_enqueue_home_assets() {
    if (!bs_child_is_blackstar_home_template()) {
        return;
    }

    $theme_version = wp_get_theme()->get('Version');
    $css_path = get_stylesheet_directory() . '/assets/css/bs-home.css';
    $js_path = get_stylesheet_directory() . '/assets/js/bs-home.js';

    wp_enqueue_style(
        'bs-home',
        get_stylesheet_directory_uri() . '/assets/css/bs-home.css',
        array(),
        file_exists($css_path) ? filemtime($css_path) : $theme_version
    );

    wp_enqueue_script(
        'bs-home',
        get_stylesheet_directory_uri() . '/assets/js/bs-home.js',
        array(),
        file_exists($js_path) ? filemtime($js_path) : $theme_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'bs_child_enqueue_home_assets', 20);

function bs_child_home_body_class($classes) {
    if (bs_child_is_blackstar_home_template()) {
        $classes[] = 'bs-home-page';
    }

    return $classes;
}
add_filter('body_class', 'bs_child_home_body_class');
