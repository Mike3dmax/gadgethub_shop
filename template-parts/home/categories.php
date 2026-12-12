<?php
/**
 * Homepage shop-by-category grid.
 *
 * @package GadgetHub
 */

$gh_categories = gh_product_categories();
$gh_order      = array( 'smartphones', 'tablets', 'audio-gadgets', 'smartwatches', 'mobile-accessories', 'computer-gadgets', 'bluetooth-devices', 'phone-accessories' );

usort( $gh_categories, function( $a, $b ) use ( $gh_order ) {
	$pos_a = array_search( $a->slug, $gh_order, true );
	$pos_b = array_search( $b->slug, $gh_order, true );
	$pos_a = false === $pos_a ? 99 : $pos_a;
	$pos_b = false === $pos_b ? 99 : $pos_b;
	return $pos_a <=> $pos_b;
} );

$gh_categories = array_slice( $gh_categories, 0, 8 );

if ( ! $gh_categories ) {
	return;
}
?>
<section class="section section--categories">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'FIND YOUR NEXT UPGRADE', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Shop by category', 'gadgethub' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( gh_shop_url() ); ?>" class="view-all"><?php esc_html_e( 'All products', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="cats-grid">
			<?php foreach ( $gh_categories as $gh_index => $gh_category ) : ?>
				<a href="<?php echo esc_url( get_term_link( $gh_category ) ); ?>" class="cat-tile <?php echo 0 === $gh_index ? 'cat-tile--feature' : ''; ?>">
					<div class="pic">
						<img src="<?php echo esc_url( gh_category_image_url( $gh_category, 'gh-card' ) ); ?>" alt="<?php echo esc_attr( $gh_category->name ); ?>" loading="lazy">
					</div>
					<div class="cat-copy">
						<span class="cat-name"><?php echo esc_html( $gh_category->name ); ?></span>
						<span class="count"><?php echo esc_html( sprintf( _n( '%s product', '%s products', $gh_category->count, 'gadgethub' ), number_format_i18n( $gh_category->count ) ) ); ?></span>
					</div>
					<span class="cat-arrow"><?php gh_the_icon( 'arrow-right', 16 ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
