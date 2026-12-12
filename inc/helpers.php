<?php
/**
 * Shared helpers and presentation utilities.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a store setting.
 *
 * Settings are stored as options prefixed with gh_ and fall back to Store
 * Information post meta so the site can be managed from one place.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function gh_option( $key, $default = '' ) {
	$value = get_option( 'gh_' . $key, null );
	if ( null !== $value && '' !== $value ) {
		return $value;
	}

	$store = gh_get_store_info();
	if ( $store && metadata_exists( 'post', $store->ID, '_gh_' . $key ) ) {
		$value = get_post_meta( $store->ID, '_gh_' . $key, true );
		if ( '' !== $value ) {
			return $value;
		}
	}
	return $default;
}

/**
 * First Store Information record.
 *
 * @return WP_Post|null
 */
function gh_get_store_info() {
	static $store = null;
	if ( false === $store ) {
		$posts = get_posts( array(
			'post_type'      => 'store_info',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'ASC',
		) );
		$store = $posts ? $posts[0] : null;
	}
	return $store ?: null;
}

/**
 * Store Information meta shortcut.
 *
 * @param string $key     Meta key without the leading underscore.
 * @param string $default Default.
 * @return string
 */
function gh_store_meta( $key, $default = '' ) {
	$store = gh_get_store_info();
	if ( ! $store ) {
		return $default;
	}
	$value = get_post_meta( $store->ID, '_gh_' . $key, true );
	return '' !== $value ? $value : $default;
}

/**
 * Inline SVG icon library.
 *
 * @param string $name  Icon key.
 * @param int    $size  Pixel size.
 * @param string $class Extra class.
 * @return string
 */
function gh_icon( $name, $size = 20, $class = '' ) {
	$icons = array(
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
		'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/>',
		'cart'        => '<path d="M6 2l-2 5v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7l-2-5z"/><path d="M4 7h16"/><path d="M16 11a4 4 0 0 1-8 0"/>',
		'heart'       => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21.2l7.8-7.7 1.1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
		'arrow-right' => '<path d="M4 12h16m0 0-6-6m6 6-6 6"/>',
		'arrow-left'  => '<path d="M20 12H4m0 0 6-6m-6 6 6 6"/>',
		'chevron-down'=> '<path d="m6 9 6 6 6-6"/>',
		'chevron-up'  => '<path d="m6 15 6-6 6 6"/>',
		'chevron-right'=> '<path d="m9 6 6 6-6 6"/>',
		'plus'        => '<path d="M12 5v14M5 12h14"/>',
		'minus'       => '<path d="M5 12h14"/>',
		'copy'        => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
		'grid'        => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'watch'       => '<circle cx="12" cy="12" r="6"/><path d="M12 9v3l2 1"/><path d="m9 3 .7 3M15 3l-.7 3M9 21l.7-3M15 21l-.7-3"/>',
		'twitter'     => '<path d="M4 4l7.1 9.3L4.4 20h2.2l5.4-5.3L16.5 20H20l-7.4-9.7L19.3 4h-2.2l-4.9 4.8L8.1 4z"/>',
		'linkedin'    => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7 10v7M7 7v.01M11 17v-4a2 2 0 0 1 4 0v4"/>',
		'menu'        => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
		'close'       => '<path d="M18 6 6 18M6 6l12 12"/>',
		'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>',
		'mail'        => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'map-pin'     => '<path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'truck'       => '<path d="M1 3h15v13H1zM16 8h4l3 4v4h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
		'shield'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'refresh'     => '<path d="M3 12a9 9 0 0 1 15.5-6.4L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.4L3 16"/><path d="M3 21v-5h5"/>',
		'credit-card' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h3"/>',
		'headset'     => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><path d="M18 19c0 1.7-1.3 3-3 3h-3"/><rect x="2" y="14" width="4" height="6" rx="2"/><rect x="18" y="14" width="4" height="6" rx="2"/>',
		'check'       => '<path d="m5 12 4 4L19 6"/>',
		'star'        => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.2-6.2 3.2L7 14.2 2 9.3l6.9-1z" fill="currentColor" stroke="none"/>',
		'filter'      => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'sliders'     => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
		'facebook'    => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram'   => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
		'youtube'     => '<path d="M22.5 7a3 3 0 0 0-2.1-2.1C18.6 4.4 12 4.4 12 4.4s-6.6 0-8.4.5A3 3 0 0 0 1.5 7C1 8.8 1 12 1 12s0 3.2.5 5a3 3 0 0 0 2.1 2.1c1.8.5 8.4.5 8.4.5s6.6 0 8.4-.5A3 3 0 0 0 22.5 17c.5-1.8.5-5 .5-5s0-3.2-.5-5z"/><path d="m10 15 5-3-5-3z" fill="currentColor" stroke="none"/>',
		'tiktok'      => '<path d="M17 2a5 5 0 0 0 4 4v3a8 8 0 0 1-4-1v6a6 6 0 1 1-6-6c.3 0 .7 0 1 .1v3.1a3 3 0 1 0 2 2.8V2z"/>',
		'whatsapp'    => '<path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5z"/><path d="M8.5 8.5c.5 2.6 2.4 4.5 5 5l1.2-1.2 2.1 1.2c-.2 1.4-1.2 2.1-2.5 2.1-3.3-.2-6.6-3.5-6.8-6.8 0-1.3.7-2.3 2.1-2.5l1.2 2.1z" fill="currentColor" stroke="none"/>',
		'tag'         => '<path d="M20.6 13.4 12 22l-9-9V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
		'package'     => '<path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3 7 9 5 9-5M12 12v10"/>',
		'wallet'      => '<path d="M21 7H5a3 3 0 0 1 0-6h13v6"/><path d="M3 4v15a3 3 0 0 0 3 3h15V7H5a2 2 0 0 1-2-2z"/><path d="M16 13h2"/>',
		'sparkles'    => '<path d="m12 3 1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5z"/><path d="m19 14 .7 2.3L22 17l-2.3.7L19 20l-.7-2.3L16 17l2.3-.7z"/>',
		'download'    => '<path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M4 17v3h16v-3"/>',
		'print'       => '<path d="M6 9V2h12v7"/><rect x="2" y="9" width="20" height="8" rx="2"/><path d="M6 14h12v8H6z"/>',
		'eye'         => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>',
		'lock'        => '<rect x="4" y="10" width="16" height="12" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
		'zap'         => '<path d="M13 2 3 14h8l-1 8 11-13h-8z"/>',
		'gift'        => '<rect x="3" y="8" width="18" height="4"/><path d="M12 8v14M5 12v9h14v-9"/><path d="M7.5 8a2.5 2.5 0 1 1 0-5C11 3 12 8 12 8S13 3 16.5 3a2.5 2.5 0 0 1 0 5"/>',
	);

	$path = $icons[ $name ] ?? $icons['check'];
	$class_attr = $class ? ' ' . esc_attr( $class ) : '';
	return '<svg class="icon icon--' . esc_attr( $name ) . $class_attr . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}

