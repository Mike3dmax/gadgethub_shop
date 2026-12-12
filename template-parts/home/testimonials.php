<?php
/**
 * Homepage customer stories.
 *
 * @package GadgetHub
 */

$gh_reviews = get_posts( array(
	'post_type'      => 'testimonial',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );

if ( ! $gh_reviews ) {
	return;
}
?>
<section class="section section--testimonials">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'REAL PEOPLE · REAL SETUPS', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Loved by GadgetHub customers', 'gadgethub' ); ?></h2>
			</div>
			<div class="review-summary">
				<span class="review-score">4.9</span>
				<div><?php echo gh_stars( 5, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><small><?php esc_html_e( 'from 1,200+ verified buyers', 'gadgethub' ); ?></small></div>
			</div>
		</div>
		<div class="testimonials-grid">
			<?php foreach ( $gh_reviews as $gh_review ) : ?>
				<?php
				$gh_name     = get_post_meta( $gh_review->ID, '_gh_customer_name', true ) ?: get_the_title( $gh_review );
				$gh_role     = get_post_meta( $gh_review->ID, '_gh_role', true );
				$gh_rating   = (int) ( get_post_meta( $gh_review->ID, '_gh_rating', true ) ?: 5 );
				$gh_product  = get_post_meta( $gh_review->ID, '_gh_product', true );
				$gh_verified = get_post_meta( $gh_review->ID, '_gh_verified', true );
				$gh_initial  = strtoupper( substr( $gh_name, 0, 1 ) );
				?>
				<article class="testimonial-card">
					<div class="testimonial-top">
						<?php echo gh_stars( $gh_rating, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="quote-mark">“</span>
					</div>
					<blockquote><?php echo esc_html( wp_strip_all_tags( $gh_review->post_content ) ); ?></blockquote>
					<div class="testimonial-foot">
						<div class="avatar">
							<?php if ( has_post_thumbnail( $gh_review ) ) : ?>
								<?php echo get_the_post_thumbnail( $gh_review, 'thumbnail', array( 'loading' => 'lazy', 'alt' => $gh_name ) ); ?>
							<?php else : ?>
								<span><?php echo esc_html( $gh_initial ); ?></span>
							<?php endif; ?>
						</div>
						<div>
							<strong><?php echo esc_html( $gh_name ); ?></strong>
							<?php if ( $gh_role ) : ?><span><?php echo esc_html( $gh_role ); ?></span><?php endif; ?>
						</div>
						<?php if ( $gh_verified ) : ?>
							<span class="verified"><?php gh_the_icon( 'check', 12 ); ?><?php esc_html_e( 'Verified', 'gadgethub' ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( $gh_product ) : ?>
						<span class="review-product"><?php gh_the_icon( 'tag', 13 ); ?><?php echo esc_html( $gh_product ); ?></span>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
