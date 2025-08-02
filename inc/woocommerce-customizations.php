<?php
/**
 * WooCommerce Customizations - Minecraft Theme
 * WooCommerce specific modifications and hooks
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Remove default WooCommerce wrappers
 */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

/**
 * Remove cart actions (Update Cart button) to prevent form submissions
 */
remove_action('woocommerce_cart_actions', 'woocommerce_cart_actions', 10);

/**
 * Remove cart coupon form to prevent form submissions
 */
// remove_action('woocommerce_cart_coupon', 'woocommerce_cart_coupon', 10);

/**
 * Add custom WooCommerce wrapper start
 */
function minecraft_theme_woocommerce_wrapper_start() {
    echo '<div class="woocommerce-wrapper container">';
}
add_action('woocommerce_before_main_content', 'minecraft_theme_woocommerce_wrapper_start', 10);

/**
 * Add custom WooCommerce wrapper end
 */
function minecraft_theme_woocommerce_wrapper_end() {
    echo '</div>';
}
add_action('woocommerce_after_main_content', 'minecraft_theme_woocommerce_wrapper_end', 10);

/**
 * Change number of products per row
 * Shop page (categories): 3, Product-category page (products): 5
 */
function minecraft_theme_products_per_row() {
    // Shop page shows categories - 3 per row
    if (is_shop()) {
        return 3; // Categories on shop page: 3 per row
    }
    // Product category pages show products - 5 per row
    if (is_product_category()) {
        return 5; // Products on category pages: 5 per row
    }
    return 5; // Default: 5 per row
}
add_filter('loop_shop_columns', 'minecraft_theme_products_per_row');

/**
 * Add body classes to help with CSS targeting
 */
function minecraft_theme_woocommerce_body_classes($classes) {
    if (is_shop()) {
        $classes[] = 'woo-shop-page';
    }
    if (is_product_category()) {
        $classes[] = 'woo-category-page';
    }
    if (is_product_tag()) {
        $classes[] = 'woo-tag-page';
    }
    return $classes;
}
add_filter('body_class', 'minecraft_theme_woocommerce_body_classes');

/**
 * Customize WooCommerce products per page
 */
function minecraft_theme_products_per_page() {
    if (is_shop()) {
        return 9; // 3x3 for categories on shop page
    }
    if (is_product_category()) {
        return 20; // 4x5 for products on category pages
    }
    return 20; // Default: 4x5 for products
}
add_filter('loop_shop_per_page', 'minecraft_theme_products_per_page', 20);

/**
 * Remove "View Cart" link after add to cart
 * This prevents the "View Cart" link from appearing
 */
remove_action('woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_proceed_to_checkout', 20);

/**
 * Disable redirect to cart page after add to cart
 */
add_filter('woocommerce_add_to_cart_redirect', '__return_false');

/**
 * Disable WooCommerce default AJAX add to cart on shop pages to prevent conflicts
 */
function minecraft_theme_disable_wc_ajax_add_to_cart() {
    if (is_shop() || is_product_category() || is_product_tag()) {
        wp_dequeue_script('wc-add-to-cart');
    }
}
add_action('wp_print_scripts', 'minecraft_theme_disable_wc_ajax_add_to_cart', 100);

/**
 * Handle AJAX add to cart and return JSON response for popup
 */
function minecraft_theme_ajax_add_to_cart_handler() {
    if (!wp_verify_nonce($_POST['nonce'], 'minecraft_add_to_cart_nonce')) {
        wp_die('Security check failed');
    }
    
    $product_id = absint($_POST['product_id']);
    $quantity = empty($_POST['quantity']) ? 1 : absint($_POST['quantity']);
    
    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity);
    
    if ($passed_validation && WC()->cart->add_to_cart($product_id, $quantity)) {
        $product = wc_get_product($product_id);
        
        wp_send_json_success(array(
            'message' => sprintf(esc_html__('"%s" added to cart!', 'minecraft-theme'), $product->get_name()),
            'product_name' => $product->get_name(),
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
            'cart_url' => wc_get_cart_url()
        ));
    } else {
        wp_send_json_error(array(
            'message' => esc_html__('Error adding product to cart.', 'minecraft-theme')
        ));
    }
}
add_action('wp_ajax_minecraft_add_to_cart', 'minecraft_theme_ajax_add_to_cart_handler');
add_action('wp_ajax_nopriv_minecraft_add_to_cart', 'minecraft_theme_ajax_add_to_cart_handler');