/**
 * Print an icon.
 *
 * @param string $name  Icon key.
 * @param int    $size  Size.
 * @param string $class Class.
 */
function gh_the_icon( $name, $size = 20, $class = '' ) {
	echo gh_icon( $name, $size, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Render star icons.
 *
 * @param float $rating Rating value.
 * @param int   $count  Review count.
 * @return string
 */
function gh_stars( $rating = 0, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$html   = '<span class="stars" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'gadgethub' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$state = $i <= round( $rating ) ? ' is-filled' : '';
		$html .= '<span class="star' . $state . '">' . gh_icon( 'star', 14 ) . '</span>';
	}
	if ( $count ) {
		$html .= '<span class="count">(' . (int) $count . ')</span>';
	}
	$html .= '</span>';
	return $html;
}

/**
 * Product rating data with fallbacks for products without reviews.
 *
 * @param WC_Product $product Product.
 * @return array{rating:float,count:int}
 */
function gh_product_rating( $product ) {
	$rating = (float) $product->get_average_rating();
	$count  = (int) $product->get_review_count();
	return array( 'rating' => $rating, 'count' => $count );
}

/**
 * Brand label for a product.
 *
 * @param WC_Product|null $product Product.
 * @return string
 */
function gh_product_brand_name( $product = null ) {
	if ( ! $product instanceof WC_Product ) {
		global $product;
	}
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	$brand_id = (int) get_post_meta( $product->get_id(), '_gh_brand_id', true );
	if ( $brand_id ) {
		$name = get_the_title( $brand_id );
		if ( $name ) {
			return $name;
		}
	}
	$brand = $product->get_attribute( 'brand' );
	return $brand ? $brand : '';
}

/**
 * Brand archive/website link.
 *
 * @param WC_Product|null $product Product.
 * @return string
 */
function gh_product_brand_link( $product = null ) {
	if ( ! $product instanceof WC_Product ) {
		global $product;
	}
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	$brand_id = (int) get_post_meta( $product->get_id(), '_gh_brand_id', true );
	if ( $brand_id ) {
		return get_permalink( $brand_id );
	}
	return '';
}

/**
 * Get a product image URL, including a graceful placeholder.
 *
 * @param WC_Product|int $product Product or ID.
 * @param string         $size    Image size.
 * @return string
 */
function gh_product_image_url( $product, $size = 'gh-card' ) {
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( $product );
	}
	if ( ! $product ) {
		return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : '';
	}
	$image_id = $product->get_image_id();
	if ( $image_id ) {
		$url = wp_get_attachment_image_url( $image_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : get_template_directory_uri() . '/assets/images/placeholder.svg';
}

/**
 * Product card template.
 *
 * @param WC_Product|int $product Product.
 * @param array          $args    Extra options.
 */
function gh_product_card( $product, $args = array() ) {
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( $product );
	}
	if ( ! $product ) {
		return;
	}
	get_template_part( 'template-parts/product/card', null, wp_parse_args( $args, array( 'product' => $product ) ) );
}

/**
 * Product card class names.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function gh_product_card_classes( $product ) {
	$classes = array( 'product-card' );
	if ( ! $product->is_in_stock() ) {
		$classes[] = 'is-outofstock';
	}
	if ( $product->is_on_sale() ) {
		$classes[] = 'is-sale';
	}
	$sticky = get_post_meta( $product->get_id(), '_gh_home_slot', true );
	if ( $sticky ) {
		$classes[] = 'gh-slot';
	}
	return implode( ' ', $classes );
}

/**
 * Human stock label.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function gh_stock_label( $product ) {
	if ( ! $product->is_in_stock() ) {
		return __( 'Out of stock', 'gadgethub' );
	}
	$qty = $product->get_stock_quantity();
	if ( null !== $qty && $qty > 0 ) {
		return sprintf( _n( '%s in stock', '%s in stock', $qty, 'gadgethub' ), number_format_i18n( $qty ) );
	}
	return __( 'In stock', 'gadgethub' );
}

/**
 * Product image badge.
 *
 * @param WC_Product $product Product.
 * @return array{label:string,class:string}
 */
function gh_product_badge( $product ) {
	$custom = get_post_meta( $product->get_id(), '_gh_badge', true );
	if ( $custom ) {
		return array( 'label' => $custom, 'class' => 'badge--violet' );
	}
	if ( ! $product->is_in_stock() ) {
		return array( 'label' => __( 'Sold out', 'gadgethub' ), 'class' => 'badge--dark' );
	}
	if ( $product->is_on_sale() ) {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 ) {
			$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
			return array( 'label' => '-' . $percent . '%', 'class' => 'badge--sale' );
		}
		return array( 'label' => __( 'Sale', 'gadgethub' ), 'class' => 'badge--sale' );
	}
	$created = $product->get_date_created();
	if ( $created && $created->getTimestamp() > strtotime( '-45 days' ) ) {
		return array( 'label' => __( 'New', 'gadgethub' ), 'class' => 'badge--new' );
	}
	return array( 'label' => '', 'class' => '' );
}

