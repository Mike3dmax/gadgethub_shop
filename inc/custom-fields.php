<?php
/**
 * Native custom fields and meta boxes.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for the custom content types.
 *
 * @return array
 */
function gh_meta_field_groups() {
	$groups = array(
		'brand' => array(
			'title'  => __( 'Brand details', 'gadgethub' ),
			'fields' => array(
				'tagline' => array( 'label' => __( 'Tagline', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Think different. Live better.' ),
				'website' => array( 'label' => __( 'Website URL', 'gadgethub' ), 'type' => 'url', 'placeholder' => 'https://example.com' ),
				'country' => array( 'label' => __( 'Country of origin', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'United States' ),
				'founded' => array( 'label' => __( 'Founded', 'gadgethub' ), 'type' => 'number', 'placeholder' => '1976' ),
				'featured' => array( 'label' => __( 'Feature in homepage brand strip', 'gadgethub' ), 'type' => 'checkbox' ),
			),
		),
		'testimonial' => array(
			'title'  => __( 'Customer details', 'gadgethub' ),
			'fields' => array(
				'customer_name' => array( 'label' => __( 'Customer name', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Maria Santos' ),
				'role'          => array( 'label' => __( 'Role or location', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Product designer · Davao City' ),
				'rating'        => array( 'label' => __( 'Rating', 'gadgethub' ), 'type' => 'select', 'options' => array( '5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star' ), 'default' => '5' ),
				'product'       => array( 'label' => __( 'Product purchased', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'iPhone 15' ),
				'verified'      => array( 'label' => __( 'Verified purchase', 'gadgethub' ), 'type' => 'checkbox', 'default' => '1' ),
			),
		),
		'banner' => array(
			'title'  => __( 'Promotional banner settings', 'gadgethub' ),
			'fields' => array(
				'subtitle'    => array( 'label' => __( 'Subtitle', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'This week only' ),
				'badge'       => array( 'label' => __( 'Badge text', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'SAVE 30%' ),
				'button_text' => array( 'label' => __( 'Button text', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Shop now' ),
				'button_url'  => array( 'label' => __( 'Button URL', 'gadgethub' ), 'type' => 'url', 'placeholder' => '/product/sony-wh-1000xm5/' ),
				'placement'   => array( 'label' => __( 'Placement', 'gadgethub' ), 'type' => 'select', 'options' => array( 'home_promo' => 'Homepage — promo row', 'home_hero' => 'Homepage — hero', 'utility' => 'Utility bar' ), 'default' => 'home_promo' ),
				'theme'       => array( 'label' => __( 'Card theme', 'gadgethub' ), 'type' => 'select', 'options' => array( 'violet' => 'Violet', 'blue' => 'Blue', 'dark' => 'Dark', 'light' => 'Light' ), 'default' => 'violet' ),
				'price_note'  => array( 'label' => __( 'Price / offer note', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'From ₱4,990' ),
			),
		),
		'service' => array(
			'title'  => __( 'Service details', 'gadgethub' ),
			'fields' => array(
				'summary' => array( 'label' => __( 'Short summary', 'gadgethub' ), 'type' => 'textarea' ),
				'icon'    => array( 'label' => __( 'Icon key', 'gadgethub' ), 'type' => 'select', 'options' => array(
					'truck' => 'Delivery truck',
					'shield' => 'Shield',
					'refresh' => 'Returns',
					'headset' => 'Support headset',
					'credit-card' => 'Card payment',
					'zap' => 'Fast / lightning',
					'gift' => 'Gift',
					'package' => 'Package',
					'wallet' => 'Wallet',
				), 'default' => 'truck' ),
				'metric' => array( 'label' => __( 'Highlight metric', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Free over ₱5,000' ),
				'url'    => array( 'label' => __( 'Learn more URL', 'gadgethub' ), 'type' => 'url' ),
			),
		),
		'store_info' => array(
			'title'  => __( 'Store contact & operations', 'gadgethub' ),
			'fields' => array(
				'address'   => array( 'label' => __( 'Street address', 'gadgethub' ), 'type' => 'textarea', 'placeholder' => "123 Innovation Avenue\nDavao City, 8000 Philippines" ),
				'phone'     => array( 'label' => __( 'Phone', 'gadgethub' ), 'type' => 'text', 'placeholder' => '+63 917 555 0142' ),
				'email'     => array( 'label' => __( 'Support email', 'gadgethub' ), 'type' => 'email', 'placeholder' => 'hello@gadgethub.test' ),
				'hours'     => array( 'label' => __( 'Store hours', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Mon–Sat · 9:00 AM – 7:00 PM' ),
				'map_url'   => array( 'label' => __( 'Google Maps URL', 'gadgethub' ), 'type' => 'url' ),
				'facebook'  => array( 'label' => __( 'Facebook URL', 'gadgethub' ), 'type' => 'url' ),
				'instagram' => array( 'label' => __( 'Instagram URL', 'gadgethub' ), 'type' => 'url' ),
				'tiktok'    => array( 'label' => __( 'TikTok URL', 'gadgethub' ), 'type' => 'url' ),
				'youtube'   => array( 'label' => __( 'YouTube URL', 'gadgethub' ), 'type' => 'url' ),
				'whatsapp'  => array( 'label' => __( 'WhatsApp number', 'gadgethub' ), 'type' => 'text', 'placeholder' => '639175550142' ),
				'promo_text'=> array( 'label' => __( 'Utility bar message', 'gadgethub' ), 'type' => 'text', 'default' => 'Free shipping over ₱5,000 · 30-day easy returns' ),
				'free_shipping_threshold' => array( 'label' => __( 'Free shipping threshold (₱)', 'gadgethub' ), 'type' => 'number', 'default' => '5000' ),
				'low_stock_threshold'     => array( 'label' => __( 'Low stock threshold', 'gadgethub' ), 'type' => 'number', 'default' => '5' ),
				'order_cutoff' => array( 'label' => __( 'Same-day dispatch cutoff', 'gadgethub' ), 'type' => 'text', 'default' => '2:00 PM' ),
			),
		),
		'page' => array(
			'title'  => __( 'Page hero', 'gadgethub' ),
			'fields' => array(
				'hero_eyebrow'  => array( 'label' => __( 'Eyebrow label', 'gadgethub' ), 'type' => 'text', 'placeholder' => 'Our story' ),
				'hero_subtitle' => array( 'label' => __( 'Hero subtitle', 'gadgethub' ), 'type' => 'textarea' ),
				'hide_hero'     => array( 'label' => __( 'Hide the page hero', 'gadgethub' ), 'type' => 'checkbox' ),
			),
		),
	);
	return apply_filters( 'gh_meta_field_groups', $groups );
}

/**
 * Register custom post meta for REST and sanitization.
 */
function gh_register_meta() {
	foreach ( gh_meta_field_groups() as $post_type => $group ) {
		foreach ( $group['fields'] as $key => $field ) {
			register_post_meta( $post_type, '_gh_' . $key, array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => function( $value ) use ( $field ) {
					return gh_sanitize_field( $value, $field );
				},
				'auth_callback'     => function() {
					return current_user_can( 'edit_posts' );
				},
			) );
		}
	}
}
add_action( 'init', 'gh_register_meta' );

/**
 * Sanitize a field by type.
 *
 * @param mixed $value Raw value.
 * @param array $field Field schema.
 * @return string
 */
function gh_sanitize_field( $value, $field ) {
	$type = $field['type'] ?? 'text';
	switch ( $type ) {
		case 'url':
			return esc_url_raw( (string) $value );
		case 'email':
			return sanitize_email( (string) $value );
		case 'number':
			return is_numeric( $value ) ? (string) ( 0 + $value ) : '';
		case 'checkbox':
			return gh_sanitize_checkbox( $value );
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'select':
			$allowed = array_map( 'strval', array_keys( $field['options'] ?? array() ) );
			return in_array( (string) $value, $allowed, true ) ? sanitize_key( (string) $value ) : '';
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Add meta boxes.
 */
function gh_add_meta_boxes() {
	foreach ( gh_meta_field_groups() as $post_type => $group ) {
		add_meta_box(
			'gh_meta_' . $post_type,
			$group['title'],
			'gh_render_meta_box',
			$post_type,
			'normal',
			'high',
			array( 'post_type' => $post_type, 'group' => $group )
		);
	}

	add_meta_box( 'gh_product_brand', __( 'GadgetHub product settings', 'gadgethub' ), 'gh_render_product_meta_box', 'product', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'gh_add_meta_boxes' );

/**
 * Render the field group meta box.
 *
 * @param WP_Post $post Post object.
 * @param array   $box  Meta box args.
 */
function gh_render_meta_box( $post, $box ) {
	$group = $box['args']['group'] ?? array();
	wp_nonce_field( 'gh_save_meta', 'gh_meta_nonce' );
	echo '<div class="gh-meta-grid">';
	foreach ( $group['fields'] ?? array() as $key => $field ) {
		$meta_key = '_gh_' . $key;
		$value    = get_post_meta( $post->ID, $meta_key, true );
		if ( '' === $value && isset( $field['default'] ) ) {
			$value = $field['default'];
		}
		$id = 'gh_' . $key;
		echo '<div class="gh-meta-field gh-meta-field--' . esc_attr( $field['type'] ) . '">';
		if ( 'checkbox' !== $field['type'] ) {
			echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
		}
		$name = 'gh_meta[' . esc_attr( $key ) . ']';
		$type = $field['type'];
		if ( 'textarea' === $type ) {
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="4" placeholder="' . esc_attr( $field['placeholder'] ?? '' ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'select' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $field['options'] as $option_value => $label ) {
				echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( (string) $value, (string) $option_value, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'checkbox' === $type ) {
			echo '<label class="gh-check"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( '1', (string) $value, false ) . '> ' . esc_html( $field['label'] ) . '</label>';
		} else {
			$step = 'number' === $type ? ' step="any"' : '';
			echo '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $field['placeholder'] ?? '' ) . '"' . $step . '>';
		}
		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div>';
	echo '<p class="gh-meta-help">' . esc_html__( 'Fields marked with defaults are saved as post meta and are available in the REST API.', 'gadgethub' ) . '</p>';
}

/**
 * Product side meta box.
 *
 * @param WP_Post $post Product post.
 */
function gh_render_product_meta_box( $post ) {
	wp_nonce_field( 'gh_save_product_meta', 'gh_product_meta_nonce' );

	$brands = get_posts( array(
		'post_type'      => 'brand',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );
	$brand_id = (int) get_post_meta( $post->ID, '_gh_brand_id', true );
	$badge    = get_post_meta( $post->ID, '_gh_badge', true );
	$slot     = get_post_meta( $post->ID, '_gh_home_slot', true );

	echo '<p><label for="gh_brand_id"><strong>' . esc_html__( 'Brand', 'gadgethub' ) . '</strong></label></p>';
	echo '<select id="gh_brand_id" name="gh_product_brand" style="width:100%">';
	echo '<option value="0">' . esc_html__( 'No linked brand', 'gadgethub' ) . '</option>';
	foreach ( $brands as $brand ) {
		echo '<option value="' . esc_attr( $brand->ID ) . '" ' . selected( $brand_id, $brand->ID, false ) . '>' . esc_html( $brand->post_title ) . '</option>';
	}
	echo '</select>';

	echo '<p style="margin-top:14px"><label for="gh_badge"><strong>' . esc_html__( 'Badge text', 'gadgethub' ) . '</strong></label>';
	echo '<input id="gh_badge" name="gh_badge" type="text" value="' . esc_attr( $badge ) . '" style="width:100%" placeholder="New, Exclusive…"></p>';

	echo '<p><label for="gh_home_slot"><strong>' . esc_html__( 'Homepage slot', 'gadgethub' ) . '</strong></label>';
	echo '<select id="gh_home_slot" name="gh_home_slot" style="width:100%">';
	$slots = array(
		''        => __( 'None', 'gadgethub' ),
		'hero'    => __( 'Hero — main', 'gadgethub' ),
		'side1'   => __( 'Hero — side 1', 'gadgethub' ),
		'side2'   => __( 'Hero — side 2', 'gadgethub' ),
		'tile1'   => __( 'Hero — tile 1', 'gadgethub' ),
		'tile2'   => __( 'Hero — tile 2', 'gadgethub' ),
		'tile3'   => __( 'Hero — tile 3', 'gadgethub' ),
		'compact1'=> __( 'Just for you — 1', 'gadgethub' ),
		'compact2'=> __( 'Just for you — 2', 'gadgethub' ),
		'compact3'=> __( 'Just for you — 3', 'gadgethub' ),
		'compact4'=> __( 'Just for you — 4', 'gadgethub' ),
	);
	foreach ( $slots as $value => $label ) {
		echo '<option value="' . esc_attr( $value ) . '" ' . selected( $slot, $value, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p class="description">' . esc_html__( 'Slots control where this product appears on the homepage. The brand link also powers the brand archive.', 'gadgethub' ) . '</p>';
}

/**
 * Save custom fields.
 *
 * @param int $post_id Post ID.
 */
function gh_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	$groups = gh_meta_field_groups();
	$post_type = get_post_type( $post_id );

	if ( isset( $_POST['gh_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gh_meta_nonce'] ) ), 'gh_save_meta' ) ) {
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$raw = isset( $_POST['gh_meta'] ) && is_array( $_POST['gh_meta'] ) ? wp_unslash( $_POST['gh_meta'] ) : array();
		if ( isset( $groups[ $post_type ] ) ) {
			foreach ( $groups[ $post_type ]['fields'] as $key => $field ) {
				$value = $raw[ $key ] ?? '';
				$value = gh_sanitize_field( $value, $field );
				if ( '' !== $value || 'checkbox' === $field['type'] ) {
					update_post_meta( $post_id, '_gh_' . $key, $value );
				} else {
					delete_post_meta( $post_id, '_gh_' . $key );
				}
			}
		}
	}

	if ( 'product' === $post_type && isset( $_POST['gh_product_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gh_product_meta_nonce'] ) ), 'gh_save_product_meta' ) ) {
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$brand = isset( $_POST['gh_product_brand'] ) ? absint( $_POST['gh_product_brand'] ) : 0;
		$badge = isset( $_POST['gh_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['gh_badge'] ) ) : '';
		$slot  = isset( $_POST['gh_home_slot'] ) ? sanitize_key( wp_unslash( $_POST['gh_home_slot'] ) ) : '';
		$allowed_slots = array( '', 'hero', 'side1', 'side2', 'tile1', 'tile2', 'tile3', 'compact1', 'compact2', 'compact3', 'compact4' );
		if ( $brand ) {
			update_post_meta( $post_id, '_gh_brand_id', $brand );
		} else {
			delete_post_meta( $post_id, '_gh_brand_id' );
		}
		if ( $badge ) {
			update_post_meta( $post_id, '_gh_badge', $badge );
		} else {
			delete_post_meta( $post_id, '_gh_badge' );
		}
		if ( in_array( $slot, $allowed_slots, true ) ) {
			update_post_meta( $post_id, '_gh_home_slot', $slot );
		}
	}
}
add_action( 'save_post', 'gh_save_meta' );

/**
 * Show a notice when more than one store profile exists.
 */
function gh_store_info_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'store_info' !== $screen->post_type ) {
		return;
	}
	$count = wp_count_posts( 'store_info' )->publish ?? 0;
	if ( $screen->base === 'edit' && (int) $count > 1 ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Only the earliest published Store Information record is used on the front end. Archive the extras to avoid confusion.', 'gadgethub' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'gh_store_info_notice' );

/**
 * Admin styles for the meta boxes.
 */
function gh_meta_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'brand', 'testimonial', 'banner', 'service', 'store_info', 'page', 'product' ), true ) ) {
		return;
	}
	?>
	<style>
		.gh-meta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 24px}
		.gh-meta-field label{display:block;font-weight:600;margin-bottom:6px;color:#111827}
		.gh-meta-field input[type=text],.gh-meta-field input[type=url],.gh-meta-field input[type=email],.gh-meta-field input[type=number],.gh-meta-field textarea,.gh-meta-field select{width:100%;border:1px solid #d1d5db;border-radius:6px;padding:7px 10px;background:#fff}
		.gh-meta-field--textarea{grid-column:1/-1}
		.gh-meta-field--checkbox{display:flex;align-items:center}
		.gh-check{display:flex!important;align-items:center;gap:8px;font-weight:500!important}
		.gh-meta-help{color:#6b7280;margin-top:14px}
	</style>
	<?php
}
add_action( 'admin_head', 'gh_meta_admin_styles' );
