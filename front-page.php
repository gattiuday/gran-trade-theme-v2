<?php
/**
 * Homepage, 2.2.0. Original Gran Trade design at premium stone-brand level:
 * cinematic hero from Gran Trade's own photography, editorial materials,
 * new-arrivals rail, curated edits from recorded meta, working design
 * tools, trade and yard visit. Real catalog data only — no invented
 * stock, prices, projects, reviews or claims. One yard section only.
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
$gt_slides  = grantrade_v2_hero_slides();
$gt_video   = trim( (string) grantrade_get_option( 'gt_hero_video', '' ) );
$gt_title   = grantrade_get_option( 'gt_hero_title', 'The slab is the statement.' );
$gt_lead    = grantrade_get_option( 'gt_hero_lead', 'A premier distributor of architectural stones. Gran Trade imports natural quartzite, fine marble, durable granite, and engineered quartz from trusted quarries worldwide, stocked and ready at our Carlstadt, New Jersey warehouse.' );
$gt_new     = array_slice( grantrade_v2_filter_catalog( array( 'sort' => 'newest' ) ), 0, 10 );
$gt_edits   = grantrade_v2_curated_edits();
$gt_sample  = add_query_arg( 'inquiry', 'sample', $gt_c['contact'] );
$gt_trade   = add_query_arg( 'inquiry', 'trade-account', $gt_c['contact'] );
$gt_visit   = add_query_arg( 'inquiry', 'staging', $gt_c['contact'] );
?>
<section class="gt-hero" data-gt-hero>
	<div class="gt-hero-media">
		<?php foreach ( $gt_slides as $gt_i => $gt_slide ) : ?>
		<img class="gt-hero-slide<?php echo 0 === $gt_i ? ' gt-on' : ''; ?>" data-gt-hero-slide data-gt-hero-label="<?php echo esc_attr( $gt_slide['label'] ); ?>"
			<?php if ( 0 === $gt_i ) : ?>src="<?php echo esc_url( $gt_slide['image'] ); ?>" fetchpriority="high"<?php else : ?>data-gt-src="<?php echo esc_url( $gt_slide['image'] ); ?>"<?php endif; ?>
			alt="" width="1600" height="1000" decoding="async" />
		<?php endforeach; ?>
		<?php if ( $gt_video ) : ?>
		<video class="gt-hero-video" data-gt-hero-video="<?php echo esc_url( $gt_video ); ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
		<?php endif; ?>
	</div>
	<div class="gt-wrap gt-hero-in">
		<p class="gt-eyebrow gt-eyebrow-light"><?php echo esc_html( grantrade_get_option( 'gt_hero_tag', 'Wholesale Warehouse & Slab Display · Carlstadt, NJ' ) ); ?></p>
		<h1><?php echo esc_html( $gt_title ); ?></h1>
		<p class="gt-hero-lead"><?php echo esc_html( $gt_lead ); ?></p>
		<form class="gt-hero-search" action="<?php echo esc_url( $gt_c['collections'] ); ?>" method="get" role="search">
			<label class="gt-sr" for="gt-hero-q"><?php esc_html_e( 'Search slabs', 'grantrade' ); ?></label>
			<input id="gt-hero-q" name="q" placeholder="<?php esc_attr_e( 'Search stone, lot or GT number…', 'grantrade' ); ?>" />
			<button class="gt-btn" type="submit"><?php esc_html_e( 'Search', 'grantrade' ); ?></button>
		</form>
		<div class="gt-hero-foot">
			<dl class="gt-metrics">
				<div><dt><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric1_val', '20+' ) ); ?></dt><dd><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric1_lbl', 'Years importing stone' ) ); ?></dd></div>
				<div><dt><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric2_val', '1,000+' ) ); ?></dt><dd><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_metric2_lbl', 'Trade customers served' ) ); ?></dd></div>
				<?php if ( $gt_total ) : ?><div><dt><?php echo esc_html( number_format_i18n( $gt_total ) ); ?></dt><dd><?php esc_html_e( 'Slabs in the catalog', 'grantrade' ); ?></dd></div><?php endif; ?>
			</dl>
			<div class="gt-hero-controls">
				<span class="gt-hero-caption" data-gt-hero-caption><?php echo esc_html( $gt_slides[0]['label'] ); ?></span>
				<span class="gt-hero-dots" role="group" aria-label="<?php esc_attr_e( 'Hero photos', 'grantrade' ); ?>">
					<?php foreach ( $gt_slides as $gt_i => $gt_slide ) : ?>
					<button type="button" data-gt-hero-dot="<?php echo esc_attr( $gt_i ); ?>" aria-label="<?php echo esc_attr( $gt_slide['label'] ); ?>" aria-current="<?php echo 0 === $gt_i ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</span>
				<button type="button" class="gt-hero-pause" data-gt-hero-pause aria-pressed="false"><?php esc_html_e( 'Pause', 'grantrade' ); ?></button>
			</div>
		</div>
	</div>
</section>

<section class="gt-section"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow"><?php esc_html_e( 'Shop by material', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Eight families, one yard', 'grantrade' ); ?></h2></div>
		<div class="gt-head-side">
			<p class="gt-muted"><?php esc_html_e( 'Natural stone, engineered quartz, tile and monuments — photographed slab by slab in Carlstadt.', 'grantrade' ); ?></p>
			<a class="gt-arrow" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'View all slabs', 'grantrade' ); ?> &rarr;</a>
		</div>
	</div>
	<div class="gt-family-grid">
		<?php foreach ( grantrade_v2_live_families() as $gt_slug => $gt_label ) : ?>
		<a class="gt-family" href="<?php echo esc_url( add_query_arg( 'category', $gt_slug, $gt_c['collections'] ) ); ?>">
			<img src="<?php echo esc_url( grantrade_v2_family_image( $gt_slug ) ); ?>" alt="<?php echo esc_attr( $gt_label ); ?>" width="1200" height="896" loading="lazy" decoding="async" />
			<span class="gt-family-label"><strong><?php echo esc_html( $gt_label ); ?></strong>
			<?php if ( ! empty( $gt_counts[ $gt_slug ] ) ) : ?><small><?php echo esc_html( sprintf( __( '%s slabs', 'grantrade' ), number_format_i18n( $gt_counts[ $gt_slug ] ) ) ); ?> · <?php esc_html_e( 'Explore', 'grantrade' ); ?> &rarr;</small><?php endif; ?></span>
		</a>
		<?php endforeach; ?>
	</div>
</div></section>

<?php if ( $gt_new ) : ?>
<section class="gt-section gt-section-soft gt-arrivals"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow"><?php esc_html_e( 'Just in', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'New to the yard', 'grantrade' ); ?></h2></div>
		<div class="gt-rail-nav">
			<button type="button" data-gt-rail-prev aria-label="<?php esc_attr_e( 'Previous slabs', 'grantrade' ); ?>">&larr;</button>
			<button type="button" data-gt-rail-next aria-label="<?php esc_attr_e( 'Next slabs', 'grantrade' ); ?>">&rarr;</button>
			<a class="gt-arrow" href="<?php echo esc_url( add_query_arg( 'sort', 'newest', $gt_c['collections'] ) ); ?>"><?php esc_html_e( 'Newest first', 'grantrade' ); ?> &rarr;</a>
		</div>
	</div>
	<div class="gt-rail" data-gt-rail tabindex="0" aria-label="<?php esc_attr_e( 'Latest slabs', 'grantrade' ); ?>">
		<?php foreach ( $gt_new as $gt_s ) { grantrade_v2_render_card( $gt_s ); } ?>
	</div>
</div></section>
<?php endif; ?>

<?php if ( $gt_edits ) : ?>
<section class="gt-section"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow"><?php esc_html_e( 'Curated from the catalog', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Start with a finish', 'grantrade' ); ?></h2></div>
		<a class="gt-arrow" href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'All collections', 'grantrade' ); ?> &rarr;</a>
	</div>
	<div class="gt-edit-grid">
		<?php foreach ( $gt_edits as $gt_edit ) : ?>
		<a class="gt-edit" href="<?php echo esc_url( add_query_arg( $gt_edit['args'], $gt_c['collections'] ) ); ?>">
			<img src="<?php echo esc_url( $gt_edit['image'] ); ?>" alt="" width="1200" height="896" loading="lazy" decoding="async" />
			<span class="gt-edit-label">
				<small><?php echo esc_html( sprintf( __( '%s slabs', 'grantrade' ), number_format_i18n( $gt_edit['count'] ) ) ); ?></small>
				<strong><?php echo esc_html( $gt_edit['title'] ); ?></strong>
				<em><?php echo esc_html( $gt_edit['note'] ); ?></em>
			</span>
		</a>
		<?php endforeach; ?>
	</div>
</div></section>
<?php endif; ?>

<section class="gt-section gt-tools" id="gt-tools"><div class="gt-wrap">
	<div class="gt-section-head">
		<div><p class="gt-eyebrow gt-eyebrow-light"><?php esc_html_e( 'Design tools', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Plan the stone before the crane', 'grantrade' ); ?></h2></div>
		<p class="gt-tools-lead"><?php esc_html_e( 'Original Gran Trade tools, grounded in the live catalog. No invented prices or stock — the yard team confirms both.', 'grantrade' ); ?></p>
	</div>
	<div class="gt-tool-grid">
		<button type="button" class="gt-tool" data-gt-ai-open>
			<span class="gt-tool-num">01</span><strong><?php esc_html_e( 'Stone assistant', 'grantrade' ); ?></strong>
			<em><?php esc_html_e( 'Ask by family, colour, finish or lot number.', 'grantrade' ); ?></em><small><?php esc_html_e( 'Ask now', 'grantrade' ); ?> &rarr;</small>
		</button>
		<a class="gt-tool" href="<?php echo esc_url( $gt_c['collections'] ); ?>">
			<span class="gt-tool-num">02</span><strong><?php esc_html_e( 'Compare slabs', 'grantrade' ); ?></strong>
			<em><?php esc_html_e( 'Put up to four slabs side by side, lot by lot.', 'grantrade' ); ?></em><small><?php esc_html_e( 'Browse and compare', 'grantrade' ); ?> &rarr;</small>
		</a>
		<button type="button" class="gt-tool" data-gt-open-saved>
			<span class="gt-tool-num">03</span><strong><?php esc_html_e( 'Project board', 'grantrade' ); ?></strong>
			<em><?php esc_html_e( 'Saved slabs in one list, one inquiry.', 'grantrade' ); ?></em><small><?php esc_html_e( 'Open your board', 'grantrade' ); ?> &rarr;</small>
		</button>
		<a class="gt-tool" href="<?php echo esc_url( $gt_sample ); ?>">
			<span class="gt-tool-num">04</span><strong><?php esc_html_e( 'Samples & holds', 'grantrade' ); ?></strong>
			<em><?php esc_html_e( 'Request a sample or ask the team to hold a lot.', 'grantrade' ); ?></em><small><?php esc_html_e( 'Send a request', 'grantrade' ); ?> &rarr;</small>
		</a>
	</div>
	<form class="gt-calc" data-gt-calc>
		<div class="gt-calc-copy">
			<p class="gt-eyebrow gt-eyebrow-light"><?php esc_html_e( 'Slab calculator', 'grantrade' ); ?></p>
			<h3><?php esc_html_e( 'How much stone does the job need?', 'grantrade' ); ?></h3>
			<p><?php esc_html_e( 'Enter the finished piece in inches. Add a slab size and we estimate whole slabs, waste included.', 'grantrade' ); ?></p>
		</div>
		<div class="gt-calc-fields">
			<label><?php esc_html_e( 'Piece length (in)', 'grantrade' ); ?><input name="length" type="number" min="1" step="0.25" inputmode="decimal" placeholder="96" /></label>
			<label><?php esc_html_e( 'Piece width (in)', 'grantrade' ); ?><input name="width" type="number" min="1" step="0.25" inputmode="decimal" placeholder="42" /></label>
			<label><?php esc_html_e( 'Pieces', 'grantrade' ); ?><input name="pieces" type="number" min="1" step="1" inputmode="numeric" value="1" /></label>
			<label><?php esc_html_e( 'Waste %', 'grantrade' ); ?><input name="waste" type="number" min="0" max="100" step="1" inputmode="numeric" value="15" /></label>
			<label><?php esc_html_e( 'Slab length (in)', 'grantrade' ); ?><input name="slabLength" type="number" min="1" step="0.25" inputmode="decimal" placeholder="126" /></label>
			<label><?php esc_html_e( 'Slab width (in)', 'grantrade' ); ?><input name="slabWidth" type="number" min="1" step="0.25" inputmode="decimal" placeholder="74" /></label>
		</div>
		<output class="gt-calc-out" data-gt-calc-out aria-live="polite">
			<strong>—</strong><span><?php esc_html_e( 'Square feet, waste included', 'grantrade' ); ?></span>
		</output>
	</form>
</div></section>

<section class="gt-section"><div class="gt-wrap gt-split">
	<div>
		<p class="gt-eyebrow"><?php esc_html_e( 'For fabricators & the trade', 'grantrade' ); ?></p>
		<h2><?php esc_html_e( 'Choose the actual slab, not a sample of it', 'grantrade' ); ?></h2>
		<p class="gt-muted"><?php esc_html_e( 'Every catalog photo is the slab itself, with its lot number, thickness and finish where recorded. Save slabs, compare up to four, then send one inquiry — the yard team confirms availability, samples and holds.', 'grantrade' ); ?></p>
		<ol class="gt-steps">
			<li><span>01</span><div><strong><?php esc_html_e( 'Find the lot', 'grantrade' ); ?></strong><p><?php esc_html_e( 'Search the full catalog by name, family, finish or lot number.', 'grantrade' ); ?></p></div></li>
			<li><span>02</span><div><strong><?php esc_html_e( 'Send one inquiry', 'grantrade' ); ?></strong><p><?php esc_html_e( 'Lot and GT numbers travel with every request, sample or hold.', 'grantrade' ); ?></p></div></li>
			<li><span>03</span><div><strong><?php esc_html_e( 'See it in Carlstadt', 'grantrade' ); ?></strong><p><?php esc_html_e( 'Walk the warehouse and inspect the slab before fabrication.', 'grantrade' ); ?></p></div></li>
		</ol>
		<div class="gt-actions">
			<a class="gt-btn" href="<?php echo esc_url( $gt_trade ); ?>"><?php esc_html_e( 'Trade account inquiry', 'grantrade' ); ?></a>
			<a class="gt-btn gt-btn-ghost-dark" href="<?php echo esc_url( $gt_sample ); ?>"><?php esc_html_e( 'Request a sample', 'grantrade' ); ?></a>
		</div>
	</div>
	<figure class="gt-split-figure">
		<img class="gt-split-img" src="<?php echo esc_url( grantrade_v2_family_image( 'marble' ) ); ?>" alt="" width="1200" height="896" loading="lazy" decoding="async" />
		<figcaption><?php esc_html_e( 'Full-size slab photography · lot numbers where recorded', 'grantrade' ); ?></figcaption>
	</figure>
</div></section>

<section class="gt-yard">
	<img class="gt-yard-img" src="<?php echo esc_url( grantrade_v2_family_image( 'granite' ) ); ?>" alt="" width="1600" height="900" loading="lazy" decoding="async" />
	<div class="gt-wrap gt-yard-in">
		<div>
			<p class="gt-eyebrow gt-eyebrow-light"><?php echo esc_html( $gt_c['addr1'] . ' · ' . $gt_c['addr2'] ); ?></p>
			<h2><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_banner_heading', 'Come walk the slab yard' ) ); ?></h2>
			<p class="gt-yard-hours"><?php echo esc_html( $gt_c['hours'] ); ?></p>
			<p><?php esc_html_e( 'One warehouse, eight stone families. Schedule crane staging for a client visit, or simply walk in during yard hours.', 'grantrade' ); ?></p>
		</div>
		<div class="gt-yard-actions">
			<a class="gt-btn" href="<?php echo esc_url( $gt_visit ); ?>"><?php esc_html_e( 'Schedule a visit', 'grantrade' ); ?></a>
			<a class="gt-btn gt-btn-ghost" href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a>
			<a class="gt-arrow gt-yard-link" href="<?php echo esc_url( grantrade_get_page_url( 'showroom' ) ); ?>"><?php esc_html_e( 'Showroom & yard', 'grantrade' ); ?> &rarr;</a>
		</div>
	</div>
</section>
<?php
get_footer();
