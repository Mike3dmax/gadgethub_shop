<?php
/**
 * Search results.
 *
 * @package GadgetHub
 */

get_header();

$gh_query     = get_search_query();
$gh_found     = $GLOBALS['wp_query']->found_posts;
$gh_products  = array();
$gh_articles  = array();
foreach ( $GLOBALS['wp_query']->posts as $gh_result ) {
	if ( 'product' === $gh_result->post_type ) {
		$gh_products[] = $gh_result;
	} else {
		$gh_articles[] = $gh_result;
	}
}

gh_page_hero( array(
	'eyebrow'  => __( 'SEARCH RESULTS', 'gadgethub' ),
	'title'    => sprintf( __( 'Results for “%s”', 'gadgethub' ), $gh_query ),
	'subtitle' => sprintf( _n( '%s result found across the store and journal.', '%s results found across the store and journal.', $gh_found, 'gadgethub' ), number_format_i18n( $gh_found ) ),
	'actions'  => '<a class="btn btn--ghost btn--sm" href="' . esc_url( gh_shop_url() ) . '">' . esc_html__( 'Browse all products', 'gadgethub' ) . gh_icon( 'arrow-right', 14 ) . '</a>',
) );
?>
<div class="container section">
	<?php if ( $gh_products ) : ?>
		<div class="results-head">
			<h2><?php esc_html_e( 'Products', 'gadgethub' ); ?></h2>
			<span><?php echo esc_html( sprintf( _n( '%s match', '%s matches', count( $gh_products ), 'gadgethub' ), count( $gh_products ) ) ); ?></span>
		</div>
		<div class="products search-products">
			<?php foreach ( $gh_products as $gh_result ) : ?>
				<?php setup_postdata( $GLOBALS['post'] = $gh_result ); ?>
				<?php gh_product_card( wc_get_product( $gh_result->ID ) ); ?>
			<?php endforeach; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	<?php endif; ?>

	<?php if ( $gh_articles ) : ?>
		<div class="results-head <?php echo $gh_products ? 'has-space' : ''; ?>">
			<h2><?php esc_html_e( 'From the journal', 'gadgethub' ); ?></h2>
			<span><?php echo esc_html( sprintf( _n( '%s article', '%s articles', count( $gh_articles ), 'gadgethub' ), count( $gh_articles ) ) ); ?></span>
		</div>
		<div class="blog-layout">
			<div class="blog-main">
				<div class="post-grid post-grid--archive">
					<?php foreach ( $gh_articles as $gh_result ) : ?>
						<?php setup_postdata( $GLOBALS['post'] = $gh_result ); ?>
						<?php get_template_part( 'template-parts/post/card' ); ?>
					<?php endforeach; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</div>
			<?php get_sidebar(); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! $gh_products && ! $gh_articles ) : ?>
		<div class="gh-empty gh-empty--search">
			<span class="gh-empty-icon"><?php gh_the_icon( 'search', 34 ); ?></span>
			<h2><?php esc_html_e( 'No matches — but the perfect gadget is out there.', 'gadgethub' ); ?></h2>
			<p><?php esc_html_e( 'Try a broader keyword like “phone”, “audio” or “charger”, or browse the collections below.', 'gadgethub' ); ?></p>
			<div class="gh-search-large"><?php get_search_form(); ?></div>
			<div class="gh-quick-cats">
				<?php foreach ( gh_product_categories( 4 ) as $gh_term ) : ?>
					<a class="pill" href="<?php echo esc_url( get_term_link( $gh_term ) ); ?>"><?php echo esc_html( $gh_term->name ); ?></a>
				<?php endforeach; ?>
			</div>
			<a class="btn btn--violet" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Explore the shop', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
	<?php endif; ?>

	<?php if ( $gh_found > 12 ) : ?>
		<div class="gh-pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => esc_html__( 'Previous', 'gadgethub' ), 'next_text' => esc_html__( 'Next', 'gadgethub' ) ) ); ?></div>
	<?php endif; ?>
</div>
<?php
get_footer();