/**
 * Add custom add to cart button with popup functionality
 */
function minecraft_theme_custom_add_to_cart_button() {
    global $product;
    
    if (!$product->is_purchasable()) {
        return;
    }
    
    echo '<button class="custom-add-to-cart-btn button" data-product-id="' . esc_attr($product->get_id()) . '" data-product-name="' . esc_attr($product->get_name()) . '">';
    echo '<i class="bi bi-cart-plus"></i> ' . esc_html__('Add to Cart', 'minecraft-theme');
    echo '</button>';
}

/**
 * Replace default add to cart button on shop/category pages
 */
function minecraft_theme_replace_add_to_cart_button() {
    // Remove default add to cart button
    remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
    
    // Add custom add to cart button
    add_action('woocommerce_after_shop_loop_item', 'minecraft_theme_custom_add_to_cart_button', 10);
}
add_action('init', 'minecraft_theme_replace_add_to_cart_button');

/**
 * Add nonce for AJAX security
 */
function minecraft_theme_add_cart_nonce() {
    if (is_shop() || is_product_category() || is_product_tag() || is_woocommerce() || is_front_page() || is_home()) {
        wp_localize_script('minecraft-theme-popup', 'minecraft_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('minecraft_add_to_cart_nonce')
        ));
    }
}
add_action('wp_enqueue_scripts', 'minecraft_theme_add_cart_nonce');

/**
 * AJAX handler to get cart count
 */
function minecraft_theme_get_cart_count() {
    if (!wp_verify_nonce($_POST['nonce'], 'minecraft_add_to_cart_nonce')) {
        wp_die('Security check failed');
    }
    
    $cart_count = WC()->cart->get_cart_contents_count();
    
    wp_send_json_success(array(
        'count' => $cart_count
    ));
}
add_action('wp_ajax_get_cart_count', 'minecraft_theme_get_cart_count');
add_action('wp_ajax_nopriv_get_cart_count', 'minecraft_theme_get_cart_count');

/**
 * Remove WooCommerce product tabs but keep description content
 */
function minecraft_theme_remove_product_tabs($tabs) {
    unset($tabs['reviews']);             // Remove reviews tab  
    unset($tabs['additional_information']); // Remove additional information tab
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'minecraft_theme_remove_product_tabs', 98);

/**
 * Remove the tabs wrapper completely for single products
 */
function minecraft_theme_remove_tabs_wrapper() {
    // Remove the default tabs output completely
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
}
add_action('init', 'minecraft_theme_remove_tabs_wrapper');

/**
 * Replace single product summary with custom layout
 */
function minecraft_theme_customize_single_product_summary() {
    // Remove default single product summary content
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
    
    // Remove sale flash badge and product gallery
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);
    
    // Add our custom single product content
    add_action('woocommerce_single_product_summary', 'minecraft_theme_custom_single_product_content', 5);
}
add_action('init', 'minecraft_theme_customize_single_product_summary');

/**
 * Custom single product content
 */
