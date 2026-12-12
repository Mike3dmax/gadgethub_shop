<?php
/**
 * My Account navigation with a customer profile card.
 *
 * @package GadgetHub
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$gh_user = wp_get_current_user();
$gh_name = $gh_user->exists() ? trim( $gh_user->first_name . ' ' . $gh_user->last_name ) : '';
$gh_name = $gh_name ?: ( $gh_user->exists() ? $gh_user->display_name : '' );

do_action( 'woocommerce_before_account_navigation' );
?>

<nav class="woocommerce-MyAccount-navigation gh-account-nav" aria-label="<?php esc_attr_e( 'Account pages', 'gadgethub' ); ?>">
	<div class="gh-account-profile">
		<span class="gh-account-avatar"><?php echo get_avatar( $gh_user->ID, 96, '', $gh_name, array( 'class' => 'gh-avatar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<div>
			<strong><?php echo esc_html( $gh_name ?: __( 'GadgetHub member', 'gadgethub' ) ); ?></strong>
			<span><?php echo esc_html( $gh_user->user_email ); ?></span>
		</div>
		<a class="gh-account-logout" href="<?php echo esc_url( wc_logout_url() ); ?>" title="<?php esc_attr_e( 'Log out', 'gadgethub' ); ?>"><?php gh_the_icon( 'arrow-right', 16 ); ?></a>
	</div>

	<ul>
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>>
					<span><?php echo esc_html( $label ); ?></span>
					<?php gh_the_icon( 'chevron-right', 14 ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="gh-account-help">
		<?php gh_the_icon( 'headset', 20 ); ?>
		<strong><?php esc_html_e( 'Need help?', 'gadgethub' ); ?></strong>
		<span><?php esc_html_e( 'Our gadget experts reply within one business day.', 'gadgethub' ); ?></span>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact support', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 13 ); ?></a>
	</div>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