/**
 * Shop URL.
 *
 * @return string
 */
function gh_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
}

/**
 * Category image URL.
 *
 * @param WP_Term $term Category term.
 * @param string  $size Image size.
 * @return string
 */
function gh_category_image_url( $term, $size = 'gh-card' ) {
	$thumb_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb_id ) {
		$url = wp_get_attachment_image_url( $thumb_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	$products = wc_get_products( array(
		'status'   => 'publish',
		'limit'    => 1,
		'category' => array( $term->slug ),
	) );
	if ( $products ) {
		return gh_product_image_url( $products[0], $size );
	}
	return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : '';
}

/**
 * Product category list with safe counts.
 *
 * @param int $limit Max terms.
 * @return WP_Term[]
 */
function gh_product_categories( $limit = 0 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return $limit ? array_slice( $terms, 0, $limit ) : $terms;
}

/**
 * Find a product by a home slot meta value.
 *
 * @param string $slot Slot key.
 * @return WC_Product|null
 */
function gh_product_by_slot( $slot ) {
	$products = wc_get_products( array(
		'status'     => 'publish',
		'limit'      => 1,
		'meta_query' => array(
			array(
				'key'   => '_gh_home_slot',
				'value' => $slot,
			),
		),
	) );
	return $products ? $products[0] : null;
}

/**
 * Related blog posts.
 *
 * @param int $limit Count.
 * @param int $exclude Exclude post ID.
 * @return WP_Post[]
 */
function gh_recent_posts( $limit = 3, $exclude = 0 ) {
	return get_posts( array(
		'post_type'      => 'post',
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'post__not_in'   => $exclude ? array( $exclude ) : array(),
	) );
}

/**
 * Calculate reading time.
 *
 * @param string $content Content.
 * @return int
 */
function gh_reading_time( $content = '' ) {
	$words = str_word_count( wp_strip_all_tags( $content ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Custom breadcrumb trail.
 *
 * @param array $args Optional overrides.
 */
function gh_breadcrumbs( $args = array() ) {
	if ( is_front_page() ) {
		return;
	}
	$shop_url  = gh_shop_url();
	$shop_name = __( 'Shop', 'gadgethub' );
	$items     = array( array( 'label' => __( 'Home', 'gadgethub' ), 'url' => home_url( '/' ) ) );

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$items[] = array( 'label' => $shop_name, 'url' => $shop_url );
		if ( is_product() ) {
			$terms = get_the_terms( get_the_ID(), 'product_cat' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$term = $terms[0];
				$items[] = array( 'label' => $term->name, 'url' => get_term_link( $term ) );
			}
			$items[] = array( 'label' => get_the_title(), 'url' => '' );
		} elseif ( is_product_category() || is_product_tag() ) {
			$term = get_queried_object();
			if ( $term ) {
				$items[] = array( 'label' => $term->name, 'url' => '' );
			}
		} elseif ( is_search() ) {
			$items[] = array( 'label' => __( 'Search results', 'gadgethub' ), 'url' => '' );
		}
	} elseif ( is_singular( 'post' ) ) {
		$items[] = array( 'label' => __( 'Blog', 'gadgethub' ), 'url' => get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) );
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_home() && ! is_front_page() ) {
		$items[] = array( 'label' => __( 'Blog', 'gadgethub' ), 'url' => '' );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => get_the_archive_title(), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'label' => sprintf( __( 'Search: %s', 'gadgethub' ), get_search_query() ), 'url' => '' );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => __( 'Page not found', 'gadgethub' ), 'url' => '' );
	} elseif ( is_page() ) {
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	}

	$items = apply_filters( 'gh_breadcrumbs', $items, $args );
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'gadgethub' ) . '">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		if ( $i === $last || empty( $item['url'] ) ) {
			echo '<span aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a><span class="sep">/</span>';
		}
	}
	echo '</nav>';
}

