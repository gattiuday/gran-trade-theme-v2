<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_c = grantrade_v2_contact();
?>
<section class="gt-section"><div class="gt-wrap gt-narrow gt-empty">
	<p class="gt-eyebrow">404</p><h1><?php esc_html_e( 'That slab is not here', 'grantrade' ); ?></h1>
	<p class="gt-muted"><?php esc_html_e( 'The page may have moved. The catalog is still all here.', 'grantrade' ); ?></p>
	<a class="gt-btn" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Browse slabs', 'grantrade' ); ?></a>
</div></section>
<?php get_footer();
