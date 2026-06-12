<?php
/**
 * Block patterns, block styles, and pattern category.
 *
 * Patterns themselves auto-register from /patterns/*.php (WP 6.0+).
 * Block styles for section backgrounds etc. are registered here (Phase 3).
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme pattern category used by all /patterns files.
 */
function yestheme_register_pattern_category() {
	register_block_pattern_category(
		'yestheme',
		array( 'label' => __( 'YES Theme Sections', 'yestheme' ) )
	);
}
add_action( 'init', 'yestheme_register_pattern_category' );

/**
 * Block styles.
 *
 * Section background styles let editors switch a Group between the light /
 * teal / deep variants from the Styles UI. The generated is-style-* classes
 * share CSS with the plain section-* classes used by the shipped patterns.
 */
function yestheme_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'section-surface',
			'label' => __( 'Surface section', 'yestheme' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'section-teal',
			'label' => __( 'Teal section', 'yestheme' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'section-deep',
			'label' => __( 'Deep section', 'yestheme' ),
		)
	);
	register_block_style(
		'core/columns',
		array(
			'name'  => 'reverse',
			'label' => __( 'Image right', 'yestheme' ),
		)
	);
}
add_action( 'init', 'yestheme_register_block_styles' );
