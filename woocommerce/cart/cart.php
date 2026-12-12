<?php
/**
 * Cart page.
 *
 * @package GadgetHub
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
?>

<div class="gh-cart-grid">
	<div class="gh-cart-main">
		<form class="woocommerce-cart-form gh-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
			<?php do_action( 'woocommerce_before_cart_table' ); ?>

			<div class="gh-cart-list" role="table" aria-label="<?php esc_attr_e( 'Cart items', 'gadgethub' ); ?>">
				<div class="gh-cart-head" role="row">
					<span role="columnheader"><?php esc_html_e( 'Product', 'gadgethub' ); ?></span>
					<span role="columnheader"><?php esc_html_e( 'Price', 'gadgethub' ); ?></span>
					<span role="columnheader"><?php esc_html_e( 'Quantity', 'gadgethub' ); ?></span>
					<span role="columnheader"><?php esc_html_e( 'Subtotal', 'gadgethub' ); ?></span>
				</div>

				<?php do_action( 'woocommerce_before_cart_contents' ); ?>

				<?php
				foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
					$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
					$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

					if ( ! $_product instanceof WC_Product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
						continue;
					}
					if ( ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
						continue;
					}

					$cart_item_name   = WC()->cart->get_item_product_name( $cart_item, $_product );
					$product_name     = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					$thumbnail        = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'thumbnail' ), $cart_item, $cart_item_key );
					$max_quantity     = $_product->is_sold_individually() ? 1 : $_product->get_max_purchase_quantity();
					$min_quantity     = $_product->is_sold_individually() ? 1 : 0;
					?>
					<div class="gh-cart-row <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>" role="row">
						<div class="gh-cart-product" role="cell">
							<div class="gh-cart-thumb">
								<?php if ( $product_permalink ) : ?>
									<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $thumbnail ); ?></a>
								<?php else : ?>
									<?php echo wp_kses_post( $thumbnail ); ?>
								<?php endif; ?>
							</div>
							<div class="gh-cart-name">
								<?php if ( $product_permalink ) : ?>
									<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
								<?php else : ?>
									<?php echo wp_kses_post( $product_name ); ?>
								<?php endif; ?>
								<?php echo wp_kses_post( wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name ) ); ?>
								<span class="gh-cart-stock stock <?php echo $_product->is_in_stock() ? 'is-in' : 'is-out'; ?>"><span class="dot"></span><?php echo esc_html( gh_stock_label( $_product ) ); ?></span>
								<?php
								echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									'woocommerce_cart_item_remove_link',
									sprintf(
										'<a role="button" href="%s" class="gh-cart-remove remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s %s</a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										esc_attr( sprintf( __( 'Remove %s from cart', 'gadgethub' ), wp_strip_all_tags( $product_name ) ) ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() ),
										gh_icon( 'close', 12 ),
										esc_html__( 'Remove', 'gadgethub' )
									),
									$cart_item_key
								);
								?>
							</div>
						</div>

						<div class="gh-cart-price" role="cell" data-title="<?php esc_attr_e( 'Price', 'gadgethub' ); ?>">
							<?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div class="gh-cart-qty" role="cell" data-title="<?php esc_attr_e( 'Quantity', 'gadgethub' ); ?>">
							<?php
							$product_quantity = woocommerce_quantity_input(
								array(
									'input_name'   => "cart[{$cart_item_key}][qty]",
									'input_value'  => $cart_item['quantity'],
									'max_value'    => $max_quantity,
									'min_value'    => $min_quantity,
									'product_name' => $product_name,
								),
								$_product,
								false
							);
							echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>

						<div class="gh-cart-subtotal" role="cell" data-title="<?php esc_attr_e( 'Subtotal', 'gadgethub' ); ?>">
							<?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
					<?php
				}
				?>

				<?php do_action( 'woocommerce_cart_contents' ); ?>
				<?php do_action( 'woocommerce_after_cart_contents' ); ?>
			</div>

			<div class="gh-cart-actions">
				<?php if ( wc_coupons_enabled() ) : ?>
					<div class="gh-coupon">
						<label class="screen-reader-text" for="coupon_code"><?php esc_html_e( 'Coupon code', 'gadgethub' ); ?></label>
						<?php gh_the_icon( 'tag', 17 ); ?>
						<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'gadgethub' ); ?>">
						<button type="submit" class="btn btn--ghost btn--sm" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'gadgethub' ); ?>"><?php esc_html_e( 'Apply', 'gadgethub' ); ?></button>
						<?php do_action( 'woocommerce_cart_coupon' ); ?>
					</div>
				<?php endif; ?>

				<div class="gh-cart-update">
					<a class="gh-continue" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php gh_the_icon( 'arrow-left', 14 ); ?><?php esc_html_e( 'Continue shopping', 'gadgethub' ); ?></a>
					<button type="submit" class="btn btn--ink btn--sm" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'gadgethub' ); ?>"><?php esc_html_e( 'Update cart', 'gadgethub' ); ?></button>
					<?php do_action( 'woocommerce_cart_actions' ); ?>
					<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
				</div>
			</div>
			<?php do_action( 'woocommerce_after_cart_table' ); ?>
		</form>

		<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
	</div>

	<aside class="gh-cart-side">
		<div class="gh-cart-summary">
			<div class="gh-summary-head">
				<h2><?php esc_html_e( 'Order summary', 'gadgethub' ); ?></h2>
				<span><?php echo esc_html( sprintf( _n( '%s item', '%s items', WC()->cart->get_cart_contents_count(), 'gadgethub' ), number_format_i18n( WC()->cart->get_cart_contents_count() ) ) ); ?></span>
			</div>

			<?php woocommerce_cart_totals(); ?>

			<div class="gh-summary-trust">
				<span><?php gh_the_icon( 'lock', 15 ); ?><?php esc_html_e( 'Secure checkout', 'gadgethub' ); ?></span>
				<span><?php gh_the_icon( 'refresh', 15 ); ?><?php esc_html_e( '30-day returns', 'gadgethub' ); ?></span>
			</div>
		</div>

		<?php if ( WC()->cart->needs_shipping() ) : ?>
			<div class="gh-cart-note">
				<?php gh_the_icon( 'truck', 18 ); ?>
				<p><?php printf( esc_html__( 'Free shipping on orders over %s. Orders before %s ship the same day.', 'gadgethub' ), wp_kses_post( wc_price( (float) gh_option( 'free_shipping_threshold', 5000 ) ) ), esc_html( gh_store_meta( 'order_cutoff', '2:00 PM' ) ) ); ?></p>
			</div>
		<?php endif; ?>

		<div class="gh-payment-mini">
			<span><?php esc_html_e( 'We accept', 'gadgethub' ); ?></span>
			<div><b>VISA</b><b>MASTERCARD</b><b>COD</b></div>
		</div>
	</aside>
</div>

<?php
if ( function_exists( 'woocommerce_cross_sell_display' ) ) {
	woocommerce_cross_sell_display();
}

do_action( 'woocommerce_after_cart' );
