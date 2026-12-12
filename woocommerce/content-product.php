<?php
/**
 * Product content used by WooCommerce loops.
 *
 * @package GadgetHub
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

gh_product_card( $product );