function minecraft_theme_custom_single_product_content() {
    global $product;
    
    if (!$product) return;
    ?>
    <div class="minecraft-single-product-content">
        <div class="product-hero-section">
            <div class="product-hero-grid">
                <!-- Product Image -->
                <div class="product-image-section">
                    <div class="product-image-container">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('large', array('class' => 'product-hero-image'));
                        } else {
                            echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder" class="product-hero-image" />';
                        }
                        ?>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="product-details-section">
                    <!-- Category Badge -->
                    <div class="product-category-badge">
                        <?php
                        $product_cats = wp_get_post_terms(get_the_ID(), 'product_cat');
                        if (!empty($product_cats)) {
                            echo '<i class="fas fa-tag"></i> <span>' . esc_html($product_cats[0]->name) . '</span>';
                        }
                        ?>
                    </div>

                    <!-- Product Title -->
                    <h1 class="product-title"><?php the_title(); ?></h1>

                    <!-- Short Description -->
                    <div class="product-short-description">
                        <?php echo wp_kses_post($product->get_short_description()); ?>
                    </div>

                    <!-- Pricing Section -->
                    <div class="product-pricing">
                        <div class="price-display">
                            <?php echo $product->get_price_html(); ?>
                        </div>
                    </div>

                    <!-- Add to Cart Form -->
                    <form class="cart minecraft-cart-form" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>
                        
                        <!-- Quantity and Total -->
                        <div class="quantity-section">
                            <span class="quantity-label"><?php echo esc_html__('Quantity:', 'minecraft-theme'); ?></span>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn quantity-decrease">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="qty-input" name="quantity" value="1" min="1" max="999" />
                                <button type="button" class="quantity-btn quantity-increase">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <div class="total-price">
                                <span class="total-amount"><?php echo $product->get_price_html(); ?></span>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <div class="cart-actions">
                            <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" class="minecraft-add-to-cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                <?php echo esc_html__('Add to Cart', 'minecraft-theme'); ?>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                        <?php wp_nonce_field('woocommerce-cart'); ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description Section -->
    <?php if ($product->get_description()) : ?>
    <div class="minecraft-product-description-section">
        <div class="container">
            <div class="product-description-content">
                <?php echo wp_kses_post($product->get_description()); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
    // Quantity controls
    document.addEventListener('DOMContentLoaded', function() {
        const decreaseBtn = document.querySelector('.quantity-decrease');
        const increaseBtn = document.querySelector('.quantity-increase');
        const qtyInput = document.querySelector('.qty-input');
        const totalAmount = document.querySelector('.total-amount');
        
        // Get the actual current price (sale price if on sale, regular price otherwise)
        const basePrice = <?php 
            echo $product->is_on_sale() ? $product->get_sale_price() : $product->get_regular_price(); 
        ?>;
        
        if (decreaseBtn && increaseBtn && qtyInput && totalAmount) {
            // Initial total update
            updateTotal();
            
            function updateTotal() {
                const quantity = parseInt(qtyInput.value) || 1;
                const total = (basePrice * quantity).toFixed(2);
                
                // Create price HTML with proper formatting
                const priceHTML = '<ins><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">₺</span>' + total + '</bdi></span></ins>';
                totalAmount.innerHTML = priceHTML;
            }
            
            decreaseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const currentValue = parseInt(qtyInput.value) || 1;
                if (currentValue > 1) {
                    qtyInput.value = currentValue - 1;
                    updateTotal();
                }
            });
            
            increaseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const currentValue = parseInt(qtyInput.value) || 1;
                const maxValue = parseInt(qtyInput.getAttribute('max')) || 999;
                if (currentValue < maxValue) {
                    qtyInput.value = currentValue + 1;
                    updateTotal();
                }
            });
            
            qtyInput.addEventListener('change', function() {
                const value = parseInt(this.value) || 1;
                const minValue = parseInt(this.getAttribute('min')) || 1;
                const maxValue = parseInt(this.getAttribute('max')) || 999;
                
                if (value < minValue) {
                    this.value = minValue;
                } else if (value > maxValue) {
                    this.value = maxValue;
                }
                updateTotal();
            });
            
            qtyInput.addEventListener('input', updateTotal);
        }
    });
    </script>
    <?php
}

/**
 * AJAX Cart Update Handler
 */
