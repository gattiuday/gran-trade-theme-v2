<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gt_c = grantrade_v2_contact();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<meta name="color-scheme" content="light" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="gt-skip" href="#gt-main"><?php esc_html_e( 'Skip to content', 'grantrade' ); ?></a>
<div class="gt-topbar"><div class="gt-wrap gt-topbar-in">
	<span><?php echo esc_html( $gt_c['addr1'] . ' · ' . $gt_c['addr2'] ); ?></span>
	<a href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a>
</div></div>
<header class="gt-header"><div class="gt-wrap gt-header-in">
	<?php grantrade_v2_logo(); ?>
	<nav class="gt-nav" id="gt-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'grantrade' ); ?>">
		<?php grantrade_v2_nav_menu( 'primary', 'gt-nav-links', 'grantrade_fallback_menu' ); ?>
	</nav>
	<div class="gt-header-actions">
		<button type="button" class="gt-textbtn" data-gt-open-saved><?php esc_html_e( 'Saved', 'grantrade' ); ?> <span class="gt-count" data-gt-saved-count hidden>0</span></button>
		<a class="gt-btn gt-btn-small gt-hide-mobile" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Browse slabs', 'grantrade' ); ?></a>
		<button type="button" class="gt-menu-btn" data-gt-menu aria-expanded="false" aria-controls="gt-nav" aria-label="<?php esc_attr_e( 'Menu', 'grantrade' ); ?>"><span></span><span></span><span></span></button>
	</div>
</div></header>
<main id="gt-main">
