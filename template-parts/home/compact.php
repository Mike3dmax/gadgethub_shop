<?php
/**
 * Homepage "Just for you" compact picks.
 *
 * @package GadgetHub
 */

$gh_compact = array();
foreach ( array( 'compact1', 'compact2', 'compact3', 'compact4' ) as $gh_slot ) {
	$gh_item = gh_product_by_slot( $gh_slot );
	if ( $gh_item ) {
		$gh_compact[] = $gh_item;
	}
}

if ( count( $gh_compact ) < 4 ) {
	$gh_extra = wc_get_products( array(
		'status'  => 'publish',
		'limit'   => 8,
		'orderby' => 'rand',
	) );
	foreach ( $gh_extra as $gh_item ) {
		if ( count( $gh_compact ) >= 4 ) {
			break;
		}
		$ids = wp_list_pluck( $gh_compact, 'id' );
		if ( ! in_array( $gh_item->get_id(), $ids, true ) ) {
			$gh_compact[] = $gh_item;
		}
	}
}

if ( ! $gh_compact ) {
	return;
}
?>
<section class="section section--compact">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'PICKED FOR YOUR SETUP', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Just for you', 'gadgethub' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( gh_shop_url() ); ?>" class="view-all"><?php esc_html_e( 'More picks', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="compact-row">
			<?php foreach ( $gh_compact as $gh_product ) : ?>
				<?php
				$gh_rating = gh_product_rating( $gh_product );
				$gh_brand  = gh_product_brand_name( $gh_product );
				$gh_image  = (int) $gh_product->get_image_id();
				$gh_link   = get_permalink( $gh_product->get_id() );
				?>
				<article class="compact-card">
					<a class="pic" href="<?php echo esc_url( $gh_link ); ?>" aria-label="<?php echo esc_attr( $gh_product->get_name() ); ?>">
						<?php if ( $gh_image ) : ?>
							<?php echo wp_get_attachment_image( $gh_image, 'gh-card', false, array( 'loading' => 'lazy', 'alt' => $gh_product->get_name() ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( wc_placeholder_img_src( 'gh-card' ) ); ?>" alt="<?php echo esc_attr( $gh_product->get_name() ); ?>" loading="lazy">
						<?php endif; ?>
					</a>
					<div class="compact-copy">
						<span class="compact-brand"><?php echo esc_html( $gh_brand ?: __( 'GadgetHub pick', 'gadgethub' ) ); ?></span>
						<div class="stock"><span class="dot"></span><?php echo esc_html( gh_stock_label( $gh_product ) ); ?></div>
						<a class="name" href="<?php echo esc_url( $gh_link ); ?>"><?php echo esc_html( $gh_product->get_name() ); ?></a>
						<div class="compact-meta">
							<div class="price"><?php echo wp_kses_post( $gh_product->get_price_html() ); ?></div>
							<?php echo gh_stars( $gh_rating['rating'], $gh_rating['count'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<?php if ( $gh_product->is_in_stock() && ! $gh_product->is_type( 'variable' ) ) : ?>
							<a href="<?php echo esc_url( $gh_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $gh_product->get_id() ); ?>" class="btn add_to_cart_button ajax_add_to_cart" rel="nofollow"><?php esc_html_e( 'Order now', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
						<?php else : ?>
							<a class="btn" href="<?php echo esc_url( $gh_link ); ?>"><?php echo $gh_product->is_type( 'variable' ) ? esc_html__( 'Choose options', 'gadgethub' ) : esc_html__( 'View product', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
