<?php
/**
 * WooCommerce integration.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove WooCommerce's default wrappers and loop markup. The theme renders
 * product archives and single products with purpose-built templates.
 */
function gh_woocommerce_setup() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_before_shop_loop', 'wc_print_notices', 10 );
	remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
}
add_action( 'after_setup_theme', 'gh_woocommerce_setup', 20 );

/**
 * Products per page and columns.
 *
 * @return int
 */
function gh_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'gh_products_per_page', 20 );

/**
 * Four-column shop grid.
 *
 * @return int
 */
function gh_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'gh_loop_columns' );

/**
 * Related products: 4 columns / 4 items.
 *
 * @param array $args Related args.
 * @return array
 */
function gh_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'gh_related_products_args' );

/**
 * Keep the header cart count fresh for AJAX add-to-cart.
 *
 * @param array $fragments Cart fragments.
 * @return array
 */
function gh_cart_count_fragment( $fragments ) {
	$count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['.gh-cart-count'] = '<span class="gh-cart-count">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'gh_cart_count_fragment' );

/**
 * Friendly empty-cart message.
 *
 * @return string
 */
function gh_empty_cart_message() {
	return '<div class="gh-empty-cart"><span class="gh-empty-cart__icon">' . gh_icon( 'cart', 36 ) . '</span><h2>' . esc_html__( 'Your cart is feeling light', 'gadgethub' ) . '</h2><p>' . esc_html__( 'Explore the latest phones, audio and smart gear — your next favourite gadget is waiting.', 'gadgethub' ) . '</p><a class="btn btn--violet" href="' . esc_url( gh_shop_url() ) . '">' . esc_html__( 'Start shopping', 'gadgethub' ) . gh_icon( 'arrow-right', 16 ) . '</a></div>';
}
add_filter( 'wc_empty_cart_message', 'gh_empty_cart_message' );

/**
 * Shop filtering: sale and stock toggles.
 *
 * WooCommerce handles category, attribute and price filtering natively. These
 * two lightweight toggles are added via the product query action.
 *
 * @param WP_Query $query Product query.
 */
function gh_product_query_filters( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$meta_query = (array) $query->get( 'meta_query' );

	if ( isset( $_GET['on_sale'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['on_sale'] ) ) ) {
		$sale_ids = wc_get_product_ids_on_sale();
		$sale_ids = $sale_ids ? $sale_ids : array( 0 );
		$existing = (array) $query->get( 'post__in' );
		$query->set( 'post__in', $existing ? array_intersect( $existing, $sale_ids ) : $sale_ids );
	}

	if ( isset( $_GET['in_stock'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['in_stock'] ) ) ) {
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
	}

	if ( $meta_query ) {
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'woocommerce_product_query', 'gh_product_query_filters' );

/**
 * Convenience URL builder for shop filters.
 *
 * @param array $add    Query args to set.
 * @param array $remove Query args to remove.
 * @return string
 */
function gh_shop_filter_url( $add = array(), $remove = array() ) {
	$base = is_product_category() || is_product_tag() ? get_term_link( get_queried_object() ) : gh_shop_url();
	if ( is_wp_error( $base ) ) {
		$base = gh_shop_url();
	}
	$args = array();
	foreach ( $_GET as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $key, array( 'orderby', 'paged', 'product-page' ), true ) ) {
			continue;
		}
		$args[ sanitize_key( $key ) ] = sanitize_text_field( wp_unslash( $value ) );
	}
	foreach ( $remove as $key ) {
		unset( $args[ $key ] );
	}
	$args = array_merge( $args, $add );
	return add_query_arg( $args, $base );
}

/**
 * Is a shop filter active?
 *
 * @param string $key Query key.
 * @return bool
 */
