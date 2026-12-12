<?php
/**
 * Store overview and reporting screens.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Top-level GadgetHub admin menu.
 */
function gh_admin_menu() {
	add_menu_page(
		__( 'GadgetHub Store', 'gadgethub' ),
		__( 'GadgetHub', 'gadgethub' ),
		'manage_options',
		'gadgethub',
		'gh_render_admin_dashboard',
		'dashicons-store',
		3
	);

	add_submenu_page(
		'gadgethub',
		__( 'Store overview', 'gadgethub' ),
		__( 'Overview', 'gadgethub' ),
		'manage_options',
		'gadgethub',
		'gh_render_admin_dashboard'
	);
}
add_action( 'admin_menu', 'gh_admin_menu', 9 );

/**
 * Period sales statistics from real WooCommerce orders.
 *
 * @param int $days Days back (0 = today).
 * @return array
 */
function gh_period_stats( $days = 30 ) {
	$statuses = array_keys( wc_get_order_statuses() );
	$paid     = wc_get_is_paid_statuses();
	$args     = array(
		'limit'   => -1,
		'status'  => $statuses,
		'type'    => 'shop_order',
		'orderby' => 'date',
		'order'   => 'DESC',
	);
	if ( $days > 0 ) {
		$args['date_created'] = '>=' . gmdate( 'Y-m-d', strtotime( '-' . ( $days - 1 ) . ' days', current_time( 'timestamp' ) ) );
	} else {
		$args['date_created'] = current_time( 'Y-m-d' );
	}

	$orders        = wc_get_orders( $args );
	$revenue       = 0;
	$paid_revenue  = 0;
	$count         = count( $orders );
	$paid_count    = 0;
	$tax           = 0;
	$shipping      = 0;
	foreach ( $orders as $order ) {
		$total   = (float) $order->get_total();
		$revenue += $total;
		$tax     += (float) $order->get_total_tax();
		$shipping+= (float) $order->get_shipping_total();
		if ( $order->has_status( $paid ) ) {
			$paid_revenue += $total;
			$paid_count++;
		}
	}
	return array(
		'orders'       => $count,
		'paid_orders'  => $paid_count,
		'revenue'      => $revenue,
		'paid_revenue' => $paid_revenue,
		'tax'          => $tax,
		'shipping'     => $shipping,
		'aov'          => $count ? $revenue / $count : 0,
	);
}

/**
 * Top-selling products from paid orders.
 *
 * @param int $days Days back.
 * @param int $limit Limit.
 * @return array
 */
function gh_top_products( $days = 30, $limit = 5 ) {
	$orders = wc_get_orders( array(
		'limit'        => -1,
		'status'       => wc_get_is_paid_statuses(),
		'date_created' => '>=' . gmdate( 'Y-m-d', strtotime( '-' . ( $days - 1 ) . ' days', current_time( 'timestamp' ) ) ),
	) );
	$products = array();
	foreach ( $orders as $order ) {
		foreach ( $order->get_items() as $item ) {
			$id = $item->get_product_id();
			if ( ! isset( $products[ $id ] ) ) {
				$products[ $id ] = array( 'qty' => 0, 'total' => 0 );
			}
			$products[ $id ]['qty']   += $item->get_quantity();
			$products[ $id ]['total'] += (float) $item->get_total();
		}
	}
	uasort( $products, function( $a, $b ) {
		return $b['qty'] <=> $a['qty'];
	} );
	$products = array_slice( $products, 0, $limit, true );
	$result   = array();
	foreach ( $products as $id => $data ) {
		$product = wc_get_product( $id );
		if ( ! $product ) {
			continue;
		}
		$result[] = array(
			'product' => $product,
			'qty'     => $data['qty'],
			'total'   => $data['total'],
		);
	}
	return $result;
}

/**
 * Daily revenue for the sparkline/bar chart.
 *
 * @param int $days Days.
 * @return array
 */
function gh_daily_sales( $days = 7 ) {
	$series = array();
	for ( $i = $days - 1; $i >= 0; $i-- ) {
		$date  = gmdate( 'Y-m-d', strtotime( '-' . $i . ' days', current_time( 'timestamp' ) ) );
		$start = $date . ' 00:00:00';
		$end   = $date . ' 23:59:59';
		$orders = wc_get_orders( array(
			'limit'        => -1,
			'status'       => wc_get_is_paid_statuses(),
			'date_created' => $start . '...' . $end,
		) );
		$total = 0;
		foreach ( $orders as $order ) {
			$total += (float) $order->get_total();
		}
		$series[] = array(
			'date'  => $date,
			'label' => date_i18n( 'D', strtotime( $date ) ),
			'total' => $total,
		);
	}
	return $series;
}

/**
 * Admin overview screen.
 */
