<?php
/**
 * Product card.
 *
 * @package GadgetHub
 *
 * @var array $args Template arguments containing a WC_Product.
 */

$gh_product = $args['product'] ?? null;
if ( ! $gh_product instanceof WC_Product ) {
	return;
}

$gh_badge       = gh_product_badge( $gh_product );
$gh_rating      = gh_product_rating( $gh_product );
$gh_brand       = gh_product_brand_name( $gh_product );
$gh_brand_link  = gh_product_brand_link( $gh_product );
$gh_categories  = wp_get_post_terms( $gh_product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
$gh_image_id    = (int) $gh_product->get_image_id();
$gh_gallery     = $gh_product->get_gallery_image_ids();
$gh_hover_id    = $gh_gallery ? (int) $gh_gallery[0] : 0;
$gh_is_variable = $gh_product->is_type( 'variable' );
$gh_in_stock    = $gh_product->is_in_stock();
$gh_short       = wp_strip_all_tags( $gh_product->get_short_description() );
if ( ! $gh_short ) {
	$gh_short = wp_trim_words( wp_strip_all_tags( $gh_product->get_description() ), 16 );
}
?>
<article class="<?php echo esc_attr( gh_product_card_classes( $gh_product ) ); ?>" data-category="<?php echo esc_attr( implode( ' ', (array) $gh_categories ) ); ?>">
	<div class="img-wrap">
		<a href="<?php echo esc_url( get_permalink( $gh_product->get_id() ) ); ?>" class="card-img-link" aria-label="<?php echo esc_attr( $gh_product->get_name() ); ?>">
			<?php if ( $gh_image_id ) : ?>
				<?php echo wp_get_attachment_image( $gh_image_id, 'gh-card', false, array( 'class' => 'card-img', 'loading' => 'lazy', 'alt' => $gh_product->get_name() ) ); ?>
			<?php else : ?>
				<img class="card-img" src="<?php echo esc_url( wc_placeholder_img_src( 'gh-card' ) ); ?>" alt="<?php echo esc_attr( $gh_product->get_name() ); ?>" loading="lazy">
			<?php endif; ?>
			<?php if ( $gh_hover_id ) : ?>
				<?php echo wp_get_attachment_image( $gh_hover_id, 'gh-card', false, array( 'class' => 'card-img hover-img', 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php endif; ?>
		</a>
		<?php if ( $gh_badge['label'] ) : ?>
			<span class="badge <?php echo esc_attr( $gh_badge['class'] ); ?>"><?php echo esc_html( $gh_badge['label'] ); ?></span>
		<?php endif; ?>
		<a class="wishlist" href="<?php echo esc_url( get_permalink( $gh_product->get_id() ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'gadgethub' ), $gh_product->get_name() ) ); ?>"><?php gh_the_icon( 'heart', 17 ); ?></a>
		<?php if ( $gh_short ) : ?>
			<span class="card-desc"><?php echo esc_html( $gh_short ); ?></span>
		<?php endif; ?>
	</div>

	<div class="card-body">
		<div class="card-meta">
			<?php if ( $gh_brand ) : ?>
				<?php if ( $gh_brand_link ) : ?>
					<a class="card-brand" href="<?php echo esc_url( $gh_brand_link ); ?>"><?php echo esc_html( $gh_brand ); ?></a>
				<?php else : ?>
					<span class="card-brand"><?php echo esc_html( $gh_brand ); ?></span>
				<?php endif; ?>
			<?php else : ?>
				<span class="card-brand"><?php esc_html_e( 'GadgetHub', 'gadgethub' ); ?></span>
			<?php endif; ?>
			<span class="stock <?php echo $gh_in_stock ? 'is-in' : 'is-out'; ?>"><span class="dot"></span><?php echo esc_html( gh_stock_label( $gh_product ) ); ?></span>
		</div>

		<h3 class="card-title"><a href="<?php echo esc_url( get_permalink( $gh_product->get_id() ) ); ?>"><?php echo esc_html( $gh_product->get_name() ); ?></a></h3>

		<div class="card-rating">
			<?php echo gh_stars( $gh_rating['rating'], $gh_rating['count'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<div class="card-bottom">
			<div class="price"><?php echo wp_kses_post( $gh_product->get_price_html() ); ?></div>
			<?php if ( ! $gh_in_stock ) : ?>
				<span class="btn btn--disabled"><?php esc_html_e( 'Sold out', 'gadgethub' ); ?></span>
			<?php elseif ( $gh_is_variable ) : ?>
				<a class="btn btn--card" href="<?php echo esc_url( get_permalink( $gh_product->get_id() ) ); ?>"><?php esc_html_e( 'Choose options', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
			<?php else : ?>
				<a href="<?php echo esc_url( $gh_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $gh_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $gh_product->get_sku() ); ?>" class="btn btn--card add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'gadgethub' ), $gh_product->get_name() ) ); ?>"><?php esc_html_e( 'Add to cart', 'gadgethub' ); ?><?php gh_the_icon( 'cart', 14 ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
