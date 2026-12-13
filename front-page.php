<?php
/**
 * Homepage. Real catalog photography, one yard section only
 * (fixes the V1 duplicate "Come walk the slab yard").
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_c       = grantrade_v2_contact();
$gt_page_id = (int) get_option( 'page_on_front' );
$gt_catalog = grantrade_v2_catalog();
$gt_counts  = grantrade_v2_family_counts();
$gt_total   = count( $gt_catalog );
$gt_hero = grantrade_v2_hero_image();
$gt_title = grantrade_get_option( 'gt_hero_title', 'The slab is the statement.' );
$gt_lead  = grantrade_get_option( 'gt_hero_lead', 'A premier distributor of architectural stones. Gran Trade imports natural quartzite, fine marble, durable granite, and engineered quartz from trusted quarries worldwide, stocked and ready at our Carlstadt, New Jersey warehouse.' );
$gt_new   = array_slice( grantrade_v2_filter_catalog( array( 'sort' => 'newest' ) ), 0, 8 );
?>
<section class="gt-hero">
	<div class="gt-hero-media"><img src="<?php echo esc_url( $gt_hero ); ?>" alt="" width="1200" height="896" fetchpriority="high" decoding="async" /></div>
	<div class="gt-wrap gt-hero-in">
		<p class="gt-eyebrow gt-eyebrow-light"><?php echo esc_html( grantrade_get_option( 'gt_hero_tag', 'Wholesale Warehouse & Slab Display · Carlstadt, NJ' ) ); ?></p>
		<h1><?php echo esc_html( $gt_title ); ?></h1>
		<p class="gt-hero-lead"><?php echo esc_html( $gt_lead ); ?></p>
		<form class="gt-hero-search" action="<?php echo esc_url( $gt_c['collections'] ); ?>" method="get" role="search">
			<label class="gt-sr" for="gt-hero-q"><?php esc_html_e( 'Search slabs', 'grantrade' ); ?></label>
			<input id="gt-hero-q" name="q" placeholder="<?php esc_attr_e( 'Search stone, lot or GT number…', 'grantrade' ); ?>" />
			<button class="gt-btn" type="submit"><?php esc_html_e( 'Search', 'grantrade' ); ?></button>
		</form>
		<dl class="gt-metrics">
			<div><dt><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric1_val', '20+' ) ); ?></dt><dd><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric1_lbl', 'Years importing stone' ) ); ?></dd></div>
			<div><dt><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric2_val', '1,000+' ) ); ?></dt><dd><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric2_lbl', 'Trade customers served' ) ); ?></dd></div>
			<?php if ( $gt_total ) : ?><div><dt><?php echo esc_html( number_format_i18n( $gt_total ) ); ?></dt><dd><?php esc_html_e( 'Slabs in the catalog', 'grantrade' ); ?></dd></div><?php endif; ?>
		</dl>
	</div>
</section>

<section class="gt-section"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow"><?php esc_html_e( 'Collections', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Eight families, one yard', 'grantrade' ); ?></h2></div>
		<a class="gt-arrow" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'View all slabs', 'grantrade' ); ?> &rarr;</a>
	</div>
	<div class="gt-family-grid">
		<?php foreach ( grantrade_v2_live_families() as $gt_slug => $gt_label ) : ?>
		<a class="gt-family" href="<?php echo esc_url( add_query_arg( 'category', $gt_slug, $gt_c['collections'] ) ); ?>">
			<img src="<?php echo esc_url( grantrade_v2_family_image( $gt_slug ) ); ?>" alt="<?php echo esc_attr( $gt_label ); ?>" width="1200" height="896" loading="lazy" decoding="async" />
			<span class="gt-family-label"><strong><?php echo esc_html( $gt_label ); ?></strong>
			<?php if ( ! empty( $gt_counts[ $gt_slug ] ) ) : ?><small><?php echo esc_html( sprintf( __( '%s slabs', 'grantrade' ), number_format_i18n( $gt_counts[ $gt_slug ] ) ) ); ?></small><?php endif; ?></span>
		</a>
		<?php endforeach; ?>
	</div>
</div></section>

<?php if ( $gt_new ) : ?>
<section class="gt-section gt-section-soft"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow"><?php esc_html_e( 'Just in', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Latest slabs', 'grantrade' ); ?></h2></div>
		<a class="gt-arrow" href="<?php echo esc_url( add_query_arg( 'sort', 'newest', $gt_c['collections'] ) ); ?>"><?php esc_html_e( 'Newest first', 'grantrade' ); ?> &rarr;</a>
	</div>
	<div class="gt-grid"><?php foreach ( $gt_new as $gt_s ) { grantrade_v2_render_card( $gt_s ); } ?></div>
</div></section>
<?php endif; ?>

<section class="gt-section"><div class="gt-wrap gt-split">
	<div>
		<p class="gt-eyebrow"><?php esc_html_e( 'For the trade', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Choose the actual slab, not a sample of it', 'grantrade' ); ?></h2>
		<p class="gt-muted"><?php esc_html_e( 'Every catalog photo is the slab itself, with its lot number, thickness and finish where recorded. Save slabs, compare up to four, then send one inquiry — the yard team confirms availability, samples and holds.', 'grantrade' ); ?></p>
		<ul class="gt-ticks">
			<li><?php esc_html_e( 'Full-size slab photography', 'grantrade' ); ?></li>
			<li><?php esc_html_e( 'Lot and GT numbers on every inquiry', 'grantrade' ); ?></li>
			<li><?php esc_html_e( 'Stone assistant grounded in the live catalog', 'grantrade' ); ?></li>
		</ul>
		<a class="gt-btn" href="<?php echo esc_url( $gt_c['contact'] ); ?>"><?php esc_html_e( 'Ask about a slab', 'grantrade' ); ?></a>
	</div>
	<img class="gt-split-img" src="<?php echo esc_url( grantrade_v2_family_image( 'marble' ) ); ?>" alt="" width="1200" height="896" loading="lazy" decoding="async" />
</div></section>

<section class="gt-yard"><div class="gt-wrap gt-yard-in">
	<div>
		<p class="gt-eyebrow gt-eyebrow-light"><?php echo esc_html( $gt_c['addr1'] . ' · ' . $gt_c['addr2'] ); ?></p>
		<h2><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_banner_heading', 'Come walk the slab yard' ) ); ?></h2>
		<p><?php echo esc_html( $gt_c['hours'] ); ?></p>
	</div>
	<div class="gt-yard-actions">
		<a class="gt-btn" href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a>
		<a class="gt-btn gt-btn-ghost" href="<?php echo esc_url( grantrade_get_page_url( 'showroom' ) ); ?>"><?php esc_html_e( 'Plan a visit', 'grantrade' ); ?></a>
	</div>
</div></section>
<?php
get_footer();
