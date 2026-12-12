<?php
/**
 * 404 template.
 *
 * @package GadgetHub
 */

get_header();
?>
<section class="gh-404">
	<div class="container gh-404-grid">
		<div class="gh-404-copy">
			<span class="gh-404-code">404</span>
			<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'SIGNAL LOST', 'gadgethub' ); ?></span>
			<h1><?php esc_html_e( 'This page took a wrong turn.', 'gadgethub' ); ?></h1>
			<p><?php esc_html_e( 'The link may be old, the product may have moved, or the URL picked up a typo. Let’s get you back to the good stuff.', 'gadgethub' ); ?></p>
			<div class="gh-404-search"><?php get_search_form(); ?></div>
			<div class="gh-404-actions">
				<a class="btn btn--violet" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php gh_the_icon( 'arrow-left', 15 ); ?><?php esc_html_e( 'Back to home', 'gadgethub' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Browse the shop', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
			</div>
			<div class="gh-quick-cats">
				<?php foreach ( gh_product_categories( 4 ) as $gh_term ) : ?>
					<a class="pill" href="<?php echo esc_url( get_term_link( $gh_term ) ); ?>"><?php echo esc_html( $gh_term->name ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="gh-404-art" aria-hidden="true">
			<div class="gh-404-device">
				<span class="gh-404-screen">
					<span class="gh-404-scan"></span>
					<strong>GH</strong>
					<small><?php esc_html_e( 'ERR 404', 'gadgethub' ); ?></small>
				</span>
				<span class="gh-404-notch"></span>
			</div>
			<span class="gh-404-orbit gh-404-orbit--1"><?php gh_the_icon( 'headset', 26 ); ?></span>
			<span class="gh-404-orbit gh-404-orbit--2"><?php gh_the_icon( 'watch', 22 ); ?></span>
			<span class="gh-404-orbit gh-404-orbit--3"><?php gh_the_icon( 'zap', 22 ); ?></span>
		</div>
	</div>
</section>

<section class="section section--404-products">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'WHILE YOU’RE HERE', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Popular right now', 'gadgethub' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( gh_shop_url() ); ?>" class="view-all"><?php esc_html_e( 'Shop all', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="products">
			<?php
			$gh_popular = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'popularity' ) );
			foreach ( $gh_popular as $gh_product ) {
				gh_product_card( $gh_product );
			}
			?>
		</div>
	</div>
</section>
<?php
get_footer();
