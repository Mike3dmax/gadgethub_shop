<?php
/**
 * Site header.
 *
 * @package GadgetHub
 */

$gh_account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$gh_cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$gh_shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$gh_categories  = gh_product_categories();
$gh_cart_count  = gh_cart_count();
$gh_promo       = gh_store_meta( 'promo_text', __( 'Free shipping over ₱5,000 · 30-day easy returns', 'gadgethub' ) );
$gh_phone       = gh_store_meta( 'phone', '+63 917 555 0142' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#111827">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'gadgethub' ); ?></a>

<div class="utility">
	<div class="container">
		<span class="promo">
			<span class="tag"><?php esc_html_e( 'GADGET DROP', 'gadgethub' ); ?></span>
			<?php echo esc_html( $gh_promo ); ?>
		</span>
		<span class="links">
			<a href="<?php echo esc_url( $gh_account_url . ( is_user_logged_in() ? 'orders/' : '' ) ); ?>"><?php esc_html_e( 'Track order', 'gadgethub' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Help', 'gadgethub' ); ?></a>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $gh_phone ) ); ?>"><?php echo gh_icon( 'phone', 13 ); ?><?php echo esc_html( $gh_phone ); ?></a>
		</span>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="brand-mark"><?php echo gh_logo_mark( 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="brand-word"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub' ); ?><small><?php esc_html_e( 'TECH STORE', 'gadgethub' ); ?></small></span>
			<?php endif; ?>
		</a>

		<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="gh-header-search"><?php esc_html_e( 'Search products', 'gadgethub' ); ?></label>
			<input id="gh-header-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search phones, audio, wearables…', 'gadgethub' ); ?>" autocomplete="off">
			<input type="hidden" name="post_type" value="product">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'gadgethub' ); ?>"><?php gh_the_icon( 'search', 18 ); ?></button>
			<div class="search-suggest" data-gh-suggest hidden></div>
		</form>

		<div class="icon-row">
			<a href="<?php echo esc_url( $gh_account_url ); ?>" class="icon-btn" aria-label="<?php esc_attr_e( 'My account', 'gadgethub' ); ?>" title="<?php esc_attr_e( 'My account', 'gadgethub' ); ?>">
				<?php gh_the_icon( 'user', 20 ); ?>
			</a>
			<a href="<?php echo esc_url( $gh_shop_url ); ?>" class="icon-btn hide-sm" aria-label="<?php esc_attr_e( 'Browse wishlist picks', 'gadgethub' ); ?>" title="<?php esc_attr_e( 'Wishlist picks', 'gadgethub' ); ?>">
				<?php gh_the_icon( 'heart', 20 ); ?>
			</a>
			<a href="<?php echo esc_url( $gh_cart_url ); ?>" class="icon-btn icon-btn--cart" aria-label="<?php esc_attr_e( 'View cart', 'gadgethub' ); ?>" title="<?php esc_attr_e( 'View cart', 'gadgethub' ); ?>">
				<?php gh_the_icon( 'cart', 20 ); ?>
				<span class="count gh-cart-count"><?php echo esc_html( $gh_cart_count ); ?></span>
			</a>
			<button class="nav-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'gadgethub' ); ?>" aria-expanded="false" aria-controls="gh-drawer">
				<?php gh_the_icon( 'menu', 22 ); ?>
			</button>
		</div>
	</div>
</header>

<nav class="nav-bar" aria-label="<?php esc_attr_e( 'Primary', 'gadgethub' ); ?>">
	<div class="container">
		<div class="all-cats-wrap">
			<button class="all-cats" type="button" aria-expanded="false" aria-controls="gh-cat-menu">
				<?php gh_the_icon( 'menu', 16 ); ?>
				<?php esc_html_e( 'All categories', 'gadgethub' ); ?>
				<?php gh_the_icon( 'chevron-down', 14 ); ?>
			</button>
			<div class="all-cats-menu" id="gh-cat-menu">
				<div class="all-cats-head">
					<strong><?php esc_html_e( 'Shop by category', 'gadgethub' ); ?></strong>
					<a href="<?php echo esc_url( $gh_shop_url ); ?>"><?php esc_html_e( 'View all', 'gadgethub' ); ?></a>
				</div>
				<?php foreach ( $gh_categories as $gh_term ) : ?>
					<a href="<?php echo esc_url( get_term_link( $gh_term ) ); ?>">
						<span><?php echo esc_html( $gh_term->name ); ?></span>
						<small><?php echo esc_html( $gh_term->count ); ?></small>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'main-nav',
			'fallback_cb'    => 'gh_primary_menu_fallback',
			'depth'          => 2,
		) );
		?>

		<a class="nav-cta" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $gh_shop_url ) ); ?>"><?php esc_html_e( 'UP TO', 'gadgethub' ); ?> <strong><?php esc_html_e( '40% OFF', 'gadgethub' ); ?></strong> <?php esc_html_e( 'SELECTED GEAR', 'gadgethub' ); ?></a>
	</div>
</nav>

<div class="drawer-overlay" data-gh-drawer-close hidden></div>
<aside class="drawer" id="gh-drawer" aria-hidden="true" aria-label="<?php esc_attr_e( 'Mobile menu', 'gadgethub' ); ?>">
	<div class="drawer-head">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
			<span class="brand-mark"><?php echo gh_logo_mark( 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="brand-word"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub' ); ?></span>
		</a>
		<button class="drawer-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'gadgethub' ); ?>"><?php gh_the_icon( 'close', 20 ); ?></button>
	</div>
	<div class="drawer-body">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'drawer-nav',
			'fallback_cb'    => 'gh_primary_menu_fallback',
			'depth'          => 2,
		) );
		?>
		<div class="drawer-cats">
			<span class="drawer-label"><?php esc_html_e( 'Categories', 'gadgethub' ); ?></span>
			<?php foreach ( $gh_categories as $gh_term ) : ?>
				<a href="<?php echo esc_url( get_term_link( $gh_term ) ); ?>"><?php echo esc_html( $gh_term->name ); ?><span><?php echo esc_html( $gh_term->count ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="drawer-foot">
		<a href="<?php echo esc_url( $gh_cart_url ); ?>" class="btn btn--violet btn--block"><?php gh_the_icon( 'cart', 18 ); ?><?php esc_html_e( 'View cart', 'gadgethub' ); ?> (<?php echo esc_html( $gh_cart_count ); ?>)</a>
		<a href="<?php echo esc_url( $gh_account_url ); ?>" class="drawer-account"><?php gh_the_icon( 'user', 17 ); ?><?php echo is_user_logged_in() ? esc_html__( 'My account', 'gadgethub' ) : esc_html__( 'Log in / Register', 'gadgethub' ); ?></a>
	</div>
</aside>

<main id="main" class="site-main">
