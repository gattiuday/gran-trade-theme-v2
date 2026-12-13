<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gt_c      = grantrade_v2_contact();
$gt_counts = grantrade_v2_family_counts();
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
	<span class="gt-topbar-note"><?php esc_html_e( 'Wholesale slabs · walk the yard, no appointment needed', 'grantrade' ); ?></span>
	<a href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a>
</div></div>
<header class="gt-header"><div class="gt-wrap gt-header-in">
	<?php grantrade_v2_logo(); ?>
	<nav class="gt-nav" id="gt-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'grantrade' ); ?>">
		<details class="gt-mega" data-gt-dropdown>
			<summary><?php esc_html_e( 'Materials', 'grantrade' ); ?></summary>
			<div class="gt-mega-panel">
				<div class="gt-mega-intro">
					<p class="gt-eyebrow"><?php esc_html_e( 'Shop by material', 'grantrade' ); ?></p>
					<p class="gt-mega-title"><?php esc_html_e( 'Eight families, one yard.', 'grantrade' ); ?></p>
					<a class="gt-arrow" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'View every slab', 'grantrade' ); ?> &rarr;</a>
				</div>
				<ul class="gt-mega-links">
					<?php foreach ( grantrade_v2_live_families() as $gt_slug => $gt_label ) : ?>
					<li><a href="<?php echo esc_url( add_query_arg( 'category', $gt_slug, $gt_c['collections'] ) ); ?>">
						<strong><?php echo esc_html( $gt_label ); ?></strong>
						<?php if ( ! empty( $gt_counts[ $gt_slug ] ) ) : ?><small><?php echo esc_html( sprintf( __( '%s slabs', 'grantrade' ), number_format_i18n( $gt_counts[ $gt_slug ] ) ) ); ?></small><?php endif; ?>
					</a></li>
					<?php endforeach; ?>
				</ul>
				<img class="gt-mega-img" src="<?php echo esc_url( grantrade_v2_family_fallback_image( 'quartzite' ) ); ?>" alt="" width="1200" height="896" loading="lazy" decoding="async" />
			</div>
		</details>
		<?php grantrade_v2_nav_menu( 'primary', 'gt-nav-links', 'grantrade_fallback_menu' ); ?>
	</nav>
	<div class="gt-header-actions">
		<details class="gt-searchbox" data-gt-dropdown>
			<summary aria-label="<?php esc_attr_e( 'Search slabs', 'grantrade' ); ?>">
				<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
				<span class="gt-hide-mobile"><?php esc_html_e( 'Search', 'grantrade' ); ?></span>
			</summary>
			<div class="gt-search-panel"><div class="gt-wrap">
				<form class="gt-hero-search gt-header-search" action="<?php echo esc_url( $gt_c['collections'] ); ?>" method="get" role="search">
					<label class="gt-sr" for="gt-header-q"><?php esc_html_e( 'Search slabs', 'grantrade' ); ?></label>
					<input id="gt-header-q" name="q" placeholder="<?php esc_attr_e( 'Stone name, lot number or GT number…', 'grantrade' ); ?>" />
					<button class="gt-btn" type="submit"><?php esc_html_e( 'Search the yard', 'grantrade' ); ?></button>
				</form>
			</div></div>
		</details>
		<button type="button" class="gt-textbtn" data-gt-open-saved><?php esc_html_e( 'Saved', 'grantrade' ); ?> <span class="gt-count" data-gt-saved-count hidden>0</span></button>
		<a class="gt-btn gt-btn-small gt-hide-mobile" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Browse slabs', 'grantrade' ); ?></a>
		<button type="button" class="gt-menu-btn" data-gt-menu aria-expanded="false" aria-controls="gt-nav" aria-label="<?php esc_attr_e( 'Menu', 'grantrade' ); ?>"><span></span><span></span><span></span></button>
	</div>
</div></header>
<main id="gt-main">