function gh_render_admin_dashboard() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'gadgethub' ) );
	}

	$today  = gh_period_stats( 0 );
	$week   = gh_period_stats( 7 );
	$month  = gh_period_stats( 30 );
	$top    = gh_top_products( 30, 5 );
	$series = gh_daily_sales( 7 );
	$max    = max( 1, max( array_column( $series, 'total' ) ) );
	$pending = wc_get_orders( array( 'status' => 'pending', 'limit' => -1, 'return' => 'ids' ) );
	$processing = wc_get_orders( array( 'status' => 'processing', 'limit' => -1, 'return' => 'ids' ) );
	$recent = wc_get_orders( array( 'limit' => 6, 'orderby' => 'date', 'order' => 'DESC' ) );
	$low_stock = wc_get_products( array( 'limit' => -1, 'stock_status' => 'instock' ) );
	$low_stock = array_filter( $low_stock, function( $product ) {
		$qty = $product->get_stock_quantity();
		return null !== $qty && $qty <= (int) gh_option( 'low_stock_threshold', 5 );
	} );
	$customers = count_users();
	?>
	<div class="wrap gh-admin-wrap">
		<div class="gh-admin-hero">
			<div>
				<span class="gh-admin-eyebrow"><?php esc_html_e( 'GadgetHub control room', 'gadgethub' ); ?></span>
				<h1><?php esc_html_e( 'Store overview', 'gadgethub' ); ?></h1>
				<p><?php esc_html_e( 'A live snapshot of sales, customers and inventory pulled directly from WooCommerce. For deeper analysis, open the native WooCommerce reports.', 'gadgethub' ); ?></p>
			</div>
			<div class="gh-admin-hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/overview' ) ); ?>"><?php esc_html_e( 'WooCommerce analytics', 'gadgethub' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>"><?php esc_html_e( 'Manage orders', 'gadgethub' ); ?></a>
			</div>
		</div>

		<div class="gh-kpi-grid">
			<article class="gh-kpi">
				<span><?php esc_html_e( 'Revenue · last 30 days', 'gadgethub' ); ?></span>
				<strong><?php echo wp_kses_post( wc_price( $month['paid_revenue'] ) ); ?></strong>
				<small><?php echo esc_html( sprintf( __( '%d paid orders', 'gadgethub' ), $month['paid_orders'] ) ); ?></small>
			</article>
			<article class="gh-kpi">
				<span><?php esc_html_e( 'Orders · last 30 days', 'gadgethub' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $month['orders'] ) ); ?></strong>
				<small><?php echo esc_html( sprintf( __( '%d pending · %d processing', 'gadgethub' ), count( $pending ), count( $processing ) ) ); ?></small>
			</article>
			<article class="gh-kpi">
				<span><?php esc_html_e( 'Average order value', 'gadgethub' ); ?></span>
				<strong><?php echo wp_kses_post( wc_price( $month['aov'] ) ); ?></strong>
				<small><?php echo esc_html__( 'Across all 30-day orders', 'gadgethub' ); ?></small>
			</article>
			<article class="gh-kpi">
				<span><?php esc_html_e( 'Customers', 'gadgethub' ); ?></span>
				<strong><?php echo esc_html( number_format_i18n( $customers['total_users'] ) ); ?></strong>
				<small><?php echo esc_html( sprintf( __( '%d low-stock products', 'gadgethub' ), count( $low_stock ) ) ); ?></small>
			</article>
		</div>

		<div class="gh-admin-grid">
			<section class="gh-admin-panel gh-span-2">
				<div class="gh-panel-head"><h2><?php esc_html_e( 'Revenue · last 7 days', 'gadgethub' ); ?></h2><span class="gh-pill"><?php echo wp_kses_post( wc_price( array_sum( array_column( $series, 'total' ) ) ) ); ?></span></div>
				<div class="gh-chart">
					<?php foreach ( $series as $point ) : ?>
						<div class="gh-chart-col">
							<span class="gh-chart-value"><?php echo wp_kses_post( wc_price( $point['total'], array( 'decimals' => 0 ) ) ); ?></span>
							<div class="gh-chart-track"><span style="height:<?php echo esc_attr( max( 4, round( ( $point['total'] / $max ) * 100 ) ) ); ?>%"></span></div>
							<small><?php echo esc_html( $point['label'] ); ?></small>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="gh-admin-panel">
				<div class="gh-panel-head"><h2><?php esc_html_e( 'Today at a glance', 'gadgethub' ); ?></h2></div>
				<ul class="gh-stat-list">
					<li><span><?php esc_html_e( 'Sales today', 'gadgethub' ); ?></span><strong><?php echo wp_kses_post( wc_price( $today['paid_revenue'] ) ); ?></strong></li>
					<li><span><?php esc_html_e( 'Orders today', 'gadgethub' ); ?></span><strong><?php echo esc_html( $today['orders'] ); ?></strong></li>
					<li><span><?php esc_html_e( 'Tax collected · 30d', 'gadgethub' ); ?></span><strong><?php echo wp_kses_post( wc_price( $month['tax'] ) ); ?></strong></li>
					<li><span><?php esc_html_e( 'Shipping collected · 30d', 'gadgethub' ); ?></span><strong><?php echo wp_kses_post( wc_price( $month['shipping'] ) ); ?></strong></li>
					<li><span><?php esc_html_e( 'Unread inbox messages', 'gadgethub' ); ?></span><strong><?php echo esc_html( gh_unread_message_count() ); ?></strong></li>
				</ul>
			</section>
		</div>

		<div class="gh-admin-grid">
			<section class="gh-admin-panel gh-span-2">
				<div class="gh-panel-head"><h2><?php esc_html_e( 'Top products · 30 days', 'gadgethub' ); ?></h2><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/products' ) ); ?>"><?php esc_html_e( 'Open report', 'gadgethub' ); ?></a></div>
				<?php if ( ! $top ) : ?>
					<p><?php esc_html_e( 'No paid product sales yet. Seed or place an order to populate this report.', 'gadgethub' ); ?></p>
				<?php else : ?>
					<table class="widefat striped gh-top-products">
						<thead><tr><th><?php esc_html_e( 'Product', 'gadgethub' ); ?></th><th><?php esc_html_e( 'Units', 'gadgethub' ); ?></th><th><?php esc_html_e( 'Net sales', 'gadgethub' ); ?></th><th></th></tr></thead>
						<tbody>
							<?php foreach ( $top as $row ) : ?>
								<tr>
									<td><div class="gh-product-cell"><?php echo $row['product']->get_image( 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><div><strong><?php echo esc_html( $row['product']->get_name() ); ?></strong><span><?php echo esc_html( $row['product']->get_sku() ); ?></span></div></div></td>
									<td><?php echo esc_html( $row['qty'] ); ?></td>
									<td><?php echo wp_kses_post( wc_price( $row['total'] ) ); ?></td>
									<td><a href="<?php echo esc_url( get_edit_post_link( $row['product']->get_id() ) ); ?>"><?php esc_html_e( 'Edit', 'gadgethub' ); ?></a></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</section>

			<section class="gh-admin-panel">
				<div class="gh-panel-head"><h2><?php esc_html_e( 'Recent orders', 'gadgethub' ); ?></h2><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders' ) ); ?>"><?php esc_html_e( 'All orders', 'gadgethub' ); ?></a></div>
				<div class="gh-recent-orders">
					<?php foreach ( $recent as $order ) : ?>
						<a class="gh-recent-order" href="<?php echo esc_url( $order->get_edit_order_url() ); ?>">
							<div><strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong><span><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?></span></div>
							<div><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong><span class="gh-status gh-status--<?php echo esc_attr( $order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span></div>
						</a>
					<?php endforeach; ?>
					<?php if ( ! $recent ) : ?>
						<p><?php esc_html_e( 'No orders yet.', 'gadgethub' ); ?></p>
					<?php endif; ?>
				</div>
			</section>
		</div>

		<div class="gh-admin-links">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/revenue' ) ); ?>"><?php esc_html_e( 'Revenue report', 'gadgethub' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/orders' ) ); ?>"><?php esc_html_e( 'Orders report', 'gadgethub' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/categories' ) ); ?>"><?php esc_html_e( 'Category report', 'gadgethub' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/coupons' ) ); ?>"><?php esc_html_e( 'Coupon report', 'gadgethub' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=gadgethub-inbox' ) ); ?>"><?php esc_html_e( 'Store inbox', 'gadgethub' ); ?></a>
		</div>
	</div>
	<?php
}

