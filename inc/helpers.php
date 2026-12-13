<?php
/**
 * Gran Trade V2 helpers: live families, catalog, menus, cards.
 * All functions are prefixed; no plugin/admin globals are touched.
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The only 8 families shown anywhere in the UI (live slugs, 2026-12-13). */
function grantrade_v2_live_families() {
	return array(
		'quartz'    => __( 'Gran Trade Quartz', 'grantrade' ),
		'granite'   => __( 'Granite', 'grantrade' ),
		'marble'    => __( 'Marble', 'grantrade' ),
		'monuments' => __( 'Monuments', 'grantrade' ),
		'quartzite' => __( 'Quartzite', 'grantrade' ),
		'semi'      => __( 'Semi Precious Stone', 'grantrade' ),
		'soapstone' => __( 'Soapstone', 'grantrade' ),
		'tile'      => __( 'Tiles', 'grantrade' ),
	);
}

/** Legacy terms: kept in the database, hidden in editor/UI, never deleted. */
function grantrade_v2_legacy_families() {
	return array( 'gran-trade-quartz', 'special-monuments', 'semi-precious-stone', 'tiles' );
}

/** Prefer a live term when a slab carries both an old and a new family. */
function grantrade_v2_pick_family_slug( $terms ) {
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}
	$live = grantrade_v2_live_families();
	foreach ( $terms as $term ) {
		if ( isset( $live[ $term->slug ] ) ) {
			return $term->slug;
		}
	}
	$map = array(
		'gran-trade-quartz'   => 'quartz',
		'special-monuments'   => 'monuments',
		'semi-precious-stone' => 'semi',
		'tiles'               => 'tile',
	);
	foreach ( $terms as $term ) {
		if ( isset( $map[ $term->slug ] ) ) {
			return $map[ $term->slug ];
		}
	}
	return '';
}

function grantrade_v2_family_fallback_image( $slug ) {
	$files = array(
		'quartz' => 'quartz', 'granite' => 'granite', 'marble' => 'marble',
		'monuments' => 'monuments', 'quartzite' => 'quartzite',
		'semi' => 'semi-precious', 'soapstone' => 'soapstone', 'tile' => 'tile',
	);
	$name = isset( $files[ $slug ] ) ? $files[ $slug ] : 'quartzite';
	return get_template_directory_uri() . '/assets/images/stone-types/' . $name . '.webp';
}

/**
 * Full published catalog as plain arrays, cached three ways:
 * request memo (one transient read per request, however many templates ask),
 * 12-hour transient / object cache, invalidated on any slab/family change.
 * Images are FULL originals for main photos and thumbnails alike (owner
 * quality rule); speed comes from caching, pagination and lazy loading.
 */
function grantrade_v2_catalog() {
	static $memo = null;
	if ( null !== $memo ) {
		return $memo;
	}
	$cached = get_transient( 'gt_v2_catalog_v2' );
	if ( is_array( $cached ) ) {
		$memo = $cached;
		return $memo;
	}
	$memo = function_exists( 'grantrade_get_wp_stones' ) ? grantrade_get_wp_stones() : array();
	set_transient( 'gt_v2_catalog_v2', $memo, 12 * HOUR_IN_SECONDS );
	return $memo;
}

function grantrade_v2_flush_catalog_cache() {
	delete_transient( 'gt_v2_catalog_v2' );
	delete_transient( 'gt_v2_catalog_v1' );
}
add_action( 'save_post_gt_slab', 'grantrade_v2_flush_catalog_cache' );
add_action( 'deleted_post', 'grantrade_v2_flush_catalog_cache' );
add_action( 'trashed_post', 'grantrade_v2_flush_catalog_cache' );
add_action( 'untrashed_post', 'grantrade_v2_flush_catalog_cache' );
add_action( 'edited_gt_family', 'grantrade_v2_flush_catalog_cache' );
add_action( 'created_gt_family', 'grantrade_v2_flush_catalog_cache' );
add_action( 'delete_gt_family', 'grantrade_v2_flush_catalog_cache' );
add_action( 'set_object_terms', 'grantrade_v2_flush_catalog_cache' );

