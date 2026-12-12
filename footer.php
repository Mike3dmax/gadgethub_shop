<?php
/**
 * Site footer.
 *
 * @package GadgetHub
 */

$gh_store   = gh_get_store_info();
$gh_address = gh_store_meta( 'address', "123 Innovation Avenue\nDavao City, 8000 Philippines" );
$gh_email   = gh_store_meta( 'email', get_option( 'admin_email' ) );
$gh_phone   = gh_store_meta( 'phone', '+63 917 555 0142' );
$gh_hours   = gh_store_meta( 'hours', __( 'Mon–Sat · 9:00 AM – 7:00 PM', 'gadgethub' ) );
$gh_socials = array(
	'facebook'  => gh_store_meta( 'facebook', '#' ),
	'instagram' => gh_store_meta( 'instagram', '#' ),
	'tiktok'    => gh_store_meta( 'tiktok', '#' ),
	'youtube'   => gh_store_meta( 'youtube', '#' ),
);
$gh_services = get_posts( array(
	'post_type'      => 'service',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );
?>
</main>

<?php if ( $gh_services ) : ?>
	<section class="trust-strip" aria-label="<?php esc_attr_e( 'Store services', 'gadgethub' ); ?>">
		<div class="container trust-strip-grid">
			<?php foreach ( $gh_services as $gh_service ) : ?>
				<?php
				$gh_icon_key = get_post_meta( $gh_service->ID, '_gh_icon', true ) ?: 'shield';
				$gh_metric   = get_post_meta( $gh_service->ID, '_gh_metric', true );
				?>
				<div class="trust-item">
					<span class="trust-icon"><?php gh_the_icon( $gh_icon_key, 22 ); ?></span>
					<div>
						<strong><?php echo esc_html( get_the_title( $gh_service ) ); ?></strong>
						<span><?php echo esc_html( $gh_metric ?: wp_trim_words( wp_strip_all_tags( $gh_service->post_excerpt ?: $gh_service->post_content ), 9 ) ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<section class="newsletter-section">
	<div class="container">
		<div class="newsletter">
			<div class="newsletter-grid">
				<div>
					<span class="eyebrow eyebrow--light"><?php esc_html_e( 'THE GADGETHUB INSIDER', 'gadgethub' ); ?></span>
					<h2><?php esc_html_e( 'Get', 'gadgethub' ); ?> <strong>10% off</strong> <?php esc_html_e( 'your first order.', 'gadgethub' ); ?></h2>
					<p><?php esc_html_e( 'Early access to new drops, honest buying guides, and members-only pricing. No spam — just the good stuff.', 'gadgethub' ); ?></p>
					<div class="newsletter-proof">
						<span><?php gh_the_icon( 'check', 14 ); ?><?php esc_html_e( 'One email a week', 'gadgethub' ); ?></span>
						<span><?php gh_the_icon( 'check', 14 ); ?><?php esc_html_e( 'Unsubscribe anytime', 'gadgethub' ); ?></span>
					</div>
				</div>
				<div class="newsletter-form-wrap">
					<?php gh_newsletter_form(); ?>
					<small><?php esc_html_e( 'By subscribing you agree to our privacy policy.', 'gadgethub' ); ?></small>
				</div>
			</div>
		</div>
	</div>
</section>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mark">
					<span class="brand-mark"><?php echo gh_logo_mark( 38 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub' ); ?></span>
				</a>
				<p><?php echo esc_html( $gh_store && $gh_store->post_excerpt ? $gh_store->post_excerpt : __( 'The tech store for people who care how things work. Genuine gadgets, expert advice, and support that actually helps.', 'gadgethub' ) ); ?></p>
				<div class="footer-contact">
					<span><?php gh_the_icon( 'map-pin', 16 ); ?><?php echo nl2br( esc_html( $gh_address ) ); ?></span>
					<a href="mailto:<?php echo esc_attr( $gh_email ); ?>"><?php gh_the_icon( 'mail', 16 ); ?><?php echo esc_html( $gh_email ); ?></a>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $gh_phone ) ); ?>"><?php gh_the_icon( 'phone', 16 ); ?><?php echo esc_html( $gh_phone ); ?></a>
					<span><?php gh_the_icon( 'clock', 16 ); ?><?php echo esc_html( $gh_hours ); ?></span>
				</div>
				<div class="socials">
					<?php foreach ( $gh_socials as $gh_key => $gh_url ) : ?>
						<?php if ( $gh_url ) : ?>
							<a href="<?php echo esc_url( $gh_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $gh_key ) ); ?>"><?php gh_the_icon( $gh_key, 17 ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Shop', 'gadgethub' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_shop' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_shop', 'container' => false, 'depth' => 1 ) );
				} else {
					gh_footer_menu_fallback( 'shop' );
				}
				?>
			</div>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Help centre', 'gadgethub' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_help' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_help', 'container' => false, 'depth' => 1 ) );
				} else {
					gh_footer_menu_fallback( 'help' );
				}
				?>
			</div>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Company', 'gadgethub' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_company' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_company', 'container' => false, 'depth' => 1 ) );
				} else {
					gh_footer_menu_fallback( 'company' );
				}
				?>
			</div>
			<div class="footer-col footer-col--wide">
				<h4><?php esc_html_e( 'Visit the store', 'gadgethub' ); ?></h4>
				<div class="footer-map">
					<span class="footer-map-pin"><?php gh_the_icon( 'map-pin', 24 ); ?></span>
					<strong><?php esc_html_e( 'GadgetHub Experience Store', 'gadgethub' ); ?></strong>
					<p><?php echo nl2br( esc_html( $gh_address ) ); ?></p>
					<a href="<?php echo esc_url( gh_store_meta( 'map_url', 'https://maps.google.com/?q=Davao+City' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get directions', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
				</div>
				<div class="payment-badges" aria-label="<?php esc_attr_e( 'Accepted payments', 'gadgethub' ); ?>">
					<span>VISA</span><span>MASTERCARD</span><span>COD</span>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub Store' ); ?>. <?php esc_html_e( 'All rights reserved.', 'gadgethub' ); ?></span>
			<span class="footer-legal">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'gadgethub' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>"><?php esc_html_e( 'Terms', 'gadgethub' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>"><?php esc_html_e( 'Shipping & returns', 'gadgethub' ); ?></a>
			</span>
			<span><?php esc_html_e( 'Built for DOrSU · Final project', 'gadgethub' ); ?></span>
		</div>
	</div>
</footer>

<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'gadgethub' ); ?>"><?php gh_the_icon( 'arrow-right', 18 ); ?></button>

<?php wp_footer(); ?>
</body>
</html>
