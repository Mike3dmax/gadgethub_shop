<?php
/**
 * Homepage bento hero.
 *
 * @package GadgetHub
 */

$gh_slots = array();
foreach ( array( 'hero', 'side1', 'side2', 'tile1', 'tile2', 'tile3' ) as $gh_slot ) {
	$gh_slots[ $gh_slot ] = gh_product_by_slot( $gh_slot );
}

$gh_fallback = wc_get_products( array(
	'status'  => 'publish',
	'limit'   => 12,
	'orderby' => 'date',
	'order'   => 'DESC',
) );

$gh_used = array();
$gh_pick = function( $slot, $index ) use ( &$gh_slots, &$gh_fallback, &$gh_used ) {
	if ( ! empty( $gh_slots[ $slot ] ) ) {
		$gh_used[] = $gh_slots[ $slot ]->get_id();
		return $gh_slots[ $slot ];
	}
	foreach ( $gh_fallback as $candidate ) {
		if ( ! in_array( $candidate->get_id(), $gh_used, true ) ) {
			$gh_used[] = $candidate->get_id();
			return $candidate;
		}
	}
	return $gh_fallback[ $index % max( 1, count( $gh_fallback ) ) ] ?? null;
};

$gh_hero    = $gh_pick( 'hero', 0 );
$gh_side1   = $gh_pick( 'side1', 1 );
$gh_side2   = $gh_pick( 'side2', 2 );
$gh_tile1   = $gh_pick( 'tile1', 3 );
$gh_tile2   = $gh_pick( 'tile2', 4 );
$gh_tile3   = $gh_pick( 'tile3', 5 );

