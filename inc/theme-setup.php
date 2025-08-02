<?php
/**
 * Theme Setup - Minecraft Theme
 * Basic theme configuration and support
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme setup function
 */
function minecraft_theme_setup() {
    // Load theme text domain for translations
    load_theme_textdomain('minecraft-theme', get_template_directory() . '/languages');
    
    // Add theme support for WooCommerce
    add_theme_support('woocommerce');
    // add_theme_support('wc-product-gallery-zoom');
    // add_theme_support('wc-product-gallery-lightbox');
    // add_theme_support('wc-product-gallery-slider');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for title tag
    add_theme_support('title-tag');
    
    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'minecraft-theme'),
    ));
}
add_action('after_setup_theme', 'minecraft_theme_setup');

/**
 * Add custom body classes for better targeting
 */
function minecraft_theme_body_classes($classes) {
    $classes[] = 'minecraft-theme';
    if (is_woocommerce()) {
        $classes[] = 'woocommerce-page';
    }
    return $classes;
}
add_filter('body_class', 'minecraft_theme_body_classes');

/**
 * Create logo placeholder if it doesn't exist
 */
function minecraft_theme_create_logo_placeholder() {
    $logo_path = get_template_directory() . '/assets/logo.png';
    $logo_dir = dirname($logo_path);
    
    if (!file_exists($logo_dir)) {
        wp_mkdir_p($logo_dir);
    }
    
    if (!file_exists($logo_path)) {
        // Create a simple placeholder logo
        $placeholder_svg = '<svg width="50" height="50" xmlns="http://www.w3.org/2000/svg"><rect width="50" height="50" fill="#A259FF"/><text x="25" y="32" text-anchor="middle" fill="white" font-size="16" font-weight="bold">MC</text></svg>';
        file_put_contents($logo_path, $placeholder_svg);
    }
}
add_action('after_setup_theme', 'minecraft_theme_create_logo_placeholder');
