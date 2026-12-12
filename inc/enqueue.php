<?php
/**
 * Front-end and admin assets.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset version based on file modification time.
 *
 * @param string $relative Relative path inside the theme.
 * @return string
 */
function gh_asset_version( $relative ) {
	$file = GH_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : GH_VERSION;
}

/**
 * Remove WooCommerce's opinionated layout CSS; the theme ships its own.
 *
 * @param array $styles WooCommerce styles.
 * @return array
 */
function gh_woocommerce_styles( $styles ) {
	return array();
}
add_filter( 'woocommerce_enqueue_styles', 'gh_woocommerce_styles' );

/**
 * Enqueue styles and scripts.
 */
function gh_enqueue_assets() {
	wp_enqueue_style( 'gh-fonts', GH_URI . '/assets/css/fonts.css', array(), gh_asset_version( 'assets/css/fonts.css' ) );
	wp_enqueue_style( 'gh-theme', get_stylesheet_uri(), array(), GH_VERSION );
	wp_enqueue_style( 'gh-main', GH_URI . '/assets/css/main.css', array( 'gh-fonts', 'gh-theme' ), gh_asset_version( 'assets/css/main.css' ) );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'gh-woocommerce', GH_URI . '/assets/css/woocommerce.css', array( 'gh-main' ), gh_asset_version( 'assets/css/woocommerce.css' ) );
	}

	wp_enqueue_style( 'gh-responsive', GH_URI . '/assets/css/responsive.css', array( 'gh-main' ), gh_asset_version( 'assets/css/responsive.css' ) );

	wp_enqueue_script( 'gh-main', GH_URI . '/assets/js/main.js', array(), gh_asset_version( 'assets/js/main.js' ), true );

	wp_localize_script( 'gh-main', 'ghData', array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'gh_ajax' ),
		'homeUrl'    => home_url( '/' ),
		'shopUrl'    => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		'cartUrl'    => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
		'checkoutUrl'=> function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
		'accountUrl' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ),
		'currency'   => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '₱',
		'freeShip'   => (float) gh_option( 'free_shipping_threshold', 5000 ),
		'i18n'       => array(
			'added'      => __( 'Added to cart', 'gadgethub' ),
			'adding'     => __( 'Adding…', 'gadgethub' ),
			'error'      => __( 'Something went wrong. Please try again.', 'gadgethub' ),
			'copied'     => __( 'Copied!', 'gadgethub' ),
			'filter'     => __( 'Filters', 'gadgethub' ),
			'close'      => __( 'Close', 'gadgethub' ),
			'nameRequired'=> __( 'Please enter your name.', 'gadgethub' ),
			'emailRequired'=> __( 'Please enter a valid email address.', 'gadgethub' ),
			'messageRequired'=> __( 'Please tell us how we can help.', 'gadgethub' ),
			'sent'       => __( 'Message sent. We will reply within one business day.', 'gadgethub' ),
			'subscribed' => __( 'You are on the list. Watch your inbox!', 'gadgethub' ),
		),
	) );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'gh-woocommerce', GH_URI . '/assets/js/woocommerce.js', array( 'jquery', 'gh-main' ), gh_asset_version( 'assets/js/woocommerce.js' ), true );
		wp_localize_script( 'gh-woocommerce', 'ghWoo', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'gh_ajax' ),
			'isCheckout' => function_exists( 'is_checkout' ) && is_checkout(),
		) );

		if ( ! is_admin() ) {
			wp_enqueue_script( 'wc-add-to-cart' );
			if ( function_exists( 'is_cart' ) && ! is_cart() && ! is_checkout() ) {
				wp_enqueue_script( 'wc-cart-fragments' );
			}
		}
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'gh_enqueue_assets' );

/**
 * Small admin stylesheet for the GadgetHub overview page.
 *
 * @param string $hook Current admin page.
 */
function gh_admin_assets( $hook ) {
	if ( false === strpos( $hook, 'gadgethub' ) ) {
		return;
	}
	wp_enqueue_style( 'gh-admin', GH_URI . '/assets/css/admin.css', array(), gh_asset_version( 'assets/css/admin.css' ) );
	wp_enqueue_script( 'gh-admin', GH_URI . '/assets/js/admin.js', array(), gh_asset_version( 'assets/js/admin.js' ), true );
}
add_action( 'admin_enqueue_scripts', 'gh_admin_assets' );

/**
 * Preload the two primary display fonts for faster first paint.
 */
function gh_preload_fonts() {
	?>
	<link rel="preload" href="<?php echo esc_url( GH_URI . '/assets/fonts/font-6.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?php echo esc_url( GH_URI . '/assets/fonts/font-2.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php
}
add_action( 'wp_head', 'gh_preload_fonts', 1 );
