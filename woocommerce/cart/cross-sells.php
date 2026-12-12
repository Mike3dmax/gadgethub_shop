<?php
/**
 * Cart cross-sells.
 *
 * @package GadgetHub
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

if ( $cross_sells ) :
	?>
	<section class="gh-cross-sells pdp-related">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'PAIRS WELL WITH YOUR CART', 'gadgethub' ); ?></span>
				<h2><?php echo esc_html( apply_filters( 'woocommerce_product_cross_sells_products_heading', __( 'You may be interested in…', 'gadgethub' ) ) ); ?></h2>
			</div>
			<a class="view-all" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="products">
			<?php
			foreach ( $cross_sells as $cross_sell ) {
				$post_object = get_post( $cross_sell->get_id() );
				setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				gh_product_card( $cross_sell );
			}
			?>
		</div>
	</section>
	<?php
endif;

wp_reset_postdata();
