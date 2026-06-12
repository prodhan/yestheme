<?php
/**
 * Google reviews: server-side fetch + cache + render. No widget plugin,
 * no third-party JS — the [yes_reviews] shortcode (used by the testimonials
 * pattern) renders cached HTML.
 *
 * API: Google Places API (New), Place Details
 *   GET https://places.googleapis.com/v1/places/{PLACE_ID}
 *   fields: rating, userRatingCount, reviews, googleMapsUri
 *   (reviews = up to 5 "most relevant", per API behaviour)
 *
 * Credentials come ONLY from wp-config.php constants — never hardcoded:
 *   define( 'YES_GOOGLE_PLACES_API_KEY', '...' );
 *   define( 'YES_GOOGLE_PLACE_ID', '...' );
 *
 * Caching: 12-hour transient (YESTHEME_REVIEWS_TTL), so the API is hit at
 * most twice a day. The last good payload is also kept in a non-expiring
 * option and served if a refresh fails. Manual refresh:
 *   - wp-admin: POST admin-post.php?action=yestheme_refresh_reviews (button
 *     on Settings → General is linked below), capability + nonce protected.
 *   - WP-CLI: `wp yestheme-reviews refresh`
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

const YESTHEME_REVIEWS_TTL       = 12 * HOUR_IN_SECONDS;
const YESTHEME_REVIEWS_TRANSIENT = 'yestheme_reviews';
const YESTHEME_REVIEWS_BACKUP    = 'yestheme_reviews_backup';

/**
 * Whether API credentials are configured.
 *
 * @return bool
 */
function yestheme_reviews_configured() {
	return defined( 'YES_GOOGLE_PLACES_API_KEY' ) && YES_GOOGLE_PLACES_API_KEY
		&& defined( 'YES_GOOGLE_PLACE_ID' ) && YES_GOOGLE_PLACE_ID;
}

/**
 * Fetch fresh data from the Places API. Returns a normalised array or
 * WP_Error. The API key travels in a request header, never in a URL that
 * could end up in logs.
 *
 * @return array|WP_Error
 */
function yestheme_reviews_fetch() {
	if ( ! yestheme_reviews_configured() ) {
		return new WP_Error( 'yestheme_reviews_unconfigured', 'Google Places credentials are not defined in wp-config.php.' );
	}

	$url      = 'https://places.googleapis.com/v1/places/' . rawurlencode( YES_GOOGLE_PLACE_ID );
	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 8,
			'headers' => array(
				'X-Goog-Api-Key'    => YES_GOOGLE_PLACES_API_KEY,
				'X-Goog-FieldMask'  => 'rating,userRatingCount,reviews,googleMapsUri',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'yestheme_reviews_http', 'Places API returned HTTP ' . wp_remote_retrieve_response_code( $response ) );
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['rating'] ) ) {
		return new WP_Error( 'yestheme_reviews_body', 'Unexpected Places API response shape.' );
	}

	$reviews = array();
	foreach ( (array) ( $body['reviews'] ?? array() ) as $r ) {
		$text = $r['text']['text'] ?? '';
		if ( '' === $text || empty( $r['rating'] ) ) {
			continue;
		}
		$reviews[] = array(
			'author' => sanitize_text_field( $r['authorAttribution']['displayName'] ?? __( 'Google user', 'yestheme' ) ),
			'rating' => max( 1, min( 5, (int) $r['rating'] ) ),
			'text'   => sanitize_textarea_field( $text ),
			'when'   => sanitize_text_field( $r['relativePublishTimeDescription'] ?? '' ),
		);
	}

	return array(
		'rating'  => round( (float) $body['rating'], 1 ),
		'count'   => (int) ( $body['userRatingCount'] ?? 0 ),
		'url'     => esc_url_raw( $body['googleMapsUri'] ?? 'https://search.google.com/local/reviews?placeid=' . rawurlencode( YES_GOOGLE_PLACE_ID ) ),
		'reviews' => $reviews,
		'fetched' => time(),
	);
}

/**
 * Cached review data: transient first, then refresh, then last-good backup.
 *
 * @param bool $force Skip the transient and refetch.
 * @return array|false
 */
