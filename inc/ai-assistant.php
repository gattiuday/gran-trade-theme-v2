<?php
/**
 * Gran Trade stone assistant.
 *
 * Works with NO paid key: deterministic retrieval over the published
 * gt_slab catalog + verified site facts. Optional: an OpenAI-compatible
 * provider may rephrase the same retrieved facts server-side. The key is
 * read from the GRAN_TRADE_AI_API_KEY wp-config constant first, else the
 * admin setting (never printed, never sent to the browser). Any provider
 * error falls back to the deterministic answer. No private data is used:
 * only published catalog fields and public contact facts.
 *
 * @package GranTradeV2
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function grantrade_v2_ai_settings() {
	$saved = get_option( 'gt_v2_ai_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();
	return array(
		'enabled'  => ! isset( $saved['enabled'] ) || '1' === $saved['enabled'],
		'endpoint' => defined( 'GRAN_TRADE_AI_ENDPOINT' ) ? GRAN_TRADE_AI_ENDPOINT : ( isset( $saved['endpoint'] ) ? $saved['endpoint'] : 'https://api.openai.com/v1/chat/completions' ),
		'model'    => defined( 'GRAN_TRADE_AI_MODEL' ) ? GRAN_TRADE_AI_MODEL : ( isset( $saved['model'] ) ? $saved['model'] : '' ),
		'key'      => defined( 'GRAN_TRADE_AI_API_KEY' ) ? GRAN_TRADE_AI_API_KEY : ( isset( $saved['key'] ) ? $saved['key'] : '' ),
	);
}

function grantrade_v2_ai_admin_menu() {
	add_options_page( __( 'Gran Trade AI Assistant', 'grantrade' ), __( 'Gran Trade AI', 'grantrade' ), 'manage_options', 'gt-v2-ai', 'grantrade_v2_ai_admin_page' );
}
add_action( 'admin_menu', 'grantrade_v2_ai_admin_menu' );

function grantrade_v2_ai_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['gt_v2_ai_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gt_v2_ai_nonce'] ) ), 'gt_v2_ai_save' ) ) {
		$old = get_option( 'gt_v2_ai_settings', array() );
		$old = is_array( $old ) ? $old : array();
		$key = isset( $_POST['gt_ai_key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['gt_ai_key'] ) ) ) : '';
		update_option( 'gt_v2_ai_settings', array(
			'enabled'  => isset( $_POST['gt_ai_enabled'] ) ? '1' : '0',
			'endpoint' => isset( $_POST['gt_ai_endpoint'] ) ? esc_url_raw( wp_unslash( $_POST['gt_ai_endpoint'] ) ) : '',
			'model'    => isset( $_POST['gt_ai_model'] ) ? sanitize_text_field( wp_unslash( $_POST['gt_ai_model'] ) ) : '',
			'key'      => '' !== $key ? $key : ( isset( $old['key'] ) ? $old['key'] : '' ),
		) );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Saved.', 'grantrade' ) . '</p></div>';
	}
	$s = grantrade_v2_ai_settings();
	?>
	<div class="wrap"><h1><?php esc_html_e( 'Gran Trade AI Assistant', 'grantrade' ); ?></h1>
	<p><?php esc_html_e( 'The assistant already works for free from the slab catalog. A paid provider key is optional and only improves wording; it never adds facts. Prefer the GRAN_TRADE_AI_API_KEY constant in wp-config.php over storing a key here.', 'grantrade' ); ?></p>
	<form method="post"><?php wp_nonce_field( 'gt_v2_ai_save', 'gt_v2_ai_nonce' ); ?>
	<table class="form-table">
	<tr><th><label for="gt_ai_enabled"><?php esc_html_e( 'Show assistant', 'grantrade' ); ?></label></th>
	<td><input type="checkbox" id="gt_ai_enabled" name="gt_ai_enabled" value="1" <?php checked( $s['enabled'] ); ?> /></td></tr>
	<tr><th><label for="gt_ai_endpoint"><?php esc_html_e( 'Provider endpoint (OpenAI-compatible)', 'grantrade' ); ?></label></th>
	<td><input class="regular-text" id="gt_ai_endpoint" name="gt_ai_endpoint" value="<?php echo esc_attr( $s['endpoint'] ); ?>" /></td></tr>
	<tr><th><label for="gt_ai_model"><?php esc_html_e( 'Model', 'grantrade' ); ?></label></th>
	<td><input class="regular-text" id="gt_ai_model" name="gt_ai_model" value="<?php echo esc_attr( $s['model'] ); ?>" /></td></tr>
	<tr><th><label for="gt_ai_key"><?php esc_html_e( 'API key (leave blank to keep current)', 'grantrade' ); ?></label></th>
	<td><input type="password" autocomplete="off" class="regular-text" id="gt_ai_key" name="gt_ai_key" value="" placeholder="<?php echo $s['key'] ? esc_attr__( 'Key saved', 'grantrade' ) : esc_attr__( 'No key — free mode', 'grantrade' ); ?>" /></td></tr>
	</table><?php submit_button(); ?></form></div>
	<?php
}

/** Score published slabs against a question. Real fields only. */
function grantrade_v2_ai_retrieve( $question, $limit = 6 ) {
	$q      = strtolower( $question );
	$words  = array_filter( preg_split( '/[^a-z0-9]+/', $q ), function ( $w ) { return strlen( $w ) > 2; } );
	$stop   = array( 'the','and','for','with','what','which','show','find','need','want','looking','slab','slabs','stone','stones','you','have','any','please','kitchen','counter','countertop' );
	$words  = array_diff( $words, $stop );
	$scored = array();
	foreach ( grantrade_v2_catalog() as $s ) {
		$score = 0;
		$fields = array(
			array( strtolower( $s['name'] ), 6 ), array( strtolower( $s['categoryLabel'] . ' ' . $s['category'] ), 5 ),
			array( strtolower( implode( ' ', (array) $s['colors'] ) ), 4 ), array( strtolower( (string) $s['finish'] ), 3 ),
			array( strtolower( (string) $s['thickness'] ), 3 ), array( strtolower( $s['gtNumber'] . ' ' . $s['lotNumber'] ), 8 ),
			array( strtolower( (string) $s['origin'] . ' ' . (string) $s['application'] . ' ' . implode( ' ', (array) $s['tags'] ) ), 2 ),
		);
		foreach ( $words as $w ) {
			foreach ( $fields as $f ) {
				if ( false !== strpos( $f[0], $w ) ) {
					$score += $f[1];
				}
			}
		}
		if ( preg_match( '/\b(2|3)\s*cm\b/', $q, $m ) && false !== stripos( (string) $s['thickness'], $m[1] ) ) {
			$score += 4;
		}
		if ( $score > 0 ) {
			$scored[] = array( $score, $s );
		}
	}
	usort( $scored, function ( $a, $b ) { return $b[0] <=> $a[0]; } );
	return array_map( function ( $r ) { return $r[1]; }, array_slice( $scored, 0, $limit ) );
}

