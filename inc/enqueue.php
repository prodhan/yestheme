<?php
/**
 * Asset pipeline: one CSS + one JS.
 *
 * - critical.css is inlined in <head> (no request).
 * - main.css is loaded non-blocking (preload + onload swap, noscript fallback).
 * - main.js is deferred via the core "defer" loading strategy.
 * - Two primary WOFF2 fonts are preloaded.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version from file mtime (falls back to theme version).
 *
 * @param string $rel_path Path relative to the theme root.
 * @return string
 */
function yestheme_asset_ver( $rel_path ) {
	$file = YESTHEME_DIR . '/' . ltrim( $rel_path, '/' );
	$time = file_exists( $file ) ? filemtime( $file ) : false;
	return $time ? (string) $time : YESTHEME_VERSION;
}

/**
 * Register/enqueue front-end assets.
 */
function yestheme_enqueue_assets() {
	// main.css is registered (not printed blocking) — the tag is rewritten
	// to a non-blocking preload in yestheme_async_css_tag().
	wp_enqueue_style(
		'yestheme-main',
		YESTHEME_URI . '/assets/css/main.css',
		array(),
		yestheme_asset_ver( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'yestheme-main',
		YESTHEME_URI . '/assets/js/main.js',
		array(),
		yestheme_asset_ver( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'yestheme_enqueue_assets' );

/**
 * Rewrite the main stylesheet tag to load non-blocking:
 * <link rel="preload" as="style" onload="rel='stylesheet'"> + <noscript> fallback.
 *
 * @param string $tag    The <link> tag.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @return string
 */
function yestheme_async_css_tag( $tag, $handle, $href ) {
	if ( 'yestheme-main' !== $handle || is_admin() ) {
		return $tag;
	}
	$href = esc_url( $href );
	return '<link rel="preload" as="style" href="' . $href . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n"
		. '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'yestheme_async_css_tag', 10, 3 );

/**
 * Theme favicon fallback: only when no Site Icon is set in the Customizer
 * (a configured Site Icon takes precedence and suppresses this).
 */
function yestheme_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( YESTHEME_URI . '/assets/img/favicon.svg' )
	);
}
add_action( 'wp_head', 'yestheme_favicon', 2 );

/**
 * Inline critical CSS and preload the two primary fonts, early in <head>.
 */
function yestheme_head_critical() {
	// Preload the two most-used font files (body 400 + heading 600).
	$fonts = array(
		'/assets/fonts/inter-var.woff2',
		'/assets/fonts/poppins-600.woff2',
	);
	foreach ( $fonts as $font ) {
		if ( file_exists( YESTHEME_DIR . $font ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( YESTHEME_URI . $font )
			);
		}
	}

	$critical = YESTHEME_DIR . '/assets/css/critical.css';
	if ( is_readable( $critical ) ) {
		$css = (string) file_get_contents( $critical );
		// Inlined CSS resolves url() against the page, not the file:
		// rewrite the file-relative asset paths to absolute theme URLs.
		$css = str_replace( '../fonts/', YESTHEME_URI . '/assets/fonts/', $css );
		$css = str_replace( '../img/', YESTHEME_URI . '/assets/img/', $css );
		// Static theme-controlled file; strip any markup defensively.
		echo '<style id="yestheme-critical">' . wp_strip_all_tags( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'yestheme_head_critical', 1 );
