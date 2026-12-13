<?php
/** @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gt_c  = grantrade_v2_contact();
$gt_ai = grantrade_v2_ai_settings();
?>
</main>
<footer class="gt-footer"><div class="gt-wrap">
	<div class="gt-footer-grid">
		<div>
			<?php grantrade_v2_logo(); ?>
			<p class="gt-muted"><?php esc_html_e( 'Wholesale natural and engineered stone slabs, tile and monuments, stocked in Carlstadt, New Jersey.', 'grantrade' ); ?></p>
			<?php if ( function_exists( 'grantrade_render_social_links' ) ) { echo grantrade_render_social_links(); } ?>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Explore', 'grantrade' ); ?>"><h3><?php esc_html_e( 'Explore', 'grantrade' ); ?></h3>
			<?php
			if ( ! grantrade_v2_nav_menu( 'footer_explore', 'gt-footer-links' ) ) {
				echo '<ul class="gt-footer-links">';
				foreach ( array( 'home' => 'Home', 'about' => 'About Us', 'collections' => 'Collections', 'showroom' => 'Showroom', 'contact' => 'Contact Us' ) as $gt_slug => $gt_label ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( grantrade_get_page_url( $gt_slug ) ), esc_html( $gt_label ) );
				}
				echo '</ul>';
			}
			?>
		</nav>
		<nav aria-label="<?php esc_attr_e( 'Stone families', 'grantrade' ); ?>"><h3><?php esc_html_e( 'Stone Families', 'grantrade' ); ?></h3>
			<?php
			if ( true ) { // Always the clean 8 live families; old duplicate menus ignored.
				echo '<ul class="gt-footer-links">';
				foreach ( grantrade_v2_live_families() as $gt_slug => $gt_label ) {
					printf( '<li><a href="%s">%s</a></li>', esc_url( add_query_arg( 'category', $gt_slug, $gt_c['collections'] ) ), esc_html( $gt_label ) );
				}
				echo '</ul>';
			}
			?>
		</nav>
		<div><h3><?php esc_html_e( 'Visit the Warehouse', 'grantrade' ); ?></h3>
			<p><?php echo esc_html( $gt_c['addr1'] ); ?><br /><?php echo esc_html( $gt_c['addr2'] ); ?></p>
			<p>
				<a href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a><br />
				<a href="tel:2014389339"><?php echo esc_html( $gt_c['desk1'] ); ?></a><br />
				<a href="tel:2014388126"><?php echo esc_html( $gt_c['desk2'] ); ?></a><br />
				<a href="mailto:<?php echo esc_attr( $gt_c['email'] ); ?>"><?php echo esc_html( $gt_c['email'] ); ?></a>
			</p>
			<p class="gt-muted gt-small"><?php echo esc_html( $gt_c['hours'] ); ?></p>
		</div>
	</div>
	<div class="gt-footer-bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'grantrade' ); ?></span>
		<span><?php esc_html_e( 'Wholesale Stone Distributor · Bergen County, New Jersey', 'grantrade' ); ?></span>
	</div>
</div></footer>

<div class="gt-scrim" data-gt-scrim hidden></div>
<aside class="gt-drawer" data-gt-drawer aria-label="<?php esc_attr_e( 'Saved slabs', 'grantrade' ); ?>" hidden>
	<div class="gt-drawer-head"><h2><?php esc_html_e( 'Saved Slabs', 'grantrade' ); ?></h2>
	<button type="button" class="gt-close" data-gt-close-drawer aria-label="<?php esc_attr_e( 'Close', 'grantrade' ); ?>">&times;</button></div>
	<div data-gt-saved-list></div>
	<a class="gt-btn gt-btn-block" data-gt-saved-inquiry href="<?php echo esc_url( $gt_c['contact'] ); ?>"><?php esc_html_e( 'Inquire about saved slabs', 'grantrade' ); ?></a>
</aside>

<div class="gt-compare-tray" data-gt-compare-tray hidden>
	<span data-gt-compare-label></span>
	<button type="button" class="gt-btn gt-btn-small" data-gt-compare-open><?php esc_html_e( 'Compare', 'grantrade' ); ?></button>
	<button type="button" class="gt-textbtn" data-gt-compare-clear><?php esc_html_e( 'Clear', 'grantrade' ); ?></button>
</div>
<dialog class="gt-dialog" data-gt-compare-dialog aria-label="<?php esc_attr_e( 'Compare slabs', 'grantrade' ); ?>">
	<div class="gt-drawer-head"><h2><?php esc_html_e( 'Compare Slabs', 'grantrade' ); ?></h2>
	<button type="button" class="gt-close" data-gt-compare-close aria-label="<?php esc_attr_e( 'Close', 'grantrade' ); ?>">&times;</button></div>
	<div class="gt-compare-scroll" data-gt-compare-body></div>
</dialog>

<?php if ( $gt_ai['enabled'] ) : ?>
<div class="gt-ai" data-gt-ai>
	<button type="button" class="gt-ai-fab" data-gt-ai-open aria-expanded="false"><?php esc_html_e( 'Ask the stone assistant', 'grantrade' ); ?></button>
	<section class="gt-ai-panel" data-gt-ai-panel aria-label="<?php esc_attr_e( 'Gran Trade stone assistant', 'grantrade' ); ?>" hidden>
		<div class="gt-drawer-head"><h2><?php esc_html_e( 'Stone Assistant', 'grantrade' ); ?></h2>
		<button type="button" class="gt-close" data-gt-ai-close aria-label="<?php esc_attr_e( 'Close', 'grantrade' ); ?>">&times;</button></div>
		<p class="gt-muted gt-small"><?php esc_html_e( 'Answers come only from the published slab catalog and yard facts. Prices and live availability are confirmed by the team.', 'grantrade' ); ?></p>
		<div class="gt-ai-log" data-gt-ai-log aria-live="polite"></div>
		<div class="gt-ai-suggestions">
			<button type="button" data-gt-ai-suggest><?php esc_html_e( 'White quartzite 3 cm', 'grantrade' ); ?></button>
			<button type="button" data-gt-ai-suggest><?php esc_html_e( 'Yard hours', 'grantrade' ); ?></button>
			<button type="button" data-gt-ai-suggest><?php esc_html_e( 'Honed marble', 'grantrade' ); ?></button>
		</div>
		<form data-gt-ai-form>
			<label class="gt-sr" for="gt-ai-q"><?php esc_html_e( 'Your question', 'grantrade' ); ?></label>
			<input id="gt-ai-q" name="question" maxlength="500" placeholder="<?php esc_attr_e( 'Family, colour, finish, lot number…', 'grantrade' ); ?>" required />
			<button class="gt-btn gt-btn-small" type="submit"><?php esc_html_e( 'Ask', 'grantrade' ); ?></button>
		</form>
		<noscript><p><a href="<?php echo esc_url( $gt_c['collections'] ); ?>"><?php esc_html_e( 'Browse Collections', 'grantrade' ); ?></a></p></noscript>
	</section>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
