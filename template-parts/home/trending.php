<?php
/**
 * Homepage trending products.
 *
 * @package GadgetHub
 */

$gh_trending = wc_get_products( array(
	'status'  => 'publish',
	'limit'   => 12,
	'orderby' => 'date',
	'order'   => 'DESC',
) );

if ( ! $gh_trending ) {
	return;
}

$gh_tab_defs = array(
	''                   => __( 'All gear', 'gadgethub' ),
	'smartphones'        => __( 'Smartphones', 'gadgethub' ),
	'audio-gadgets'      => __( 'Audio', 'gadgethub' ),
	'smartwatches'       => __( 'Wearables', 'gadgethub' ),
	'tablets'            => __( 'Tablets', 'gadgethub' ),
	'computer-gadgets'   => __( 'Desk setup', 'gadgethub' ),
);
?>
<section class="section section--trending">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'MOST WANTED THIS WEEK', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Trending products', 'gadgethub' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( gh_shop_url() ); ?>" class="view-all"><?php esc_html_e( 'View all', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>

		<div class="tabs" role="tablist" aria-label="<?php esc_attr_e( 'Filter trending products', 'gadgethub' ); ?>">
			<?php $gh_first = true; foreach ( $gh_tab_defs as $gh_slug => $gh_label ) : ?>
				<button class="tab <?php echo $gh_first ? 'is-active' : ''; ?>" type="button" role="tab" data-gh-filter="<?php echo esc_attr( $gh_slug ); ?>" aria-selected="<?php echo $gh_first ? 'true' : 'false'; ?>"><?php echo esc_html( $gh_label ); ?></button>
			<?php $gh_first = false; endforeach; ?>
		</div>

		<div class="products gh-trending-grid" data-gh-grid>
			<?php foreach ( $gh_trending as $gh_product ) : ?>
				<?php gh_product_card( $gh_product ); ?>
			<?php endforeach; ?>
		</div>
		<p class="gh-filter-empty" data-gh-filter-empty hidden><?php esc_html_e( 'No products in this collection yet — try another tab.', 'gadgethub' ); ?></p>
	</div>
</section>
