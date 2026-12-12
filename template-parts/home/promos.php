<?php
/**
 * Homepage promotion row.
 *
 * @package GadgetHub
 */

$gh_banners = get_posts( array(
	'post_type'      => 'banner',
	'posts_per_page' => 2,
	'post_status'    => 'publish',
	'meta_key'       => '_gh_placement',
	'meta_value'     => 'home_promo',
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );

if ( ! $gh_banners ) {
	return;
}
?>
<section class="section section--promos">
	<div class="container">
		<div class="discount-row">
			<?php foreach ( $gh_banners as $gh_banner ) : ?>
				<?php
				$gh_theme   = get_post_meta( $gh_banner->ID, '_gh_theme', true ) ?: 'violet';
				$gh_badge   = get_post_meta( $gh_banner->ID, '_gh_badge', true );
				$gh_sub     = get_post_meta( $gh_banner->ID, '_gh_subtitle', true );
				$gh_button  = get_post_meta( $gh_banner->ID, '_gh_button_text', true ) ?: __( 'Shop now', 'gadgethub' );
				$gh_url     = get_post_meta( $gh_banner->ID, '_gh_button_url', true ) ?: gh_shop_url();
				$gh_note    = get_post_meta( $gh_banner->ID, '_gh_price_note', true );
				?>
				<article class="discount-card discount-card--<?php echo esc_attr( $gh_theme ); ?>">
					<div class="discount-copy">
						<?php if ( $gh_sub ) : ?>
							<span class="meta"><?php echo esc_html( $gh_sub ); ?></span>
						<?php endif; ?>
						<h3><?php echo esc_html( get_the_title( $gh_banner ) ); ?><?php if ( $gh_badge ) : ?><span class="pct"><?php echo esc_html( $gh_badge ); ?></span><?php endif; ?></h3>
						<?php if ( $gh_note ) : ?>
							<p class="discount-note"><?php echo esc_html( $gh_note ); ?></p>
						<?php endif; ?>
						<a href="<?php echo esc_url( $gh_url ); ?>" class="shop-now"><?php echo esc_html( $gh_button ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
					</div>
					<?php if ( has_post_thumbnail( $gh_banner ) ) : ?>
						<div class="discount-art"><?php echo get_the_post_thumbnail( $gh_banner, 'gh-banner', array( 'class' => 'product', 'loading' => 'lazy', 'alt' => get_the_title( $gh_banner ) ) ); ?></div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
