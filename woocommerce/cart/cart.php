<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to themes/woocommer-minecraft-theme/woocommerce/cart/cart.php.
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<div class="minecraft-cart-container">
    <?php if ( WC()->cart->is_empty() ) : ?>
        <!-- Empty Cart State -->
        <div class="empty-cart-state">
            <div class="empty-cart-icon">
                <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M49.4713 68.25H22.5013C17.3413 68.25 13.4713 66.87 11.0713 64.14C8.67128 61.41 7.74125 57.45 8.37125 52.32L11.0713 29.82C11.8513 23.19 13.5313 17.25 25.2313 17.25H46.8313C58.5013 17.25 60.1813 23.19 60.9913 29.82L63.6913 52.32C64.2913 57.45 63.3913 61.44 60.9913 64.14C58.5013 66.87 54.6613 68.25 49.4713 68.25ZM25.2013 21.75C16.5613 21.75 16.1413 25.17 15.5113 30.33L12.8113 52.83C12.3613 56.64 12.9013 59.43 14.4313 61.14C15.9613 62.85 18.6613 63.72 22.5013 63.72H49.4713C53.3113 63.72 56.0112 62.85 57.5412 61.14C59.0712 59.43 59.6113 56.64 59.1613 52.83L56.4613 30.33C55.8313 25.14 55.4413 21.75 46.7713 21.75H25.2013Z" fill="currentColor"/>
                    <path d="M48 19.5C46.77 19.5 45.75 19.23 45.75 18V13.5C45.75 10.26 43.74 8.25 40.5 8.25H31.5C28.26 8.25 26.25 10.26 26.25 13.5V18C26.25 19.23 25.23 19.5 24 19.5C22.77 19.5 21.75 19.23 21.75 18V13.5C21.75 7.77 25.77 3.75 31.5 3.75H40.5C46.23 3.75 50.25 7.77 50.25 13.5V18C50.25 19.23 49.23 19.5 48 19.5Z" fill="currentColor"/>
                </svg>
            </div>
            <h2 class="empty-cart-title"><?php esc_html_e( 'Your cart is empty', 'minecraft-theme' ); ?></h2>
            <p class="empty-cart-text"><?php esc_html_e( 'Discover our products to start shopping', 'minecraft-theme' ); ?></p>
            <a class="continue-shopping-btn" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
                <?php esc_html_e( 'Continue Shopping', 'minecraft-theme' ); ?>
                <svg width="24" height="24" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93974 13.78C5.81307 13.78 5.68641 13.7333 5.58641 13.6333C5.39307 13.44 5.39307 13.12 5.58641 12.9267L9.93307 8.58001C10.2531 8.26001 10.2531 7.74001 9.93307 7.42001L5.58641 3.07335C5.39307 2.88001 5.39307 2.56001 5.58641 2.36668C5.77974 2.17335 6.09974 2.17335 6.29307 2.36668L10.6397 6.71335C10.9797 7.05335 11.1731 7.51335 11.1731 8.00001C11.1731 8.48668 10.9864 8.94668 10.6397 9.28668L6.29307 13.6333C6.19307 13.7267 6.06641 13.78 5.93974 13.78Z" fill="currentColor"/>
                </svg>
            </a>
        </div>
    <?php else : ?>
        <!-- Cart Header -->
        <div class="cart-header">
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="continue-shopping-link">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.0003 20.67C14.8103 20.67 14.6203 20.6 14.4703 20.45L7.95027 13.93C6.89027 12.87 6.89027 11.13 7.95027 10.07L14.4703 3.55002C14.7603 3.26002 15.2403 3.26002 15.5303 3.55002C15.8203 3.84002 15.8203 4.32002 15.5303 4.61002L9.01027 11.13C8.53027 11.61 8.53027 12.39 9.01027 12.87L15.5303 19.39C15.8203 19.68 15.8203 20.16 15.5303 20.45C15.3803 20.59 15.1903 20.67 15.0003 20.67Z" fill="currentColor"/>
                </svg>
                <span><?php esc_html_e( 'Continue Shopping', 'minecraft-theme' ); ?></span>
            </a>
            
            <div class="cart-title-section">
                <h1 class="cart-title"><?php esc_html_e( 'Your Shopping Cart', 'minecraft-theme' ); ?></h1>
                <div class="cart-summary">
                    <span class="cart-item-count"><?php echo sprintf( _n( '%s item', '%s items', WC()->cart->get_cart_contents_count(), 'minecraft-theme' ), WC()->cart->get_cart_contents_count() ); ?></span>
                </div>
            </div>
        </div>

        <!-- Cart Content -->
        <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
            <?php do_action( 'woocommerce_before_cart_table' ); ?>

            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-section">
                    <?php
                    foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                        $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                        $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                        if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                            $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                            ?>
                            <div class="cart-item" data-key="<?php echo esc_attr( $cart_item_key ); ?>">
                                <div class="cart-item-content">
                                    <!-- Product Image -->
                                    <div class="cart-item-image">
                                        <?php if ( $product_permalink ) : ?>
                                            <a href="<?php echo esc_url( $product_permalink ); ?>">
                                        <?php endif; ?>
                                        <?php echo apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key ); ?>
                                        <?php if ( $product_permalink ) : ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product Info Column -->
                                    <div class="cart-item-info">
                                        <!-- Product Details -->
                                        <div class="cart-item-details">
                                            <?php if ( $product_permalink ) : ?>
                                                <a href="<?php echo esc_url( $product_permalink ); ?>" class="cart-item-name">
                                            <?php endif; ?>
                                            <?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' ); ?>
                                            <?php if ( $product_permalink ) : ?>
                                                </a>
                                            <?php endif; ?>

                                            <?php
                                            // Meta data.
                                            echo wc_get_formatted_cart_item_data( $cart_item );

                                            // Backorder notification.
                                            if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                                                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
                                            }
                                            ?>
                                        </div>

                                        <!-- Quantity Controls -->
                                        <div class="quantity-controls">
                                            <button type="button" class="qty-btn minus" data-key="<?php echo esc_attr( $cart_item_key ); ?>">
                                                <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 1.5H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                            
                                            <?php
                                            if ( $_product->is_sold_individually() ) {
                                                $product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
                                            } else {
                                                $product_quantity = woocommerce_quantity_input(
                                                    array(
                                                        'input_name'   => "cart[{$cart_item_key}][qty]",
                                                        'input_value'  => $cart_item['quantity'],
                                                        'max_value'    => $_product->get_max_purchase_quantity(),
                                                        'min_value'    => '0',
                                                        'product_name' => $_product->get_name(),
                                                        'readonly'     => true,
                                                    ),
                                                    $_product,
                                                    false
                                                );
                                            }
                                            echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item );
                                            ?>
                                            
                                            <button type="button" class="qty-btn plus" data-key="<?php echo esc_attr( $cart_item_key ); ?>">
                                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 6.5H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M6.5 12V1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Product Price -->
                                    <div class="cart-item-price">
                                        <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                    
                    <?php do_action( 'woocommerce_cart_actions' ); ?>
                    <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                </div>

                <!-- Cart Totals -->
                <div class="cart-totals-section">
                    <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
                    
                    <div class="cart-collaterals">
                        <?php
                        /**
                         * Cart collaterals hook.
                         *
                         * @hooked woocommerce_cart_totals - 10
                         * @hooked woocommerce_cross_sell_display - 20
                         */
                        do_action( 'woocommerce_cart_collaterals' );
                        ?>
                    </div>
                </div>
            </div>
        </form>

        <?php do_action( 'woocommerce_after_cart_table' ); ?>
    <?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
