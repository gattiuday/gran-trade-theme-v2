<?php
/** Server-rendered catalog: works without JavaScript, paginated, lazy photos.
 * @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gt_c       = grantrade_v2_contact();
$gt_get     = function ( $k ) { return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; }; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public filters.
$gt_forced  = isset( $args['category'] ) ? sanitize_key( $args['category'] ) : '';
$gt_filters = array(
	'q' => $gt_get( 'q' ), 'category' => $gt_forced ? $gt_forced : sanitize_key( $gt_get( 'category' ) ),
	'finish' => $gt_get( 'finish' ), 'thickness' => $gt_get( 'thickness' ),
	'color' => sanitize_key( $gt_get( 'color' ) ), 'sort' => sanitize_key( $gt_get( 'sort' ) ? $gt_get( 'sort' ) : 'newest' ),
);
if ( $gt_filters['category'] && ! isset( grantrade_v2_live_families()[ $gt_filters['category'] ] ) ) {
	$gt_filters['category'] = '';
}
$gt_all   = grantrade_v2_filter_catalog( $gt_filters );
$gt_per   = 24;
$gt_pages = max( 1, (int) ceil( count( $gt_all ) / $gt_per ) );
$gt_paged = min( $gt_pages, max( 1, (int) $gt_get( 'pg' ) ) );
$gt_items = array_slice( $gt_all, ( $gt_paged - 1 ) * $gt_per, $gt_per );
$gt_title = $gt_filters['category'] ? grantrade_v2_live_families()[ $gt_filters['category'] ] : __( 'Collections', 'grantrade' );
?>
<section class="gt-pagehead"><div class="gt-wrap">
	<p class="gt-eyebrow"><?php esc_html_e( 'Gran Trade · Carlstadt, NJ', 'grantrade' ); ?></p>
	<h1><?php echo esc_html( $gt_title ); ?></h1>
	<p class="gt-muted"><?php echo esc_html( sprintf( __( '%s slabs · full-size photos · lot numbers where recorded', 'grantrade' ), number_format_i18n( count( $gt_all ) ) ) ); ?></p>
	<nav class="gt-tabs" aria-label="<?php esc_attr_e( 'Stone families', 'grantrade' ); ?>">
		<a href="<?php echo esc_url( $gt_c['collections'] ); ?>" <?php echo $gt_filters['category'] ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'All', 'grantrade' ); ?></a>
		<?php foreach ( grantrade_v2_live_families() as $gt_slug => $gt_label ) : ?>
		<a href="<?php echo esc_url( add_query_arg( 'category', $gt_slug, $gt_c['collections'] ) ); ?>" <?php echo $gt_filters['category'] === $gt_slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $gt_label ); ?></a>
		<?php endforeach; ?>
	</nav>
</div></section>

<section class="gt-section gt-section-tight"><div class="gt-wrap">
	<form class="gt-filters" method="get" action="<?php echo esc_url( $gt_c['collections'] ); ?>" role="search">
		<?php if ( $gt_filters['category'] ) : ?><input type="hidden" name="category" value="<?php echo esc_attr( $gt_filters['category'] ); ?>" /><?php endif; ?>
		<div><label for="gt-q"><?php esc_html_e( 'Search', 'grantrade' ); ?></label>
		<input id="gt-q" name="q" value="<?php echo esc_attr( $gt_filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Name, lot, GT number…', 'grantrade' ); ?>" /></div>
		<?php
		$gt_selects = array(
			'color' => array( __( 'Colour', 'grantrade' ), grantrade_v2_catalog_values( 'colors' ) ),
			'finish' => array( __( 'Finish', 'grantrade' ), grantrade_v2_catalog_values( 'finish' ) ),
			'thickness' => array( __( 'Thickness', 'grantrade' ), grantrade_v2_catalog_values( 'thickness' ) ),
		);
		foreach ( $gt_selects as $gt_key => $gt_cfg ) :
			if ( ! $gt_cfg[1] ) { continue; }
			?>
		<div><label for="gt-<?php echo esc_attr( $gt_key ); ?>"><?php echo esc_html( $gt_cfg[0] ); ?></label>
		<select id="gt-<?php echo esc_attr( $gt_key ); ?>" name="<?php echo esc_attr( $gt_key ); ?>">
			<option value=""><?php esc_html_e( 'All', 'grantrade' ); ?></option>
			<?php foreach ( $gt_cfg[1] as $gt_v => $gt_l ) : ?>
			<option value="<?php echo esc_attr( $gt_v ); ?>" <?php selected( $gt_filters[ $gt_key ], $gt_v ); ?>><?php echo esc_html( $gt_l ); ?></option>
			<?php endforeach; ?>
		</select></div>
		<?php endforeach; ?>
		<div><label for="gt-sort"><?php esc_html_e( 'Sort', 'grantrade' ); ?></label>
		<select id="gt-sort" name="sort">
			<?php foreach ( array( 'newest' => __( 'Newest', 'grantrade' ), 'oldest' => __( 'Oldest', 'grantrade' ), 'name' => __( 'Name A–Z', 'grantrade' ), 'name-desc' => __( 'Name Z–A', 'grantrade' ) ) as $gt_v => $gt_l ) : ?>
			<option value="<?php echo esc_attr( $gt_v ); ?>" <?php selected( $gt_filters['sort'], $gt_v ); ?>><?php echo esc_html( $gt_l ); ?></option>
			<?php endforeach; ?>
		</select></div>
		<div class="gt-filter-actions"><button class="gt-btn gt-btn-small" type="submit"><?php esc_html_e( 'Apply', 'grantrade' ); ?></button>
		<a class="gt-textbtn" href="<?php echo esc_url( $gt_filters['category'] ? add_query_arg( 'category', $gt_filters['category'], $gt_c['collections'] ) : $gt_c['collections'] ); ?>"><?php esc_html_e( 'Reset', 'grantrade' ); ?></a></div>
	</form>

	<?php if ( $gt_items ) : ?>
	<div class="gt-grid"><?php foreach ( $gt_items as $gt_i => $gt_s ) { grantrade_v2_render_card( $gt_s, $gt_i < 4, 0 === $gt_i ); } ?></div>
	<?php if ( $gt_pages > 1 ) : ?>
	<nav class="gt-pagination" aria-label="<?php esc_attr_e( 'Catalog pages', 'grantrade' ); ?>">
		<?php
		$gt_base = array_filter( $gt_filters );
		for ( $gt_p = 1; $gt_p <= $gt_pages; $gt_p++ ) {
			if ( $gt_p > 2 && $gt_p < $gt_pages - 1 && abs( $gt_p - $gt_paged ) > 2 ) {
				if ( 3 === $gt_p || $gt_pages - 2 === $gt_p ) { echo '<span aria-hidden="true">…</span>'; }
				continue;
			}
			printf( '<a href="%s"%s>%s</a>', esc_url( add_query_arg( array_merge( $gt_base, array( 'pg' => $gt_p ) ), $gt_c['collections'] ) ), $gt_p === $gt_paged ? ' aria-current="page"' : '', esc_html( number_format_i18n( $gt_p ) ) );
		}
		?>
	</nav>
	<?php endif; ?>
	<?php else : ?>
	<div class="gt-empty"><h2><?php esc_html_e( 'No slabs match those filters', 'grantrade' ); ?></h2>
	<p class="gt-muted"><?php esc_html_e( 'Try a family, colour or lot number — or ask the stone assistant.', 'grantrade' ); ?></p>
	<a class="gt-btn" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'View all slabs', 'grantrade' ); ?></a></div>
	<?php endif; ?>
</div></section>