function minecraft_theme_update_cart_item() {
    // Verify nonce - check for both possible nonce names
    $nonce_valid = false;
    if (isset($_POST['security'])) {
        if (wp_verify_nonce($_POST['security'], 'wc_cart_nonce') || 
            wp_verify_nonce($_POST['security'], 'update_cart_nonce') ||
            wp_verify_nonce($_POST['security'], 'woocommerce-cart')) {
            $nonce_valid = true;
        }
    }
    
    if (!$nonce_valid) {
        wp_send_json_error('Security check failed');
        return;
    }

    $cart_key = sanitize_text_field($_POST['cart_key']);
    $quantity = intval($_POST['quantity']);

    if ($quantity <= 0) {
        WC()->cart->remove_cart_item($cart_key);
    } else {
        WC()->cart->set_quantity($cart_key, $quantity);
    }

    WC()->cart->calculate_totals();

    // Get updated cart data
    $cart_item = WC()->cart->get_cart_item($cart_key);
    $product = $cart_item ? $cart_item['data'] : null;
    
    wp_send_json_success(array(
        'message' => __('Cart updated', 'woocommerce'),
        'cart_total' => WC()->cart->get_cart_total(),
        'cart_subtotal' => WC()->cart->get_cart_subtotal(),
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'item_total' => $product ? WC()->cart->get_product_subtotal($product, $cart_item['quantity']) : null,
        'fragments' => array(
            '.cart-summary .cart-item-count' => sprintf( _n( '%s item', '%s items', WC()->cart->get_cart_contents_count(), 'minecraft-theme' ), WC()->cart->get_cart_contents_count() ),
            '.total-amount' => WC()->cart->get_cart_total()
        )
    ));
}
add_action('wp_ajax_minecraft_update_cart_item', 'minecraft_theme_update_cart_item');
add_action('wp_ajax_nopriv_minecraft_update_cart_item', 'minecraft_theme_update_cart_item');
add_action('wp_ajax_update_cart_item', 'minecraft_theme_update_cart_item');
add_action('wp_ajax_nopriv_update_cart_item', 'minecraft_theme_update_cart_item');

/**
 * AJAX Get Cart Totals Handler
 */
function minecraft_theme_get_cart_totals() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['security'], 'wc_cart_totals_nonce')) {
        wp_die('Security check failed');
    }

    WC()->cart->calculate_totals();

    ob_start();
    woocommerce_cart_totals();
    $totals_html = ob_get_clean();

    wp_send_json_success(array(
        'totals' => $totals_html,
        'count' => WC()->cart->get_cart_contents_count(),
        'total' => WC()->cart->get_cart_total()
    ));
}
add_action('wp_ajax_get_cart_totals', 'minecraft_theme_get_cart_totals');
add_action('wp_ajax_nopriv_get_cart_totals', 'minecraft_theme_get_cart_totals');

/**
 * Add cart nonces for AJAX requests
 */
function minecraft_theme_cart_scripts_localization() {
    if (is_cart() || is_checkout()) {
        wp_localize_script('minecraft-theme-cart-checkout', 'wc_cart_params', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'update_cart_nonce' => wp_create_nonce('wc_cart_nonce'),
            'get_cart_totals_nonce' => wp_create_nonce('wc_cart_totals_nonce')
        ));
    }
}
add_action('wp_enqueue_scripts', 'minecraft_theme_cart_scripts_localization', 20);

/**
 * Custom cart item removal link
 */
function minecraft_theme_cart_item_remove_link($link, $cart_item_key) {
    return sprintf(
        '<a href="%s" class="remove-item-btn" aria-label="%s" data-product_id="%s" data-product_sku="%s" data-key="%s">%s</a>',
        esc_url(wc_get_cart_remove_url($cart_item_key)),
        esc_attr__('Remove this item', 'woocommerce'),
        esc_attr($cart_item_key),
        esc_attr($cart_item_key),
        esc_attr($cart_item_key),
        '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.899 9.8C17.879 9.8 17.849 9.8 17.829 9.8C14.369 9.46 10.9291 9.31999 7.51905 9.66999L6.17904 9.8C5.75904 9.84 5.39905 9.54 5.35905 9.13C5.31905 8.72 5.61904 8.34999 6.02904 8.30999L7.36904 8.17999C10.879 7.82999 14.419 7.95999 17.979 8.30999C18.389 8.34999 18.689 8.72 18.649 9.13C18.609 9.51 18.279 9.8 17.899 9.8Z" fill="currentColor"/>
            <path d="M14.2895 9.13995C13.9295 9.13995 13.6095 8.87996 13.5495 8.51996L13.4095 7.66995C13.3895 7.52995 13.3495 7.30995 13.3095 7.25995C13.3095 7.25995 13.2095 7.19995 12.8495 7.19995H11.1295C10.7595 7.19995 10.6595 7.25995 10.6595 7.25995C10.6395 7.29995 10.5995 7.51996 10.5795 7.65996L10.4395 8.51996C10.3695 8.92996 9.9795 9.19995 9.5795 9.13995C9.1695 9.06995 8.8995 8.67995 8.9595 8.27995L9.0995 7.41995C9.2095 6.77995 9.3895 5.70996 11.1295 5.70996H12.8495C14.5995 5.70996 14.7795 6.82995 14.8795 7.42995L15.0195 8.27995C15.0895 8.68995 14.8095 9.07995 14.4095 9.13995C14.3795 9.13995 14.3295 9.13995 14.2895 9.13995Z" fill="currentColor"/>
            <path d="M14.1 18.3101H9.89C7.36 18.3101 7.24999 16.7901 7.17999 15.7801L6.75 9.17012C6.72 8.76012 7.03999 8.40011 7.44999 8.37011C7.86999 8.34011 8.22 8.66013 8.25 9.07013L8.67999 15.6701C8.74999 16.6501 8.76 16.8001 9.89 16.8001H14.1C15.23 16.8001 15.24 16.6501 15.31 15.6701L15.74 9.07013C15.77 8.66013 16.11 8.34011 16.54 8.37011C16.95 8.40011 17.27 8.75012 17.24 9.17012L16.81 15.7701C16.74 16.7901 16.64 18.3101 14.1 18.3101Z" fill="currentColor"/>
        </svg>'
    );
}

