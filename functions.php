<?php
/**
 * GadgetHub Theme bootstrap.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GH_VERSION', '1.0.0' );
define( 'GH_DIR', get_template_directory() );
define( 'GH_URI', get_template_directory_uri() );

require_once GH_DIR . '/inc/setup.php';
require_once GH_DIR . '/inc/enqueue.php';
require_once GH_DIR . '/inc/helpers.php';
require_once GH_DIR . '/inc/custom-post-types.php';
require_once GH_DIR . '/inc/custom-fields.php';
require_once GH_DIR . '/inc/forms.php';
require_once GH_DIR . '/inc/woocommerce.php';
require_once GH_DIR . '/inc/admin-reports.php';
