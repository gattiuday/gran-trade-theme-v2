<?php
/** Slab detail: full original photo, optional real Picture 2, real specs only.
 * @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_c = grantrade_v2_contact();
while ( have_posts() ) :
	the_post();
	$gt_id = get_the_ID();
	$gt_s  = null;
	foreach ( grantrade_v2_catalog() as $gt_row ) {
		if ( (int) $gt_row['postId'] === $gt_id ) { $gt_s = $gt_row; break; }
	}
	if ( ! $gt_s ) { // Draft/preview or cache miss: build from this post directly.
		$gt_slug = grantrade_v2_pick_family_slug( get_the_terms( $gt_id, 'gt_family' ) );
		$gt_s = array(
			'id' => get_post_field( 'post_name', $gt_id ), 'postId' => $gt_id, 'name' => get_the_title(),
			'category' => $gt_slug, 'categoryLabel' => isset( grantrade_v2_live_families()[ $gt_slug ] ) ? grantrade_v2_live_families()[ $gt_slug ] : 'Stone',
			'gtNumber' => get_post_meta( $gt_id, '_gt_number', true ), 'lotNumber' => get_post_meta( $gt_id, '_gt_lot_number', true ),
			'thickness' => get_post_meta( $gt_id, '_gt_thickness', true ), 'size' => get_post_meta( $gt_id, '_gt_size', true ),
			'finish' => get_post_meta( $gt_id, '_gt_finish', true ), 'origin' => get_post_meta( $gt_id, '_gt_origin', true ),
			'application' => get_post_meta( $gt_id, '_gt_application', true ), 'colors' => array(), 'description' => wp_strip_all_tags( get_the_excerpt() ),
			'image1' => get_the_post_thumbnail_url( $gt_id, 'full' ) ? get_the_post_thumbnail_url( $gt_id, 'full' ) : grantrade_v2_family_fallback_image( $gt_slug ),
			'image2' => in_array( $gt_slug, array( 'monuments', 'tile' ), true ) ? '' : trim( (string) get_post_meta( $gt_id, '_gt_image2', true ) ),
			'permalink' => get_permalink(), 'date' => get_post_time( 'c', true ),
		);
	}
	$gt_specs = array_filter( array(
		__( 'Family', 'grantrade' ) => $gt_s['categoryLabel'], __( 'GT number', 'grantrade' ) => $gt_s['gtNumber'],
		__( 'Lot number', 'grantrade' ) => $gt_s['lotNumber'], __( 'Thickness', 'grantrade' ) => $gt_s['thickness'],
		__( 'Slab size', 'grantrade' ) => $gt_s['size'], __( 'Finish', 'grantrade' ) => $gt_s['finish'],
		__( 'Origin', 'grantrade' ) => $gt_s['origin'], __( 'Applications', 'grantrade' ) => $gt_s['application'],
		__( 'Colours', 'grantrade' ) => implode( ', ', (array) $gt_s['colors'] ),
	) );
	$gt_inquiry = add_query_arg( array_filter( array(
		'stone' => $gt_s['name'], 'lot' => $gt_s['lotNumber'], 'gt' => $gt_s['gtNumber'],
	) ), $gt_c['contact'] );
	$gt_related = array_slice( array_values( array_filter(
		grantrade_v2_filter_catalog( array( 'category' => $gt_s['category'] ) ),
		function ( $r ) use ( $gt_id ) { return (int) $r['postId'] !== $gt_id; }
	) ), 0, 4 );
	?>
	<section class="gt-section gt-section-tight"><div class="gt-wrap">
		<p class="gt-crumbs"><a href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Collections', 'grantrade' ); ?></a> /
		<a href="<?php echo esc_url( add_query_arg( 'category', $gt_s['category'], $gt_c['collections'] ) ); ?>"><?php echo esc_html( $gt_s['categoryLabel'] ); ?></a></p>
		<div class="gt-detail">
			<div class="gt-gallery">
				<img data-gt-gallery-main src="<?php echo esc_url( $gt_s['image1'] ); ?>" alt="<?php echo esc_attr( $gt_s['name'] ); ?>" width="<?php echo esc_attr( ! empty( $gt_s['imageW'] ) ? $gt_s['imageW'] : 1200 ); ?>" height="<?php echo esc_attr( ! empty( $gt_s['imageH'] ) ? $gt_s['imageH'] : 896 ); ?>" fetchpriority="high" decoding="async" />
				<?php if ( ! empty( $gt_s['image2'] ) ) : ?>
				<div class="gt-thumbs" role="group" aria-label="<?php esc_attr_e( 'Slab photos', 'grantrade' ); ?>">
					<button type="button" data-gt-gallery-thumb="<?php echo esc_url( $gt_s['image1'] ); ?>" aria-pressed="true"><img src="<?php echo esc_url( $gt_s['image1'] ); ?>" alt="<?php esc_attr_e( 'Full slab', 'grantrade' ); ?>" loading="lazy" /></button>
					<button type="button" data-gt-gallery-thumb="<?php echo esc_url( $gt_s['image2'] ); ?>" aria-pressed="false"><img src="<?php echo esc_url( $gt_s['image2'] ); ?>" alt="<?php esc_attr_e( 'Close-up detail', 'grantrade' ); ?>" loading="lazy" /></button>
				</div>
				<?php endif; ?>
			</div>
			<div>
				<p class="gt-eyebrow"><?php echo esc_html( $gt_s['categoryLabel'] ); ?><?php echo grantrade_v2_is_new( $gt_s ) ? ' · ' . esc_html__( 'New arrival', 'grantrade' ) : ''; ?></p>
				<h1><?php echo esc_html( $gt_s['name'] ); ?></h1>
				<?php if ( ! empty( $gt_s['description'] ) ) : ?><p class="gt-muted"><?php echo esc_html( $gt_s['description'] ); ?></p><?php endif; ?>
				<dl class="gt-specs">
					<?php foreach ( $gt_specs as $gt_k => $gt_v ) : ?><div><dt><?php echo esc_html( $gt_k ); ?></dt><dd><?php echo esc_html( $gt_v ); ?></dd></div><?php endforeach; ?>
				</dl>
				<p class="gt-muted gt-small"><?php esc_html_e( 'Natural stone varies slab to slab. Confirm the lot, samples and availability with the yard team before fabrication.', 'grantrade' ); ?></p>
				<div class="gt-actions">
					<a class="gt-btn" href="<?php echo esc_url( $gt_inquiry ); ?>"><?php esc_html_e( 'Inquire / request a sample', 'grantrade' ); ?></a>
					<a class="gt-btn gt-btn-ghost-dark" href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a>
				</div>
				<div class="gt-card-actions">
					<button type="button" class="gt-chip" data-gt-save="<?php echo esc_attr( $gt_s['id'] ); ?>" aria-pressed="false"><?php esc_html_e( 'Save', 'grantrade' ); ?></button>
					<button type="button" class="gt-chip" data-gt-compare="<?php echo esc_attr( $gt_s['id'] ); ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'grantrade' ); ?></button>
				</div>
				<script type="application/json" data-gt-stone><?php echo wp_json_encode( grantrade_v2_card_data( $gt_s ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
			</div>
		</div>
		<?php if ( $gt_related ) : ?>
		<h2 class="gt-related-title"><?php esc_html_e( 'More in this family', 'grantrade' ); ?></h2>
		<div class="gt-grid"><?php foreach ( $gt_related as $gt_r ) { grantrade_v2_render_card( $gt_r ); } ?></div>
		<?php endif; ?>
	</div></section>
	<?php
endwhile;
get_footer();