/** One-pass derived index per request: counts, filter values, family photos. */
function grantrade_v2_catalog_index() {
	static $index = null;
	if ( null !== $index ) {
		return $index;
	}
	$index = array(
		'counts' => array_fill_keys( array_keys( grantrade_v2_live_families() ), 0 ),
		'images' => array(), 'colors' => array(), 'finish' => array(), 'thickness' => array(),
	);
	foreach ( grantrade_v2_catalog() as $s ) {
		if ( isset( $index['counts'][ $s['category'] ] ) ) {
			++$index['counts'][ $s['category'] ];
			if ( empty( $index['images'][ $s['category'] ] ) && ! empty( $s['image1'] ) ) {
				$index['images'][ $s['category'] ] = $s['image1'];
			}
		}
		foreach ( (array) $s['colors'] as $c ) {
			$index['colors'][ $c ] = ucwords( str_replace( '-', ' ', $c ) );
		}
		foreach ( array( 'finish', 'thickness' ) as $k ) {
			if ( ! empty( $s[ $k ] ) ) {
				$index[ $k ][ $s[ $k ] ] = $s[ $k ];
			}
		}
	}
	foreach ( array( 'colors', 'finish', 'thickness' ) as $k ) {
		asort( $index[ $k ], SORT_NATURAL | SORT_FLAG_CASE );
	}
	return $index;
}

/** Filter/sort the cached catalog so search also matches lot/GT/meta. */
function grantrade_v2_filter_catalog( $args ) {
	$q         = isset( $args['q'] ) ? trim( (string) $args['q'] ) : '';
	$words     = '' !== $q ? array_filter( preg_split( '/\s+/', strtolower( $q ) ) ) : array();
	$category  = isset( $args['category'] ) ? sanitize_key( $args['category'] ) : '';
	$finish    = isset( $args['finish'] ) ? trim( (string) $args['finish'] ) : '';
	$thickness = isset( $args['thickness'] ) ? trim( (string) $args['thickness'] ) : '';
	$color     = isset( $args['color'] ) ? sanitize_key( $args['color'] ) : '';
	$sort      = isset( $args['sort'] ) ? sanitize_key( $args['sort'] ) : 'newest';
	$out       = array();
	foreach ( grantrade_v2_catalog() as $s ) {
		if ( $category && $s['category'] !== $category ) { continue; }
		if ( $finish && false === stripos( (string) $s['finish'], $finish ) ) { continue; }
		if ( $thickness && false === stripos( (string) $s['thickness'], $thickness ) ) { continue; }
		if ( $color && ! in_array( $color, (array) $s['colors'], true ) ) { continue; }
		if ( $words ) {
			$hay = isset( $s['search'] ) ? $s['search'] : strtolower( implode( ' ', array( $s['name'], $s['gtNumber'], $s['lotNumber'], $s['categoryLabel'], $s['finish'], $s['thickness'], $s['size'], $s['origin'], implode( ' ', (array) $s['colors'] ), implode( ' ', (array) $s['tags'] ) ) ) );
			$ok  = true;
			foreach ( $words as $word ) {
				if ( false === strpos( $hay, $word ) ) { $ok = false; break; }
			}
			if ( ! $ok ) { continue; }
		}
		$out[] = $s;
	}
	// Catalog is built newest-first: default sort needs no work at all.
	if ( 'name' === $sort ) {
		usort( $out, function ( $a, $b ) { return strcasecmp( $a['name'], $b['name'] ); } );
	} elseif ( 'name-desc' === $sort ) {
		usort( $out, function ( $a, $b ) { return strcasecmp( $b['name'], $a['name'] ); } );
	} elseif ( 'oldest' === $sort ) {
		$out = array_reverse( $out );
	}
	return $out;
}

function grantrade_v2_catalog_values( $key ) {
	$index = grantrade_v2_catalog_index();
	return isset( $index[ $key ] ) ? $index[ $key ] : array();
}

function grantrade_v2_family_counts() {
	$index = grantrade_v2_catalog_index();
	return $index['counts'];
}

/** First real catalog photo for a family, else the theme WebP photo. */
function grantrade_v2_family_image( $slug ) {
	$index = grantrade_v2_catalog_index();
	return ! empty( $index['images'][ $slug ] ) ? $index['images'][ $slug ] : grantrade_v2_family_fallback_image( $slug );
}

/** Homepage hero URL (shared by template and the single wp_head preload). */
function grantrade_v2_hero_image() {
	static $hero = null;
	if ( null !== $hero ) { return $hero; }
	$hero = grantrade_get_page_image_url( (int) get_option( 'page_on_front' ), '_gt_page_image1', '' );
	if ( ! $hero || '/' === substr( $hero, -1 ) ) {
		$hero = grantrade_v2_family_image( 'quartzite' );
	}
	return $hero;
}


/**
 * Cinematic hero slides: staff hero photo first (the only preloaded image),
 * then real family photography. Later slides carry no src in markup, so
 * they cost nothing until the deferred script is idle.
 */