$gh_card_data = function( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return array( 'title' => '', 'url' => gh_shop_url(), 'image' => '', 'price' => '', 'category' => '', 'desc' => '' );
	}
	$terms = wp_get_post_terms( $product->get_id(), 'product_cat' );
	return array(
		'title'    => $product->get_name(),
		'url'      => get_permalink( $product->get_id() ),
		'image'    => gh_product_image_url( $product, 'gh-hero' ),
		'image_id' => (int) $product->get_image_id(),
		'price'    => $product->get_price_html(),
		'category' => $terms && ! is_wp_error( $terms ) ? $terms[0]->name : __( 'New arrival', 'gadgethub' ),
		'desc'     => wp_trim_words( wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ), 22 ),
	);
};
$gh_hero_data  = $gh_card_data( $gh_hero );
$gh_side1_data = $gh_card_data( $gh_side1 );
$gh_side2_data = $gh_card_data( $gh_side2 );
$gh_tile1_data = $gh_card_data( $gh_tile1 );
$gh_tile2_data = $gh_card_data( $gh_tile2 );
$gh_tile3_data = $gh_card_data( $gh_tile3 );
?>
<section class="hero">
	<div class="container">
		<div class="hero-topline">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'NEW SEASON · NEW GEAR', 'gadgethub' ); ?></span>
				<h1><?php esc_html_e( 'Tech that keeps up with', 'gadgethub' ); ?> <em><?php esc_html_e( 'your life.', 'gadgethub' ); ?></em></h1>
			</div>
			<p><?php esc_html_e( 'Hand-picked phones, audio, wearables and desk gear — genuine units, fair prices, and real humans on support.', 'gadgethub' ); ?></p>
		</div>

		<div class="bento">
			<article class="bento-card bento-card--lg">
				<div class="sparkle"></div>
				<div class="bento-copy">
					<span class="eyebrow"><?php echo esc_html( $gh_hero_data['category'] ); ?> · <?php esc_html_e( 'Featured', 'gadgethub' ); ?></span>
					<h2><?php echo esc_html( $gh_hero_data['title'] ); ?></h2>
					<p><?php echo esc_html( $gh_hero_data['desc'] ); ?></p>
					<div class="bento-price"><?php echo wp_kses_post( $gh_hero_data['price'] ); ?></div>
					<a href="<?php echo esc_url( $gh_hero_data['url'] ); ?>" class="btn btn--paper"><?php esc_html_e( 'Shop now', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
					<div class="dots"><span class="active"></span><span></span><span></span></div>
				</div>
				<div class="bento-art">
					<span class="art-glow"></span>
					<?php if ( $gh_hero_data['image_id'] ) : ?>
						<?php echo wp_get_attachment_image( $gh_hero_data['image_id'], 'gh-hero', false, array( 'class' => 'product', 'alt' => $gh_hero_data['title'], 'loading' => 'eager' ) ); ?>
					<?php else : ?>
						<img class="product" src="<?php echo esc_url( $gh_hero_data['image'] ); ?>" alt="<?php echo esc_attr( $gh_hero_data['title'] ); ?>">
					<?php endif; ?>
				</div>
				<div class="bento-meta"><span><?php gh_the_icon( 'shield', 14 ); ?><?php esc_html_e( 'Official warranty', 'gadgethub' ); ?></span><span><?php gh_the_icon( 'truck', 14 ); ?><?php esc_html_e( 'Fast delivery', 'gadgethub' ); ?></span></div>
			</article>

			<article class="bento-card bento-card--purple">
				<div class="sparkle"></div>
				<span class="eyebrow"><?php echo esc_html( $gh_side1_data['category'] ); ?></span>
				<h3><?php echo esc_html( $gh_side1_data['title'] ); ?></h3>
				<a href="<?php echo esc_url( $gh_side1_data['url'] ); ?>" class="shop-now"><?php esc_html_e( 'Shop now', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
				<div class="bento-thumb">
					<?php if ( $gh_side1_data['image_id'] ) : ?>
						<?php echo wp_get_attachment_image( $gh_side1_data['image_id'], 'gh-card', false, array( 'class' => 'product', 'alt' => $gh_side1_data['title'], 'loading' => 'lazy' ) ); ?>
					<?php endif; ?>
				</div>
			</article>

			<article class="bento-card bento-card--teal">
				<div class="sparkle"></div>
				<span class="eyebrow"><?php echo esc_html( $gh_side2_data['category'] ); ?></span>
				<h3><?php echo esc_html( $gh_side2_data['title'] ); ?></h3>
				<a href="<?php echo esc_url( $gh_side2_data['url'] ); ?>" class="shop-now"><?php esc_html_e( 'Shop now', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
				<div class="bento-thumb">
					<?php if ( $gh_side2_data['image_id'] ) : ?>
						<?php echo wp_get_attachment_image( $gh_side2_data['image_id'], 'gh-card', false, array( 'class' => 'product', 'alt' => $gh_side2_data['title'], 'loading' => 'lazy' ) ); ?>
					<?php endif; ?>
				</div>
			</article>

			<div class="bento-row">
				<?php
				$gh_tiles = array(
					array( 'data' => $gh_tile1_data, 'class' => 'bento-card--orange' ),
					array( 'data' => $gh_tile2_data, 'class' => 'bento-card--green' ),
					array( 'data' => $gh_tile3_data, 'class' => 'bento-card--black' ),
				);
				foreach ( $gh_tiles as $gh_tile ) :
					?>
					<article class="bento-card <?php echo esc_attr( $gh_tile['class'] ); ?>">
						<div class="sparkle"></div>
						<span class="eyebrow"><?php echo esc_html( $gh_tile['data']['category'] ); ?></span>
						<h3><?php echo esc_html( $gh_tile['data']['title'] ); ?></h3>
						<a href="<?php echo esc_url( $gh_tile['data']['url'] ); ?>" class="shop-now"><?php esc_html_e( 'Shop now', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
						<div class="bento-thumb bento-thumb--sm">
							<?php if ( $gh_tile['data']['image_id'] ) : ?>
								<?php echo wp_get_attachment_image( $gh_tile['data']['image_id'], 'gh-card', false, array( 'class' => 'product', 'alt' => $gh_tile['data']['title'], 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="hero-proof">
			<div><strong>27+</strong><span><?php esc_html_e( 'curated gadgets', 'gadgethub' ); ?></span></div>
			<div><strong>4.9/5</strong><span><?php esc_html_e( 'from 1,200+ buyers', 'gadgethub' ); ?></span></div>
			<div><strong>24h</strong><span><?php esc_html_e( 'dispatch on in-stock orders', 'gadgethub' ); ?></span></div>
			<div><strong>30 days</strong><span><?php esc_html_e( 'no-hassle returns', 'gadgethub' ); ?></span></div>
		</div>
	</div>
</section>
