<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_q = get_search_query();
$gt_slabs = $gt_q ? grantrade_v2_filter_catalog( array( 'q' => $gt_q ) ) : array();
?>
<section class="gt-section"><div class="gt-wrap">
	<h1><?php echo esc_html( sprintf( __( 'Search: %s', 'grantrade' ), $gt_q ) ); ?></h1>
	<?php get_search_form(); ?>
	<?php if ( $gt_slabs ) : ?><div class="gt-grid" style="margin-top:2rem"><?php foreach ( array_slice( $gt_slabs, 0, 24 ) as $gt_s ) { grantrade_v2_render_card( $gt_s ); } ?></div>
	<?php else : ?><p class="gt-muted"><?php esc_html_e( 'No slabs matched. Try a family, colour or lot number.', 'grantrade' ); ?></p><?php endif; ?>
</div></section>
<?php get_footer();
