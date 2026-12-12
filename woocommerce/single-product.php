<?php
/**
 * Single product page.
 *
 * @package GadgetHub
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) {
		continue;
	}

	$gh_terms      = wp_get_post_terms( $product->get_id(), 'product_cat' );
	$gh_category   = $gh_terms && ! is_wp_error( $gh_terms ) ? $gh_terms[0] : null;
	$gh_brand      = gh_product_brand_name( $product );
	$gh_brand_link = gh_product_brand_link( $product );
	$gh_rating     = gh_product_rating( $product );
	$gh_badge      = gh_product_badge( $product );
	$gh_sku        = $product->get_sku();
	$gh_short      = $product->get_short_description();
	$gh_stock_qty  = $product->get_stock_quantity();
	$gh_cutoff     = gh_store_meta( 'order_cutoff', '2:00 PM' );
	$gh_attributes = $product->get_attributes();
	?>
	<div class="container pdp-wrap">
		<?php gh_breadcrumbs(); ?>

		<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-detail', $product ); ?>>
			<div class="pdp-gallery" data-gh-gallery>
				<div class="gallery-badges">
					<?php if ( $gh_badge['label'] ) : ?>
						<span class="badge <?php echo esc_attr( $gh_badge['class'] ); ?>"><?php echo esc_html( $gh_badge['label'] ); ?></span>
					<?php endif; ?>
					<span class="badge badge--ghost"><?php echo $product->is_in_stock() ? esc_html__( 'In stock', 'gadgethub' ) : esc_html__( 'Sold out', 'gadgethub' ); ?></span>
				</div>
				<?php woocommerce_show_product_images(); ?>
				<div class="gallery-note"><?php gh_the_icon( 'shield', 15 ); ?><?php esc_html_e( 'Genuine unit · official warranty', 'gadgethub' ); ?></div>
			</div>

			<div class="pdp-info summary entry-summary">
				<div class="pdp-kicker">
					<?php if ( $gh_category ) : ?>
						<a href="<?php echo esc_url( get_term_link( $gh_category ) ); ?>" class="pdp-cat"><?php echo esc_html( $gh_category->name ); ?></a>
					<?php endif; ?>
					<?php if ( $gh_brand ) : ?>
						<span class="pdp-brand">
							<?php esc_html_e( 'by', 'gadgethub' ); ?>
							<?php if ( $gh_brand_link ) : ?>
								<a href="<?php echo esc_url( $gh_brand_link ); ?>"><?php echo esc_html( $gh_brand ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $gh_brand ); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</div>

				<h1 class="product_title entry-title"><?php the_title(); ?></h1>

				<div class="rating-row">
					<?php echo gh_stars( $gh_rating['rating'], 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="rating-text">
						<?php
						if ( $gh_rating['count'] ) {
							printf( esc_html( _n( '%s verified review', '%s verified reviews', $gh_rating['count'], 'gadgethub' ) ), esc_html( number_format_i18n( $gh_rating['count'] ) ) );
						} else {
							esc_html_e( 'No reviews yet — be the first', 'gadgethub' );
						}
						?>
					</span>
				</div>

				<div class="price-row">
					<?php echo wp_kses_post( $product->get_price_html() ); ?>
					<?php if ( $product->is_on_sale() && (float) $product->get_regular_price() > 0 ) : ?>
						<?php $gh_save = (float) $product->get_regular_price() - (float) $product->get_price(); ?>
						<span class="save"><?php printf( esc_html__( 'Save %s', 'gadgethub' ), wp_kses_post( wc_price( $gh_save ) ) ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( $gh_short ) : ?>
					<div class="pdp-desc"><?php echo wp_kses_post( wpautop( $gh_short ) ); ?></div>
				<?php endif; ?>

				<div class="pdp-stockline">
					<span class="stock <?php echo $product->is_in_stock() ? 'is-in' : 'is-out'; ?>"><span class="dot"></span><?php echo esc_html( gh_stock_label( $product ) ); ?></span>
					<?php if ( $gh_sku ) : ?>
						<span class="sku"><?php printf( esc_html__( 'SKU: %s', 'gadgethub' ), esc_html( $gh_sku ) ); ?></span>
					<?php endif; ?>
				</div>

				<div class="pdp-cta">
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>

				<div class="pdp-assurance">
					<div class="assurance-item"><?php gh_the_icon( 'truck', 20 ); ?><div><strong><?php esc_html_e( 'Fast delivery', 'gadgethub' ); ?></strong><span><?php printf( esc_html__( 'Order before %s for same-day dispatch', 'gadgethub' ), esc_html( $gh_cutoff ) ); ?></span></div></div>
					<div class="assurance-item"><?php gh_the_icon( 'refresh', 20 ); ?><div><strong><?php esc_html_e( '30-day returns', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Changed your mind? No stress.', 'gadgethub' ); ?></span></div></div>
					<div class="assurance-item"><?php gh_the_icon( 'credit-card', 20 ); ?><div><strong><?php esc_html_e( 'Secure payment', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Card sandbox or cash on delivery', 'gadgethub' ); ?></span></div></div>
					<div class="assurance-item"><?php gh_the_icon( 'headset', 20 ); ?><div><strong><?php esc_html_e( 'Real support', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Talk to actual gadget people.', 'gadgethub' ); ?></span></div></div>
				</div>

				<div class="pdp-meta">
					<?php if ( $gh_brand ) : ?>
						<span><?php esc_html_e( 'Brand:', 'gadgethub' ); ?> <?php echo esc_html( $gh_brand ); ?></span>
					<?php endif; ?>
					<?php if ( $gh_category ) : ?>
						<span><?php esc_html_e( 'Category:', 'gadgethub' ); ?> <a href="<?php echo esc_url( get_term_link( $gh_category ) ); ?>"><?php echo esc_html( $gh_category->name ); ?></a></span>
					<?php endif; ?>
					<span><?php esc_html_e( 'Warranty: 1 year official', 'gadgethub' ); ?></span>
				</div>

				<?php if ( $product->get_meta( '_gh_badge' ) ) : ?>
					<div class="pdp-highlight"><?php gh_the_icon( 'sparkles', 16 ); ?><?php echo esc_html( $product->get_meta( '_gh_badge' ) ); ?></div>
				<?php endif; ?>
			</div>
		</div>

		<section class="pdp-tabs-section">
			<?php woocommerce_output_product_data_tabs(); ?>
		</section>

		<?php
		$gh_related = wc_get_related_products( $product->get_id(), 4 );
		if ( $gh_related ) :
			?>
			<section class="pdp-related">
				<div class="section-head">
					<div>
						<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'COMPLETE THE SETUP', 'gadgethub' ); ?></span>
						<h2><?php esc_html_e( 'You may also like', 'gadgethub' ); ?></h2>
					</div>
					<a class="view-all" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'View all', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
				</div>
				<div class="products">
					<?php foreach ( $gh_related as $gh_related_id ) : ?>
						<?php gh_product_card( $gh_related_id ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	</div>

	<div class="pdp-sticky" data-gh-sticky-bar>
		<div class="container pdp-sticky-inner">
			<div class="pdp-sticky-product">
				<?php echo $product->get_image( 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div><strong><?php echo esc_html( $product->get_name() ); ?></strong><span><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
			</div>
			<a class="btn btn--violet" href="#product-<?php the_ID(); ?>" data-gh-scroll-to-cart><?php gh_the_icon( 'cart', 16 ); ?><?php esc_html_e( 'Choose options', 'gadgethub' ); ?></a>
		</div>
	</div>
	<?php
endwhile;

get_footer();