function gh_filter_active( $key ) {
	return isset( $_GET[ $key ] ) && '' !== $_GET[ $key ]; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * Catalog ordering options with clearer labels.
 *
 * @param array $options Options.
 * @return array
 */
function gh_catalog_orderby_options( $options ) {
	return array(
		'menu_order' => __( 'Featured', 'gadgethub' ),
		'popularity' => __( 'Most popular', 'gadgethub' ),
		'rating'     => __( 'Top rated', 'gadgethub' ),
		'date'       => __( 'Newest first', 'gadgethub' ),
		'price'      => __( 'Price: low to high', 'gadgethub' ),
		'price-desc' => __( 'Price: high to low', 'gadgethub' ),
	);
}
add_filter( 'woocommerce_catalog_orderby', 'gh_catalog_orderby_options' );

/**
 * Custom checkout field labels and placeholders.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function gh_checkout_fields( $fields ) {
	$placeholders = array(
		'billing_first_name' => __( 'Maria', 'gadgethub' ),
		'billing_last_name'  => __( 'Santos', 'gadgethub' ),
		'billing_company'    => __( 'Company (optional)', 'gadgethub' ),
		'billing_address_1'  => __( 'House number and street', 'gadgethub' ),
		'billing_address_2'  => __( 'Apartment, suite, unit (optional)', 'gadgethub' ),
		'billing_city'       => __( 'City or municipality', 'gadgethub' ),
		'billing_postcode'   => __( 'ZIP code', 'gadgethub' ),
		'billing_phone'      => __( 'Mobile number', 'gadgethub' ),
		'billing_email'      => __( 'you@example.com', 'gadgethub' ),
		'order_comments'     => __( 'Landmark, gate code, preferred delivery time…', 'gadgethub' ),
	);
	foreach ( $placeholders as $key => $placeholder ) {
		if ( isset( $fields['billing'][ $key ] ) ) {
			$fields['billing'][ $key ]['placeholder'] = $placeholder;
		}
		if ( isset( $fields['shipping'][ $key ] ) ) {
			$fields['shipping'][ $key ]['placeholder'] = $placeholder;
		}
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required'] = true;
		$fields['billing']['billing_phone']['priority'] = 24;
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['priority'] = 25;
	}
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label'] = __( 'Delivery instructions', 'gadgethub' );
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'gh_checkout_fields' );

/**
 * Remove the shipping phone field (billing phone is enough for PH delivery).
 *
 * @param array $fields Shipping fields.
 * @return array
 */
function gh_checkout_shipping_fields( $fields ) {
	unset( $fields['shipping_phone'] );
	return $fields;
}
add_filter( 'woocommerce_shipping_fields', 'gh_checkout_shipping_fields' );

/**
 * Add an estimated delivery note to the cart and checkout.
 */
function gh_delivery_notice() {
	$cutoff = gh_store_meta( 'order_cutoff', '2:00 PM' );
	echo '<div class="gh-delivery-note">' . gh_icon( 'truck', 20 ) . '<span>' . sprintf( esc_html__( 'Order before %s for same-day dispatch. Free shipping over %s.', 'gadgethub' ), esc_html( $cutoff ), wp_kses_post( wc_price( (float) gh_option( 'free_shipping_threshold', 5000 ) ) ) ) . '</span></div>';
}
add_action( 'woocommerce_before_cart', 'gh_delivery_notice', 5 );
add_action( 'woocommerce_before_checkout_form', 'gh_delivery_notice', 5 );

/**
 * My Account: invoices endpoint.
 */
function gh_account_invoices_endpoint() {
	add_rewrite_endpoint( 'invoices', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'gh_account_invoices_endpoint' );

/**
 * Invoices menu item.
 *
 * @param array $items Account menu.
 * @return array
 */
function gh_account_menu_invoices( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['invoices'] = __( 'Invoices', 'gadgethub' );
		}
	}
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'gh_account_menu_invoices' );

/**
 * Add invoice endpoint title.
 *
 * @param string $title Title.
 * @param string $endpoint Endpoint.
 * @return string
 */
function gh_account_endpoint_title( $title, $endpoint ) {
	if ( 'invoices' === $endpoint ) {
		return __( 'Invoices', 'gadgethub' );
	}
	return $title;
}
add_filter( 'woocommerce_endpoint_invoices_title', 'gh_account_endpoint_title', 10, 2 );

/**
 * Render the invoices endpoint.
 */
