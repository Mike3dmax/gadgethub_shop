<?php
/**
 * Template Name: My Account
 *
 * @package GadgetHub
 */

get_header();

$gh_logged_in = is_user_logged_in();
$gh_user      = wp_get_current_user();
$gh_name      = $gh_logged_in ? ( trim( $gh_user->first_name . ' ' . $gh_user->last_name ) ?: $gh_user->display_name ) : '';

gh_page_hero( array(
	'eyebrow'  => $gh_logged_in ? __( 'YOUR ACCOUNT', 'gadgethub' ) : __( 'MEMBER ACCESS', 'gadgethub' ),
	'title'    => $gh_logged_in ? sprintf( __( 'Hello, %s', 'gadgethub' ), $gh_name ) : __( 'Log in or join GadgetHub', 'gadgethub' ),
	'subtitle' => $gh_logged_in
		? __( 'Orders, invoices, addresses and account settings — all in one dashboard.', 'gadgethub' )
		: __( 'Track orders, save addresses, download invoices and get member-only drops.', 'gadgethub' ),
	'class'    => 'page-head--compact',
) );
?>

<div class="container section gh-account-page">
	<?php echo do_shortcode( '[woocommerce_my_account]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>

<?php
get_footer();
