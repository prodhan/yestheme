<?php
/**
 * Front-end cleanup + light security hardening.
 *
 * Removes head cruft, emoji scripts, oEmbed discovery, unused core CSS/JS,
 * and a few common information-disclosure vectors.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

// ---------------------------------------------------------------------------
// Head cruft.
// ---------------------------------------------------------------------------
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'wp_generator' ); // Hide WP version (security: fingerprinting).
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
remove_action( 'wp_head', 'feed_links_extra', 3 );

// ---------------------------------------------------------------------------
// Emoji.
// ---------------------------------------------------------------------------
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Drop the TinyMCE emoji plugin.
 *
 * @param array $plugins TinyMCE plugins.
 * @return array
 */
function yestheme_disable_emoji_tinymce( $plugins ) {
	return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
}
add_filter( 'tiny_mce_plugins', 'yestheme_disable_emoji_tinymce' );

// ---------------------------------------------------------------------------
// Front-end asset diet.
// ---------------------------------------------------------------------------

/**
 * Dequeue styles/scripts the theme replaces with its own single CSS/JS.
 *
 * Note: wp-block-library is removed because all pattern markup is styled by
 * main.css. Revisit in Phase 3 if a core block style is genuinely needed.
 */
function yestheme_dequeue_bloat() {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'core-block-supports' );

	// Dashicons only for logged-in users (admin bar needs them).
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'yestheme_dequeue_bloat', 100 );

/**
 * No jQuery on the front end. CF7 5.4+ runs without jQuery; re-check when
 * CF7 is installed in Phase 6 before assuming this stays safe.
 */
function yestheme_remove_jquery() {
	if ( is_admin() || is_user_logged_in() ) {
		return; // Admin bar / admin screens manage their own dependencies.
	}
	wp_deregister_script( 'jquery' );
	wp_register_script( 'jquery', false, array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'wp_enqueue_scripts', 'yestheme_remove_jquery', 1 );

// ---------------------------------------------------------------------------
// Security hardening.
// ---------------------------------------------------------------------------

// XML-RPC is unused on this site (no remote publishing); closing it removes
// a brute-force / pingback-abuse surface.
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'wp_resource_hints', 2 ); // No external origins are used; fonts are self-hosted.

/**
 * Strip core version query-string from asset URLs (fingerprinting).
 * Theme assets keep their filemtime version for cache busting.
 *
 * @param string $src Asset URL.
 * @return string
 */
function yestheme_strip_core_ver( $src ) {
	if ( $src && false !== strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'yestheme_strip_core_ver' );
add_filter( 'script_loader_src', 'yestheme_strip_core_ver' );

/**
 * Don't expose user login names through the REST users endpoint to
 * unauthenticated requests (enumeration hardening).
 *
 * @param array           $endpoints REST endpoints.
 * @return array
 */
function yestheme_restrict_user_endpoint( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'yestheme_restrict_user_endpoint' );

/**
 * Block ?author=N enumeration redirects on the front end.
 */
function yestheme_block_author_enum() {
	if ( is_admin() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check, no state change.
	if ( isset( $_GET['author'] ) && ! is_user_logged_in() ) {
		wp_safe_redirect( home_url(), 301 );
		exit;
	}
}
add_action( 'init', 'yestheme_block_author_enum' );

/**
 * Vague login errors: don't reveal whether the username or password failed.
 *
 * @return string
 */
function yestheme_login_error_message() {
	return __( 'Login failed: please check your details and try again.', 'yestheme' );
}
add_filter( 'login_errors', 'yestheme_login_error_message' );
