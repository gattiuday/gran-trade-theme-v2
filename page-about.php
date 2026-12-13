<?php
/** Template Name: About Us
 * @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_c = grantrade_v2_contact();
$gt_page_id = (int) get_queried_object_id();
$gt_img = grantrade_get_page_image_url( $gt_page_id, '_gt_page_image1', '' );
if ( ! $gt_img || '/' === substr( $gt_img, -1 ) ) { $gt_img = grantrade_v2_family_image( 'quartzite' ); }
?>
<section class="gt-pagehead"><div class="gt-wrap">
	<p class="gt-eyebrow"><?php esc_html_e( 'About Gran Trade', 'grantrade' ); ?></p>
	<h1><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_page_heading', 'Premier surfaces since 2003' ) ); ?></h1>
</div></section>
<section class="gt-section gt-section-tight"><div class="gt-wrap gt-split">
	<div>
		<p class="gt-lead"><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_page_lead', 'Gran Trade imports natural quartzite, fine marble, durable granite and engineered quartz, plus tile, soapstone, semi precious stone and monuments — stocked and ready at our Carlstadt, New Jersey warehouse for fabricators, designers and the trade.' ) ); ?></p>
		<p><?php echo esc_html( $gt_c['addr1'] . ' · ' . $gt_c['addr2'] ); ?><br />
		<a href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a> · <a href="mailto:<?php echo esc_attr( $gt_c['email'] ); ?>"><?php echo esc_html( $gt_c['email'] ); ?></a></p>
		<p class="gt-muted"><?php echo esc_html( $gt_c['hours'] ); ?></p>
		<div class="gt-actions"><a class="gt-btn" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Browse slabs', 'grantrade' ); ?></a>
		<a class="gt-btn gt-btn-ghost-dark" href="<?php echo esc_url( $gt_c['contact'] ); ?>"><?php esc_html_e( 'Contact the yard', 'grantrade' ); ?></a></div>
	</div>
	<img class="gt-split-img" src="<?php echo esc_url( $gt_img ); ?>" alt="" width="1200" height="896" loading="lazy" decoding="async" />
</div></section>
<?php get_footer();
