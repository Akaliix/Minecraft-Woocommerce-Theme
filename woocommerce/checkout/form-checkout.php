<?php
/**
 * Checkout Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

?>

<div class="minecraft-checkout-container">
	<!-- Checkout Header -->
	<div class="checkout-header">
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="back-to-cart-link">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M15.0003 20.67C14.8103 20.67 14.6203 20.6 14.4703 20.45L7.95027 13.93C6.89027 12.87 6.89027 11.13 7.95027 10.07L14.4703 3.55002C14.7603 3.26002 15.2403 3.26002 15.5303 3.55002C15.8203 3.84002 15.8203 4.32002 15.5303 4.61002L9.01027 11.13C8.53027 11.61 8.53027 12.39 9.01027 12.87L15.5303 19.39C15.8203 19.68 15.8203 20.16 15.5303 20.45C15.3803 20.59 15.1903 20.67 15.0003 20.67Z" fill="currentColor"/>
			</svg>
			<span><?php esc_html_e( 'Return to Cart', 'minecraft-theme' ); ?></span>
		</a>
		
		<div class="checkout-title-section">
			<h1 class="checkout-title"><?php esc_html_e( 'Ödeme', 'woocommerce' ); ?></h1>
			<div class="checkout-summary">
				<span class="checkout-item-count"><?php echo sprintf( _n( '%s item', '%s items', WC()->cart->get_cart_contents_count(), 'minecraft-theme' ), WC()->cart->get_cart_contents_count() ); ?></span>
			</div>
		</div>
	</div>

	<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

		<div class="checkout-layout">
			<!-- Checkout Fields -->
			<div class="checkout-fields-section">
				<?php if ( $checkout->get_checkout_fields() ) : ?>

					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

					<div class="customer-details" id="customer_details">
						<div class="billing-fields">
							<h3 class="section-title"><?php esc_html_e( 'Fatura Bilgileri', 'woocommerce' ); ?></h3>
							<div class="woocommerce-billing-fields">
								<?php do_action( 'woocommerce_checkout_billing' ); ?>
							</div>
						</div>

						<?php if ( WC()->cart->needs_shipping_address() === true ) : ?>

							<div class="shipping-fields">
								<h3 class="section-title">
									<?php esc_html_e( 'Teslimat Bilgileri', 'woocommerce' ); ?>
									<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox ship-to-different-div">
										<input id="ship-to-different-address-checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" <?php checked( apply_filters( 'woocommerce_ship_to_different_address_checked', 'shipping' === get_option( 'woocommerce_ship_to_destination' ) ? 1 : 0 ), 1 ); ?> type="checkbox" name="ship_to_different_address" value="1" />
										<span class="checkmark"></span>
										<span><?php esc_html_e( 'Farklı bir adrese gönder?', 'woocommerce' ); ?></span>
									</label>
								</h3>

								<div class="shipping_address">
									<?php do_action( 'woocommerce_checkout_shipping' ); ?>
								</div>
							</div>

						<?php endif; ?>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
					</div>

					<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

				<?php endif; ?>
			</div>

			<!-- Order Review -->
			<div class="checkout-review-section">
			   <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

			   <h3 id="order_review_heading" class="section-title"><?php esc_html_e( 'Siparişiniz', 'woocommerce' ); ?></h3>

			   <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

			   <div id="order_review" class="woocommerce-checkout-review-order">
				   <?php do_action( 'woocommerce_checkout_order_review' ); ?>
			   </div>

			   <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>
		</div>

	</form>

	<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</div>