function gh_render_invoices_endpoint() {
	if ( ! is_user_logged_in() ) {
		echo '<p>' . esc_html__( 'Please log in to view your invoices.', 'gadgethub' ) . '</p>';
		return;
	}

	$invoice_id = isset( $_GET['invoice'] ) ? absint( $_GET['invoice'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$customer_id = get_current_user_id();

	if ( $invoice_id ) {
		$order = wc_get_order( $invoice_id );
		if ( ! $order || ( (int) $order->get_customer_id() !== $customer_id && ! current_user_can( 'manage_woocommerce' ) ) ) {
			echo '<div class="woocommerce-info">' . esc_html__( 'That invoice could not be found in your account.', 'gadgethub' ) . '</div>';
			return;
		}
		gh_render_invoice( $order );
		return;
	}

	$orders = wc_get_orders( array(
		'customer' => $customer_id,
		'limit'    => -1,
		'orderby'  => 'date',
		'order'    => 'DESC',
		'status'   => array_keys( wc_get_order_statuses() ),
	) );

	echo '<div class="gh-invoice-list-head"><div><h2>' . esc_html__( 'Your invoices', 'gadgethub' ) . '</h2><p>' . esc_html__( 'Every completed or processing order includes a printable invoice.', 'gadgethub' ) . '</p></div><a class="btn btn--ghost btn--sm" href="' . esc_url( wc_get_endpoint_url( 'orders' ) ) . '">' . esc_html__( 'All orders', 'gadgethub' ) . '</a></div>';

	if ( ! $orders ) {
		echo '<div class="gh-empty-cart"><span class="gh-empty-cart__icon">' . gh_icon( 'package', 34 ) . '</span><h2>' . esc_html__( 'No invoices yet', 'gadgethub' ) . '</h2><p>' . esc_html__( 'Your invoices will appear here once you place an order.', 'gadgethub' ) . '</p><a class="btn btn--violet" href="' . esc_url( gh_shop_url() ) . '">' . esc_html__( 'Browse gadgets', 'gadgethub' ) . '</a></div>';
		return;
	}
	?>
	<div class="gh-table-wrap">
		<table class="gh-table gh-invoice-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Invoice', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Date', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Order', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Total', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Status', 'gadgethub' ); ?></th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $orders as $order ) : ?>
					<tr>
						<td data-title="<?php esc_attr_e( 'Invoice', 'gadgethub' ); ?>"><strong>GH-<?php echo esc_html( $order->get_order_number() ); ?></strong></td>
						<td data-title="<?php esc_attr_e( 'Date', 'gadgethub' ); ?>"><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'M j, Y' ) ); ?></td>
						<td data-title="<?php esc_attr_e( 'Order', 'gadgethub' ); ?>"><a href="<?php echo esc_url( $order->get_view_order_url() ); ?>">#<?php echo esc_html( $order->get_order_number() ); ?></a></td>
						<td data-title="<?php esc_attr_e( 'Total', 'gadgethub' ); ?>"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
						<td data-title="<?php esc_attr_e( 'Status', 'gadgethub' ); ?>"><span class="gh-status gh-status--<?php echo esc_attr( $order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span></td>
						<td><a class="gh-invoice-link" href="<?php echo esc_url( add_query_arg( 'invoice', $order->get_id(), wc_get_endpoint_url( 'invoices' ) ) ); ?>"><?php esc_html_e( 'View invoice', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}
add_action( 'woocommerce_account_invoices_endpoint', 'gh_render_invoices_endpoint' );

/**
 * Printable invoice.
 *
 * @param WC_Order $order Order.
 */
function gh_render_invoice( $order ) {
	$store   = gh_get_store_info();
	$address = gh_store_meta( 'address', "123 Innovation Avenue\nDavao City, 8000 Philippines" );
	$email   = gh_store_meta( 'email', get_option( 'admin_email' ) );
	$phone   = gh_store_meta( 'phone', '+63 917 555 0142' );
	$back    = wc_get_endpoint_url( 'invoices' );
	?>
	<div class="gh-invoice-toolbar no-print">
		<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $back ); ?>"><?php gh_the_icon( 'arrow-left', 15 ); ?><?php esc_html_e( 'All invoices', 'gadgethub' ); ?></a>
		<div>
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'Order details', 'gadgethub' ); ?></a>
			<button class="btn btn--violet btn--sm" type="button" onclick="window.print()"><?php gh_the_icon( 'print', 15 ); ?><?php esc_html_e( 'Print invoice', 'gadgethub' ); ?></button>
		</div>
	</div>

	<div class="gh-invoice" id="gh-invoice">
		<header class="gh-invoice-head">
			<div class="gh-invoice-brand">
				<span class="gh-invoice-mark"><?php echo gh_logo_mark( 44 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div>
					<strong><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub Store' ); ?></strong>
					<span><?php echo esc_html( $store ? get_the_title( $store ) : __( 'GadgetHub Store', 'gadgethub' ) ); ?></span>
				</div>
			</div>
			<div class="gh-invoice-title">
				<span><?php esc_html_e( 'Invoice', 'gadgethub' ); ?></span>
				<h2>GH-<?php echo esc_html( $order->get_order_number() ); ?></h2>
				<p><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'F j, Y' ) ); ?></p>
			</div>
		</header>

		<div class="gh-invoice-addresses">
			<div>
				<span class="gh-invoice-label"><?php esc_html_e( 'From', 'gadgethub' ); ?></span>
				<strong><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub Store' ); ?></strong>
				<p><?php echo nl2br( esc_html( $address ) ); ?><br><?php echo esc_html( $phone ); ?><br><?php echo esc_html( $email ); ?></p>
			</div>
			<div>
				<span class="gh-invoice-label"><?php esc_html_e( 'Bill to', 'gadgethub' ); ?></span>
				<strong><?php echo esc_html( trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ) ); ?></strong>
				<p>
					<?php echo wp_kses_post( $order->get_formatted_billing_address() ); ?><br>
					<?php echo esc_html( $order->get_billing_email() ); ?><br>
					<?php echo esc_html( $order->get_billing_phone() ); ?>
				</p>
			</div>
			<div>
				<span class="gh-invoice-label"><?php esc_html_e( 'Payment', 'gadgethub' ); ?></span>
				<strong><?php echo esc_html( $order->get_payment_method_title() ?: __( 'Manual payment', 'gadgethub' ) ); ?></strong>
				<p><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?><br><?php echo esc_html__( 'Currency', 'gadgethub' ) . ': ' . esc_html( $order->get_currency() ); ?></p>
			</div>
		</div>

		<table class="gh-invoice-items">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Item', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'SKU', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Qty', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Price', 'gadgethub' ); ?></th>
					<th><?php esc_html_e( 'Total', 'gadgethub' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $order->get_items() as $item ) : ?>
					<tr>
						<td><?php echo esc_html( $item->get_name() ); ?><?php echo $item->get_variation_id() ? '<small>' . esc_html( wc_get_formatted_variation( wc_get_product( $item->get_product_id() ), true, false ) ) . '</small>' : ''; ?></td>
						<td><?php echo esc_html( $item->get_product() ? $item->get_product()->get_sku() : '—' ); ?></td>
						<td><?php echo esc_html( $item->get_quantity() ); ?></td>
						<td><?php echo wp_kses_post( wc_price( $item->get_subtotal() / max( 1, $item->get_quantity() ), array( 'currency' => $order->get_currency() ) ) ); ?></td>
						<td><?php echo wp_kses_post( wc_price( $item->get_total(), array( 'currency' => $order->get_currency() ) ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
					<tr class="<?php echo esc_attr( $key ); ?>">
						<th colspan="4"><?php echo wp_kses_post( $total['label'] ); ?></th>
						<td><?php echo wp_kses_post( $total['value'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tfoot>
		</table>

		<div class="gh-invoice-foot">
			<p><?php esc_html_e( 'Thank you for shopping with GadgetHub. Questions? Reply to this invoice or contact our support team.', 'gadgethub' ); ?></p>
			<span><?php echo esc_html( get_bloginfo( 'url' ) ); ?></span>
		</div>
	</div>
	<?php
}

/**
 * "Print invoice" link on the customer order screen.
 *
 * @param WC_Order $order Order.
 */
function gh_order_invoice_link( $order ) {
	if ( ! $order instanceof WC_Order || ! is_user_logged_in() ) {
		return;
	}
	$url = add_query_arg( 'invoice', $order->get_id(), wc_get_endpoint_url( 'invoices' ) );
	echo '<p class="gh-order-invoice"><a class="btn btn--ghost btn--sm" href="' . esc_url( $url ) . '">' . gh_icon( 'print', 15 ) . esc_html__( 'View printable invoice', 'gadgethub' ) . '</a></p>';
}
add_action( 'woocommerce_order_details_after_order_table', 'gh_order_invoice_link', 20 );

/**
 * Admin invoice meta box on both legacy and HPOS order screens.
 */
function gh_add_order_invoice_meta_box() {
	$screens = array( 'shop_order', 'woocommerce_page_wc-orders' );
	foreach ( $screens as $screen ) {
		add_meta_box(
			'gh_order_invoice_box',
			__( 'GadgetHub invoice', 'gadgethub' ),
			'gh_order_invoice_meta_box',
			$screen,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'gh_add_order_invoice_meta_box' );

/**
 * Invoice admin box content.
 *
 * @param WC_Order|WP_Post $order_or_post Order or post.
 */
function gh_order_invoice_meta_box( $order_or_post ) {
	$order = $order_or_post instanceof WC_Order ? $order_or_post : wc_get_order( $order_or_post->ID );
	if ( ! $order ) {
		return;
	}
	$customer_id = $order->get_customer_id();
	$url = $customer_id ? add_query_arg( 'invoice', $order->get_id(), wc_get_endpoint_url( 'invoices', '', wc_get_page_permalink( 'myaccount' ) ) ) : '';
	if ( $url ) {
		echo '<p><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( $url ) . '">' . esc_html__( 'Open customer invoice', 'gadgethub' ) . '</a></p>';
	}
	echo '<p class="description">' . esc_html__( 'The customer invoice is available from the customer account and includes an ownership check. Payment data shown here is limited to the sandbox card brand and last four digits.', 'gadgethub' ) . '</p>';
	$last4 = $order->get_meta( '_gh_card_last4' );
	if ( $last4 ) {
		echo '<p><strong>' . esc_html__( 'Card', 'gadgethub' ) . ':</strong> ' . esc_html( $order->get_meta( '_gh_card_brand' ) . ' ···· ' . $last4 ) . '</p>';
	}
}

/**
 * Add invoice button in the orders list actions.
 *
 * @param array    $actions Order actions.
 * @param WC_Order $order   Order.
 * @return array
 */
function gh_order_actions_invoice( $actions, $order ) {
	if ( $order->get_customer_id() ) {
		$actions['gh_invoice'] = array(
			'url'  => add_query_arg( 'invoice', $order->get_id(), wc_get_endpoint_url( 'invoices', '', wc_get_page_permalink( 'myaccount' ) ) ),
			'name' => __( 'Invoice', 'gadgethub' ),
		);
	}
	return $actions;
}
add_filter( 'woocommerce_my_account_my_orders_actions', 'gh_order_actions_invoice', 10, 2 );

/**
 * Add a phone icon and customer-friendly date format on account orders.
 */
function gh_account_order_status_class( $status ) {
	return 'gh-status gh-status--' . sanitize_html_class( $status );
}

/**
 * Show a confirmation-friendly thank-you note.
 */
function gh_thankyou_note() {
	echo '<div class="gh-thankyou-banner">' . gh_icon( 'check', 24 ) . '<div><strong>' . esc_html__( 'Order confirmed!', 'gadgethub' ) . '</strong><span>' . esc_html__( 'We sent a receipt to your email. Track packing and delivery updates from your account.', 'gadgethub' ) . '</span></div><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) . 'orders/' ) . '">' . esc_html__( 'Track order', 'gadgethub' ) . gh_icon( 'arrow-right', 15 ) . '</a></div>';
}
add_action( 'woocommerce_thankyou', 'gh_thankyou_note', 5 );

/**
 * Remove the default "Related products" heading duplication when rendering.
 */
function gh_related_products_heading( $heading ) {
	return __( 'You may also like', 'gadgethub' );
}
add_filter( 'woocommerce_product_related_products_heading', 'gh_related_products_heading' );

/**
 * Add a useful stock message on the product page.
 */
function gh_stock_message() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$qty = $product->get_stock_quantity();
	if ( $product->is_in_stock() && null !== $qty && $qty <= (int) gh_option( 'low_stock_threshold', 5 ) ) {
		echo '<p class="gh-low-stock">' . gh_icon( 'zap', 15 ) . sprintf( esc_html__( 'Only %s left — order soon.', 'gadgethub' ), esc_html( $qty ) ) . '</p>';
	}
}
add_action( 'woocommerce_before_add_to_cart_form', 'gh_stock_message' );

/**
 * Custom "Proceed to checkout" button in the cart totals.
 */
function gh_proceed_to_checkout_button() {
	printf(
		'<a href="%s" class="checkout-button button alt wc-forward btn btn--violet btn--block">%s%s</a>',
		esc_url( wc_get_checkout_url() ),
		esc_html__( 'Proceed to checkout', 'gadgethub' ),
		gh_icon( 'arrow-right', 16 )
	);
}
remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
add_action( 'woocommerce_proceed_to_checkout', 'gh_proceed_to_checkout_button', 20 );

/**
 * Friendlier place-order button label.
 *
 * @return string
 */
function gh_order_button_text() {
	return __( 'Place order securely', 'gadgethub' );
}
add_filter( 'woocommerce_order_button_text', 'gh_order_button_text' );

/**
 * Checkout coupon toggle message.
 *
 * @param string $message Default message.
 * @return string
 */
function gh_checkout_coupon_message( $message ) {
	return esc_html__( 'Have a voucher code?', 'gadgethub' ) . ' <a href="#" class="showcoupon">' . esc_html__( 'Add it here', 'gadgethub' ) . '</a>';
}
add_filter( 'woocommerce_checkout_coupon_message', 'gh_checkout_coupon_message' );

/**
 * Ensure WooCommerce pages use the theme's page modules.
 */
function gh_woo_page_class( $classes ) {
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$classes[] = 'gh-account-page';
	}
	return $classes;
}
add_filter( 'body_class', 'gh_woo_page_class' );