function grantrade_v2_hero_slides() {
	$slides = array( array( 'image' => grantrade_v2_hero_image(), 'label' => __( 'Carlstadt slab yard', 'grantrade' ) ) );
	foreach ( array( 'quartzite', 'marble', 'granite', 'quartz' ) as $slug ) {
		$image = grantrade_v2_family_image( $slug );
		$seen  = false;
		foreach ( $slides as $slide ) { if ( $slide['image'] === $image ) { $seen = true; break; } }
		if ( ! $seen && count( $slides ) < 4 ) {
			$slides[] = array( 'image' => $image, 'label' => grantrade_v2_live_families()[ $slug ] );
		}
	}
	return $slides;
}

/**
 * Curated edits built only from recorded catalog meta. An edit appears
 * only when real slabs match it; its photo and count are those slabs'.
 * No stock, price or claim is ever invented here.
 */
function grantrade_v2_curated_edits() {
	$candidates = array(
		array( 'title' => __( 'The polished edit', 'grantrade' ), 'note' => __( 'High-shine surfaces, recorded finish by finish.', 'grantrade' ), 'args' => array( 'finish' => 'Polished' ) ),
		array( 'title' => __( 'Three-centimetre stone', 'grantrade' ), 'note' => __( 'Full-thickness slabs for counters and islands.', 'grantrade' ), 'args' => array( 'thickness' => '3 cm' ) ),
		array( 'title' => __( 'Quiet, honed stone', 'grantrade' ), 'note' => __( 'Matte finishes with a softer hand.', 'grantrade' ), 'args' => array( 'finish' => 'Honed' ) ),
		array( 'title' => __( 'Light stone', 'grantrade' ), 'note' => __( 'Pale slabs, as recorded in the catalog.', 'grantrade' ), 'args' => array( 'color' => 'white' ) ),
		array( 'title' => __( 'Dark stone', 'grantrade' ), 'note' => __( 'Deep, dramatic slabs from the live catalog.', 'grantrade' ), 'args' => array( 'color' => 'black' ) ),
	);
	$edits = array();
	foreach ( $candidates as $candidate ) {
		$matches = grantrade_v2_filter_catalog( $candidate['args'] );
		if ( $matches && count( $edits ) < 3 ) {
			$candidate['count'] = count( $matches );
			$candidate['image'] = $matches[0]['image1'];
			$edits[] = $candidate;
		}
	}
	return $edits;
}

/** Only the fields browser save/compare needs (no descriptions in HTML). */
function grantrade_v2_card_data( $s ) {
	return array_intersect_key( $s, array_flip( array( 'id','name','categoryLabel','gtNumber','lotNumber','thickness','size','finish','origin','image1','permalink' ) ) );
}

function grantrade_v2_is_new( $stone ) {
	if ( empty( $stone['date'] ) ) {
		return false;
	}
	$t = strtotime( (string) $stone['date'] );
	return $t && ( time() - $t ) < 60 * DAY_IN_SECONDS && $t <= time();
}

