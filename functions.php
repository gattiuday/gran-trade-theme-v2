<?php
/**
 * Gran Trade Theme V2 bootstrap.
 * Keep GRANTRADE_VERSION and the style.css Version header in sync on every
 * CSS/JS change (cache-busting for WP Super Cache / Sucuri / Autoptimize).
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GRANTRADE_VERSION', '2.2.0' );

require_once get_template_directory() . '/inc/security.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup-and-cpt.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/ajax-inquiry.php';
require_once get_template_directory() . '/inc/page-editor.php';
require_once get_template_directory() . '/inc/admin-slabs.php';
require_once get_template_directory() . '/inc/ai-assistant.php';
require_once get_template_directory() . '/inc/performance.php';

/** Front-end assets: one CSS, one vanilla JS (no jQuery), properly enqueued. */
function grantrade_v2_enqueue() {
	$uri = get_template_directory_uri();
	// System font stacks (see theme.css): zero font requests, zero blocking.
	wp_enqueue_style( 'grantrade-v2', $uri . '/assets/css/theme.css', array(), GRANTRADE_VERSION );
	wp_enqueue_script( 'grantrade-v2', $uri . '/assets/js/theme.js', array(), GRANTRADE_VERSION, true );
	$ai = grantrade_v2_ai_settings();
	wp_localize_script( 'grantrade-v2', 'GT_V2', array(
		'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
		'aiNonce'      => wp_create_nonce( 'gt_v2_ai_nonce' ),
		'aiEnabled'    => (bool) $ai['enabled'],
		'contactUrl'   => grantrade_get_page_url( 'contact' ),
		'collectionsUrl' => grantrade_get_page_url( 'collections' ),
		'aiScript'     => $uri . '/assets/js/ai.js?ver=' . GRANTRADE_VERSION,
		'toolsScript'  => $uri . '/assets/js/tools.js?ver=' . GRANTRADE_VERSION,
	) );
}
add_action( 'wp_enqueue_scripts', 'grantrade_v2_enqueue' );

/** Admin assets only on Gran Trade screens (never restyle other plugins). */
function grantrade_v2_admin_enqueue( $hook ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$type   = $screen ? (string) $screen->post_type : '';
	if ( ! in_array( $type, array( 'page', 'gt_slab', 'gt_inquiry' ), true ) && false === strpos( (string) $hook, 'gt-v2' ) ) {
		return;
	}
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'grantrade-admin-css', $uri . '/inc/admin-assets/admin.css', array(), GRANTRADE_VERSION );
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && in_array( $type, array( 'page', 'gt_slab' ), true ) ) {
		wp_enqueue_media();
	}
	wp_enqueue_script( 'grantrade-admin-js', $uri . '/inc/admin-assets/admin.js', array( 'jquery' ), GRANTRADE_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'grantrade_v2_admin_enqueue' );

function grantrade_v2_body_class( $classes ) {
	$classes[] = 'gt-v2';
	return $classes;
}
add_filter( 'body_class', 'grantrade_v2_body_class' );

/** Title-case nav is a design rule; labels themselves stay as staff set them. */
function grantrade_fallback_menu() {
	$items = array(
		'home' => __( 'Home', 'grantrade' ), 'about' => __( 'About Us', 'grantrade' ),
		'collections' => __( 'Collections', 'grantrade' ), 'showroom' => __( 'Showroom', 'grantrade' ),
		'contact' => __( 'Contact Us', 'grantrade' ),
	);
	echo '<ul class="gt-nav-links">';
	foreach ( $items as $slug => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( grantrade_get_page_url( $slug ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
