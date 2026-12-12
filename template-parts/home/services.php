<?php
/**
 * Homepage services.
 *
 * @package GadgetHub
 */

$gh_services = get_posts( array(
	'post_type'      => 'service',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );

if ( ! $gh_services ) {
	return;
}
?>
<section class="section section--services">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'MORE THAN A CHECKOUT', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Here for the whole journey', 'gadgethub' ); ?></h2>
			</div>
			<p class="section-sub"><?php esc_html_e( 'From unboxing to after-sales, every order comes wrapped in actual support.', 'gadgethub' ); ?></p>
		</div>
		<div class="services-grid">
			<?php foreach ( $gh_services as $gh_service ) : ?>
				<?php
				$gh_icon   = get_post_meta( $gh_service->ID, '_gh_icon', true ) ?: 'shield';
				$gh_metric = get_post_meta( $gh_service->ID, '_gh_metric', true );
				$gh_url    = get_post_meta( $gh_service->ID, '_gh_url', true );
				?>
				<article class="service-card">
					<?php if ( has_post_thumbnail( $gh_service ) ) : ?>
						<a class="service-pic" href="<?php echo esc_url( $gh_url ?: home_url( '/contact/' ) ); ?>"><?php echo get_the_post_thumbnail( $gh_service, 'gh-banner', array( 'loading' => 'lazy', 'alt' => get_the_title( $gh_service ) ) ); ?></a>
					<?php endif; ?>
					<div class="service-copy">
						<span class="service-icon"><?php gh_the_icon( $gh_icon, 23 ); ?></span>
						<h3><?php echo esc_html( get_the_title( $gh_service ) ); ?></h3>
						<p><?php echo esc_html( $gh_service->post_excerpt ?: wp_trim_words( wp_strip_all_tags( $gh_service->post_content ), 20 ) ); ?></p>
						<?php if ( $gh_metric ) : ?>
							<span class="service-metric"><?php echo esc_html( $gh_metric ); ?></span>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
