<?php
/**
 * Wholesale inquiry handler: same fields, gt_inquiry storage, security
 * checks and recipient option as V1, plus a JavaScript-off fallback.
 * AJAX: action=grantrade_submit_inquiry. No-JS: admin-post.php, same action.
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function grantrade_v2_inquiry_respond( $ok, $message, $status = 200, $extra = array() ) {
	if ( ! empty( $_POST['gt_nojs'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in handler.
		$back = wp_get_referer() ? wp_get_referer() : grantrade_get_page_url( 'contact' );
		wp_safe_redirect( add_query_arg( array( 'gt_inquiry' => $ok ? 'sent' : 'error', 'gt_msg' => rawurlencode( $message ) ), $back ) );
		exit;
	}
	if ( $ok ) {
		wp_send_json_success( array_merge( array( 'message' => $message ), $extra ) );
	}
	wp_send_json_error( array( 'message' => $message ), $status );
}

function grantrade_handle_inquiry_ajax() {
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		grantrade_v2_inquiry_respond( false, __( 'Invalid request method.', 'grantrade' ), 405 );
	}
	if ( ! check_ajax_referer( 'grantrade_inquiry_nonce', 'nonce', false ) ) {
		grantrade_v2_inquiry_respond( false, __( 'Security session expired. Please refresh the page and submit again.', 'grantrade' ), 403 );
	}
	$bot = isset( $_POST['bot_field'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['bot_field'] ) ) ) : '';
	if ( '' !== $bot ) {
		grantrade_v2_inquiry_respond( false, __( 'Automated submission blocked.', 'grantrade' ), 403 );
	}
	if ( function_exists( 'grantrade_check_rate_limit' ) && ! grantrade_check_rate_limit( 'builtin_inquiry', 8, 600 ) ) {
		grantrade_v2_inquiry_respond( false, __( 'Too many inquiries sent recently. Please wait 10 minutes or call the yard directly.', 'grantrade' ), 429 );
	}
	if ( function_exists( 'grantrade_verify_form_token' ) ) {
		$token = isset( $_POST['_gt_form_token'] ) ? sanitize_text_field( wp_unslash( $_POST['_gt_form_token'] ) ) : '';
		$check = grantrade_verify_form_token( $token );
		if ( is_wp_error( $check ) ) {
			grantrade_v2_inquiry_respond( false, $check->get_error_message(), 400 );
		}
	}
	$raw = array();
	foreach ( array( 'fullName', 'companyName', 'email', 'phone', 'inquiryType', 'stonesOfInterest', 'message' ) as $k ) {
		$raw[ $k ] = isset( $_POST[ $k ] ) ? (string) wp_unslash( $_POST[ $k ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
	}
	if ( function_exists( 'grantrade_array_has_malicious_payload' ) && grantrade_array_has_malicious_payload( $raw ) ) {
		grantrade_v2_inquiry_respond( false, __( 'Your submission contains unsupported scripts or links and was blocked.', 'grantrade' ), 400 );
	}
	$name    = substr( sanitize_text_field( $raw['fullName'] ), 0, 120 );
	$company = substr( sanitize_text_field( $raw['companyName'] ? $raw['companyName'] : 'Individual / Homeowner' ), 0, 160 );
	$email   = substr( sanitize_email( $raw['email'] ), 0, 160 );
	$phone   = substr( sanitize_text_field( $raw['phone'] ), 0, 40 );
	$type    = substr( sanitize_text_field( $raw['inquiryType'] ? $raw['inquiryType'] : 'general' ), 0, 80 );
	$stones  = substr( sanitize_text_field( $raw['stonesOfInterest'] ? $raw['stonesOfInterest'] : 'Full Catalog Inquiry' ), 0, 200 );
	$message = substr( sanitize_textarea_field( $raw['message'] ), 0, 3000 );
	if ( function_exists( 'grantrade_validate_genuine_email' ) ) {
		$check = grantrade_validate_genuine_email( $raw['email'] );
		if ( is_wp_error( $check ) ) {
			grantrade_v2_inquiry_respond( false, $check->get_error_message(), 400 );
		}
	}
	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		grantrade_v2_inquiry_respond( false, __( 'Please provide your name, a valid email address, and project details.', 'grantrade' ), 400 );
	}
	$dup = 'gt_inq_dup_' . sha1( strtolower( $email ) . '|' . $message );
	if ( false !== get_transient( $dup ) ) {
		grantrade_v2_inquiry_respond( false, __( 'This exact inquiry was already received moments ago.', 'grantrade' ), 429 );
	}
	set_transient( $dup, 1, 60 );

	$content = sprintf(
		"Customer: %s\nCompany / Fabricator: %s\nEmail: %s\nPhone: %s\nInquiry Type: %s\nSlabs / Lot Interest: %s\n\nDetails:\n%s",
		$name, $company, $email, $phone, $type, $stones, $message
	);
	$post_id = wp_insert_post( array(
		'post_type'    => 'gt_inquiry',
		'post_status'  => 'private',
		'post_title'   => sprintf( '%s — %s (%s)', $name, $stones, current_time( 'M j, Y g:i A' ) ),
		'post_content' => $content,
	) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		foreach ( array( '_gt_inq_name' => $name, '_gt_inq_email' => $email, '_gt_inq_phone' => $phone, '_gt_inq_company' => $company, '_gt_inq_stones' => $stones, '_gt_inq_type' => $type, '_gt_inq_status' => 'new' ) as $k => $v ) {
			update_post_meta( $post_id, $k, $v );
		}
	}
	// Live recipient (V1 option kept; default corrected to sales desk).
	$to      = grantrade_get_option( 'gt_inquiry_email', 'sales.grantrade@gmail.com' );
	$safe    = function_exists( 'grantrade_sanitize_header_name' ) ? grantrade_sanitize_header_name( $name ) : $name;
	$sent    = wp_mail(
		$to,
		sprintf( '[Gran Trade Inquiry] %s — %s', substr( $stones, 0, 80 ), $safe ),
		$content,
		array( 'Content-Type: text/plain; charset=UTF-8', sprintf( 'Reply-To: %s <%s>', $safe ? $safe : 'Website Visitor', $email ) )
	);
	grantrade_v2_inquiry_respond( true, __( 'Thank you. Your inquiry was received — the yard team will reply shortly.', 'grantrade' ), 200, array( 'postId' => $post_id, 'mailSent' => (bool) $sent ) );
}
add_action( 'wp_ajax_grantrade_submit_inquiry', 'grantrade_handle_inquiry_ajax' );
add_action( 'wp_ajax_nopriv_grantrade_submit_inquiry', 'grantrade_handle_inquiry_ajax' );
add_action( 'admin_post_grantrade_submit_inquiry', 'grantrade_handle_inquiry_ajax' );
add_action( 'admin_post_nopriv_grantrade_submit_inquiry', 'grantrade_handle_inquiry_ajax' );
