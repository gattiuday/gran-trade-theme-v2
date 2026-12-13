<?php
/** Template Name: Slab Inspection (legacy links -> real slab or Collections)
 * @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gt_key = '';
foreach ( array( 'id', 'stone', 'slab' ) as $gt_k ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! empty( $_GET[ $gt_k ] ) ) { $gt_key = sanitize_title( wp_unslash( $_GET[ $gt_k ] ) ); break; }
}
if ( $gt_key ) {
	$gt_post = get_page_by_path( $gt_key, OBJECT, 'gt_slab' );
	if ( $gt_post ) { wp_safe_redirect( get_permalink( $gt_post ), 301 ); exit; }
}
wp_safe_redirect( grantrade_get_page_url( 'collections' ), 302 );
exit;
