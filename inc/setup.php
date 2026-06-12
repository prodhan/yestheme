<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Core theme supports and registrations.
 */
function yestheme_setup() {
	load_theme_textdomain( 'yestheme', YESTHEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Editor sees the same tokens/styles as the front end.
	add_editor_style( array( 'assets/css/critical.css', 'assets/css/main.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'yestheme' ),
			'footer'  => __( 'Footer Menu', 'yestheme' ),
		)
	);

	// Card grid thumbnail: fixed 16:10 ratio prevents CLS in blog/archive grids.
	add_image_size( 'yestheme-card', 600, 375, true );
	// Single post hero image.
	add_image_size( 'yestheme-wide', 1200, 630, true );
}
add_action( 'after_setup_theme', 'yestheme_setup' );

/**
 * Generate WebP sub-sizes for JPEG uploads (WP 6.1+ image editor output
 * mapping). Originals stay JPEG; all rendered sizes become WebP.
 *
 * @param array $formats Mime mapping.
 * @return array
 */
function yestheme_webp_subsizes( $formats ) {
	$formats['image/jpeg'] = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'yestheme_webp_subsizes' );

/**
 * Default fallback for the primary menu before one is assigned:
 * mirrors the live yes.ie navigation so the theme is usable on activation.
 *
 * @return void
 */
function yestheme_primary_menu_fallback() {
	$items = array(
		home_url( '/' )            => __( 'Home', 'yestheme' ),
		home_url( '/pensions/' )   => __( 'Pensions', 'yestheme' ),
		home_url( '/investment/' ) => __( 'Investment', 'yestheme' ),
		home_url( '/savings/' )    => __( 'Savings', 'yestheme' ),
		home_url( '/insurance/' )  => __( 'Insurance', 'yestheme' ),
		home_url( '/blog/' )       => __( 'Blog', 'yestheme' ),
		home_url( '/contact/' )    => __( 'Contact', 'yestheme' ),
	);
	$current = trailingslashit( home_url( add_query_arg( array() ) ) );
	echo '<ul class="nav-list">';
	foreach ( $items as $url => $label ) {
		$aria = trailingslashit( $url ) === $current ? ' aria-current="page"' : '';
		printf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( $url ),
			$aria, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute.
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Default fallback for the footer "Services" menu: the four service pages,
 * matching the live yes.ie footer.
 *
 * @return void
 */
function yestheme_footer_menu_fallback() {
	$items = array(
		home_url( '/pensions/' )   => __( 'Pensions', 'yestheme' ),
		home_url( '/investment/' ) => __( 'Investment', 'yestheme' ),
		home_url( '/savings/' )    => __( 'Savings', 'yestheme' ),
		home_url( '/insurance/' )  => __( 'Insurance', 'yestheme' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Output an icon from the inline SVG sprite.
 *
 * The sprite is inlined once in the page (header.php) so <use> references
 * resolve without an extra request.
 *
 * @param string $name  Icon id without the "i-" prefix.
 * @param string $class Optional extra class.
 * @param int    $size  Square size in px (width/height attributes).
 * @return void
 */
function yestheme_icon( $name, $class = '', $size = 24 ) {
	printf(
		'<svg class="icon %1$s" width="%2$d" height="%2$d" aria-hidden="true" focusable="false"><use href="#i-%3$s"></use></svg>',
		esc_attr( $class ),
		(int) $size,
		esc_attr( $name )
	);
}