/**
 * Standard inner-page hero.
 *
 * @param array $args Hero options: eyebrow, title, subtitle, actions, class.
 */
function gh_page_hero( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'eyebrow'  => '',
		'title'    => get_the_title(),
		'subtitle' => '',
		'actions'  => '',
		'class'    => '',
		'crumbs'   => true,
	) );
	?>
	<section class="page-head <?php echo esc_attr( $args['class'] ); ?>">
		<div class="container">
			<?php if ( $args['crumbs'] ) : ?>
				<?php gh_breadcrumbs(); ?>
			<?php endif; ?>
			<div class="page-head-inner">
				<div class="page-head-copy">
					<?php if ( $args['eyebrow'] ) : ?>
						<span class="eyebrow eyebrow--violet"><?php echo esc_html( $args['eyebrow'] ); ?></span>
					<?php endif; ?>
					<h1><?php echo wp_kses_post( $args['title'] ); ?></h1>
					<?php if ( $args['subtitle'] ) : ?>
						<p><?php echo wp_kses_post( $args['subtitle'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $args['actions'] ) : ?>
					<div class="page-head-actions"><?php echo wp_kses_post( $args['actions'] ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<span class="page-head-orb" aria-hidden="true"></span>
	</section>
	<?php
}

/**
 * Fallback primary menu.
 */
function gh_primary_menu_fallback() {
	$items = array(
		home_url( '/' )       => __( 'Home', 'gadgethub' ),
		gh_shop_url()         => __( 'Shop', 'gadgethub' ),
		home_url( '/about/' ) => __( 'About', 'gadgethub' ),
		home_url( '/blog/' )  => __( 'Blog', 'gadgethub' ),
		home_url( '/contact/' ) => __( 'Contact', 'gadgethub' ),
	);
	echo '<div class="main-nav">';
	foreach ( $items as $url => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</div>';
}

/**
 * Fallback footer menu.
 *
 * @param string $group Group key.
 */
function gh_footer_menu_fallback( $group = 'shop' ) {
	$groups = array(
		'shop'    => array(
			gh_shop_url() => __( 'All products', 'gadgethub' ),
			home_url( '/product-category/smartphones/' ) => __( 'Smartphones', 'gadgethub' ),
			home_url( '/product-category/audio-gadgets/' ) => __( 'Audio gadgets', 'gadgethub' ),
			home_url( '/product-category/smartwatches/' ) => __( 'Smartwatches', 'gadgethub' ),
			home_url( '/product-category/computer-gadgets/' ) => __( 'Computer gadgets', 'gadgethub' ),
		),
		'help'    => array(
			home_url( '/contact/' ) => __( 'Contact support', 'gadgethub' ),
			home_url( '/shipping-returns/' ) => __( 'Shipping & returns', 'gadgethub' ),
			home_url( '/faqs/' ) => __( 'FAQs', 'gadgethub' ),
			home_url( '/my-account/orders/' ) => __( 'Track your order', 'gadgethub' ),
		),
		'company' => array(
			home_url( '/about/' ) => __( 'About GadgetHub', 'gadgethub' ),
			home_url( '/blog/' ) => __( 'Tech journal', 'gadgethub' ),
			home_url( '/privacy-policy/' ) => __( 'Privacy policy', 'gadgethub' ),
			home_url( '/terms-conditions/' ) => __( 'Terms & conditions', 'gadgethub' ),
		),
	);
	$items = $groups[ $group ] ?? $groups['shop'];
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Cart count for header.
 *
 * @return int
 */
function gh_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Numbered checkout steps.
 *
 * @param string $current cart|checkout|complete.
 */
function gh_checkout_steps( $current = 'cart' ) {
	$steps = array(
		'cart'     => array( __( 'Cart', 'gadgethub' ), function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ),
		'checkout' => array( __( 'Checkout', 'gadgethub' ), function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ) ),
		'complete' => array( __( 'Confirmation', 'gadgethub' ), '' ),
	);
	$order = array_keys( $steps );
	$index = array_search( $current, $order, true );
	echo '<ol class="gh-steps" aria-label="' . esc_attr__( 'Checkout progress', 'gadgethub' ) . '">';
	foreach ( $steps as $key => $step ) {
		$i = array_search( $key, $order, true );
		$state = $i < $index ? 'is-done' : ( $i === $index ? 'is-active' : '' );
		echo '<li class="' . esc_attr( $state ) . '">';
		echo '<span class="num">' . ( $i < $index ? gh_icon( 'check', 13 ) : ( $i + 1 ) ) . '</span>';
		if ( $step[1] && $i > $index ) {
			echo '<a href="' . esc_url( $step[1] ) . '">' . esc_html( $step[0] ) . '</a>';
		} else {
			echo '<span>' . esc_html( $step[0] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol>';
}

/**
 * Newsletter signup form.
 *
 * @param string $class Extra class.
 */
function gh_newsletter_form( $class = '' ) {
	?>
	<form class="newsletter-form gh-newsletter-form <?php echo esc_attr( $class ); ?>" data-gh-newsletter>
		<label class="screen-reader-text" for="gh-newsletter-email"><?php esc_html_e( 'Email address', 'gadgethub' ); ?></label>
		<input id="gh-newsletter-email" type="email" name="email" required placeholder="<?php esc_attr_e( 'Enter your email address', 'gadgethub' ); ?>" autocomplete="email">
		<button class="btn btn--ink" type="submit"><?php esc_html_e( 'Subscribe', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></button>
		<span class="form-status" role="status" aria-live="polite"></span>
	</form>
	<?php
}

/**
 * SVG logo mark.
 *
 * @param int $size Size.
 * @return string
 */
function gh_logo_mark( $size = 38 ) {
	return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 44 44" fill="none" aria-hidden="true"><rect width="44" height="44" rx="13" fill="currentColor"/><path d="M29.5 15.5A9.5 9.5 0 1 0 31 24h-8" stroke="white" stroke-width="3.4" stroke-linecap="round"/><circle cx="31.5" cy="30.5" r="2.5" fill="#A78BFA"/></svg>';
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Value.
 * @return string
 */
function gh_sanitize_checkbox( $value ) {
	return ( '1' === (string) $value || 'on' === (string) $value || true === $value ) ? '1' : '';
}

/**
 * Trimmed excerpt without markup.
 *
 * @param int    $words Word count.
 * @param string $more  More suffix.
 * @param int    $post_id Post ID.
 * @return string
 */
function gh_trimmed_excerpt( $words = 24, $more = '…', $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$text    = get_the_excerpt( $post_id );
	return wp_trim_words( wp_strip_all_tags( $text ), $words, $more );
}

/**
 * Get first gallery image ID (or featured) for hero art.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function gh_product_hero_image_id( $product ) {
	$gallery = $product->get_gallery_image_ids();
	return $gallery ? (int) $gallery[0] : (int) $product->get_image_id();
}
