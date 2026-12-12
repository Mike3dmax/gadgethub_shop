<?php
/**
 * Product archive.
 *
 * @package GadgetHub
 */

get_header();

$gh_term       = ( is_product_category() || is_product_tag() ) ? get_queried_object() : null;
$gh_title      = $gh_term ? $gh_term->name : __( 'All gadgets', 'gadgethub' );
$gh_subtitle   = '';
$gh_eyebrow    = __( 'CURATED TECH · GENUINE STOCK', 'gadgethub' );
$gh_shop_id    = wc_get_page_id( 'shop' );
$gh_shop_intro = $gh_shop_id > 0 ? get_post_field( 'post_excerpt', $gh_shop_id ) : '';

if ( is_search() ) {
	$gh_title    = sprintf( __( 'Search: “%s”', 'gadgethub' ), get_search_query() );
	$gh_subtitle = __( 'Matching products from across the GadgetHub store.', 'gadgethub' );
	$gh_eyebrow  = __( 'PRODUCT SEARCH', 'gadgethub' );
} elseif ( $gh_term && 'product_cat' === $gh_term->taxonomy ) {
	$gh_subtitle = $gh_term->description ?: sprintf( __( 'Genuine %s with official warranty, fast dispatch, and real support.', 'gadgethub' ), strtolower( $gh_term->name ) );
	$gh_eyebrow  = __( 'SHOP BY CATEGORY', 'gadgethub' );
} elseif ( $gh_term ) {
	$gh_subtitle = $gh_term->description;
	$gh_eyebrow  = __( 'SHOP BY TAG', 'gadgethub' );
} else {
	$gh_subtitle = $gh_shop_intro ?: __( 'Phones, audio, wearables and desk gear — curated for people who care how things work.', 'gadgethub' );
}

gh_page_hero( array(
	'eyebrow'  => $gh_eyebrow,
	'title'    => $gh_title,
	'subtitle' => $gh_subtitle,
) );

