<?php
/** Template Name: Contact Us
 * Existing inquiry flow (gt_inquiry + wp_mail), lot prefill, optional WPForms.
 * No "Follow & Reviews" block (removed live at owner word).
 * @package GranTradeV2 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$gt_c = grantrade_v2_contact();
$gt_page_id = (int) get_queried_object_id();
$gt_q = function ( $k ) { return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; }; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$gt_stones = $gt_q( 'stones' );
if ( ! $gt_stones && $gt_q( 'stone' ) ) {
	$gt_stones = $gt_q( 'stone' );
	if ( $gt_q( 'gt' ) ) { $gt_stones .= ' · ' . $gt_q( 'gt' ); }
	if ( $gt_q( 'lot' ) ) { $gt_stones .= ' · Lot ' . $gt_q( 'lot' ); }
}
$gt_inquiry = in_array( $gt_q( 'inquiry' ), array( 'hold', 'sample', 'staging', 'trade-account', 'monuments', 'general' ), true ) ? $gt_q( 'inquiry' ) : 'hold';
$gt_wpforms = absint( grantrade_get_page_field( $gt_page_id, '_gt_wpforms_id', '' ) );
?>
<section class="gt-pagehead"><div class="gt-wrap">
	<p class="gt-eyebrow"><?php esc_html_e( 'Contact', 'grantrade' ); ?></p>
	<h1><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_page_heading', 'Talk to the yard' ) ); ?></h1>
</div></section>
<section class="gt-section gt-section-tight"><div class="gt-wrap gt-contact-grid">
	<aside class="gt-contact-card">
		<h2><?php esc_html_e( 'Warehouse', 'grantrade' ); ?></h2>
		<p><?php echo esc_html( $gt_c['addr1'] ); ?><br /><?php echo esc_html( $gt_c['addr2'] ); ?></p>
		<p><strong><?php esc_html_e( 'Main', 'grantrade' ); ?></strong><br /><a href="tel:<?php echo esc_attr( $gt_c['raw'] ); ?>"><?php echo esc_html( $gt_c['phone'] ); ?></a></p>
		<p><strong><?php esc_html_e( 'Desks', 'grantrade' ); ?></strong><br />
		<a href="tel:2014389339"><?php echo esc_html( $gt_c['desk1'] ); ?></a><br />
		<a href="tel:2014388126"><?php echo esc_html( $gt_c['desk2'] ); ?></a></p>
		<p><strong><?php esc_html_e( 'Fax', 'grantrade' ); ?></strong><br /><?php echo esc_html( $gt_c['fax'] ); ?></p>
		<p><strong><?php esc_html_e( 'Email', 'grantrade' ); ?></strong><br /><a href="mailto:<?php echo esc_attr( $gt_c['email'] ); ?>"><?php echo esc_html( $gt_c['email'] ); ?></a></p>
		<p class="gt-muted gt-small"><?php echo esc_html( $gt_c['hours'] ); ?></p>
	</aside>
	<div class="gt-form-card">
		<h2><?php echo esc_html( grantrade_get_page_field( $gt_page_id, '_gt_form_heading', 'Send a warehouse inquiry' ) ); ?></h2>
		<?php if ( $gt_q( 'gt_inquiry' ) ) : ?>
		<p class="gt-notice" role="status"><?php echo esc_html( $gt_q( 'gt_msg' ) ? $gt_q( 'gt_msg' ) : ( 'sent' === $gt_q( 'gt_inquiry' ) ? __( 'Thank you. Your inquiry was received.', 'grantrade' ) : __( 'Please check the form and try again.', 'grantrade' ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( $gt_wpforms > 0 && shortcode_exists( 'wpforms' ) ) : ?>
			<?php echo do_shortcode( '[wpforms id="' . $gt_wpforms . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
		<form data-gt-inquiry method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="grantrade_submit_inquiry" />
			<input type="hidden" name="gt_nojs" value="1" data-gt-nojs />
			<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'grantrade_inquiry_nonce' ) ); ?>" />
			<input type="hidden" name="_gt_form_token" value="<?php echo esc_attr( function_exists( 'grantrade_create_form_token' ) ? grantrade_create_form_token() : '' ); ?>" />
			<p class="gt-honeypot" aria-hidden="true"><label><?php esc_html_e( 'Leave blank', 'grantrade' ); ?> <input name="bot_field" tabindex="-1" autocomplete="off" /></label></p>
			<div class="gt-form-row">
				<div><label for="fullName"><?php esc_html_e( 'Full name *', 'grantrade' ); ?></label><input id="fullName" name="fullName" autocomplete="name" required /></div>
				<div><label for="companyName"><?php esc_html_e( 'Company / fabricator', 'grantrade' ); ?></label><input id="companyName" name="companyName" autocomplete="organization" /></div>
			</div>
			<div class="gt-form-row">
				<div><label for="email"><?php esc_html_e( 'Email *', 'grantrade' ); ?></label><input id="email" name="email" type="email" autocomplete="email" required /></div>
				<div><label for="phone"><?php esc_html_e( 'Phone *', 'grantrade' ); ?></label><input id="phone" name="phone" type="tel" autocomplete="tel" required /></div>
			</div>
			<div><label for="inquiryType"><?php esc_html_e( 'Inquiry type *', 'grantrade' ); ?></label>
			<select id="inquiryType" name="inquiryType" required>
				<option value="hold"<?php selected( $gt_inquiry, 'hold' ); ?>><?php esc_html_e( 'Check slab availability & place hold', 'grantrade' ); ?></option>
				<option value="sample"<?php selected( $gt_inquiry, 'sample' ); ?>><?php esc_html_e( 'Request a sample', 'grantrade' ); ?></option>
				<option value="staging"<?php selected( $gt_inquiry, 'staging' ); ?>><?php esc_html_e( 'Plan crane staging for client visit', 'grantrade' ); ?></option>
				<option value="trade-account"<?php selected( $gt_inquiry, 'trade-account' ); ?>><?php esc_html_e( 'Fabricator / trade account', 'grantrade' ); ?></option>
				<option value="monuments"<?php selected( $gt_inquiry, 'monuments' ); ?>><?php esc_html_e( 'Monument inventory', 'grantrade' ); ?></option>
				<option value="general"<?php selected( $gt_inquiry, 'general' ); ?>><?php esc_html_e( 'General stone question', 'grantrade' ); ?></option>
			</select></div>
			<div><label for="stonesOfInterest"><?php esc_html_e( 'Stones of interest / lot numbers', 'grantrade' ); ?></label>
			<input id="stonesOfInterest" name="stonesOfInterest" value="<?php echo esc_attr( $gt_stones ); ?>" /></div>
			<div><label for="message"><?php esc_html_e( 'Project details *', 'grantrade' ); ?></label>
			<textarea id="message" name="message" rows="6" maxlength="3000" required></textarea></div>
			<p class="gt-notice" data-gt-inquiry-status role="status" hidden></p>
			<button class="gt-btn" type="submit"><?php esc_html_e( 'Send inquiry', 'grantrade' ); ?></button>
		</form>
		<?php endif; ?>
	</div>
</div></section>
<?php get_footer();
