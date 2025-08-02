<?php
/**
 * Localization - Minecraft Theme
 * Universal internationalization support for all languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Load theme text domain for translations
 * This enables translation support for any language
 */
function minecraft_theme_load_textdomain() {
    load_theme_textdomain('minecraft-theme', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'minecraft_theme_load_textdomain');

/**
 * Remove any hardcoded language forcing
 * Let WordPress use the site's configured language
 */
function minecraft_theme_respect_site_language() {
    // Remove any previous locale overrides to respect site language settings
    remove_all_filters('locale');
}
add_action('init', 'minecraft_theme_respect_site_language', 1);

/**
 * Enhanced WooCommerce compatibility
 * Let WooCommerce handle its own translations via language packs
 */
function minecraft_theme_woocommerce_language_support() {
    // Ensure WooCommerce can load its own translation files
    if (class_exists('WooCommerce')) {
        // WooCommerce automatically handles translations based on site locale
        // No custom overrides needed - respects WordPress language settings
    }
}
add_action('woocommerce_loaded', 'minecraft_theme_woocommerce_language_support');

/**
 * Debug function to check current language settings
 * Add ?debug_lang=1 to any page URL to see language info
 * Remove this in production
 */
function minecraft_theme_debug_language_info() {
    if (current_user_can('manage_options') && isset($_GET['debug_lang'])) {
        echo '<div style="background: #000; color: #0f0; padding: 10px; margin: 10px; font-family: monospace;">';
        echo 'Site Locale: ' . get_locale() . '<br>';
        echo 'WP Language: ' . get_bloginfo('language') . '<br>';
        echo 'Text Domain Path: ' . get_template_directory() . '/languages<br>';
        echo 'Available Languages: ';
        $available_langs = get_available_languages();
        echo implode(', ', $available_langs) ?: 'English only';
        echo '</div>';
    }
}
add_action('wp_footer', 'minecraft_theme_debug_language_info');
