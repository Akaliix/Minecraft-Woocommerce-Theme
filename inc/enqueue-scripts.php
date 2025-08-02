<?php
/**
 * Scripts and Styles - Minecraft Theme
 * Enqueue CSS files and JavaScript
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Enqueue styles and scripts
 */
function minecraft_theme_scripts() {
    // Main theme stylesheet (required by WordPress)
    wp_enqueue_style('minecraft-theme-style', get_stylesheet_uri());
    
    // Core CSS files (order matters!)
    $core_css_files = array(
        'variables' => 'assets/css/variables.css',
        'base' => 'assets/css/base.css',
        'animations' => 'assets/css/animations.css',
        'typography' => 'assets/css/typography.css',
    );
    
    // Component CSS files
    $component_css_files = array(
        'header-navigation' => 'assets/css/header-navigation.css',
        'footer' => 'assets/css/footer.css',
        'ui-components' => 'assets/css/ui-components.css',
    );
    
    // Layout and page-specific CSS files
    $layout_css_files = array(
        'layout' => 'assets/css/layout.css',
        'homepage' => 'assets/css/homepage.css',
        'responsive' => 'assets/css/responsive.css',
    );
    
    // WooCommerce CSS files
    $woocommerce_css_files = array(
        'woocommerce' => 'assets/css/woocommerce.css',
        'woocommerce-grid' => 'assets/css/woocommerce-grid.css',
        'product-cards' => 'assets/css/product-cards.css',
        'product-effects' => 'assets/css/product-effects.css',
        'single-product' => 'assets/css/single-product.css',
        'cart-checkout' => 'assets/css/cart-checkout.css',
    );
    
    // Enqueue core CSS files first
    foreach ($core_css_files as $handle => $file) {
        wp_enqueue_style(
            "minecraft-theme-{$handle}",
            get_template_directory_uri() . '/' . $file,
            array('minecraft-theme-style'),
            '1.0.0'
        );
    }
    
    // Enqueue component CSS files
    foreach ($component_css_files as $handle => $file) {
        wp_enqueue_style(
            "minecraft-theme-{$handle}",
            get_template_directory_uri() . '/' . $file,
            array('minecraft-theme-variables', 'minecraft-theme-base'),
            '1.0.0'
        );
    }
    
    // Enqueue layout CSS files
    foreach ($layout_css_files as $handle => $file) {
        wp_enqueue_style(
            "minecraft-theme-{$handle}",
            get_template_directory_uri() . '/' . $file,
            array('minecraft-theme-variables', 'minecraft-theme-base', 'minecraft-theme-animations'),
            '1.0.0'
        );
    }
    
    // Enqueue WooCommerce CSS files only if WooCommerce is active
    if (class_exists('WooCommerce')) {
        foreach ($woocommerce_css_files as $handle => $file) {
            wp_enqueue_style(
                "minecraft-theme-{$handle}",
                get_template_directory_uri() . '/' . $file,
                array('minecraft-theme-variables', 'minecraft-theme-base', 'minecraft-theme-animations'),
                '1.0.0'
            );
        }
        
        // Enqueue popup CSS
        wp_enqueue_style(
            'minecraft-theme-popup',
            get_template_directory_uri() . '/assets/css/popup.css',
            array('minecraft-theme-variables', 'minecraft-theme-base'),
            '1.0.0'
        );
    }
    
    // Enqueue JavaScript files
    // jQuery is already included by WordPress
    
    // Custom popup JavaScript - always enqueue for copy/redirect functionality
    wp_enqueue_script(
        'minecraft-theme-popup',
        get_template_directory_uri() . '/assets/js/custom-popup.js',
        array('jquery'),
        '1.0.0',
        true
    );
    
    // Additional WooCommerce functionality
    if (class_exists('WooCommerce')) {
        // Localize popup script with translated strings
        wp_localize_script('minecraft-theme-popup', 'minecraft_popup_i18n', array(
            'added_to_cart' => esc_html__('Added to Cart!', 'minecraft-theme'),
            'adding' => esc_html__('Adding...', 'minecraft-theme'),
            'add_to_cart' => esc_html__('Add to Cart', 'minecraft-theme'),
            'items_in_cart' => esc_html__('You have %d items in your cart', 'minecraft-theme'),
            'total' => esc_html__('Total:', 'minecraft-theme'),
            'continue_shopping' => esc_html__('Continue Shopping', 'minecraft-theme'),
            'view_cart' => esc_html__('View Cart', 'minecraft-theme'),
            'window_closes' => esc_html__('This window will close in %d seconds', 'minecraft-theme'),
            'error_occurred' => esc_html__('An error occurred!', 'minecraft-theme'),
            'server_error' => esc_html__('Server error! Please try again.', 'minecraft-theme')
        ));
        
        // Cart and Checkout JavaScript
        if (is_cart() || is_checkout()) {
            wp_enqueue_script(
                'minecraft-theme-cart-checkout',
                get_template_directory_uri() . '/assets/js/cart-checkout.js',
                array('jquery', 'wc-cart'),
                '1.0.0',
                true
            );
            
            // Localize cart parameters
            wp_localize_script('minecraft-theme-cart-checkout', 'wc_cart_params', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'update_cart_nonce' => wp_create_nonce('update_cart_nonce'),
                'wc_ajax_url' => WC_AJAX::get_endpoint('%%endpoint%%')
            ));
            
            // Localize cart script with translated strings
            wp_localize_script('minecraft-theme-cart-checkout', 'minecraft_cart_i18n', array(
                'items' => esc_html__('items', 'minecraft-theme'),
                'item' => esc_html__('item', 'minecraft-theme')
            ));
        }
    }
}
add_action('wp_enqueue_scripts', 'minecraft_theme_scripts');
