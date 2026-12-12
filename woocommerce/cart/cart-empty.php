<?php
/**
 * Empty cart page.
 *
 * @package GadgetHub
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );
?>

<div class="gh-empty-cart gh-empty-cart--page">
	<span class="gh-empty-cart__icon"><?php gh_the_icon( 'cart', 38 ); ?></span>
	<h2><?php esc_html_e( 'Your cart is feeling light', 'gadgethub' ); ?></h2>
	<p><?php esc_html_e( 'Explore the latest phones, audio and smart gear — your next favourite gadget is waiting.', 'gadgethub' ); ?></p>
	<div class="gh-empty-actions">
		<a class="btn btn--violet" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Start shopping', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></a>
		<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Ask an expert', 'gadgethub' ); ?></a>
	</div>
	<div class="gh-quick-cats">
		<?php foreach ( gh_product_categories( 4 ) as $gh_term ) : ?>
			<a class="pill" href="<?php echo esc_url( get_term_link( $gh_term ) ); ?>"><?php echo esc_html( $gh_term->name ); ?></a>
		<?php endforeach; ?>
	</div>
</div>

<?php
if ( function_exists( 'woocommerce_cross_sell_display' ) ) {
	woocommerce_cross_sell_display();
}