/**
 * Remove payment section from order review
 */
// function minecraft_theme_remove_payment_from_order_review() {
//     remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
// }
// add_action( 'init', 'minecraft_theme_remove_payment_from_order_review' );

/**
 * Remove specific checkout fields
 * Removes street address, postal code, district, and additional information fields
 */
function minecraft_theme_remove_checkout_fields($fields) {
    // Remove billing fields
    if (isset($fields['billing']['billing_address_1'])) {
        unset($fields['billing']['billing_address_1']); // Sokak adresi (Street address)
    }
    if (isset($fields['billing']['billing_address_2'])) {
        unset($fields['billing']['billing_address_2']); // Sokak adresi 2 (Street address 2)
    }
    if (isset($fields['billing']['billing_postcode'])) {
        unset($fields['billing']['billing_postcode']); // Posta kodu (Postal code)
    }
    if (isset($fields['billing']['billing_city'])) {
        unset($fields['billing']['billing_city']); // İlçe/Şehir (City/District)
    }
    if (isset($fields['billing']['billing_state'])) {
        unset($fields['billing']['billing_state']); // İl/Eyalet (State)
    }
    
    // Remove shipping fields
    if (isset($fields['shipping']['shipping_address_1'])) {
        unset($fields['shipping']['shipping_address_1']); // Sokak adresi (Street address)
    }
    if (isset($fields['shipping']['shipping_address_2'])) {
        unset($fields['shipping']['shipping_address_2']); // Sokak adresi 2 (Street address 2)
    }
    if (isset($fields['shipping']['shipping_postcode'])) {
        unset($fields['shipping']['shipping_postcode']); // Posta kodu (Postal code)
    }
    if (isset($fields['shipping']['shipping_city'])) {
        unset($fields['shipping']['shipping_city']); // İlçe/Şehir (City/District)
    }
    if (isset($fields['shipping']['shipping_state'])) {
        unset($fields['shipping']['shipping_state']); // İl/Eyalet (State)
    }
    
    // Remove all order fields (Additional information section)
    if (isset($fields['order'])) {
        unset($fields['order']); // Ek bilgiler (Additional information)
    }
    
    return $fields;
}
add_filter('woocommerce_checkout_fields', 'minecraft_theme_remove_checkout_fields');

/**
 * Filter WooCommerce page title for browser tab and other contexts
 */
function minecraft_theme_woocommerce_page_title($title) {
    if (is_shop()) {
        return esc_html__('Our Store', 'minecraft-theme');
    }
    return $title;
}
add_filter('woocommerce_page_title', 'minecraft_theme_woocommerce_page_title');

/**
 * Filter browser tab title to replace "Shop" with "Our Store"
 */
function minecraft_theme_filter_wp_title($title) {
    if (is_shop()) {
        return str_replace('Shop', esc_html__('Our Store', 'minecraft-theme'), $title);
    }
    return $title;
}
add_filter('wp_title', 'minecraft_theme_filter_wp_title');
add_filter('pre_get_document_title', 'minecraft_theme_filter_wp_title');