function yestheme_reviews_data( $force = false ) {
	if ( ! $force ) {
		$cached = get_transient( YESTHEME_REVIEWS_TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	$fresh = yestheme_reviews_fetch();
	if ( ! is_wp_error( $fresh ) ) {
		set_transient( YESTHEME_REVIEWS_TRANSIENT, $fresh, YESTHEME_REVIEWS_TTL );
		update_option( YESTHEME_REVIEWS_BACKUP, $fresh, false );
		return $fresh;
	}

	// Serve the last good copy on failure; re-arm a short transient so the
	// API is not hammered while it is failing.
	$backup = get_option( YESTHEME_REVIEWS_BACKUP );
	if ( is_array( $backup ) ) {
		set_transient( YESTHEME_REVIEWS_TRANSIENT, $backup, HOUR_IN_SECONDS );
		return $backup;
	}
	return false;
}

/**
 * Accessible SVG star row (uses the inline sprite).
 *
 * @param float $rating 0–5.
 * @return string
 */
function yestheme_stars( $rating ) {
	$full = (int) round( $rating );
	$out  = '<span class="stars-row" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating. */ __( 'Rated %s out of 5', 'yestheme' ), number_format_i18n( $rating, 1 ) ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$cls  = $i <= $full ? 'star-on' : 'star-off';
		$out .= '<svg class="icon ' . $cls . '" width="16" height="16" aria-hidden="true" focusable="false"><use href="#i-star"></use></svg>';
	}
	return $out . '</span>';
}

/**
 * [yes_reviews] — renders the cached reviews grid.
 *
 * Returns a hidden marker element when no data is available, which the CSS
 * uses (`.reviews-section:has(.reviews-empty)`) to hide the whole section
 * with no layout shift.
 *
 * @return string
 */
function yestheme_reviews_shortcode() {
	$data = yestheme_reviews_data();
	if ( ! $data || empty( $data['reviews'] ) ) {
		return '<span class="reviews-empty" hidden></span>';
	}

	$out  = '<div class="reviews-wrap">';
	$out .= '<div class="reviews-summary">';
	$out .= '<p class="reviews-score"><strong>' . esc_html( number_format_i18n( $data['rating'], 1 ) ) . '</strong> ' . yestheme_stars( $data['rating'] ) . '</p>';
	$out .= '<p class="reviews-count">' . esc_html( sprintf( /* translators: %s: review count. */ __( 'Based on %s Google reviews', 'yestheme' ), number_format_i18n( $data['count'] ) ) ) . '</p>';
	$out .= '<p class="reviews-link"><a href="' . esc_url( $data['url'] ) . '" rel="noopener noreferrer">' . esc_html__( 'Review us on Google', 'yestheme' ) . '</a></p>';
	$out .= '</div>';

	$out .= '<div class="grid grid-3 reviews-grid">';
	foreach ( array_slice( $data['reviews'], 0, 6 ) as $review ) {
		$out .= '<article class="card review-card">';
		$out .= yestheme_stars( (float) $review['rating'] );
		$out .= '<p class="review-text">' . esc_html( wp_trim_words( $review['text'], 42 ) ) . '</p>';
		$out .= '<footer class="review-author">';
		$out .= '<span class="author-avatar" aria-hidden="true">' . esc_html( mb_substr( $review['author'], 0, 1 ) ) . '</span>';
		$out .= '<span><strong>' . esc_html( $review['author'] ) . '</strong>';
		if ( $review['when'] ) {
			$out .= '<br><span class="review-when">' . esc_html( $review['when'] ) . '</span>';
		}
		$out .= '</span></footer></article>';
	}
	$out .= '</div>';

	// Google branding/attribution requirement for Places content.
	$out .= '<p class="reviews-attribution">' . esc_html__( 'Reviews provided by Google.', 'yestheme' ) . '</p>';
	$out .= '</div>';

	return $out;
}
add_shortcode( 'yes_reviews', 'yestheme_reviews_shortcode' );

/**
 * Manual refresh: admin-post action (capability + nonce protected).
 * Trigger from: wp-admin → any page →
 *   /wp-admin/admin-post.php?action=yestheme_refresh_reviews&_wpnonce=<nonce>
 * A convenience link is added to the admin bar for administrators.
 */
function yestheme_refresh_reviews_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Insufficient permissions.', 'yestheme' ), '', 403 );
	}
	check_admin_referer( 'yestheme_refresh_reviews' );

	delete_transient( YESTHEME_REVIEWS_TRANSIENT );
	$data = yestheme_reviews_data( true );

	wp_safe_redirect(
		add_query_arg(
			'yestheme-reviews',
			$data ? 'refreshed' : 'failed',
			wp_get_referer() ?: admin_url()
		)
	);
	exit;
}
add_action( 'admin_post_yestheme_refresh_reviews', 'yestheme_refresh_reviews_action' );

/**
 * Admin-bar shortcut for administrators.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function yestheme_reviews_admin_bar( $bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'yestheme-refresh-reviews',
			'title' => __( 'Refresh Google Reviews', 'yestheme' ),
			'href'  => wp_nonce_url( admin_url( 'admin-post.php?action=yestheme_refresh_reviews' ), 'yestheme_refresh_reviews' ),
		)
	);
}
add_action( 'admin_bar_menu', 'yestheme_reviews_admin_bar', 90 );

// WP-CLI: `wp yestheme-reviews refresh`
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'yestheme-reviews refresh',
		function () {
			delete_transient( YESTHEME_REVIEWS_TRANSIENT );
			$data = yestheme_reviews_data( true );
			if ( $data ) {
				WP_CLI::success( sprintf( 'Reviews refreshed: %s (%d ratings, %d review texts).', $data['rating'], $data['count'], count( $data['reviews'] ) ) );
			} else {
				WP_CLI::error( 'Refresh failed and no backup copy exists. Check the wp-config.php constants.' );
			}
		}
	);
}
