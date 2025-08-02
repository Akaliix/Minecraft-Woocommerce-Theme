<?php
/**
 * Review order table
 *
 * This template can be overridden by copying it to themes/woocommer-minecraft-theme/woocommerce/checkout/review-order.php.
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="shop_table_responsive">
	<div class="minecraft-basket-list">
		<?php
		do_action( 'woocommerce_review_order_before_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );

			if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				?>
				<div class="minecraft-basket-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
					<div class="minecraft-basket-content" data-index="<?php echo esc_attr( $cart_item_key ); ?>" data-id="<?php echo esc_attr( $_product->get_id() ); ?>">
						<div class="minecraft-basket-image">
							<?php echo apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key ); ?>
						</div>
						<div class="minecraft-basket-details">
							<div class="minecraft-basket-name-section">
								<div class="minecraft-basket-name">
									<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
								</div>
							</div>
							<div class="minecraft-basket-price-section">
								<div class="minecraft-basket-price">
									<?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
								</div>
								<div class="minecraft-basket-quantity">
									<?php echo sprintf( '%s adet', $cart_item['quantity'] ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
		}

		do_action( 'woocommerce_review_order_after_cart_contents' );
		?>
	</div>

	<div class="minecraft-order-totals">
		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
			<?php do_action( 'woocommerce_review_order_before_shipping' ); ?>
			<?php wc_cart_totals_shipping_html(); ?>
			<?php do_action( 'woocommerce_review_order_after_shipping' ); ?>
		<?php endif; ?>

		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<div class="fee">
				<div class="fee-label"><?php echo esc_html( $fee->name ); ?></div>
				<div class="fee-amount"><?php wc_cart_totals_fee_html( $fee ); ?></div>
			</div>
		<?php endforeach; ?>

		<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
			<?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
				<?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>
					<div class="tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
						<div class="tax-label"><?php echo esc_html( $tax->label ); ?></div>
						<div class="tax-amount"><?php echo wp_kses_post( $tax->formatted_amount ); ?></div>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="tax-total">
					<div class="tax-label"><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></div>
					<div class="tax-amount"><?php wc_cart_totals_taxes_total_html(); ?></div>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<?php do_action( 'woocommerce_review_order_before_order_total' ); ?>

		<div class="order-total">
			<div class="total-label"><?php esc_html_e( 'Total', 'minecraft-theme' ); ?></div>
			<div class="total-amount"><?php wc_cart_totals_order_total_html(); ?></div>
		</div>

		<?php do_action( 'woocommerce_review_order_after_order_total' ); ?>
	</div>

	<!-- Applied Coupons Display -->
	<?php if ( WC()->cart->get_coupons() ) : ?>
		<div class="coupon-section">
			<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
				<div class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
					<div class="coupon-label"><?php wc_cart_totals_coupon_label( $coupon ); ?></div>
					<div class="coupon-amount"><?php wc_cart_totals_coupon_html( $coupon ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
