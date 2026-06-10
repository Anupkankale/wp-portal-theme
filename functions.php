<?php
/**
 * anup-theme functions and definitions
 *
 * @package anup-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 1. Enqueue styles + scripts
require_once get_template_directory() . '/inc/enqueue.php';

// 2. Register navigation menus
require_once get_template_directory() . '/inc/menus.php';

// 3. Register custom roles
require_once get_template_directory() . '/inc/roles.php';

// 4. Register Custom Post Types
require_once get_template_directory() . '/inc/cpts.php';

// 5. Create custom DB tables
require_once get_template_directory() . '/inc/tables.php';

// 6. Portal access gates
require_once get_template_directory() . '/inc/portal-gate.php';

// 7. REST API endpoints
require_once get_template_directory() . '/inc/rest-api.php';

// 8. Razorpay webhook
require_once get_template_directory() . '/inc/razorpay.php';

// 9. Admin Stock Customizations
require_once get_template_directory() . '/inc/admin-stocks.php';

/**
 * Basic theme setup
 */
function anup_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'anup_theme_setup' );