function grantrade_v2_ai_fact_answer( $question ) {
	$q = strtolower( $question );
	$c = grantrade_v2_contact();
	if ( preg_match( '/hour|open|close|saturday|sunday/', $q ) ) {
		return sprintf( __( 'Yard hours: %s. We are at %s, %s.', 'grantrade' ), $c['hours'], $c['addr1'], $c['addr2'] );
	}
	if ( preg_match( '/where|address|located|directions|visit/', $q ) ) {
		return sprintf( __( 'Gran Trade is at %s, %s. Call %s before a visit and the team can stage slabs for you.', 'grantrade' ), $c['addr1'], $c['addr2'], $c['phone'] );
	}
	if ( preg_match( '/phone|call|contact|email/', $q ) ) {
		return sprintf( __( 'Call %s (desks %s / %s) or email %s.', 'grantrade' ), $c['phone'], $c['desk1'], $c['desk2'], $c['email'] );
	}
	if ( preg_match( '/price|cost|quote|sample|hold|reserve|available|stock/', $q ) ) {
		return __( 'Pricing, samples, holds and live lot availability are confirmed by the yard team — send the inquiry form with the slab name and lot number, or call the yard. I can still show matching slabs from the catalog below.', 'grantrade' );
	}
	return '';
}

function grantrade_v2_ai_provider_answer( $question, $stones, $fallback ) {
	$s = grantrade_v2_ai_settings();
	if ( empty( $s['key'] ) || empty( $s['model'] ) || empty( $s['endpoint'] ) ) {
		return $fallback;
	}
	$facts = array();
	foreach ( $stones as $st ) {
		$facts[] = array_intersect_key( $st, array_flip( array( 'name','categoryLabel','gtNumber','lotNumber','thickness','size','finish','origin','colors','permalink' ) ) );
	}
	$c = grantrade_v2_contact();
	$body = array(
		'model' => $s['model'], 'temperature' => 0.2, 'max_tokens' => 300,
		'messages' => array(
			array( 'role' => 'system', 'content' => 'You are the Gran Trade stone assistant. Answer ONLY from the JSON catalog facts and site facts provided. Never invent prices, stock, specs or claims. If facts are missing, say the yard team can confirm. Keep it under 120 words.' ),
			array( 'role' => 'user', 'content' => wp_json_encode( array(
				'question' => $question, 'catalog' => $facts,
				'site' => array( 'address' => $c['addr1'] . ', ' . $c['addr2'], 'phone' => $c['phone'], 'hours' => $c['hours'], 'email' => $c['email'] ),
			) ) ),
		),
	);
	$res = wp_remote_post( $s['endpoint'], array(
		'timeout' => 12,
		'headers' => array( 'Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $s['key'] ),
		'body'    => wp_json_encode( $body ),
	) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return $fallback;
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	$text = isset( $data['choices'][0]['message']['content'] ) ? trim( (string) $data['choices'][0]['message']['content'] ) : '';
	return '' !== $text ? $text : $fallback;
}

function grantrade_v2_ai_ask() {
	if ( ! check_ajax_referer( 'gt_v2_ai_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Session expired. Please refresh the page.', 'grantrade' ) ), 403 );
	}
	if ( function_exists( 'grantrade_check_rate_limit' ) && ! grantrade_check_rate_limit( 'gt_v2_ai', 20, 600 ) ) {
		wp_send_json_error( array( 'message' => __( 'Too many questions for now. Please wait a few minutes or call the yard.', 'grantrade' ) ), 429 );
	}
	$question = isset( $_POST['question'] ) ? substr( sanitize_text_field( wp_unslash( $_POST['question'] ) ), 0, 500 ) : '';
	if ( '' === trim( $question ) ) {
		wp_send_json_error( array( 'message' => __( 'Ask about a stone, colour, finish, thickness or lot number.', 'grantrade' ) ), 400 );
	}
	$stones = grantrade_v2_ai_retrieve( $question );
	$fact   = grantrade_v2_ai_fact_answer( $question );
	if ( $stones ) {
		$names = implode( ', ', array_map( function ( $s ) { return $s['name']; }, array_slice( $stones, 0, 3 ) ) );
		$answer = trim( $fact . ' ' . sprintf( __( 'From the current catalog, start with: %s. Open a slab for its full photo and specs, then send an inquiry with the lot number to confirm availability.', 'grantrade' ), $names ) );
	} elseif ( $fact ) {
		$answer = $fact;
	} else {
		$answer = __( 'I could not match that to a published slab. Try a family (quartzite, granite, marble, quartz), a colour, a finish, 2 cm / 3 cm, or a lot number — or browse Collections.', 'grantrade' );
	}
	$answer = grantrade_v2_ai_provider_answer( $question, $stones, $answer );
	wp_send_json_success( array(
		'answer' => $answer,
		'stones' => array_map( function ( $s ) {
			return array( 'name' => $s['name'], 'categoryLabel' => $s['categoryLabel'], 'lotNumber' => $s['lotNumber'], 'thickness' => $s['thickness'], 'finish' => $s['finish'], 'image1' => $s['image1'], 'permalink' => $s['permalink'] );
		}, $stones ),
	) );
}
add_action( 'wp_ajax_gt_v2_ai_ask', 'grantrade_v2_ai_ask' );
add_action( 'wp_ajax_nopriv_gt_v2_ai_ask', 'grantrade_v2_ai_ask' );