/**
 * Admin menu bubble for unread messages.
 */
function gh_admin_menu_bubble() {
	global $menu;
	$count = gh_unread_message_count();
	if ( ! $count ) {
		return;
	}
	foreach ( $menu as $index => $item ) {
		if ( isset( $item[2] ) && 'gadgethub' === $item[2] ) {
			$menu[ $index ][0] .= ' <span class="update-plugins count-' . (int) $count . '"><span class="update-count">' . (int) $count . '</span></span>';
		}
	}
}
add_action( 'admin_menu', 'gh_admin_menu_bubble', 99 );

/**
 * Dashboard widget.
 */
function gh_register_dashboard_widget() {
	wp_add_dashboard_widget( 'gh_store_snapshot', __( 'GadgetHub Store snapshot', 'gadgethub' ), 'gh_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'gh_register_dashboard_widget' );

/**
 * Widget output.
 */
function gh_dashboard_widget() {
	$month = gh_period_stats( 30 );
	$recent = wc_get_orders( array( 'limit' => 4 ) );
	echo '<div class="gh-dash-widget">';
	echo '<p><strong>' . wp_kses_post( wc_price( $month['paid_revenue'] ) ) . '</strong> ' . esc_html__( 'in paid revenue over the last 30 days from', 'gadgethub' ) . ' <strong>' . esc_html( $month['paid_orders'] ) . '</strong> ' . esc_html__( 'orders.', 'gadgethub' ) . '</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=gadgethub' ) ) . '">' . esc_html__( 'Open store overview', 'gadgethub' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=wc-admin&path=/analytics/overview' ) ) . '">' . esc_html__( 'WooCommerce reports', 'gadgethub' ) . '</a></p>';
	if ( $recent ) {
		echo '<ul class="gh-dash-recent">';
		foreach ( $recent as $order ) {
			echo '<li><a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a> ' . esc_html( $order->get_formatted_billing_full_name() ) . ' — ' . wp_kses_post( $order->get_formatted_order_total() ) . '</li>';
		}
		echo '</ul>';
	}
	echo '</div>';
}
