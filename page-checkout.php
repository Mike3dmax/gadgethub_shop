<?php
/**
 * Template Name: Checkout
 *
 * @package GadgetHub
 */

get_header();

$gh_is_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
$gh_step        = $gh_is_received ? 'complete' : 'checkout';

gh_page_hero( array(
	'eyebrow'  => $gh_is_received ? __( 'THANK YOU', 'gadgethub' ) : __( 'SECURE CHECKOUT', 'gadgethub' ),
	'title'    => $gh_is_received ? __( 'Order confirmed', 'gadgethub' ) : __( 'Checkout', 'gadgethub' ),
	'subtitle' => $gh_is_received
		? __( 'Your gadgets are being prepared. A receipt is on its way to your inbox.', 'gadgethub' )
		: __( 'Encrypted card sandbox or cash on delivery. No surprises, no hidden fees.', 'gadgethub' ),
	'crumbs'   => ! $gh_is_received,
) );
?>

<div class="container gh-progress-wrap">
	<?php gh_checkout_steps( $gh_step ); ?>
</div>

<div class="container section gh-checkout-page">
	<?php echo do_shortcode( '[woocommerce_checkout]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

	<?php if ( ! $gh_is_received ) : ?>
		<div class="gh-checkout-assurance">
			<div><?php gh_the_icon( 'lock', 20 ); ?><strong><?php esc_html_e( 'Encrypted sandbox', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Card details are never stored — only the brand and last four digits.', 'gadgethub' ); ?></span></div>
			<div><?php gh_the_icon( 'truck', 20 ); ?><strong><?php esc_html_e( 'Fast dispatch', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Orders placed before 2 PM ship the same day from Davao City.', 'gadgethub' ); ?></span></div>
			<div><?php gh_the_icon( 'refresh', 20 ); ?><strong><?php esc_html_e( 'Easy returns', 'gadgethub' ); ?></strong><span><?php esc_html_e( '30 days to change your mind, with free return pickup.', 'gadgethub' ); ?></span></div>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
