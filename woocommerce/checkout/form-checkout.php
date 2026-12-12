<?php
/**
 * Checkout form.
 *
 * Two-column checkout: customer details on the left, sticky order review on
 * the right. All WooCommerce hooks, nonces and field markup are preserved so
 * checkout validation and the AJAX order review continue to work.
 *
 * @package GadgetHub
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'gadgethub' ) ) );
	return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout gh-checkout-form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'gadgethub' ); ?>">

	<div class="gh-checkout-grid">
		<div class="gh-checkout-main">
			<?php if ( $checkout->get_checkout_fields() ) : ?>

				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

				<div class="gh-checkout-card" id="customer_details">
					<div class="gh-checkout-card-head">
						<span class="gh-checkout-step">1</span>
						<div>
							<h2><?php esc_html_e( 'Delivery details', 'gadgethub' ); ?></h2>
							<p><?php esc_html_e( 'Where should we send your gadgets?', 'gadgethub' ); ?></p>
						</div>
						<span class="gh-secure-tag"><?php gh_the_icon( 'lock', 13 ); ?><?php esc_html_e( 'Secure', 'gadgethub' ); ?></span>
					</div>

					<div class="gh-checkout-fields">
						<div class="gh-checkout-block gh-checkout-block--billing">
							<?php do_action( 'woocommerce_checkout_billing' ); ?>
						</div>

						<div class="gh-checkout-block gh-checkout-block--shipping">
							<?php do_action( 'woocommerce_checkout_shipping' ); ?>
						</div>
					</div>
				</div>

				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

			<?php endif; ?>
		</div>

		<aside class="gh-checkout-side">
			<div class="gh-checkout-summary">
				<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

				<div class="gh-checkout-summary-head">
					<span class="gh-checkout-step">2</span>
					<div>
						<h2 id="order_review_heading"><?php esc_html_e( 'Your order', 'gadgethub' ); ?></h2>
						<p><?php echo esc_html( sprintf( _n( '%s item', '%s items', WC()->cart->get_cart_contents_count(), 'gadgethub' ), number_format_i18n( WC()->cart->get_cart_contents_count() ) ) ); ?></p>
					</div>
					<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="gh-edit-cart"><?php esc_html_e( 'Edit', 'gadgethub' ); ?></a>
				</div>

				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>

				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</div>

			<div class="gh-checkout-trust">
				<span><?php gh_the_icon( 'shield', 16 ); ?><?php esc_html_e( 'Genuine stock', 'gadgethub' ); ?></span>
				<span><?php gh_the_icon( 'truck', 16 ); ?><?php esc_html_e( 'Fast dispatch', 'gadgethub' ); ?></span>
				<span><?php gh_the_icon( 'refresh', 16 ); ?><?php esc_html_e( '30-day returns', 'gadgethub' ); ?></span>
				<span><?php gh_the_icon( 'headset', 16 ); ?><?php esc_html_e( 'Real support', 'gadgethub' ); ?></span>
			</div>
		</aside>
	</div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
