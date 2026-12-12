<?php
/**
 * Template Name: Cart
 *
 * @package GadgetHub
 */

get_header();

gh_page_hero( array(
	'eyebrow'  => __( 'YOUR BAG', 'gadgethub' ),
	'title'    => __( 'Shopping cart', 'gadgethub' ),
	'subtitle' => __( 'Double-check your gear, apply a voucher, and head to a checkout built for speed.', 'gadgethub' ),
) );
?>

<div class="container gh-progress-wrap">
	<?php gh_checkout_steps( 'cart' ); ?>
</div>

<div class="container section gh-cart-page">
	<?php echo do_shortcode( '[woocommerce_cart]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

	<div class="shop-help gh-cart-help">
		<div class="shop-help-icon"><?php gh_the_icon( 'headset', 26 ); ?></div>
		<div><strong><?php esc_html_e( 'Questions about compatibility or delivery?', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Message a real gadget specialist — we answer within one business day.', 'gadgethub' ); ?></span></div>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--ghost btn--sm"><?php esc_html_e( 'Talk to us', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
	</div>
</div>

<?php
get_footer();
