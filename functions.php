<?php
/**
 * Minecraft Theme Functions
 * 
 * Main functions file that loads all modular components
 * 
 * @package MinecraftTheme
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Constants
 */
define('MINECRAFT_THEME_VERSION', '1.0.0');
define('MINECRAFT_THEME_PATH', get_template_directory());
define('MINECRAFT_THEME_URL', get_template_directory_uri());

/**
 * Load Theme Modules
 * Each module handles a specific aspect of the theme
 */

// Core theme setup and configuration
require_once MINECRAFT_THEME_PATH . '/inc/theme-setup.php';

// Scripts and styles enqueuing
require_once MINECRAFT_THEME_PATH . '/inc/enqueue-scripts.php';

// WooCommerce customizations and hooks
require_once MINECRAFT_THEME_PATH . '/inc/woocommerce-customizations.php';

// Localization and translations
require_once MINECRAFT_THEME_PATH . '/inc/localization.php';

/**
 * Theme Activation Hook
 * Runs when theme is activated
 */
function minecraft_theme_activation() {
    // Flush rewrite rules
    flush_rewrite_rules();
    
    // Set default options if needed
    if (!get_option('minecraft_theme_version')) {
        add_option('minecraft_theme_version', MINECRAFT_THEME_VERSION);
    }
}

/**
 * Theme Customization Hooks
 * Add any additional customizations here
 */

// Add theme support for custom logo
add_theme_support('custom-logo', array(
    'height'      => 100,
    'width'       => 400,
    'flex-height' => true,
    'flex-width'  => true,
));

// Add theme support for custom background
add_theme_support('custom-background', array(
    'default-color' => '1a1a1a',
));

/**
 * Debug Information (for development)
 * Remove in production
 */
if (defined('WP_DEBUG') && WP_DEBUG) {
    function minecraft_theme_debug_info() {
        if (current_user_can('administrator')) {
            echo '<!-- Minecraft Theme Debug: Version ' . MINECRAFT_THEME_VERSION . ' -->';
        }
    }
    add_action('wp_head', 'minecraft_theme_debug_info');
}
