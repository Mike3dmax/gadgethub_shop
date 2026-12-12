<?php
/**
 * My Account dashboard.
 *
 * @package GadgetHub
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$gh_user_id       = get_current_user_id();
$gh_first_name    = $current_user->first_name ?: $current_user->display_name;
$gh_order_count   = wc_get_customer_order_count( $gh_user_id );
$gh_total_spent   = wc_get_customer_total_spent( $gh_user_id );
$gh_recent_orders = wc_get_orders( array(
	'customer' => $gh_user_id,
	'limit'    => 3,
	'orderby'  => 'date',
	'order'    => 'DESC',
) );
$gh_address        = wc_get_account_formatted_address( 'shipping' );
$gh_address_city   = '';
if ( $gh_address ) {
	$gh_address_lines = preg_split( '/<br\s*\/?>/i', $gh_address );
	$gh_address_city  = trim( wp_strip_all_tags( end( $gh_address_lines ) ) );
}
?>

<section class="gh-dash-hero">
	<div class="gh-dash-hero-copy">
		<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'YOUR GADGETHUB ACCOUNT', 'gadgethub' ); ?></span>
		<h2><?php printf( esc_html__( 'Welcome back, %s.', 'gadgethub' ), esc_html( $gh_first_name ) ); ?></h2>
		<p><?php esc_html_e( 'Track orders, manage delivery details, and download invoices — all in one place.', 'gadgethub' ); ?></p>
		<div class="gh-dash-hero-actions">
			<a class="btn btn--violet btn--sm" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php gh_the_icon( 'grid', 15 ); ?><?php esc_html_e( 'Continue shopping', 'gadgethub' ); ?></a>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php gh_the_icon( 'package', 15 ); ?><?php esc_html_e( 'View orders', 'gadgethub' ); ?></a>
		</div>
	</div>
	<div class="gh-dash-hero-art" aria-hidden="true">
		<span class="orb orb--a"></span>
		<span class="orb orb--b"></span>
		<span class="gh-dash-device"><?php gh_the_icon( 'sparkles', 42 ); ?></span>
	</div>
</section>

<div class="gh-dash-stats">
	<div class="gh-stat-card">
		<span class="gh-stat-icon"><?php gh_the_icon( 'package', 20 ); ?></span>
		<div><strong><?php echo esc_html( number_format_i18n( $gh_order_count ) ); ?></strong><span><?php echo esc_html( _n( 'Order placed', 'Orders placed', $gh_order_count, 'gadgethub' ) ); ?></span></div>
	</div>
	<div class="gh-stat-card">
		<span class="gh-stat-icon"><?php gh_the_icon( 'wallet', 20 ); ?></span>
		<div><strong><?php echo wp_kses_post( wc_price( (float) $gh_total_spent ) ); ?></strong><span><?php esc_html_e( 'Lifetime spend', 'gadgethub' ); ?></span></div>
	</div>
	<div class="gh-stat-card">
		<span class="gh-stat-icon"><?php gh_the_icon( 'map-pin', 20 ); ?></span>
		<div><strong><?php echo esc_html( $gh_address_city ?: __( 'Add address', 'gadgethub' ) ); ?></strong><span><?php esc_html_e( 'Delivery to', 'gadgethub' ); ?></span></div>
	</div>
	<div class="gh-stat-card">
		<span class="gh-stat-icon"><?php gh_the_icon( 'print', 20 ); ?></span>
		<div><strong><?php echo esc_html( number_format_i18n( $gh_order_count ) ); ?></strong><span><?php esc_html_e( 'Invoices ready', 'gadgethub' ); ?></span></div>
	</div>
</div>

<div class="gh-dash-grid">
	<section class="gh-dash-panel">
		<div class="gh-panel-head">
			<div><h3><?php esc_html_e( 'Recent orders', 'gadgethub' ); ?></h3><p><?php esc_html_e( 'The newest activity on your account.', 'gadgethub' ); ?></p></div>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
		</div>

		<?php if ( $gh_recent_orders ) : ?>
			<div class="gh-recent-orders">
				<?php foreach ( $gh_recent_orders as $gh_order ) : ?>
					<a class="gh-recent-order" href="<?php echo esc_url( $gh_order->get_view_order_url() ); ?>">
						<span class="gh-recent-order-icon"><?php gh_the_icon( 'package', 18 ); ?></span>
						<div>
							<strong>#<?php echo esc_html( $gh_order->get_order_number() ); ?></strong>
							<span><?php echo esc_html( wc_format_datetime( $gh_order->get_date_created(), 'M j, Y' ) ); ?> · <?php echo wp_kses_post( $gh_order->get_formatted_order_total() ); ?></span>
						</div>
						<span class="gh-status gh-status--<?php echo esc_attr( $gh_order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $gh_order->get_status() ) ); ?></span>
						<?php gh_the_icon( 'chevron-right', 15 ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="gh-dash-empty">
				<?php gh_the_icon( 'package', 26 ); ?>
				<p><?php esc_html_e( 'No orders yet. Your first gadget is one click away.', 'gadgethub' ); ?></p>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Browse the shop', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
			</div>
		<?php endif; ?>
	</section>

	<section class="gh-dash-panel">
		<div class="gh-panel-head">
			<div><h3><?php esc_html_e( 'Quick actions', 'gadgethub' ); ?></h3><p><?php esc_html_e( 'Manage the details we use to serve you.', 'gadgethub' ); ?></p></div>
		</div>
		<div class="gh-quick-links">
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>"><?php gh_the_icon( 'map-pin', 18 ); ?><span><?php esc_html_e( 'Delivery addresses', 'gadgethub' ); ?><small><?php esc_html_e( 'Billing & shipping', 'gadgethub' ); ?></small></span><?php gh_the_icon( 'chevron-right', 14 ); ?></a>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>"><?php gh_the_icon( 'user', 18 ); ?><span><?php esc_html_e( 'Account details', 'gadgethub' ); ?><small><?php esc_html_e( 'Name, email, password', 'gadgethub' ); ?></small></span><?php gh_the_icon( 'chevron-right', 14 ); ?></a>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'invoices' ) ); ?>"><?php gh_the_icon( 'print', 18 ); ?><span><?php esc_html_e( 'Invoices', 'gadgethub' ); ?><small><?php esc_html_e( 'Print or save as PDF', 'gadgethub' ); ?></small></span><?php gh_the_icon( 'chevron-right', 14 ); ?></a>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'customer-logout' ) ); ?>"><?php gh_the_icon( 'lock', 18 ); ?><span><?php esc_html_e( 'Log out', 'gadgethub' ); ?><small><?php esc_html_e( 'End this session', 'gadgethub' ); ?></small></span><?php gh_the_icon( 'chevron-right', 14 ); ?></a>
		</div>
	</section>
</div>

<?php
do_action( 'woocommerce_account_dashboard' );

/** @deprecated 2.6.0 */
do_action( 'woocommerce_before_my_account' );

/** @deprecated 2.6.0 */
do_action( 'woocommerce_after_my_account' );
