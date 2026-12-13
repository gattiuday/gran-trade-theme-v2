<?php
/**
 * Speed without touching photo quality.
 *
 * One theme CSS, one deferred theme JS (assistant loads on first open),
 * system fonts, one hero preload, and removal of WordPress front-end bloat
 * this site does not use. Deliberately does NOT deregister jQuery or block
 * styles and does not minify/combine: Super Cache, Sucuri and Autoptimize
 * keep doing their own jobs without fighting the theme.
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Defer the single theme script (footer + defer; no jQuery dependency). */
function grantrade_v2_defer_script( $tag, $handle ) {
	if ( 'grantrade-v2' === $handle && false === strpos( $tag, ' defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'grantrade_v2_defer_script', 10, 2 );

/** Preload exactly one image: the homepage hero, or a slab's main photo. */
function grantrade_v2_preload_hero() {
	$url = '';
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		$url = grantrade_v2_hero_image();
	} elseif ( function_exists( 'is_singular' ) && is_singular( 'gt_slab' ) ) {
		$url = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
	}
	if ( $url ) {
		printf( '<link rel="preload" as="image" fetchpriority="high" href="%s" />' . "\n", esc_url( $url ) );
	}
}
add_action( 'wp_head', 'grantrade_v2_preload_hero', 1 );

/**
 * Drop emoji, oEmbed discovery/embed script and legacy head links.
 * Content, feeds, REST, SEO plugin output and jQuery are left alone.
 */
function grantrade_v2_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'grantrade_v2_trim_head' );

function grantrade_v2_dequeue_embed() {
	if ( function_exists( 'wp_dequeue_script' ) ) {
		wp_dequeue_script( 'wp-embed' );
	}
}
add_action( 'wp_enqueue_scripts', 'grantrade_v2_dequeue_embed', 100 );

/** Catalog AJAX is public and cached server-side; let browsers/CDN keep it briefly. */
function grantrade_v2_catalog_cache_header() {
	if ( isset( $_REQUEST['action'] ) && 'grantrade_get_catalog' === $_REQUEST['action'] && ! headers_sent() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public read.
		header( 'Cache-Control: public, max-age=300, stale-while-revalidate=3600' );
	}
}
add_action( 'admin_init', 'grantrade_v2_catalog_cache_header' );