/** One slab card. Same-tab link, full original photo, lazy by default. */
function grantrade_v2_render_card( $s, $eager = false, $priority = false ) {
	$meta = array_filter( array( $s['thickness'], $s['finish'], $s['lotNumber'] ? __( 'Lot', 'grantrade' ) . ' ' . $s['lotNumber'] : '' ) );
	?>
	<article class="gt-card">
		<a class="gt-card-media" href="<?php echo esc_url( $s['permalink'] ); ?>">
			<img src="<?php echo esc_url( $s['image1'] ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>"
				width="<?php echo esc_attr( ! empty( $s['imageW'] ) ? $s['imageW'] : 1200 ); ?>" height="<?php echo esc_attr( ! empty( $s['imageH'] ) ? $s['imageH'] : 896 ); ?>" loading="<?php echo $eager ? 'eager' : 'lazy'; ?>"<?php echo $priority ? ' fetchpriority="high"' : ''; ?> decoding="async" />
			<?php if ( grantrade_v2_is_new( $s ) ) : ?><span class="gt-badge"><?php esc_html_e( 'New arrival', 'grantrade' ); ?></span><?php endif; ?>
		</a>
		<div class="gt-card-body">
			<p class="gt-eyebrow"><?php echo esc_html( $s['categoryLabel'] ); ?><?php echo $s['gtNumber'] ? ' · ' . esc_html( $s['gtNumber'] ) : ''; ?></p>
			<h3 class="gt-card-title"><a href="<?php echo esc_url( $s['permalink'] ); ?>"><?php echo esc_html( $s['name'] ); ?></a></h3>
			<?php if ( $meta ) : ?><p class="gt-card-meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></p><?php endif; ?>
			<div class="gt-card-actions">
				<button type="button" class="gt-chip" data-gt-save="<?php echo esc_attr( $s['id'] ); ?>" aria-pressed="false"><?php esc_html_e( 'Save', 'grantrade' ); ?></button>
				<button type="button" class="gt-chip" data-gt-compare="<?php echo esc_attr( $s['id'] ); ?>" aria-pressed="false"><?php esc_html_e( 'Compare', 'grantrade' ); ?></button>
			</div>
		</div>
		<script type="application/json" data-gt-stone><?php echo wp_json_encode( grantrade_v2_card_data( $s ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON data island. ?></script>
	</article>
	<?php
}

/** V2 menu location, else the clean generated fallback. Old menus ignored. */
function grantrade_v2_nav_menu( $location, $class, $fallback = null ) {
	$args = array(
		'theme_location' => $location,
		'container'      => false,
		'menu_class'     => $class,
		'depth'          => 1,
		'fallback_cb'    => false,
		'echo'           => false,
	);
	$html = has_nav_menu( $location ) ? wp_nav_menu( $args ) : '';
	if ( $html ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu output.
		return true;
	}
	if ( $fallback ) {
		call_user_func( $fallback );
	}
	return false;
}

/** Black logo only (live fix): V2 custom logo or theme black logo. */
function grantrade_v2_logo() {
	$id = (int) get_theme_mod( 'custom_logo', 0 );
	$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( ! $url ) {
		$url = get_template_directory_uri() . '/assets/images/logo.png';
	}
	printf(
		'<a class="gt-logo" href="%s" aria-label="%s"><img src="%s" alt="%s" /></a>',
		esc_url( home_url( '/' ) ),
		esc_attr( get_bloginfo( 'name' ) ),
		esc_url( $url ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

function grantrade_v2_contact() {
	static $c = null;
	if ( null !== $c ) { return $c; }
	$c = array(
		'addr1'   => grantrade_get_option( 'gt_address_line1', '178 Commerce Road' ),
		'addr2'   => grantrade_get_option( 'gt_address_line2', 'Carlstadt, NJ 07072' ),
		'phone'   => grantrade_get_option( 'gt_phone_display', '(201) 438-1888' ),
		'raw'     => preg_replace( '/\D+/', '', grantrade_get_option( 'gt_phone_raw', '2014381888' ) ),
		'desk1'   => '(201) 438-9339',
		'desk2'   => '(201) 438-8126',
		'fax'     => '(201) 438-1898',
		'email'   => grantrade_get_option( 'gt_sales_email', 'grantrade@gmail.com' ),
		'hours'   => grantrade_get_option( 'gt_hours_summary', 'Monday–Friday: 8:00 AM – 6:00 PM · Saturday: 9:00 AM – 2:00 PM · Sunday: 10:00 AM – 2:00 PM' ),
		'contact' => grantrade_get_page_url( 'contact' ),
		'collections' => grantrade_get_page_url( 'collections' ),
	);
	return $c;
}

/**
 * Hide legacy Stone Families in the slab editor checklist (built-in version
 * of live Code Snippets #19; safe if that snippet also stays active).
 * Runs on admin_head after taxonomy registration; data is untouched.
 */
function grantrade_v2_hide_legacy_families_admin() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'gt_slab' !== $screen->post_type ) {
		return;
	}
	$selectors = array();
	foreach ( grantrade_v2_legacy_families() as $slug ) {
		$term = get_term_by( 'slug', $slug, 'gt_family' );
		if ( $term && ! is_wp_error( $term ) ) {
			$id = (int) $term->term_id;
			$selectors[] = '#gt_family-' . $id;
			$selectors[] = '#popular-gt_family-' . $id;
		}
	}
	if ( $selectors ) {
		echo '<style>' . esc_html( implode( ',', $selectors ) ) . '{display:none!important}</style>';
	}
}
add_action( 'admin_head-post.php', 'grantrade_v2_hide_legacy_families_admin' );
add_action( 'admin_head-post-new.php', 'grantrade_v2_hide_legacy_families_admin' );

/** Old family archive URLs keep working: send them to the live collection. */
function grantrade_v2_legacy_family_redirect() {
	if ( ! is_tax( 'gt_family' ) ) {
		return;
	}
	$term = get_queried_object();
	$map  = array( 'gran-trade-quartz' => 'quartz', 'special-monuments' => 'monuments', 'semi-precious-stone' => 'semi', 'tiles' => 'tile' );
	if ( $term && isset( $map[ $term->slug ] ) ) {
		wp_safe_redirect( add_query_arg( 'category', $map[ $term->slug ], grantrade_get_page_url( 'collections' ) ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'grantrade_v2_legacy_family_redirect' );
