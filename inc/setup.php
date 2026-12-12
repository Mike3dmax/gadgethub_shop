<?php
/**
 * Theme setup, supports, menus and image sizes.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features.
 */
function gh_theme_setup() {
	load_theme_textdomain( 'gadgethub', GH_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 1000,
		'product_grid'          => array(
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 5,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary'   => __( 'Primary navigation', 'gadgethub' ),
		'footer_shop' => __( 'Footer: Shop', 'gadgethub' ),
		'footer_help' => __( 'Footer: Help', 'gadgethub' ),
		'footer_company' => __( 'Footer: Company', 'gadgethub' ),
		'top_links' => __( 'Utility links', 'gadgethub' ),
	) );

	add_image_size( 'gh-card', 640, 640, true );
	add_image_size( 'gh-hero', 1100, 1100, true );
	add_image_size( 'gh-banner', 1000, 720, true );
	add_image_size( 'gh-wide', 1600, 900, true );

	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 1280;
	}
}
add_action( 'after_setup_theme', 'gh_theme_setup' );

/**
 * Widget areas.
 */
function gh_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Shop sidebar', 'gadgethub' ),
		'id'            => 'shop-sidebar',
		'description'   => __( 'Optional extra widgets below the shop filters.', 'gadgethub' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => __( 'Blog sidebar', 'gadgethub' ),
		'id'            => 'blog-sidebar',
		'description'   => __( 'Sidebar shown on blog and archive pages.', 'gadgethub' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'gh_widgets_init' );

/**
 * Declare compatibility with WooCommerce custom order tables and blocks.
 */
function gh_woocommerce_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', 'woocommerce', true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', 'woocommerce', false );
	}
}
add_action( 'before_woocommerce_init', 'gh_woocommerce_compatibility' );

/**
 * Body classes that help with page-specific styling.
 *
 * @param array $classes Body classes.
 * @return array
 */
function gh_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'gh-home';
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'gh-woo-page';
	}
	if ( ! is_active_sidebar( 'blog-sidebar' ) ) {
		$classes[] = 'gh-no-blog-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'gh_body_classes' );

/**
 * Slightly shorter excerpts for the magazine-style blog cards.
 *
 * @param int $length Excerpt length.
 * @return int
 */
function gh_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 22;
}
add_filter( 'excerpt_length', 'gh_excerpt_length' );

/**
 * Replace the default [...] with a readable continuation.
 *
 * @param string $more More string.
 * @return string
 */
function gh_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'gh_excerpt_more' );

/**
 * Add a pingback header on singular pages.
 */
function gh_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'gh_pingback_header' );
