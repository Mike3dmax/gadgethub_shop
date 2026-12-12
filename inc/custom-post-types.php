<?php
/**
 * Custom post types for store content.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the five GadgetHub content types.
 */
function gh_register_post_types() {
	register_post_type( 'brand', array(
		'labels' => array(
			'name'               => __( 'Brands', 'gadgethub' ),
			'singular_name'      => __( 'Brand', 'gadgethub' ),
			'menu_name'          => __( 'Brands', 'gadgethub' ),
			'add_new'            => __( 'Add brand', 'gadgethub' ),
			'add_new_item'       => __( 'Add new brand', 'gadgethub' ),
			'edit_item'          => __( 'Edit brand', 'gadgethub' ),
			'new_item'           => __( 'New brand', 'gadgethub' ),
			'view_item'          => __( 'View brand', 'gadgethub' ),
			'search_items'       => __( 'Search brands', 'gadgethub' ),
			'not_found'          => __( 'No brands found.', 'gadgethub' ),
			'not_found_in_trash' => __( 'No brands in trash.', 'gadgethub' ),
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => 'brands', 'with_front' => false ),
		'menu_icon'          => 'dashicons-awards',
		'menu_position'      => 26,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
	) );

	register_post_type( 'testimonial', array(
		'labels' => array(
			'name'               => __( 'Testimonials', 'gadgethub' ),
			'singular_name'      => __( 'Testimonial', 'gadgethub' ),
			'add_new'            => __( 'Add testimonial', 'gadgethub' ),
			'add_new_item'       => __( 'Add new testimonial', 'gadgethub' ),
			'edit_item'          => __( 'Edit testimonial', 'gadgethub' ),
			'search_items'       => __( 'Search testimonials', 'gadgethub' ),
			'not_found'          => __( 'No testimonials found.', 'gadgethub' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-format-quote',
		'menu_position'      => 27,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'banner', array(
		'labels' => array(
			'name'               => __( 'Promotional Banners', 'gadgethub' ),
			'singular_name'      => __( 'Promotional Banner', 'gadgethub' ),
			'add_new'            => __( 'Add banner', 'gadgethub' ),
			'add_new_item'       => __( 'Add new banner', 'gadgethub' ),
			'edit_item'          => __( 'Edit banner', 'gadgethub' ),
			'search_items'       => __( 'Search banners', 'gadgethub' ),
			'not_found'          => __( 'No banners found.', 'gadgethub' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-images-alt2',
		'menu_position'      => 28,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'service', array(
		'labels' => array(
			'name'               => __( 'Services', 'gadgethub' ),
			'singular_name'      => __( 'Service', 'gadgethub' ),
			'add_new'            => __( 'Add service', 'gadgethub' ),
			'add_new_item'       => __( 'Add new service', 'gadgethub' ),
			'edit_item'          => __( 'Edit service', 'gadgethub' ),
			'search_items'       => __( 'Search services', 'gadgethub' ),
			'not_found'          => __( 'No services found.', 'gadgethub' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-megaphone',
		'menu_position'      => 29,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'store_info', array(
		'labels' => array(
			'name'               => __( 'Store Information', 'gadgethub' ),
			'singular_name'      => __( 'Store Information', 'gadgethub' ),
			'add_new'            => __( 'Add store profile', 'gadgethub' ),
			'add_new_item'       => __( 'Add store profile', 'gadgethub' ),
			'edit_item'          => __( 'Edit store information', 'gadgethub' ),
			'search_items'       => __( 'Search store information', 'gadgethub' ),
			'not_found'          => __( 'No store information found.', 'gadgethub' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-store',
		'menu_position'      => 30,
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
	) );
}
add_action( 'init', 'gh_register_post_types' );

/**
 * Flush rewrite rules once after the theme is activated.
 */
function gh_maybe_flush_rewrites() {
	if ( get_option( 'gh_rewrites_flushed' ) !== GH_VERSION ) {
		flush_rewrite_rules();
		update_option( 'gh_rewrites_flushed', GH_VERSION );
	}
}
add_action( 'init', 'gh_maybe_flush_rewrites', 99 );

/**
 * Admin columns for content types.
 *
 * @param array $columns Columns.
 * @return array
 */
function gh_cpt_admin_columns( $columns ) {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return $columns;
	}
	if ( 'brand' === $screen->post_type ) {
		$columns['gh_country'] = __( 'Country', 'gadgethub' );
		$columns['gh_website'] = __( 'Website', 'gadgethub' );
	} elseif ( 'testimonial' === $screen->post_type ) {
		$columns['gh_customer'] = __( 'Customer', 'gadgethub' );
		$columns['gh_rating']   = __( 'Rating', 'gadgethub' );
	} elseif ( 'banner' === $screen->post_type ) {
		$columns['gh_placement'] = __( 'Placement', 'gadgethub' );
		$columns['gh_theme']     = __( 'Theme', 'gadgethub' );
	} elseif ( 'service' === $screen->post_type ) {
		$columns['gh_icon'] = __( 'Icon', 'gadgethub' );
	}
	return $columns;
}
add_filter( 'manage_posts_columns', 'gh_cpt_admin_columns' );

/**
 * Render custom admin column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function gh_cpt_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'gh_country':
			echo esc_html( get_post_meta( $post_id, '_gh_country', true ) );
			break;
		case 'gh_website':
			$url = get_post_meta( $post_id, '_gh_website', true );
			echo $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( wp_parse_url( $url, PHP_URL_HOST ) ) . '</a>' : '—';
			break;
		case 'gh_customer':
			echo esc_html( get_post_meta( $post_id, '_gh_customer_name', true ) );
			break;
		case 'gh_rating':
			$rating = (int) get_post_meta( $post_id, '_gh_rating', true );
			echo esc_html( str_repeat( '★', max( 0, min( 5, $rating ) ) ) . str_repeat( '☆', 5 - max( 0, min( 5, $rating ) ) ) );
			break;
		case 'gh_placement':
			echo esc_html( get_post_meta( $post_id, '_gh_placement', true ) );
			break;
		case 'gh_theme':
			echo esc_html( get_post_meta( $post_id, '_gh_theme', true ) );
			break;
		case 'gh_icon':
			echo esc_html( get_post_meta( $post_id, '_gh_icon', true ) );
			break;
	}
}
add_action( 'manage_posts_custom_column', 'gh_cpt_admin_column_content', 10, 2 );

/**
 * Add page-attributes support column ordering for store content.
 *
 * @param array $columns Columns.
 * @return array
 */
function gh_cpt_sortable_columns( $columns ) {
	$columns['gh_rating'] = 'gh_rating';
	return $columns;
}
add_filter( 'manage_edit-testimonial_sortable_columns', 'gh_cpt_sortable_columns' );