$gh_categories  = gh_product_categories();
$gh_brand_terms = taxonomy_exists( 'pa_brand' ) ? get_terms( array( 'taxonomy' => 'pa_brand', 'hide_empty' => true ) ) : array();
$gh_min         = isset( $_GET['min_price'] ) ? wc_clean( wp_unslash( $_GET['min_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_max         = isset( $_GET['max_price'] ) ? wc_clean( wp_unslash( $_GET['max_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_brand       = isset( $_GET['filter_brand'] ) ? wc_clean( wp_unslash( $_GET['filter_brand'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_on_sale     = isset( $_GET['on_sale'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_in_stock    = isset( $_GET['in_stock'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_search      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gh_has_filter  = $gh_min || $gh_max || $gh_brand || $gh_on_sale || $gh_in_stock || $gh_search;
$gh_filter_action = $gh_term && 'product_cat' === $gh_term->taxonomy ? get_term_link( $gh_term ) : ( $gh_term ? get_term_link( $gh_term ) : gh_shop_url() );
if ( is_wp_error( $gh_filter_action ) ) {
	$gh_filter_action = gh_shop_url();
}
?>
<div class="container section shop-section">
	<?php if ( function_exists( 'wc_print_notices' ) ) { wc_print_notices(); } ?>

	<div class="shop-layout">
		<aside class="filters" id="gh-shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'gadgethub' ); ?>">
			<div class="filters-head">
				<div><span class="eyebrow"><?php esc_html_e( 'NARROW IT DOWN', 'gadgethub' ); ?></span><h2><?php esc_html_e( 'Filters', 'gadgethub' ); ?></h2></div>
				<button type="button" class="filters-close" aria-label="<?php esc_attr_e( 'Close filters', 'gadgethub' ); ?>"><?php gh_the_icon( 'close', 18 ); ?></button>
			</div>

			<form class="filter-form" method="get" action="<?php echo esc_url( $gh_filter_action ); ?>">
				<div class="filter-search">
					<label class="screen-reader-text" for="gh-filter-search"><?php esc_html_e( 'Search products', 'gadgethub' ); ?></label>
					<input id="gh-filter-search" type="search" name="s" value="<?php echo esc_attr( $gh_search ); ?>" placeholder="<?php esc_attr_e( 'Search this collection…', 'gadgethub' ); ?>">
					<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'gadgethub' ); ?>"><?php gh_the_icon( 'search', 16 ); ?></button>
				</div>

				<?php if ( ! $gh_term ) : ?>
					<div class="filter-block">
						<h3><?php esc_html_e( 'Category', 'gadgethub' ); ?></h3>
						<div class="filter-links">
							<a href="<?php echo esc_url( gh_shop_url() ); ?>" class="<?php echo ! $gh_term ? 'is-active' : ''; ?>"><?php esc_html_e( 'All products', 'gadgethub' ); ?><span><?php echo esc_html( wp_count_posts( 'product' )->publish ); ?></span></a>
							<?php foreach ( $gh_categories as $gh_cat ) : ?>
								<a href="<?php echo esc_url( get_term_link( $gh_cat ) ); ?>"><?php echo esc_html( $gh_cat->name ); ?><span><?php echo esc_html( $gh_cat->count ); ?></span></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="filter-block">
					<h3><?php esc_html_e( 'Price range', 'gadgethub' ); ?></h3>
					<div class="price-inputs">
						<label><span><?php esc_html_e( 'Min', 'gadgethub' ); ?></span><input type="number" min="0" step="1" name="min_price" value="<?php echo esc_attr( $gh_min ); ?>" placeholder="0"></label>
						<span class="dash">–</span>
						<label><span><?php esc_html_e( 'Max', 'gadgethub' ); ?></span><input type="number" min="0" step="1" name="max_price" value="<?php echo esc_attr( $gh_max ); ?>" placeholder="99999"></label>
					</div>
					<div class="price-quick">
						<a class="<?php echo ( '0' === $gh_min && '2000' === $gh_max ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( gh_shop_filter_url( array( 'min_price' => 0, 'max_price' => 2000 ) ) ); ?>"><?php esc_html_e( 'Under ₱2,000', 'gadgethub' ); ?></a>
						<a class="<?php echo ( '2000' === $gh_min && '10000' === $gh_max ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( gh_shop_filter_url( array( 'min_price' => 2000, 'max_price' => 10000 ) ) ); ?>"><?php esc_html_e( '₱2k – ₱10k', 'gadgethub' ); ?></a>
						<a class="<?php echo ( '10000' === $gh_min && '' === $gh_max ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( gh_shop_filter_url( array( 'min_price' => 10000, 'max_price' => '' ) ) ); ?>"><?php esc_html_e( '₱10,000+', 'gadgethub' ); ?></a>
					</div>
				</div>

				<?php if ( $gh_brand_terms && ! is_wp_error( $gh_brand_terms ) ) : ?>
					<div class="filter-block">
						<h3><?php esc_html_e( 'Brand', 'gadgethub' ); ?></h3>
						<div class="filter-pills">
							<?php foreach ( $gh_brand_terms as $gh_bt ) : ?>
								<?php $gh_is_active = $gh_brand === $gh_bt->slug; ?>
								<a class="<?php echo $gh_is_active ? 'is-active' : ''; ?>" href="<?php echo esc_url( $gh_is_active ? gh_shop_filter_url( array(), array( 'filter_brand' ) ) : gh_shop_filter_url( array( 'filter_brand' => $gh_bt->slug ) ) ); ?>"><?php echo esc_html( $gh_bt->name ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="filter-block">
					<h3><?php esc_html_e( 'Availability', 'gadgethub' ); ?></h3>
					<label class="check-row"><input type="checkbox" name="in_stock" value="1" <?php checked( $gh_in_stock ); ?>> <span><?php esc_html_e( 'In stock only', 'gadgethub' ); ?></span></label>
					<label class="check-row"><input type="checkbox" name="on_sale" value="1" <?php checked( $gh_on_sale ); ?>> <span><?php esc_html_e( 'On sale', 'gadgethub' ); ?></span></label>
				</div>

				<input type="hidden" name="orderby" value="<?php echo esc_attr( isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
				<button class="btn btn--violet btn--block" type="submit"><?php esc_html_e( 'Apply filters', 'gadgethub' ); ?><?php gh_the_icon( 'sliders', 16 ); ?></button>
				<?php if ( $gh_has_filter ) : ?>
					<a class="filter-clear" href="<?php echo esc_url( $gh_filter_action ); ?>"><?php esc_html_e( 'Clear all filters', 'gadgethub' ); ?></a>
				<?php endif; ?>
			</form>

			<?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
				<div class="shop-widgets"><?php dynamic_sidebar( 'shop-sidebar' ); ?></div>
			<?php endif; ?>
		</aside>

		<div class="shop-main">
			<div class="shop-toolbar">
				<div class="shop-toolbar-left">
					<button class="filter-toggle" type="button" aria-expanded="false" aria-controls="gh-shop-filters"><?php gh_the_icon( 'sliders', 17 ); ?><?php esc_html_e( 'Filters', 'gadgethub' ); ?><span class="filter-count"><?php echo (int) $gh_has_filter; ?></span></button>
					<div class="shop-count">
						<strong><?php echo esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) ); ?></strong> <?php echo esc_html( _n( 'product', 'products', $GLOBALS['wp_query']->found_posts, 'gadgethub' ) ); ?>
						<?php if ( $gh_term ) : ?><span>· <?php echo esc_html( $gh_term->name ); ?></span><?php endif; ?>
					</div>
				</div>
				<div class="shop-toolbar-right">
					<?php if ( $gh_has_filter ) : ?>
						<div class="active-filters">
							<?php if ( $gh_search ) : ?><a href="<?php echo esc_url( gh_shop_filter_url( array(), array( 's' ) ) ); ?>"><?php echo esc_html( '“' . $gh_search . '”' ); ?><?php gh_the_icon( 'close', 12 ); ?></a><?php endif; ?>
							<?php if ( $gh_min || $gh_max ) : ?><a href="<?php echo esc_url( gh_shop_filter_url( array(), array( 'min_price', 'max_price' ) ) ); ?>"><?php echo esc_html( trim( ( $gh_min ? wc_price( $gh_min ) : '' ) . ' – ' . ( $gh_max ? wc_price( $gh_max ) : __( 'Any', 'gadgethub' ) ) ) ); ?><?php gh_the_icon( 'close', 12 ); ?></a><?php endif; ?>
							<?php if ( $gh_on_sale ) : ?><a href="<?php echo esc_url( gh_shop_filter_url( array(), array( 'on_sale' ) ) ); ?>"><?php esc_html_e( 'On sale', 'gadgethub' ); ?><?php gh_the_icon( 'close', 12 ); ?></a><?php endif; ?>
							<?php if ( $gh_in_stock ) : ?><a href="<?php echo esc_url( gh_shop_filter_url( array(), array( 'in_stock' ) ) ); ?>"><?php esc_html_e( 'In stock', 'gadgethub' ); ?><?php gh_the_icon( 'close', 12 ); ?></a><?php endif; ?>
						</div>
					<?php endif; ?>
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>

			<?php if ( woocommerce_product_loop() ) : ?>
				<div class="products shop-products">
					<?php
					wc_set_loop_prop( 'columns', 3 );
					while ( have_posts() ) {
						the_post();
						wc_get_template_part( 'content', 'product' );
					}
					?>
				</div>
				<div class="shop-pagination"><?php woocommerce_pagination(); ?></div>
			<?php else : ?>
				<div class="gh-empty gh-empty--shop">
					<span class="gh-empty-icon"><?php gh_the_icon( 'search', 34 ); ?></span>
					<h2><?php esc_html_e( 'No products match those filters', 'gadgethub' ); ?></h2>
					<p><?php esc_html_e( 'Try widening your price range or clearing a filter. The right gadget is still out there.', 'gadgethub' ); ?></p>
					<a class="btn btn--violet" href="<?php echo esc_url( $gh_filter_action ); ?>"><?php esc_html_e( 'Clear filters', 'gadgethub' ); ?></a>
				</div>
			<?php endif; ?>

			<div class="shop-help">
				<div class="shop-help-icon"><?php gh_the_icon( 'headset', 26 ); ?></div>
				<div><strong><?php esc_html_e( 'Need a hand choosing?', 'gadgethub' ); ?></strong><span><?php esc_html_e( 'Our team compares specs and real-world use — no commission-driven upsells.', 'gadgethub' ); ?></span></div>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--ghost btn--sm"><?php esc_html_e( 'Ask an expert', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
			</div>
		</div>
	</div>
</div>
<div class="filters-overlay" data-gh-filters-close hidden></div>
<?php
get_footer();
