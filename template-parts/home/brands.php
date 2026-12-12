<?php
/**
 * Homepage brand strip.
 *
 * @package GadgetHub
 */

$gh_brands = get_posts( array(
	'post_type'      => 'brand',
	'posts_per_page' => 10,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
) );

if ( ! $gh_brands ) {
	return;
}
?>
<section class="brands">
	<div class="container">
		<div class="brands-head">
			<span class="eyebrow"><?php esc_html_e( 'OFFICIAL PARTNERS', 'gadgethub' ); ?></span>
			<p><?php esc_html_e( 'Authorized stock only — every unit is genuine, sealed and covered by manufacturer warranty.', 'gadgethub' ); ?></p>
		</div>
		<div class="brand-row">
			<?php foreach ( $gh_brands as $gh_brand ) : ?>
				<?php
				$gh_tagline = get_post_meta( $gh_brand->ID, '_gh_tagline', true );
				$gh_initial = strtoupper( substr( get_the_title( $gh_brand ), 0, 1 ) );
				?>
				<a href="<?php echo esc_url( get_permalink( $gh_brand ) ); ?>" class="brand-logo" title="<?php echo esc_attr( $gh_tagline ?: get_the_title( $gh_brand ) ); ?>">
					<?php if ( has_post_thumbnail( $gh_brand ) ) : ?>
						<?php echo get_the_post_thumbnail( $gh_brand, 'thumbnail', array( 'loading' => 'lazy', 'alt' => get_the_title( $gh_brand ) ) ); ?>
					<?php else : ?>
						<span class="brand-initial"><?php echo esc_html( $gh_initial ); ?></span>
					<?php endif; ?>
					<span><?php echo esc_html( get_the_title( $gh_brand ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
